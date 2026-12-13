<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shifts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->index()->constrained();
            $table->foreignId('skill_id')->constrained();
            $table->string('location_city');
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->unsignedInteger('hourly_rate_cents');
            $table->unsignedSmallInteger('spots');
            $table->string('status');
            $table->timestamps();

            $table->index(['status', 'starts_at']);
        });

        DB::statement('ALTER TABLE shifts ADD CHECK (spots > 0)');
        DB::statement('ALTER TABLE shifts ADD CHECK (hourly_rate_cents > 0)');
        DB::statement('ALTER TABLE shifts ADD CHECK (ends_at > starts_at)');
    }

    public function down(): void
    {
        Schema::dropIfExists('shifts');
    }
};
