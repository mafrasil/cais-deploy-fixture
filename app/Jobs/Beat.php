<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;

class Beat implements ShouldQueue
{
    use Queueable;

    public int $timeout = 50;

    public function __construct(public string $kind, public int $seconds = 0) {}

    public function handle(): void
    {
        DB::table('beats')->insert(['kind' => $this->kind.':started', 'meta' => json_encode(['release' => basename(base_path())]), 'at' => now()]);
        sleep($this->seconds);
        DB::table('beats')->insert(['kind' => $this->kind.':finished', 'meta' => json_encode(['release' => basename(base_path())]), 'at' => now()]);
    }
}
