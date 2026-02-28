<?php

namespace App\Taxes;

class VatCalculator implements TaxCalculatorInterface {
    public function calculate(float $amount): float
    {
        return .15 * $amount;
    }
}
