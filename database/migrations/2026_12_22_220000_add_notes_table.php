<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('notes');
        Schema::create('notes', function (Blueprint $table) {
            $table->id();
            $table->string('body');
        });
        Schema::table('notes', fn (Blueprint $table) => $table->string('title')->default(''));
    }
};
