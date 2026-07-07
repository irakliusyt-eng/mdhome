<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CredoService
{
    protected string $merchantId;
    protected string $secret;
    protected string $orderUrl = 'https://ganvadeba.credo.ge/widget_api/order.php';
    protected string $statusUrl = 'https://ganvadeba.credo.ge/widget/api.php';

    public function __construct()
    {
        $this->merchantId = (string) config('services.credo.merchant_id');
        $this->secret = (string) config('services.credo.secret');
    }

    /**
     * @param  array<int, array{id: string, title: string, amount: int, price: int}>  $products  price in tetri
     */
    public function createOrder(string $orderCode, array $products): array
    {
        $payload = [
            'merchantId' => (int) $this->merchantId,
            'orderCode' => $orderCode,
            'check' => $this->buildOrderCheck($products),
            'products' => array_map(fn (array $p) => [
                'id' => (string) $p['id'],
                'title' => (string) $p['title'],
                'amount' => (int) $p['amount'],
                'price' => (int) $p['price'],
                'type' => 0,
            ], $products),
        ];

        $response = Http::asJson()->timeout(15)->post($this->orderUrl, $payload);

        if (!$response->successful()) {
            Log::warning('Credo order creation failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return [];
        }

        return $response->json();
    }

    public function getStatus(string $orderCode): array
    {
        $hash = md5($this->merchantId.$orderCode.$this->secret);

        $response = Http::timeout(15)->get($this->statusUrl, [
            'merchantId' => $this->merchantId,
            'orderCode' => $orderCode,
            'hash' => $hash,
        ]);

        if (!$response->successful()) {
            Log::warning('Credo status check failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return [];
        }

        return $response->json();
    }

    public static function statusName(int $statusId): string
    {
        return match ($statusId) {
            10 => 'NEED_IDENTIFICATION',
            2 => 'SENT',
            9 => 'SENT_TO_BRANCH',
            14 => 'SENT_TO_BACK_OFFICE_2',
            3 => 'APPROVED',
            4 => 'LATEST_APPROVED',
            12 => 'DOCUMENT_ASSIGNED',
            5 => 'CLOSED_SUCCESSFULLY',
            6 => 'REJECTED',
            7 => 'CANCELED',
            11 => 'DRAFT',
            13 => 'SENT_TO_VIDEO_MONITORING',
            default => 'UNKNOWN',
        };
    }

    /**
     * @param  array<int, array{id: string, title: string, amount: int, price: int}>  $products
     */
    protected function buildOrderCheck(array $products): string
    {
        $string = '';

        foreach ($products as $p) {
            $string .= $p['id'].$p['title'].$p['amount'].$p['price'].'0';
        }

        return md5($string.$this->secret);
    }
}
