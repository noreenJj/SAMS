<?php

namespace App\Services\SAC;

use App\Models\SAC\WithholdingTaxRule;

class WhtCalculator
{
    /**
     * Calculate WHT for a given gross amount and client type.
     *
     * @param float $grossAmount
     * @param string|null $clientType
     * @param string|null $clientCategory
     * @param string $appliesTo
     * @return array
     */
    public function calculate($grossAmount, $clientType = null, $clientCategory = null, $appliesTo = 'ALL')
    {
        $rule = $this->findApplicableRule($clientType, $clientCategory, $appliesTo);

        if (!$rule) {
            return [
                'wht_applicable' => false,
                'wht_rate' => 0,
                'wht_amount' => 0,
                'net_payable' => $grossAmount,
                'rule' => null,
            ];
        }

        $whtAmount = $rule->calculateWht($grossAmount);
        $netPayable = $rule->calculateNetPayable($grossAmount);

        return [
            'wht_applicable' => true,
            'wht_rate' => $rule->wht_rate,
            'wht_amount' => $whtAmount,
            'net_payable' => $netPayable,
            'rule' => $rule,
        ];
    }

    /**
     * Find the applicable WHT rule.
     *
     * @param string|null $clientType
     * @param string|null $clientCategory
     * @param string $appliesTo
     * @return WithholdingTaxRule|null
     */
    public function findApplicableRule($clientType = null, $clientCategory = null, $appliesTo = 'ALL')
    {
        return WithholdingTaxRule::where('is_active', true)
            ->where(function ($query) use ($clientType) {
                $query->whereNull('client_type')
                    ->orWhere('client_type', $clientType);
            })
            ->where(function ($query) use ($clientCategory) {
                $query->whereNull('client_category')
                    ->orWhere('client_category', $clientCategory);
            })
            ->where(function ($query) use ($appliesTo) {
                $query->where('applies_to', 'ALL')
                    ->orWhere('applies_to', $appliesTo);
            })
            ->orderBy('created_at', 'DESC')
            ->first();
    }

    /**
     * Apply WHT to an advice note (invoice).
     *
     * @param \App\Models\advice_note\advice_notes $adviceNote
     * @param string|null $clientType
     * @param string|null $clientCategory
     * @return array
     */
    public function applyToAdviceNote($adviceNote, $clientType = null, $clientCategory = null)
    {
        $grossAmount = (float) $adviceNote->total_amount;

        $calculation = $this->calculate($grossAmount, $clientType, $clientCategory);

        if ($calculation['wht_applicable']) {
            $adviceNote->update([
                'wht_rate' => $calculation['wht_rate'],
                'wht_amount' => $calculation['wht_amount'],
                'net_payable' => $calculation['net_payable'],
                'wht_status' => 'PENDING_CERTIFICATE',
            ]);
        }

        return $calculation;
    }
}