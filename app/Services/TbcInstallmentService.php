<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TbcInstallmentService
{
    protected string $apiKey;
    protected string $apiSecret;
    protected string $merchantKey;
    protected string $campaignId;
    protected string $baseUrl = 'https://api.tbcbank.ge';

    public function __construct()
    {
        $this->apiKey = (string) config('services.tbc_installment.api_key');
        $this->apiSecret = (string) config('services.tbc_installment.api_secret');
        $this->merchantKey = (string) config('services.tbc_installment.merchant_key');
        $this->campaignId = (string) config('services.tbc_installment.campaign_id');
    }

    /**
     * @param  array<int, array{name: string, price: float, quantity: int}>  $products
     * @return array{sessionId: ?string, redirectUrl: ?string}
     */
    public function createApplication(string $invoiceId, float $priceTotal, array $products): array
    {
        $token = $this->getToken();

        if (!$token) {
            return ['sessionId' => null, 'redirectUrl' => null];
        }

        $response = Http::withToken($token)
            ->asJson()
            ->timeout(15)
            ->post($this->baseUrl.'/v1/online-installments/applications', [
                'merchantKey' => $this->merchantKey,
                'campaignId' => $this->campaignId,
                'invoiceId' => $invoiceId,
                'priceTotal' => $priceTotal,
                'products' => $products,
            ]);

        if (!$response->successful()) {
            Log::warning('TBC installment application creation failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return ['sessionId' => null, 'redirectUrl' => null];
        }

        return [
            'sessionId' => $response->json('sessionId'),
            'redirectUrl' => $response->header('Location'),
        ];
    }

    public function getStatus(string $sessionId): ?array
    {
        $token = $this->getToken();

        if (!$token) {
            return null;
        }

        $response = Http::withToken($token)
            ->timeout(15)
            ->get($this->baseUrl."/v1/online-installments/applications/{$sessionId}/status", [
                'merchantKey' => $this->merchantKey,
            ]);

        if (!$response->successful()) {
            Log::warning('TBC installment status check failed', [
                'session_id' => $sessionId,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return null;
        }

        return $response->json();
    }

    public function confirmApplication(string $sessionId): bool
    {
        return $this->postAction($sessionId, 'confirm');
    }

    public function cancelApplication(string $sessionId): bool
    {
        return $this->postAction($sessionId, 'cancel');
    }

    protected function postAction(string $sessionId, string $action): bool
    {
        $token = $this->getToken();

        if (!$token) {
            return false;
        }

        $response = Http::withToken($token)
            ->asJson()
            ->timeout(15)
            ->post($this->baseUrl."/v1/online-installments/applications/{$sessionId}/{$action}", [
                'merchantKey' => $this->merchantKey,
            ]);

        if (!$response->successful()) {
            Log::warning("TBC installment {$action} failed", [
                'session_id' => $sessionId,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
        }

        return $response->successful();
    }

    public static function statusName(int $statusId): string
    {
        return match ($statusId) {
            0 => 'PENDING',
            1 => 'IN_PROGRESS',
            2 => 'APPROVED',
            3 => 'EXPIRED',
            4 => 'CANCELED',
            5 => 'WAITING_FOR_MERCHANT',
            6 => 'DECLINED',
            7 => 'CANCELED_BY_MERCHANT',
            8 => 'DISBURSED',
            9 => 'PENDING_DISBURSED',
            10 => 'NEED_CONFIRMATION',
            11 => 'WAITING_FOR_INCOME_DOCUMENTS_UPLOAD',
            12 => 'WAITING_FOR_INCOME_DOCUMENTS_VERIFICATION',
            13 => 'DOCUMENT_DECLINED',
            default => 'UNKNOWN',
        };
    }

    protected function getToken(): ?string
    {
        $cached = Cache::get('tbc_installment_access_token');

        if ($cached) {
            return $cached;
        }

        $response = Http::asForm()
            ->withBasicAuth($this->apiKey, $this->apiSecret)
            ->timeout(15)
            ->post($this->baseUrl.'/oauth/token', [
                'grant_type' => 'client_credentials',
                'scope' => 'online_installments',
            ]);

        if (!$response->successful()) {
            Log::warning('TBC installment token request failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return null;
        }

        $token = $response->json('access_token');
        $expiresInSeconds = (int) ($response->json('expires_in') / 1000);
        Cache::put('tbc_installment_access_token', $token, max(60, $expiresInSeconds - 60));

        return $token;
    }
}
