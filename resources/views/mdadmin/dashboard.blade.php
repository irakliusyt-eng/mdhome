@extends('mdadmin.layout')

@section('content')
<div class="dash-hero">
    <div>
        <div class="dash-kicker">MDSHOP CRM</div>
        <h1>Premium Admin Dashboard</h1>
        <p>Leads, orders, products and daily performance overview.</p>
    </div>

    <div class="dash-actions">
        <a class="dash-btn secondary" href="{{ route('mdadmin.orders.index') }}">Orders</a>
        <a class="dash-btn" href="{{ route('mdadmin.products.create') }}">+ პროდუქტი</a>
    </div>
</div>

<div class="premium-grid">
    <div class="metric-card red">
        <span>Today's Leads</span>
        <strong>{{ $todayLeadsCount }}</strong>
        <small>დღევანდელი შემოსული მოთხოვნები</small>
    </div>

    <div class="metric-card">
        <span>New Leads</span>
        <strong>{{ $newLeadsCount }}</strong>
        <small>დასარეკი ლიდები</small>
    </div>

    <div class="metric-card blue">
        <span>Called</span>
        <strong>{{ $calledLeadsCount }}</strong>
        <small>დამუშავებული კონტაქტები</small>
    </div>

    <div class="metric-card green">
        <span>Approved</span>
        <strong>{{ $approvedLeadsCount }}</strong>
        <small>დადასტურებული შეკვეთები</small>
    </div>

    <div class="metric-card dark">
        <span>Rejected</span>
        <strong>{{ $rejectedLeadsCount }}</strong>
        <small>უარყოფილი მოთხოვნები</small>
    </div>

    <div class="metric-card gold">
        <span>Conversion</span>
        <strong>{{ $conversionRate }}%</strong>
        <small>Approved / Total Leads</small>
    </div>
</div>

<div class="mini-grid">
    <div class="mini-card">
        <span>Products</span>
        <strong>{{ $productsCount }}</strong>
    </div>
    <div class="mini-card">
        <span>News</span>
        <strong>{{ $newsCount }}</strong>
    </div>
    <div class="mini-card">
        <span>Stories</span>
        <strong>{{ $storiesCount }}</strong>
    </div>
    <div class="mini-card">
        <span>Reviews</span>
        <strong>{{ $reviewsCount }}</strong>
    </div>
</div>

