<?php

namespace App\Providers;

use Illuminate\Foundation\Events\DiagnosingHealth;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // A deliberately failing health check: /up answers 500 through PHP.
        Event::listen(DiagnosingHealth::class, function (): void {
            throw new \RuntimeException('This commit fails its health check on purpose.');
        });
    }
}
