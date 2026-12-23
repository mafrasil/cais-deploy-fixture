<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('beats', function (Blueprint $table) {
            $table->id();
            $table->string('kind');
            $table->jsonb('meta');
            $table->timestampTz('at');
        });
        if (DB::getDriverName() === 'pgsql') DB::statement('create index beats_meta on beats using gin (meta)');
    }

    public function down(): void
    {
        Schema::dropIfExists('beats');
    }
};
