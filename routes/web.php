<?php

use App\Jobs\Beat;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    Cache::increment('visits');

    return [
        'greeting' => config('app.greeting'),
        'database' => DB::connection()->getDriverName(),
        'server' => DB::connection()->getDriverName() === 'pgsql' ? DB::selectOne('show server_version')->server_version : null,
        'cache' => config('cache.default'),
        'queue' => config('queue.default'),
        'visits' => (int) Cache::get('visits'),
        'release' => basename(base_path()),
        'beats' => DB::table('beats')->selectRaw('kind, count(*) as times, max(at) as latest')->groupBy('kind')->orderBy('kind')->get(),
        'last' => DB::table('beats')->latest('id')->limit(6)->get(['kind', 'meta', 'at']),
    ];
});

Route::get('/queue/{seconds}', function (int $seconds) {
    Beat::dispatch('asked', min($seconds, 45));

    return ['queued' => $seconds];
});
