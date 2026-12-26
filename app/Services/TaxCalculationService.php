<?php

namespace App\Services;

use App\Models\TaxCase;

class TaxCalculationService
{
    /**
     * Recompute totals on a TaxCase and keep Evidence slot 1 in sync.
     */
    public function recompute(TaxCase $taxCase): TaxCase
    {
        $taxCase->load(['incomeSources', 'evidences']);

        $threshold = (int) config('tax.threshold', 150000);
        $sharedCap = (int) config('tax.shared_40_1_2_cap', 100000);

        $totalGross = 0;
        $shared4012Raw = 0.0;
        $otherCapped = 0.0;

        foreach ($taxCase->incomeSources as $source) {
            $gross = max(0, (int) $source->gross_amount);
            $totalGross += $gross;

            $raw = $source->calc_mode === 'percent'
                ? ($gross * max(0, min(100, (float) ($source->calc_rate ?? 0)))) / 100.0
                : max(0, (float) ($source->calc_amount ?? 0));

            if ($source->expense_cap_group === '40_1_2') {
                $shared4012Raw += $raw;
            } else {
                $cap = $source->calc_cap !== null ? max(0, (float) $source->calc_cap) : $raw;
                $otherCapped += min($raw, $cap);
            }
        }

        $totalExpense = (int) round(min($shared4012Raw, $sharedCap) + $otherCapped);
        $personal = max(0, (int) ($taxCase->evidences->firstWhere('slot_order', 2)?->deduction_amount ?? 0));
        $other = max(0, (int) ($taxCase->evidences->firstWhere('slot_order', 3)?->deduction_amount ?? 0));
        $netIncome = max(0, $totalGross - $totalExpense - $personal - $other);

        $taxCase->update([
            'total_gross_income' => $totalGross,
            'total_expense_deduction' => $totalExpense,
            'personal_allowance' => $personal,
            'other_deduction' => $other,
            'net_income' => $netIncome,
            'is_multi_income' => $taxCase->incomeSources->count() > 1,
            'is_taxable' => $netIncome > $threshold,
        ]);

        // Keep Card 1 (expense) aligned with computed total
        $expenseCard = $taxCase->evidences->firstWhere('slot_order', 1);
        if ($expenseCard) {
            $expenseCard->update(['deduction_amount' => $totalExpense]);
        }

        return $taxCase->refresh();
    }

    /**
     * Map credibility score to department metadata.
     *
     * @return array{key: string, label: string, approved: bool}
     */
    public function resolveDepartment(int $credibility): array
    {
        $departments = config('tax.departments');

        foreach (['special', 'field', 'evidence', 'intern'] as $key) {
            if ($credibility >= $departments[$key]['min_credibility']) {
                return [
                    'key' => $key,
                    'label' => $departments[$key]['label'],
                    'approved' => $departments[$key]['approved'],
                ];
            }
        }

        return [
            'key' => 'intern',
            'label' => $departments['intern']['label'],
            'approved' => false,
        ];
    }

    /**
     * Build the full reveal payload used identically by Mode A (mid-game) and Mode B (tabs).
     */
    public function buildReviewPayload(TaxCase $taxCase): array
    {
        $taxCase->loadMissing('incomeSources');

        return [
            'case_id' => $taxCase->id,
            'case_code' => $taxCase->case_code,
            'client_occupation' => $taxCase->client_occupation,
            'client_avatar_url' => $taxCase->client_avatar_url,
            'question' => $taxCase->question,
            'total_gross_income' => $taxCase->total_gross_income,
            'total_expense_deduction' => $taxCase->total_expense_deduction,
            'personal_allowance' => $taxCase->personal_allowance,
            'other_deduction' => $taxCase->other_deduction,
            'net_income' => $taxCase->net_income,
            'tax_threshold' => (int) config('tax.threshold', 150000),
            'is_taxable' => $taxCase->is_taxable,
            'is_multi_income' => $taxCase->is_multi_income,
            'tax_form_answer' => $taxCase->tax_form_answer,
            'income_sources' => $taxCase->incomeSources->map(fn ($s) => [
                'income_type' => $s->income_type,
                'gross_amount' => $s->gross_amount,
            ])->values()->all(),
            'tax_explanation' => $taxCase->tax_explanation,
            'filing_reason' => $taxCase->filing_reason,
            'nit_policy_text' => config('tax.nit_policy_text'),
            'reference_text' => config('tax.reference_text'),
        ];
    }
}
