<?php
namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use FedaPay\FedaPay;

class FedaPayServiceProvider extends ServiceProvider
{
    public function boot()
    {
        FedaPay::setEnvironment(config('services.fedapay.env'));
        FedaPay::setApiKey(config('services.fedapay.secret_key'));
        FedaPay::setApiVersion('v1');
    }

    public function register()
    {
        //
    }
}