<div class="dash-panels">
    <div class="panel">
        <div class="panel-head">
            <div>
                <h2>Top Products Statistics</h2>
                <p>ყველაზე მოთხოვნადი პროდუქტები ლიდების მიხედვით</p>
            </div>
            <span>TOP 10</span>
        </div>

        <div class="table-wrap">
            <table class="premium-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Leads</th>
                        <th>Orders</th>
                        <th>Installments</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($topProducts as $item)
                        <tr>
                            <td>
                                <div class="product-name">{{ $item->product_title }}</div>
                                <div class="bar">
                                    <i style="width:{{ min(100, $item->leads_count * 12) }}%"></i>
                                </div>
                            </td>
                            <td><b>{{ $item->leads_count }}</b></td>
                            <td>{{ $item->orders_count }}</td>
                            <td>{{ $item->installments_count }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty">ჯერ ლიდები არ არის.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="panel latest-panel">
        <div class="panel-head">
            <div>
                <h2>Latest Leads</h2>
                <p>ბოლო შემოსული მოთხოვნები</p>
            </div>
            <a href="{{ route('mdadmin.orders.index') }}">View all</a>
        </div>

        <div class="lead-list">
            @forelse($latestLeads as $lead)
                <a class="lead-item" href="{{ route('mdadmin.orders.edit', $lead) }}">
                    <div class="lead-top">
                        <strong>{{ $lead->customer_name }}</strong>
                        <em>#{{ $lead->id }}</em>
                    </div>

                    <div class="lead-meta">
                        {{ $lead->customer_phone }} · {{ $lead->product_title ?: 'No product' }}
                    </div>

                    <div class="lead-bottom">
                        <span class="pill {{ $lead->type === 'installment' ? 'installment' : 'order' }}">
                            {{ strtoupper($lead->type) }}
                        </span>
                        <span class="pill status-{{ $lead->status }}">
                            {{ strtoupper($lead->status) }}
                        </span>
                        <small>{{ $lead->created_at?->format('Y-m-d H:i') }}</small>
                    </div>
                </a>
            @empty
                <div class="empty">ჯერ ლიდები არ არის.</div>
            @endforelse
        </div>
    </div>
</div>

<style>
.dash-hero{
    position:relative;
    overflow:hidden;
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:24px;
    padding:28px;
    border:1px solid rgba(255,255,255,.09);
    border-radius:28px;
    background:
        radial-gradient(circle at 20% 20%, rgba(239,68,68,.28), transparent 34%),
        radial-gradient(circle at 90% 0%, rgba(59,130,246,.18), transparent 30%),
        linear-gradient(135deg, rgba(15,23,42,.98), rgba(2,6,23,.96));
    box-shadow:0 24px 70px rgba(0,0,0,.28);
    margin-bottom:22px;
}
.dash-hero:after{
    content:"";
    position:absolute;
    inset:auto -80px -130px auto;
    width:280px;
    height:280px;
    border-radius:999px;
    background:rgba(239,68,68,.16);
    filter:blur(8px);
}
.dash-kicker{
    display:inline-flex;
    padding:7px 12px;
    border-radius:999px;
    background:rgba(239,68,68,.14);
    color:#fecaca;
    font-size:12px;
    font-weight:900;
    letter-spacing:.12em;
    margin-bottom:12px;
}
.dash-hero h1{
    margin:0;
    color:#fff;
    font-size:34px;
    line-height:1.1;
    letter-spacing:-.04em;
}
.dash-hero p{
    margin:10px 0 0;
    color:#94a3b8;
}
.dash-actions{
    position:relative;
    z-index:2;
    display:flex;
    gap:10px;
    flex-wrap:wrap;
}
.dash-btn{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-height:44px;
    padding:0 18px;
    border-radius:16px;
    background:linear-gradient(135deg,#ef4444,#b91c1c);
    color:#fff;
    text-decoration:none;
    font-weight:900;
    box-shadow:0 14px 34px rgba(239,68,68,.24);
}
.dash-btn.secondary{
    background:rgba(255,255,255,.08);
    border:1px solid rgba(255,255,255,.12);
    box-shadow:none;
}
.premium-grid{
    display:grid;
    grid-template-columns:repeat(6,1fr);
    gap:14px;
}
.metric-card,.mini-card,.panel{
    border:1px solid rgba(148,163,184,.14);
    background:linear-gradient(180deg, rgba(15,23,42,.98), rgba(2,6,23,.96));
    border-radius:24px;
    box-shadow:0 18px 45px rgba(0,0,0,.18);
}
.metric-card{
    position:relative;
    overflow:hidden;
    padding:20px;
    min-height:142px;
}
.metric-card:after{
    content:"";
    position:absolute;
    right:-40px;
    top:-40px;
    width:120px;
    height:120px;
    border-radius:999px;
    background:rgba(148,163,184,.12);
}
.metric-card.red:after{background:rgba(239,68,68,.20)}
.metric-card.blue:after{background:rgba(59,130,246,.18)}
.metric-card.green:after{background:rgba(34,197,94,.18)}
.metric-card.gold:after{background:rgba(245,158,11,.18)}
.metric-card span,.mini-card span{
    color:#94a3b8;
    font-size:13px;
    font-weight:800;
}
.metric-card strong{
    display:block;
    margin-top:14px;
    color:#fff;
    font-size:36px;
    letter-spacing:-.05em;
}
.metric-card small{
    display:block;
    margin-top:8px;
    color:#64748b;
    font-size:12px;
}
.mini-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:14px;
    margin-top:14px;
}
.mini-card{
    padding:18px 20px;
    display:flex;
    align-items:center;
    justify-content:space-between;
}
.mini-card strong{
    color:#fff;
    font-size:24px;
}
.dash-panels{
    display:grid;
    grid-template-columns:1.25fr .75fr;
    gap:18px;
    margin-top:22px;
}
.panel{
    padding:22px;
}
.panel-head{
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
    gap:14px;
    margin-bottom:18px;
}
.panel-head h2{
    margin:0;
    color:#fff;
    font-size:20px;
    letter-spacing:-.03em;
}
.panel-head p{
    margin:6px 0 0;
    color:#64748b;
    font-size:13px;
}
.panel-head span,.panel-head a{
    color:#fecaca;
    background:rgba(239,68,68,.12);
    border:1px solid rgba(239,68,68,.18);
    padding:8px 11px;
    border-radius:999px;
    font-size:12px;
    text-decoration:none;
    font-weight:900;
}
.table-wrap{overflow-x:auto}
.premium-table{
    width:100%;
    border-collapse:collapse;
}
.premium-table th{
    color:#64748b;
    font-size:12px;
    text-align:left;
    padding:12px 10px;
    border-bottom:1px solid rgba(148,163,184,.13);
}
.premium-table td{
    color:#cbd5e1;
    padding:14px 10px;
    border-bottom:1px solid rgba(148,163,184,.09);
}
.product-name{
    color:#fff;
    font-weight:900;
    margin-bottom:8px;
}
.bar{
    width:160px;
    height:7px;
    border-radius:99px;
    background:rgba(148,163,184,.13);
    overflow:hidden;
}
.bar i{
    display:block;
    height:100%;
    border-radius:99px;
    background:linear-gradient(90deg,#ef4444,#f97316);
}
.lead-list{
    display:flex;
    flex-direction:column;
}
.lead-item{
    display:block;
    padding:14px 0;
    border-bottom:1px solid rgba(148,163,184,.10);
    text-decoration:none;
    color:inherit;
}
.lead-item:hover strong{
    color:#fecaca;
}
.lead-top{
    display:flex;
    justify-content:space-between;
    gap:10px;
}
.lead-top strong{
    color:#fff;
    transition:.2s;
}
.lead-top em{
    color:#64748b;
    font-style:normal;
    font-size:12px;
}
.lead-meta{
    margin-top:6px;
    color:#94a3b8;
    font-size:13px;
    line-height:1.45;
}
.lead-bottom{
    display:flex;
    align-items:center;
    flex-wrap:wrap;
    gap:6px;
    margin-top:10px;
}
.pill{
    display:inline-flex;
    padding:5px 8px;
    border-radius:999px;
    font-size:10px;
    font-weight:900;
    color:#cbd5e1;
    background:rgba(148,163,184,.12);
}
.pill.installment{color:#bfdbfe;background:rgba(59,130,246,.15)}
.pill.order{color:#fecaca;background:rgba(239,68,68,.14)}
.pill.status-new{color:#fecaca;background:rgba(239,68,68,.14)}
.pill.status-called{color:#bfdbfe;background:rgba(59,130,246,.14)}
.pill.status-approved{color:#bbf7d0;background:rgba(34,197,94,.14)}
.pill.status-rejected{color:#e2e8f0;background:rgba(100,116,139,.18)}
.lead-bottom small{
    margin-left:auto;
    color:#64748b;
    font-size:11px;
}
.empty{
    padding:18px;
    color:#64748b;
    text-align:center;
}
@media(max-width:1200px){
    .premium-grid{grid-template-columns:repeat(3,1fr)}
    .dash-panels{grid-template-columns:1fr}
}
@media(max-width:760px){
    .dash-hero{flex-direction:column;align-items:flex-start;padding:22px}
    .dash-hero h1{font-size:28px}
    .premium-grid,.mini-grid{grid-template-columns:1fr 1fr}
}
@media(max-width:520px){
    .premium-grid,.mini-grid{grid-template-columns:1fr}
    .dash-actions{width:100%}
    .dash-btn{width:100%}
}
</style>
@endsection
