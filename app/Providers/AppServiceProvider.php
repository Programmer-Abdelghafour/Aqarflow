<?php

namespace App\Providers;

use App\Services\Sms\LogSmsSender;
use App\Services\Sms\SmsSender;
use App\Services\Sms\TwilioSmsSender;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(SmsSender::class, function () {
            if (config('services.sms.driver') === 'twilio') {
                return new TwilioSmsSender(
                    (string) config('services.twilio.sid'),
                    (string) config('services.twilio.token'),
                    (string) config('services.twilio.from'),
                );
            }

            return new LogSmsSender;
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
