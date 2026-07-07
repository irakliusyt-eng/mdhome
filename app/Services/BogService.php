<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BogService
{
    protected string $clientId;
    protected string $clientSecret;
    protected string $tokenUrl = 'https://oauth2.bog.ge/auth/realms/bog/protocol/openid-connect/token';
    protected string $ordersUrl = 'https://api.bog.ge/payments/v1/ecommerce/orders';

    protected const PUBLIC_KEY = <<<'KEY'
-----BEGIN PUBLIC KEY-----
MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAu4RUyAw3+CdkS3ZNILQh
zHI9Hemo+vKB9U2BSabppkKjzjjkf+0Sm76hSMiu/HFtYhqWOESryoCDJoqffY0Q
1VNt25aTxbj068QNUtnxQ7KQVLA+pG0smf+EBWlS1vBEAFbIas9d8c9b9sSEkTrr
TYQ90WIM8bGB6S/KLVoT1a7SnzabjoLc5Qf/SLDG5fu8dH8zckyeYKdRKSBJKvhx
tcBuHV4f7qsynQT+f2UYbESX/TLHwT5qFWZDHZ0YUOUIvb8n7JujVSGZO9/+ll/g
4ZIWhC1MlJgPObDwRkRd8NFOopgxMcMsDIZIoLbWKhHVq67hdbwpAq9K9WMmEhPn
PwIDAQAB
-----END PUBLIC KEY-----
KEY;

    public function __construct()
    {
        $this->clientId = (string) config('services.bog.client_id');
        $this->clientSecret = (string) config('services.bog.client_secret');
    }

    public function createOrder(array $payload): array
    {
        $token = $this->getToken();

        if (!$token) {
            return [];
        }

        $response = Http::withToken($token)
            ->asJson()
            ->timeout(15)
            ->withHeaders(['Accept-Language' => 'ka'])
            ->post($this->ordersUrl, $payload);

        if (!$response->successful()) {
            Log::warning('BOG order creation failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return [];
        }

        return $response->json();
    }

    public function verifyCallbackSignature(string $rawBody, ?string $signatureHeader): bool
    {
        if (!$signatureHeader) {
            return false;
        }

        $signature = base64_decode($signatureHeader, true);

        if ($signature === false) {
            return false;
        }

        return openssl_verify($rawBody, $signature, self::PUBLIC_KEY, OPENSSL_ALGO_SHA256) === 1;
    }

    protected function getToken(): ?string
    {
        $cached = Cache::get('bog_access_token');

        if ($cached) {
            return $cached;
        }

        $response = Http::asForm()
            ->withBasicAuth($this->clientId, $this->clientSecret)
            ->timeout(15)
            ->post($this->tokenUrl, ['grant_type' => 'client_credentials']);

        if (!$response->successful()) {
            Log::warning('BOG token request failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return null;
        }

        $token = $response->json('access_token');
        Cache::put('bog_access_token', $token, 250);

        return $token;
    }
}
