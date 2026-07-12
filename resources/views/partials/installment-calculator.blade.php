@php
    $price = isset($price) ? (float) $price : null;
    $accent = $accent ?? '#14e5ef';
    $accentText = $accentText ?? '#001417';
    $matrix = ($price && $price > 0) ? \App\Services\InstallmentCalculator::buildMatrix($price) : [];
    $firstBankKey = array_key_first($matrix);
    $calcSettings = \App\Models\InstallmentCalculatorSetting::current();
    $mdcalcUid = 'mdcalc-matrix-' . uniqid();
@endphp

@if($price && $price > 0 && $firstBankKey)
<div class="mdcalc" data-mdcalc data-matrix-id="{{ $mdcalcUid }}" style="--mdcalc-accent:{{ $accent }};--mdcalc-accent-text:{{ $accentText }}">
    <div class="mdcalc-title">განვადების კალკულატორი</div>

    <div class="mdcalc-banks" data-mdcalc-banks>
        @foreach($matrix as $bankKey => $bank)
            <button type="button" class="mdcalc-bank{{ $bankKey === $firstBankKey ? ' active' : '' }}" data-bank="{{ $bankKey }}">{{ $bank['label'] }}</button>
        @endforeach
    </div>

    <div class="mdcalc-grid">
        <div class="mdcalc-field">
            <label>ვადა</label>
            <select data-mdcalc-months></select>
        </div>

        <div class="mdcalc-result">
            <small>თვიური გადასახადი</small>
            <strong data-mdcalc-monthly>—</strong>
        </div>
    </div>

    <div class="mdcalc-summary">
        <div><span>პროდუქტის ფასი</span><b data-mdcalc-price>{{ number_format($price, 0, '.', ',') }}₾</b></div>
        <div><span>ბანკი</span><b data-mdcalc-bank-label>—</b></div>
        <div><span>ვადა</span><b data-mdcalc-term-label>—</b></div>
        <div><span>სულ გადასახდელი</span><b data-mdcalc-total>—</b></div>
        <div><span>საპროცენტო განაკვეთი</span><b data-mdcalc-rate>—</b></div>
    </div>

    <div class="mdcalc-disclaimer">{{ $calcSettings->disclaimer_text }}</div>
</div>

<script type="application/json" id="{{ $mdcalcUid }}">{!! json_encode($matrix, JSON_UNESCAPED_UNICODE) !!}</script>

@once
<style>
.mdcalc{padding:18px;border-radius:22px;background:rgba(255,255,255,.045);border:1px solid rgba(255,255,255,.1);margin-top:16px}
.mdcalc-title{font-size:14px;font-weight:850;color:rgba(255,255,255,.75);margin-bottom:14px}
.mdcalc-banks{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px}
.mdcalc-bank{padding:9px 16px;border-radius:12px;border:1px solid rgba(255,255,255,.14);background:rgba(255,255,255,.05);color:#fff;font-weight:850;font-size:13px;cursor:pointer}
.mdcalc-bank.active{background:var(--mdcalc-accent);border-color:var(--mdcalc-accent);color:var(--mdcalc-accent-text)}
.mdcalc-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px;align-items:stretch;margin-bottom:14px}
.mdcalc-field{padding:10px 14px;border-radius:14px;background:#101010;border:1px solid #2a2a2a;display:flex;flex-direction:column;justify-content:center}
.mdcalc-field label{display:block;font-size:11px;color:rgba(255,255,255,.5);margin-bottom:5px}
.mdcalc-field select{width:100%;background:transparent;border:0;outline:0;color:#fff;font-weight:900;font-size:14px;color-scheme:dark}
.mdcalc-field select option{background:#101010;color:#fff}
.mdcalc-field select option:hover,
.mdcalc-field select option:focus,
.mdcalc-field select option:checked{background:var(--mdcalc-accent);color:var(--mdcalc-accent-text)}
.mdcalc-result{padding:10px 14px;border-radius:14px;background:var(--mdcalc-accent);color:var(--mdcalc-accent-text);display:flex;flex-direction:column;justify-content:center}
.mdcalc-result small{font-size:11px;opacity:.82;margin-bottom:4px}
.mdcalc-result strong{font-size:18px;font-weight:950}
.mdcalc-summary{display:grid;grid-template-columns:1fr 1fr;gap:8px 16px;padding:14px;border-radius:14px;background:rgba(0,0,0,.2);margin-bottom:12px}
.mdcalc-summary div{display:flex;justify-content:space-between;gap:10px;font-size:12.5px}
.mdcalc-summary span{color:rgba(255,255,255,.5)}
.mdcalc-summary b{color:#fff;font-weight:850}
.mdcalc-disclaimer{font-size:11px;line-height:1.5;color:rgba(255,255,255,.46)}
@media(max-width:560px){
    .mdcalc-grid{grid-template-columns:1fr}
    .mdcalc-summary{grid-template-columns:1fr}
}
</style>

<script>
(function(){
    function fmt(n){
        return Math.round(Number(n)).toLocaleString('ka-GE') + '₾';
    }

    function initCalc(root){
        var matrixScript = document.getElementById(root.dataset.matrixId);
        if (!matrixScript) return;

        var matrix;
        try {
            matrix = JSON.parse(matrixScript.textContent || '{}');
        } catch (e) {
            return;
        }

        var bankKeys = Object.keys(matrix);
        if (!bankKeys.length) return;

        var bankButtons = root.querySelectorAll('[data-bank]');
        var monthsSelect = root.querySelector('[data-mdcalc-months]');
        var monthlyEl = root.querySelector('[data-mdcalc-monthly]');
        var bankLabelEl = root.querySelector('[data-mdcalc-bank-label]');
        var termLabelEl = root.querySelector('[data-mdcalc-term-label]');
        var totalEl = root.querySelector('[data-mdcalc-total]');
        var rateEl = root.querySelector('[data-mdcalc-rate]');

        var currentBank = bankKeys[0];
        bankButtons.forEach(function (btn) {
            if (btn.classList.contains('active')) currentBank = btn.dataset.bank;
        });

        function renderMonths(){
            var bank = matrix[currentBank];
            var previous = monthsSelect.value;
            monthsSelect.innerHTML = '';

            bank.terms.forEach(function (m) {
                var opt = document.createElement('option');
                opt.value = m;
                opt.textContent = m + ' თვე';
                monthsSelect.appendChild(opt);
            });

            if (previous && bank.terms.indexOf(Number(previous)) !== -1) {
                monthsSelect.value = previous;
            }
        }

        function renderResult(){
            var bank = matrix[currentBank];
            var months = monthsSelect.value || bank.terms[0];
            var result = bank.results[months];
            if (!result) return;

            monthlyEl.textContent = fmt(result.monthly_payment) + ' / თვეში';
            bankLabelEl.textContent = bank.label;
            termLabelEl.textContent = months + ' თვე';
            totalEl.textContent = fmt(result.total_payment);
            rateEl.textContent = result.is_zero_percent ? '0%' : (result.annual_rate + '%');
        }

        bankButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                if (btn.dataset.bank === currentBank) return;
                currentBank = btn.dataset.bank;
                bankButtons.forEach(function (b) { b.classList.toggle('active', b === btn); });
                renderMonths();
                renderResult();
            });
        });

        monthsSelect.addEventListener('change', renderResult);

        renderMonths();
        renderResult();
    }

    document.querySelectorAll('[data-mdcalc]').forEach(initCalc);
})();
</script>
@endonce
@endif
