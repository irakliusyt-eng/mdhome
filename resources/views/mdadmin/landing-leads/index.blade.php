@extends('mdadmin.layout')

@section('content')
<div class="page-head">
    <div>
        <h1>Landing Leads / ლენდინგის მოთხოვნები</h1>
        <p>ლენდინგებიდან დატოვებული საკონტაქტო მოთხოვნების მართვა.</p>
    </div>
</div>

@if(session('success'))
    <div class="alert">{{ session('success') }}</div>
@endif

<div class="stats-grid">
    <a class="stat-card" href="{{ route('mdadmin.landing-leads.index') }}">
        <span>სულ</span>
        <strong>{{ $stats['total'] }}</strong>
    </a>
    <a class="stat-card" href="{{ route('mdadmin.landing-leads.index', ['status' => 'new']) }}">
        <span>ახალი</span>
        <strong>{{ $stats['new'] }}</strong>
    </a>
    <a class="stat-card" href="{{ route('mdadmin.landing-leads.index', ['status' => 'contacted']) }}">
        <span>დაკავშირებული</span>
        <strong>{{ $stats['contacted'] }}</strong>
    </a>
    <a class="stat-card" href="{{ route('mdadmin.landing-leads.index', ['status' => 'completed']) }}">
        <span>დასრულებული</span>
        <strong>{{ $stats['completed'] }}</strong>
    </a>
    <a class="stat-card" href="{{ route('mdadmin.landing-leads.index', ['status' => 'cancelled']) }}">
        <span>გაუქმებული</span>
        <strong>{{ $stats['cancelled'] }}</strong>
    </a>
</div>

<div class="table-card">
    <table>
        <thead>
            <tr>
                <th>სახელი</th>
                <th>ტელეფონი</th>
                <th>ლენდინგი</th>
                <th>პროდუქტი</th>
                <th>სტატუსი</th>
                <th>მიღების თარიღი</th>
                <th style="width:170px;">მოქმედება</th>
            </tr>
        </thead>
        <tbody>
        @forelse($leads as $lead)
            <tr>
                <td>{{ $lead->name }}</td>
                <td><a href="tel:{{ $lead->phone }}">{{ $lead->phone }}</a></td>
                <td>
                    @if($lead->landingPage)
                        <a href="{{ route('landing.show', $lead->landingPage->slug) }}" target="_blank">{{ $lead->landing_title }}</a>
                    @else
                        {{ $lead->landing_title ?: '—' }}
                    @endif
                </td>
                <td>{{ $lead->product_title ?: '—' }}</td>
                <td>
                    <span class="status-badge status-{{ $lead->status }}">
                        {{ $statuses[$lead->status] ?? $lead->status }}
                    </span>
                </td>
                <td>{{ $lead->created_at->format('d.m.Y H:i') }}</td>
                <td>
                    <form method="POST" action="{{ route('mdadmin.landing-leads.update', $lead) }}" style="display:inline-block">
                        @csrf
                        @method('PUT')
                        <select name="status" class="status-select" onchange="this.form.submit()">
                            @foreach($statuses as $key => $label)
                                <option value="{{ $key }}" @selected($lead->status === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </form>

                    <form method="POST" action="{{ route('mdadmin.landing-leads.destroy', $lead) }}" style="display:inline-block" onsubmit="return confirm('წავშალო ეს მოთხოვნა?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn-mini danger" type="submit">წაშლა</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" style="text-align:center;padding:30px;">მოთხოვნები ჯერ არ არის.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    <div style="margin-top:20px;">
        {{ $leads->links() }}
    </div>
</div>

<style>
.stats-grid{display:grid;grid-template-columns:repeat(5,1fr);gap:14px;margin:20px 0}
.stat-card{display:block;background:#111827;border:1px solid rgba(255,255,255,.08);border-radius:18px;padding:18px;text-decoration:none;color:#fff}
.stat-card span{display:block;color:#9ca3af;font-size:13px;margin-bottom:8px}
.stat-card strong{font-size:26px}
.table-card{background:#0b1120;border:1px solid rgba(255,255,255,.08);border-radius:22px;padding:18px;overflow:auto}
table{width:100%;border-collapse:collapse}
th,td{padding:14px;border-bottom:1px solid rgba(255,255,255,.07);text-align:left;color:#e5e7eb}
th{color:#9ca3af;font-size:13px}
.status-badge{padding:7px 11px;border-radius:999px;font-size:12px;font-weight:800}
.status-new{background:#1d4ed8;color:#fff}
.status-contacted{background:#92400e;color:#fff}
.status-completed{background:#166534;color:#fff}
.status-cancelled{background:#991b1b;color:#fff}
.status-select{width:auto;display:inline-block;margin:0 8px 0 0;padding:8px 10px;font-size:12px;border-radius:10px}
.btn-mini{display:inline-flex;align-items:center;justify-content:center;padding:8px 12px;border-radius:10px;background:#2563eb;color:#fff;text-decoration:none;border:0;cursor:pointer;font-size:12px}
.btn-mini.danger{background:#991b1b}
.alert{background:#064e3b;color:#fff;padding:14px 16px;border-radius:14px;margin:16px 0}
@media(max-width:900px){.stats-grid{grid-template-columns:repeat(2,1fr)}}
</style>
@endsection
