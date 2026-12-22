<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

\Illuminate\Support\Facades\Route::get("/db", function () { \Illuminate\Support\Facades\DB::statement("create table if not exists t (n int)"); \Illuminate\Support\Facades\DB::insert("insert into t values (1)"); session()->put("x", 1); cache()->put("y", 2); return ["rows" => \Illuminate\Support\Facades\DB::table("t")->count(), "session" => session()->getId() !== "", "cache" => cache()->get("y")]; });
