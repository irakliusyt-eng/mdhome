<?php

namespace App\Services;

use App\Models\InstallmentBankSetting;

class InstallmentCalculator
{
    public const TERM_OPTIONS = [3, 6, 9, 12, 18, 24, 36, 48];

    public static function enabledBanks()
    {
        return InstallmentBankSetting::where('is_enabled', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    /**
     * Annuity-formula monthly payment for one bank/term combination.
     *
     * P = price, r = monthly rate (annual/12/100), n = months
     * r > 0: monthlyPayment = P * r * (1+r)^n / ((1+r)^n - 1)
     * r = 0: monthlyPayment = P / n
     */
    public static function calculate(float $price, InstallmentBankSetting $bank, int $months): array
    {
        $annualRate = $bank->is_zero_percent ? 0.0 : (float) $bank->annual_interest_rate;
        $commission = (float) $bank->commission_amount;
        $principal = $bank->commission_included_in_payment ? $price + $commission : $price;

        if ($months <= 0) {
            $months = 1;
        }

        if ($annualRate > 0) {
            $r = $annualRate / 12 / 100;
            $factor = (1 + $r) ** $months;
            $monthly = $principal * $r * $factor / ($factor - 1);
        } else {
            $monthly = $principal / $months;
        }

        $monthly = round($monthly, 2);
        $installmentsTotal = round($monthly * $months, 2);
        $total = $bank->commission_included_in_payment
            ? $installmentsTotal
            : round($installmentsTotal + $commission, 2);

        return [
            'months' => $months,
            'monthly_payment' => $monthly,
            'total_payment' => $total,
            'commission' => round($commission, 2),
            'commission_included' => (bool) $bank->commission_included_in_payment,
            'annual_rate' => $annualRate,
            'is_zero_percent' => $annualRate <= 0.0,
        ];
    }

    /**
     * Precomputes every enabled bank x allowed-term combination for a given price,
     * so both the product page and the landing page read the exact same
     * server-calculated numbers instead of re-implementing the formula in JS.
     */
    public static function buildMatrix(float $price): array
    {
        $matrix = [];

        foreach (self::enabledBanks() as $bank) {
            $terms = collect($bank->allowed_terms ?: self::TERM_OPTIONS)
                ->map(fn ($m) => (int) $m)
                ->filter(fn ($m) => in_array($m, self::TERM_OPTIONS, true))
                ->unique()
                ->sort()
                ->values();

            if ($terms->isEmpty()) {
                continue;
            }

            $results = [];

            foreach ($terms as $months) {
                $results[$months] = self::calculate($price, $bank, $months);
            }

            $matrix[$bank->bank_key] = [
                'key' => $bank->bank_key,
                'label' => $bank->label,
                'terms' => $terms->all(),
                'results' => $results,
                'is_zero_percent' => (bool) $bank->is_zero_percent,
            ];
        }

        return $matrix;
    }
}
