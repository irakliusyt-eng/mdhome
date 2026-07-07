<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FlittService
{
    protected string $merchantId;
    protected string $secretKey;
    protected string $checkoutUrl = 'https://pay.flitt.com/api/checkout/url';

    public function __construct()
    {
        $this->merchantId = (string) config('services.flitt.merchant_id');
        $this->secretKey = (string) config('services.flitt.secret_key');
    }

    public function createCheckout(array $params): array
    {
        $params['merchant_id'] = $this->merchantId;
        $params['signature'] = $this->sign($params);

        $response = Http::asJson()->timeout(15)->post($this->checkoutUrl, [
            'request' => $params,
        ]);

        $data = $response->json('response', []);

        if (($data['response_status'] ?? null) !== 'success') {
            Log::warning('Flitt checkout creation failed', [
                'order_id' => $params['order_id'] ?? null,
                'response' => $data,
            ]);
        }

        return $data;
    }

    public function verifyCallbackSignature(array $params): bool
    {
        $signature = $params['signature'] ?? null;

        if (!$signature) {
            return false;
        }

        unset($params['signature'], $params['response_signature_string']);

        return hash_equals($this->sign($params), (string) $signature);
    }

    protected function sign(array $params): string
    {
        unset($params['signature']);

        $filtered = array_filter($params, fn ($value) => $value !== null && $value !== '');
        ksort($filtered);

        $parts = array_merge([$this->secretKey], array_values($filtered));

        return sha1(implode('|', $parts));
    }
}
