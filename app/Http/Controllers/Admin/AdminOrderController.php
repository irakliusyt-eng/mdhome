<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\CredoService;
use App\Services\TbcInstallmentService;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status');

        $orders = Order::with(['product', 'landingPage'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $stats = [
            'total' => Order::count(),
            'new' => Order::where('status', Order::STATUS_NEW)->count(),
            'called' => Order::where('status', Order::STATUS_CALLED)->count(),
            'approved' => Order::where('status', Order::STATUS_APPROVED)->count(),
            'rejected' => Order::where('status', Order::STATUS_REJECTED)->count(),
            'today' => Order::whereDate('created_at', today())->count(),
        ];

        return view('mdadmin.orders.index', compact('orders', 'stats', 'status'));
    }

    public function edit(Order $order)
    {
        return view('mdadmin.orders.edit', [
            'order' => $order->load(['product', 'landingPage']),
            'statuses' => Order::statuses(),
        ]);
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => 'required|in:new,called,approved,rejected',
            'admin_note' => 'nullable|string',
        ]);

        $oldStatus = $order->status;

        $order->status = $data['status'];
        $order->admin_note = $data['admin_note'] ?? null;

        if ($oldStatus !== $order->status) {
            if ($order->status === Order::STATUS_CALLED) {
                $order->called_at = now();
            }

            if ($order->status === Order::STATUS_APPROVED) {
                $order->approved_at = now();
            }

            if ($order->status === Order::STATUS_REJECTED) {
                $order->rejected_at = now();
            }
        }

        $order->save();

        return redirect()
            ->route('mdadmin.orders.index')
            ->with('success', 'Order updated successfully.');
    }

    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()
            ->route('mdadmin.orders.index')
            ->with('success', 'Order deleted successfully.');
    }

    public function checkCredoStatus(Order $order, CredoService $credo)
    {
        if (!$order->credo_order_code) {
            return back()->with('error', 'This order has no Credo application.');
        }

        $response = $credo->getStatus($order->credo_order_code);
        $statusId = $response['data'] ?? null;

        if (!is_int($statusId)) {
            return back()->with('error', 'Credo status check failed: '.($response['message'] ?? 'unknown error'));
        }

        $statusName = CredoService::statusName($statusId);
        $order->payment_status = $statusName;

        if ($statusId === 5 && !$order->paid_at) {
            $order->paid_at = now();
            $order->status = Order::STATUS_APPROVED;
        } elseif (in_array($statusId, [6, 7], true)) {
            $order->status = Order::STATUS_REJECTED;
            $order->rejected_at = $order->rejected_at ?: now();
        }

        if (!empty($response['info'])) {
            $info = $response['info'];
            $note = sprintf(
                "[%s] Credo: %s\nName: %s %s\nPersonal No: %s\nMobile: %s",
                now()->format('Y-m-d H:i'),
                $statusName,
                $info['FirstName'] ?? '',
                $info['LastName'] ?? '',
                $info['PersonalNumber'] ?? '',
                $info['Mobile'] ?? ''
            );
            $order->admin_note = trim($note."\n\n".($order->admin_note ?? ''));
        }

        $order->save();

        return back()->with('success', 'Credo status: '.$statusName);
    }

    public function checkTbcStatus(Order $order, TbcInstallmentService $tbc)
    {
        if (!$order->tbc_session_id) {
            return back()->with('error', 'This order has no TBC installment application.');
        }

        $response = $tbc->getStatus($order->tbc_session_id);
        $statusId = $response['StatusId'] ?? $response['statusId'] ?? null;

        if (!is_int($statusId)) {
            return back()->with('error', 'TBC status check failed (TBC API may be temporarily unavailable).');
        }

        $statusName = TbcInstallmentService::statusName($statusId);
        $order->payment_status = $statusName;

        if ($statusId === 8 && !$order->paid_at) {
            $order->paid_at = now();
            $order->status = Order::STATUS_APPROVED;
        } elseif (in_array($statusId, [3, 4, 6, 7, 13], true)) {
            $order->status = Order::STATUS_REJECTED;
            $order->rejected_at = $order->rejected_at ?: now();
        }

        $order->save();

        return back()->with('success', 'TBC status: '.$statusName);
    }

    public function confirmTbcInstallment(Order $order, TbcInstallmentService $tbc)
    {
        if (!$order->tbc_session_id) {
            return back()->with('error', 'This order has no TBC installment application.');
        }

        if (!$tbc->confirmApplication($order->tbc_session_id)) {
            return back()->with('error', 'TBC confirm request failed.');
        }

        return back()->with('success', 'TBC installment confirmed.');
    }

    public function cancelTbcInstallment(Order $order, TbcInstallmentService $tbc)
    {
        if (!$order->tbc_session_id) {
            return back()->with('error', 'This order has no TBC installment application.');
        }

        if (!$tbc->cancelApplication($order->tbc_session_id)) {
            return back()->with('error', 'TBC cancel request failed.');
        }

        $order->status = Order::STATUS_REJECTED;
        $order->rejected_at = $order->rejected_at ?: now();
        $order->payment_status = 'CANCELED_BY_MERCHANT';
        $order->save();

        return back()->with('success', 'TBC installment canceled.');
    }
}
