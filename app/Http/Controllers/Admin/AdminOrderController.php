<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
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
}
