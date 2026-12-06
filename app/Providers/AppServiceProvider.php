<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // توقيت إندونيسيا، حتى تُحسب الإعارات المتأخرة بشكل صحيح
        config(['app.timezone' => 'Asia/Damascus']);
        date_default_timezone_set('Asia/Damascus');
    }
}
