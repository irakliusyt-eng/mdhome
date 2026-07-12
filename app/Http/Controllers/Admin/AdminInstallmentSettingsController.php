<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InstallmentBankSetting;
use App\Models\InstallmentCalculatorSetting;
use App\Services\InstallmentCalculator;
use Illuminate\Http\Request;

class AdminInstallmentSettingsController extends Controller
{
    public function edit()
    {
        $banks = InstallmentBankSetting::orderBy('sort_order')->orderBy('id')->get();
        $calculatorSettings = InstallmentCalculatorSetting::current();

        return view('mdadmin.installment-settings.edit', [
            'banks' => $banks,
            'calculatorSettings' => $calculatorSettings,
            'termOptions' => InstallmentCalculator::TERM_OPTIONS,
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'disclaimer_text' => ['required', 'string', 'max:1000'],
            'banks' => ['required', 'array'],
            'banks.*.label' => ['required', 'string', 'max:255'],
            'banks.*.is_enabled' => ['nullable'],
            'banks.*.annual_interest_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'banks.*.is_zero_percent' => ['nullable'],
            'banks.*.commission_amount' => ['required', 'numeric', 'min:0'],
            'banks.*.commission_included_in_payment' => ['nullable'],
            'banks.*.allowed_terms' => ['required', 'array', 'min:1'],
            'banks.*.allowed_terms.*' => ['integer', 'in:' . implode(',', InstallmentCalculator::TERM_OPTIONS)],
        ]);

        InstallmentCalculatorSetting::current()->update([
            'disclaimer_text' => $data['disclaimer_text'],
        ]);

        foreach ($data['banks'] as $bankId => $bankData) {
            $bank = InstallmentBankSetting::find($bankId);

            if (!$bank) {
                continue;
            }

            $bank->update([
                'label' => $bankData['label'],
                'is_enabled' => $request->boolean("banks.$bankId.is_enabled"),
                'annual_interest_rate' => $bankData['annual_interest_rate'],
                'is_zero_percent' => $request->boolean("banks.$bankId.is_zero_percent"),
                'commission_amount' => $bankData['commission_amount'],
                'commission_included_in_payment' => $request->boolean("banks.$bankId.commission_included_in_payment"),
                'allowed_terms' => array_values(array_map('intval', $bankData['allowed_terms'])),
            ]);
        }

        return redirect()
            ->route('mdadmin.installment-settings.edit')
            ->with('success', 'განვადების კალკულატორის პარამეტრები განახლდა.');
    }
}
