<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// For deploy tests: a page whose text says which release is serving, and a
// session counter that keeps counting across requests (and across releases,
// since sessions live in the shared storage folder).
Route::get('/cais-check', function () {
    $visits = session('cais_check_visits', 0) + 1;
    session(['cais_check_visits' => $visits]);

    return view('cais-check', ['visits' => $visits]);
});
