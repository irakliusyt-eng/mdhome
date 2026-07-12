@extends('mdadmin.layout')

@section('content')
<div class="top">
    <h1>განვადების კალკულატორი</h1>
</div>

@if(session('success'))
    <div class="alert">{{ session('success') }}</div>
@endif

@if($errors->any())
    <div class="alert">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<form method="POST" action="{{ route('mdadmin.installment-settings.update') }}">
    @csrf
    @method('PUT')

    @foreach($banks as $bank)
        <div style="margin-top:{{ $loop->first ? '0' : '28px' }};padding-top:{{ $loop->first ? '0' : '22px' }};{{ $loop->first ? '' : 'border-top:1px solid rgba(255,255,255,.1);' }}">
            <h2 style="font-size:20px;margin:0 0 16px;">{{ $bank->label }} ({{ strtoupper($bank->bank_key) }})</h2>

            <label style="display:flex;gap:8px;align-items:center;">
                <input type="checkbox" name="banks[{{ $bank->id }}][is_enabled]" value="1" {{ old("banks.{$bank->id}.is_enabled", $bank->is_enabled) ? 'checked' : '' }}>
                ბანკის ჩართვა კალკულატორში
            </label>

            <div class="grid" style="margin-top:18px">
                <div>
                    <label>სახელი</label>
                    <input name="banks[{{ $bank->id }}][label]" value="{{ old("banks.{$bank->id}.label", $bank->label) }}" required>
                </div>

                <div>
                    <label>წლიური სავარაუდო საპროცენტო განაკვეთი (%)</label>
                    <input type="number" step="0.01" min="0" max="100" name="banks[{{ $bank->id }}][annual_interest_rate]" value="{{ old("banks.{$bank->id}.annual_interest_rate", $bank->annual_interest_rate) }}" required>
                </div>

                <div>
                    <label>საკომისიო (ერთჯერადი, ₾)</label>
                    <input type="number" step="0.01" min="0" name="banks[{{ $bank->id }}][commission_amount]" value="{{ old("banks.{$bank->id}.commission_amount", $bank->commission_amount) }}" required>
                </div>
            </div>

            <label style="display:flex;gap:8px;align-items:center;margin-top:14px;">
                <input type="checkbox" name="banks[{{ $bank->id }}][is_zero_percent]" value="1" {{ old("banks.{$bank->id}.is_zero_percent", $bank->is_zero_percent) ? 'checked' : '' }}>
                0%-იანი განვადება (ზემოთ მითითებული პროცენტის მიუხედავად გამოითვლება 0%-ით)
            </label>

            <label style="display:flex;gap:8px;align-items:center;margin-top:10px;">
                <input type="checkbox" name="banks[{{ $bank->id }}][commission_included_in_payment]" value="1" {{ old("banks.{$bank->id}.commission_included_in_payment", $bank->commission_included_in_payment) ? 'checked' : '' }}>
                საკომისიო ჩაითვალოს ყოველთვიურ გადასახადში (თუ გამორთულია, ცალკე ემატება ჯამურ გადასახდელს)
            </label>

            <div style="margin-top:14px">
                <label>დაშვებული ვადები (თვე)</label>
                <div style="display:flex;gap:14px;flex-wrap:wrap;margin-top:8px;">
                    @php $selectedTerms = old("banks.{$bank->id}.allowed_terms", $bank->allowed_terms ?? []); @endphp
                    @foreach($termOptions as $term)
                        <label style="display:flex;gap:6px;align-items:center;font-weight:700;">
                            <input type="checkbox" name="banks[{{ $bank->id }}][allowed_terms][]" value="{{ $term }}" {{ in_array($term, array_map('intval', $selectedTerms)) ? 'checked' : '' }}>
                            {{ $term }} თვე
                        </label>
                    @endforeach
                </div>
            </div>
        </div>
    @endforeach

    <div style="margin-top:28px;padding-top:22px;border-top:1px solid rgba(255,255,255,.1);">
        <h2 style="font-size:20px;margin:0 0 16px;">კალკულატორის განმარტება</h2>
        <label>ტექსტი კალკულატორის ქვემოთ</label>
        <textarea name="disclaimer_text" rows="3" required>{{ old('disclaimer_text', $calculatorSettings->disclaimer_text) }}</textarea>
    </div>

    <button class="btn" style="margin-top:24px;">შენახვა</button>
</form>
@endsection
