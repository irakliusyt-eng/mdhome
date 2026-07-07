<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\BogService;
use App\Services\FlittService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function callback(Request $request, FlittService $flitt)
    {
        $params = $request->all();

        Log::info('Flitt callback received', ['ip' => $request->ip(), 'order_id' => $params['order_id'] ?? null, 'order_status' => $params['order_status'] ?? null]);

        if (!$flitt->verifyCallbackSignature($params)) {
            Log::warning('Flitt callback: invalid signature', ['params' => $params]);

            return response('invalid signature', 400);
        }

        $order = Order::where('flitt_order_id', $params['order_id'] ?? null)->first();

        if (!$order) {
            Log::warning('Flitt callback: unknown order_id', ['order_id' => $params['order_id'] ?? null]);

            return response('order not found', 404);
        }

        $status = $params['order_status'] ?? null;

        $order->payment_status = $status;

        if (!empty($params['payment_id'])) {
            $order->flitt_payment_id = $params['payment_id'];
        }

        if ($status === 'approved' && !$order->paid_at) {
            $order->paid_at = now();
            $order->status = Order::STATUS_APPROVED;
        }

        $order->save();

        return response('OK', 200);
    }

    public function return(Request $request, string $flittOrderId)
    {
        $order = Order::where('flitt_order_id', $flittOrderId)->first();

        return view('payment.return', [
            'status' => $order->payment_status ?? null,
            'orderId' => $order->id ?? null,
        ]);
    }

    public function bogCallback(Request $request, BogService $bog)
    {
        $rawBody = $request->getContent();
        $signature = $request->header('Callback-Signature');

        if (!$bog->verifyCallbackSignature($rawBody, $signature)) {
            Log::warning('BOG callback: invalid signature', ['ip' => $request->ip()]);

            return response('invalid signature', 400);
        }

        $payload = json_decode($rawBody, true);
        $body = $payload['body'] ?? [];
        $bogOrderId = $body['order_id'] ?? null;
        $status = $body['order_status']['key'] ?? null;

        Log::info('BOG callback received', ['ip' => $request->ip(), 'order_id' => $bogOrderId, 'status' => $status]);

        $order = Order::where('bog_order_id', $bogOrderId)->first();

        if (!$order) {
            Log::warning('BOG callback: unknown order_id', ['order_id' => $bogOrderId]);

            return response('order not found', 404);
        }

        $order->payment_status = $status;

        if ($status === 'completed' && !$order->paid_at) {
            $order->paid_at = now();
            $order->status = Order::STATUS_APPROVED;
        }

        $order->save();

        return response('OK', 200);
    }

    public function bogSuccess()
    {
        return view('payment.return', ['status' => null, 'orderId' => null]);
    }

    public function bogFail()
    {
        return view('payment.return', ['status' => 'declined', 'orderId' => null]);
    }
}
