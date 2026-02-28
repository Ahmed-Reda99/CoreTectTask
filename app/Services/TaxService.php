<?php

namespace App\Services;

class TaxService
{
    public function __construct(
        protected iterable $taxCalculators
    ){}

    public function calculateTotalTaxAmount($amount): float
    {
        $taxAmount = 0;
        foreach ($this->taxCalculators as $taxCalculator) {
            $taxAmount += $taxCalculator->calculate($amount);
        }

        return $taxAmount;
    }
}
