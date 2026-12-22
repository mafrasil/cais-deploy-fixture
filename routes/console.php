<?php

use App\Jobs\Beat;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(fn () => Beat::dispatch('scheduled'))->everyMinute()->name('beat')->onOneServer();
Schedule::command('about --only=environment')->everyMinute()->runInBackground();
