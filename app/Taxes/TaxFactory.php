<?php

namespace App\Taxes;

class TaxFactory
{
    public static function make($taxType): TaxCalculatorInterface
    {
        return match ($taxType){
            'vat' => new VatCalculator(),
            'municipal_fee' => new MunicipalFeeCalculator(),
            default => throw new \Exception("Unsupported tax type: $taxType")
        };
    }
}
