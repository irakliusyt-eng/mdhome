<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\TelegramService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function store(Request $request, TelegramService $telegram)
    {
        $data = $request->validate([
            'type' => 'required|in:order,installment',
            'product_id' => 'nullable|integer',
            'product_title' => 'nullable|string|max:255',

            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:50',
            'customer_city' => 'nullable|string|max:255',

            'bank' => 'nullable|string|max:100',
            'months' => 'nullable|integer',

            'comment' => 'nullable|string',
        ]);

        $order = Order::create([
            'type' => $data['type'],
            'status' => Order::STATUS_NEW,

            'product_id' => $data['product_id'] ?? null,
            'product_title' => $data['product_title'] ?? null,

            'customer_name' => $data['customer_name'],
            'customer_phone' => $data['customer_phone'],
            'customer_city' => $data['customer_city'] ?? null,

            'bank' => $data['bank'] ?? null,
            'months' => $data['months'] ?? null,

            'comment' => $data['comment'] ?? null,
            'source' => 'website',
        ]);

        $telegram->sendNewOrderNotification($order);

        if (($data['type'] ?? 'order') === 'installment') {
            $redirectUrl = $this->bankRedirectUrl($data['bank'] ?? null);

            if ($redirectUrl) {
                return redirect()->away($redirectUrl);
            }
        }

        return back()->with('success', 'თქვენი მოთხოვნა წარმატებით გაიგზავნა. ჩვენი ოპერატორი მალე დაგიკავშირდებათ.');
    }

    private function bankRedirectUrl(?string $bank): ?string
    {
        return match ($bank) {
            'TBC' => env('TBC_INSTALLMENT_URL'),
            'BOG' => env('BOG_INSTALLMENT_URL'),
            'Credo' => env('CREDO_INSTALLMENT_URL'),
            default => null,
        };
    }
}
