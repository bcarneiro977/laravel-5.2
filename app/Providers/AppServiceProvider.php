<?php

namespace App\Providers;
// use Illuminate\Support\Facades\URL;

use Validator;
use Biscolab\ReCaptcha\Facades\ReCaptcha;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Validator::extend('recaptcha', function ($attribute, $value, $parameters, $validator) {
            return ReCaptcha::validate($value);
        });

            // URL::forceScheme('https');
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }
}
