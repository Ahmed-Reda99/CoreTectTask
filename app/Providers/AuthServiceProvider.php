<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;
use App\Models\Contract;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
        // Contract::class => 'App\Policies\ContractPolicy',
        // Invoice::class => 'App\Policies\InvoicePolicy',
        // Payment::class => 'App\Policies\PaymentPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        //
    }
}
