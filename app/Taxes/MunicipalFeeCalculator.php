<?php

namespace App\Taxes;

class MunicipalFeeCalculator implements TaxCalculatorInterface {
    public function calculate(float $amount): float
    {
        return .025 * $amount;
    }
}
