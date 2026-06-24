@extends('mdadmin.layout')

@section('content')
<div class="page-head">
    <div>
        <h1>Orders / Leads</h1>
        <p>Manage website orders, installment requests and future bank leads.</p>
    </div>
</div>

@if(session('success'))
    <div class="alert">{{ session('success') }}</div>
@endif

<div class="stats-grid">
    <a class="stat-card" href="{{ route('mdadmin.orders.index') }}">
        <span>Total</span>
        <strong>{{ $stats['total'] }}</strong>
    </a>
    <a class="stat-card" href="{{ route('mdadmin.orders.index', ['status' => 'new']) }}">
        <span>New</span>
        <strong>{{ $stats['new'] }}</strong>
    </a>
    <a class="stat-card" href="{{ route('mdadmin.orders.index', ['status' => 'called']) }}">
        <span>Called</span>
        <strong>{{ $stats['called'] }}</strong>
    </a>
    <a class="stat-card" href="{{ route('mdadmin.orders.index', ['status' => 'approved']) }}">
        <span>Approved</span>
        <strong>{{ $stats['approved'] }}</strong>
    </a>
    <a class="stat-card" href="{{ route('mdadmin.orders.index', ['status' => 'rejected']) }}">
        <span>Rejected</span>
        <strong>{{ $stats['rejected'] }}</strong>
    </a>
    <a class="stat-card" href="{{ route('mdadmin.orders.index') }}">
        <span>Today</span>
        <strong>{{ $stats['today'] }}</strong>
    </a>
</div>

<div class="table-card">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Phone</th>
                <th>Product</th>
                <th>Type</th>
                <th>Status</th>
                <th>Date</th>
                <th style="width:160px;">Actions</th>
            </tr>
        </thead>
        <tbody>
        @forelse($orders as $order)
            <tr>
                <td>#{{ $order->id }}</td>
                <td>{{ $order->customer_name ?: '—' }}</td>
                <td><a href="tel:{{ $order->customer_phone }}">{{ $order->customer_phone }}</a></td>
                <td>{{ $order->product_title ?: optional($order->product)->title ?: '—' }}</td>
                <td>{{ ucfirst($order->type) }}</td>
                <td>
                    <span class="status-badge status-{{ $order->status }}">
                        {{ \App\Models\Order::statuses()[$order->status] ?? $order->status }}
                    </span>
                </td>
                <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
                <td>
                    <a class="btn-mini" href="{{ route('mdadmin.orders.edit', $order) }}">Open</a>

                    <form method="POST" action="{{ route('mdadmin.orders.destroy', $order) }}" style="display:inline-block" onsubmit="return confirm('Delete this order?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn-mini danger" type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8" style="text-align:center;padding:30px;">No orders yet.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    <div style="margin-top:20px;">
        {{ $orders->links() }}
    </div>
</div>

<style>
.stats-grid{display:grid;grid-template-columns:repeat(6,1fr);gap:14px;margin:20px 0}
.stat-card{display:block;background:#111827;border:1px solid rgba(255,255,255,.08);border-radius:18px;padding:18px;text-decoration:none;color:#fff}
.stat-card span{display:block;color:#9ca3af;font-size:13px;margin-bottom:8px}
.stat-card strong{font-size:26px}
.table-card{background:#0b1120;border:1px solid rgba(255,255,255,.08);border-radius:22px;padding:18px;overflow:auto}
table{width:100%;border-collapse:collapse}
th,td{padding:14px;border-bottom:1px solid rgba(255,255,255,.07);text-align:left;color:#e5e7eb}
th{color:#9ca3af;font-size:13px}
.status-badge{padding:7px 11px;border-radius:999px;font-size:12px;font-weight:800}
.status-new{background:#1d4ed8;color:#fff}
.status-called{background:#92400e;color:#fff}
.status-approved{background:#166534;color:#fff}
.status-rejected{background:#991b1b;color:#fff}
.btn-mini{display:inline-flex;align-items:center;justify-content:center;padding:8px 12px;border-radius:10px;background:#2563eb;color:#fff;text-decoration:none;border:0;cursor:pointer;font-size:12px}
.btn-mini.danger{background:#991b1b}
.alert{background:#064e3b;color:#fff;padding:14px 16px;border-radius:14px;margin:16px 0}
@media(max-width:900px){.stats-grid{grid-template-columns:repeat(2,1fr)}}
</style>
@endsection
