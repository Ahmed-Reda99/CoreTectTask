<?php

namespace App\Providers;

use App\Services\TaxService;
use App\Taxes\MunicipalFeeCalculator;
use App\Taxes\VatCalculator;
use Illuminate\Support\ServiceProvider;

class TaxServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // $this->app->bind(TaxCalculatorInterface::class, function ($app){
        //     $taxType = request()->tax_type;

        //     return match ($taxType){
        //         'vat' => new VatCalculator(),
        //         'municipal_fee' => new MunicipalFeeCalculator(),
        //         default => throw new \Exception("Unsupported tax type: $taxType")
        //     };
        // });

        // $this->app->bind(VatCalculator::class);
        // $this->app->bind(MunicipalFeeCalculator::class);

        $this->app->tag([
            VatCalculator::class,
            MunicipalFeeCalculator::class
        ],
        'taxCalculators');

        $this->app->bind(TaxService::class, function ($app){
            return new TaxService($app->tagged('taxCalculators'));
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
