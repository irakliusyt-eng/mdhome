@extends('mdadmin.layout')

@section('content')
<div class="page-head">
    <div>
        <h1>Order #{{ $order->id }}</h1>
        <p>Lead details and status management.</p>
    </div>
    <a class="btn-back" href="{{ route('mdadmin.orders.index') }}">← Back</a>
</div>

@if(session('success'))
    <div style="background:#064e3b;color:#d1fae5;padding:14px 18px;border-radius:14px;margin-bottom:18px">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div style="background:#4a1010;color:#fecaca;padding:14px 18px;border-radius:14px;margin-bottom:18px">{{ session('error') }}</div>
@endif

<div class="order-grid">
    <div class="panel">
        <h2>Lead Info</h2>

        <div class="info-row"><span>Name</span><strong>{{ $order->customer_name ?: '—' }}</strong></div>
        <div class="info-row"><span>Phone</span><strong><a href="tel:{{ $order->customer_phone }}">{{ $order->customer_phone }}</a></strong></div>
        <div class="info-row"><span>City</span><strong>{{ $order->customer_city ?: '—' }}</strong></div>
        <div class="info-row"><span>Product</span><strong>{{ $order->product_title ?: optional($order->product)->title ?: '—' }}</strong></div>
        <div class="info-row"><span>Type</span><strong>{{ ucfirst($order->type) }}</strong></div>
        <div class="info-row"><span>Source</span><strong>{{ $order->source }}</strong></div>
        <div class="info-row"><span>Bank</span><strong>{{ $order->bank ?: '—' }}</strong></div>
        <div class="info-row"><span>Months</span><strong>{{ $order->months ?: '—' }}</strong></div>
        <div class="info-row"><span>Amount</span><strong>{{ $order->amount ? $order->amount.' '.$order->currency : '—' }}</strong></div>
        <div class="info-row"><span>Payment method</span><strong>{{ $order->payment_method ?: '—' }}</strong></div>
        <div class="info-row"><span>Payment status</span><strong>{{ $order->payment_status ?: '—' }}</strong></div>
        <div class="info-row"><span>Created</span><strong>{{ $order->created_at->format('d.m.Y H:i') }}</strong></div>

        @if($order->credo_order_code)
            <form method="POST" action="{{ route('mdadmin.orders.check-credo-status', $order) }}" style="margin-top:16px">
                @csrf
                <button type="submit" style="width:100%;border:0;background:#059669;color:#fff;border-radius:14px;padding:12px;font-weight:800;cursor:pointer">Check Credo Status</button>
            </form>
        @endif

        @if($order->tbc_session_id)
            <form method="POST" action="{{ route('mdadmin.orders.check-tbc-status', $order) }}" style="margin-top:16px">
                @csrf
                <button type="submit" style="width:100%;border:0;background:#059669;color:#fff;border-radius:14px;padding:12px;font-weight:800;cursor:pointer">Check TBC Status</button>
            </form>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:10px">
                <form method="POST" action="{{ route('mdadmin.orders.confirm-tbc-installment', $order) }}">
                    @csrf
                    <button type="submit" style="width:100%;border:0;background:#2563eb;color:#fff;border-radius:14px;padding:12px;font-weight:800;cursor:pointer">Confirm</button>
                </form>
                <form method="POST" action="{{ route('mdadmin.orders.cancel-tbc-installment', $order) }}">
                    @csrf
                    <button type="submit" style="width:100%;border:0;background:#b91c1c;color:#fff;border-radius:14px;padding:12px;font-weight:800;cursor:pointer">Cancel</button>
                </form>
            </div>
        @endif

        @if($order->comment)
            <div class="comment-box">
                <span>Customer Comment</span>
                <p>{{ $order->comment }}</p>
            </div>
        @endif
    </div>

    <div class="panel">
        <h2>Status</h2>

        <form method="POST" action="{{ route('mdadmin.orders.update', $order) }}">
            @csrf
            @method('PUT')

            <label>Status</label>
            <select name="status" required>
                @foreach($statuses as $key => $label)
                    <option value="{{ $key }}" @selected($order->status === $key)>{{ $label }}</option>
                @endforeach
            </select>

            <label>Admin Note</label>
            <textarea name="admin_note" rows="7">{{ old('admin_note', $order->admin_note) }}</textarea>

            <button type="submit">Save Changes</button>
        </form>

        <div class="timeline">
            <div><span>Called at:</span> {{ $order->called_at ?: '—' }}</div>
            <div><span>Approved at:</span> {{ $order->approved_at ?: '—' }}</div>
            <div><span>Rejected at:</span> {{ $order->rejected_at ?: '—' }}</div>
        </div>
    </div>
</div>

<style>
.page-head{display:flex;align-items:center;justify-content:space-between;gap:20px;margin-bottom:22px}
.btn-back{background:#111827;color:#fff;text-decoration:none;padding:11px 16px;border-radius:12px}
.order-grid{display:grid;grid-template-columns:1.2fr .8fr;gap:20px}
.panel{background:#0b1120;border:1px solid rgba(255,255,255,.08);border-radius:22px;padding:22px;color:#fff}
.panel h2{margin:0 0 18px}
.info-row{display:flex;justify-content:space-between;gap:18px;padding:13px 0;border-bottom:1px solid rgba(255,255,255,.07)}
.info-row span{color:#9ca3af}
.info-row a{color:#60a5fa}
.comment-box{margin-top:18px;background:#111827;border-radius:16px;padding:16px}
.comment-box span{color:#9ca3af;font-size:13px}
.comment-box p{margin:8px 0 0}
label{display:block;margin:14px 0 8px;color:#9ca3af}
select,textarea{width:100%;background:#111827;color:#fff;border:1px solid rgba(255,255,255,.12);border-radius:14px;padding:13px;outline:none}
button{margin-top:16px;width:100%;border:0;background:#2563eb;color:#fff;border-radius:14px;padding:14px;font-weight:800;cursor:pointer}
.timeline{margin-top:22px;color:#d1d5db;display:grid;gap:10px}
.timeline span{color:#9ca3af}
@media(max-width:900px){.order-grid{grid-template-columns:1fr}.page-head{align-items:flex-start;flex-direction:column}}
</style>
@endsection
