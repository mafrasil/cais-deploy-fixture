<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Illuminate\Support\Facades\Event::listen(Illuminate\Foundation\Events\DiagnosingHealth::class, function () {
    error_log('The test app fails its check on purpose');
    throw new RuntimeException('Broken on purpose');
});
