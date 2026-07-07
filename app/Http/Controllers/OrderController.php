<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Services\BogService;
use App\Services\CredoService;
use App\Services\FlittService;
use App\Services\TbcInstallmentService;
use App\Services\TelegramService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    public function store(Request $request, TelegramService $telegram, FlittService $flitt, CredoService $credo, BogService $bog, TbcInstallmentService $tbc)
    {
        $data = $request->validate([
            'type' => 'required|in:order,installment',
            'product_id' => 'nullable|integer',
            'product_title' => 'nullable|string|max:255',

            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:50',
            'customer_city' => 'nullable|string|max:255',
            'delivery_address' => 'nullable|string',

            'bank' => 'nullable|string|max:100',
            'months' => 'nullable|integer',

            'comment' => 'nullable|string',
        ]);

        $amount = null;

        if (!empty($data['product_id'])) {
            $product = Product::find($data['product_id']);

            if ($product) {
                $amount = Product::parsePriceString($product->price);
            }
        }

        $order = Order::create([
            'type' => $data['type'],
            'status' => Order::STATUS_NEW,

            'product_id' => $data['product_id'] ?? null,
            'product_title' => $data['product_title'] ?? null,

            'customer_name' => $data['customer_name'],
            'customer_phone' => $data['customer_phone'],
            'customer_city' => $data['customer_city'] ?? null,
            'delivery_address' => $data['delivery_address'] ?? null,

            'bank' => $data['bank'] ?? null,
            'months' => $data['months'] ?? null,

            'comment' => $data['comment'] ?? null,
            'source' => 'website',

            'amount' => $amount,
            'currency' => $amount ? 'GEL' : null,
        ]);

        $telegram->sendNewOrderNotification($order);

        if ($data['type'] === 'installment') {
            if ($amount && ($data['bank'] ?? null) === 'Credo') {
                $redirectUrl = $this->startCredoInstallment($order, $credo);

                if ($redirectUrl) {
                    return redirect()->away($redirectUrl);
                }
            } elseif ($amount && ($data['bank'] ?? null) === 'BOG') {
                $redirectUrl = $this->startBogInstallment($order, $bog);

                if ($redirectUrl) {
                    return redirect()->away($redirectUrl);
                }
            } elseif ($amount && ($data['bank'] ?? null) === 'TBC') {
                $redirectUrl = $this->startTbcInstallment($order, $tbc);

                if ($redirectUrl) {
                    return redirect()->away($redirectUrl);
                }
            } else {
                $redirectUrl = $this->bankRedirectUrl($data['bank'] ?? null);

                if ($redirectUrl) {
                    return redirect()->away($redirectUrl);
                }
            }

            return back()->with('success', 'თქვენი მოთხოვნა წარმატებით გაიგზავნა. ჩვენი ოპერატორი მალე დაგიკავშირდებათ.');
        }

        if ($amount) {
            $checkoutUrl = $this->startFlittPayment($order, $flitt);

            if ($checkoutUrl) {
                return redirect()->away($checkoutUrl);
            }
        }

        return back()->with('success', 'თქვენი მოთხოვნა წარმატებით გაიგზავნა. ჩვენი ოპერატორი მალე დაგიკავშირდებათ.');
    }

    private function startFlittPayment(Order $order, FlittService $flitt): ?string
    {
        $flittOrderId = 'mdhome-'.$order->id.'-'.bin2hex(random_bytes(4));

        $description = trim('MDHOME შეკვეთა #'.$order->id.' - '.($order->product_title ?? ''));

        $checkout = $flitt->createCheckout([
            'order_id' => $flittOrderId,
            'order_desc' => mb_substr($description, 0, 1024),
            'amount' => (string) (int) round($order->amount * 100),
            'currency' => 'GEL',
            'response_url' => route('payment.return', $flittOrderId),
            'server_callback_url' => route('payment.callback'),
            'lang' => app()->getLocale(),
        ]);

        if (($checkout['response_status'] ?? null) !== 'success' || empty($checkout['checkout_url'])) {
            Log::warning('Flitt checkout failed for order', ['order_id' => $order->id, 'response' => $checkout]);
            $order->update(['payment_status' => Order::PAYMENT_STATUS_ERROR]);

            return null;
        }

        $order->update([
            'flitt_order_id' => $flittOrderId,
            'flitt_payment_id' => $checkout['payment_id'] ?? null,
            'payment_method' => 'flitt',
            'payment_status' => Order::PAYMENT_STATUS_PENDING,
        ]);

        return $checkout['checkout_url'];
    }

    private function startCredoInstallment(Order $order, CredoService $credo): ?string
    {
        $orderCode = 'mdhome-'.$order->id.'-'.bin2hex(random_bytes(4));

        $response = $credo->createOrder($orderCode, [[
            'id' => (string) ($order->product_id ?? 'mdhome-order-'.$order->id),
            'title' => mb_substr((string) ($order->product_title ?: 'MDHOME პროდუქტი'), 0, 255),
            'amount' => 1,
            'price' => (int) round($order->amount * 100),
        ]]);

        $redirectUrl = $response['data']['URL'] ?? null;

        if (!$redirectUrl) {
            Log::warning('Credo installment creation failed', ['order_id' => $order->id, 'response' => $response]);
            $order->update(['payment_status' => Order::PAYMENT_STATUS_ERROR]);

            return null;
        }

        $order->update([
            'credo_order_code' => $orderCode,
            'payment_method' => 'credo',
            'payment_status' => Order::PAYMENT_STATUS_PENDING,
        ]);

        return $redirectUrl;
    }

    private function startBogInstallment(Order $order, BogService $bog): ?string
    {
        $response = $bog->createOrder([
            'callback_url' => route('payment.bog.callback'),
            'external_order_id' => 'mdhome-'.$order->id,
            'purchase_units' => [
                'currency' => 'GEL',
                'total_amount' => (float) $order->amount,
                'basket' => [[
                    'quantity' => 1,
                    'unit_price' => (float) $order->amount,
                    'product_id' => (string) ($order->product_id ?? 'mdhome-order-'.$order->id),
                    'description' => mb_substr((string) ($order->product_title ?? ''), 0, 255),
                ]],
            ],
            'redirect_urls' => [
                'success' => route('payment.bog.success'),
                'fail' => route('payment.bog.fail'),
            ],
            'payment_method' => ['bog_loan'],
            'config' => [
                'loan' => [
                    'type' => 'standard',
                    'month' => $order->months ?: 12,
                ],
            ],
        ]);

        $redirectUrl = $response['_links']['redirect']['href'] ?? null;

        if (!$redirectUrl) {
            Log::warning('BOG installment creation failed', ['order_id' => $order->id, 'response' => $response]);
            $order->update(['payment_status' => Order::PAYMENT_STATUS_ERROR]);

            return null;
        }

        $order->update([
            'bog_order_id' => $response['id'] ?? null,
            'payment_method' => 'bog',
            'payment_status' => Order::PAYMENT_STATUS_PENDING,
        ]);

        return $redirectUrl;
    }

    private function startTbcInstallment(Order $order, TbcInstallmentService $tbc): ?string
    {
        $invoiceId = 'mdhome-'.$order->id;

        $result = $tbc->createApplication($invoiceId, (float) $order->amount, [[
            'name' => mb_substr((string) ($order->product_title ?: 'MDHOME პროდუქტი'), 0, 255),
            'price' => (float) $order->amount,
            'quantity' => 1,
        ]]);

        if (!$result['redirectUrl']) {
            Log::warning('TBC installment creation failed', ['order_id' => $order->id, 'response' => $result]);
            $order->update(['payment_status' => Order::PAYMENT_STATUS_ERROR]);

            return null;
        }

        $order->update([
            'tbc_session_id' => $result['sessionId'],
            'payment_method' => 'tbc_installment',
            'payment_status' => Order::PAYMENT_STATUS_PENDING,
        ]);

        return $result['redirectUrl'];
    }

    private function bankRedirectUrl(?string $bank): ?string
    {
        return match ($bank) {
            'Credo' => env('CREDO_INSTALLMENT_URL'),
            default => null,
        };
    }
}
