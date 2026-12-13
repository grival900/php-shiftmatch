<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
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
            $table->string('status')->default('open');
            $table->timestamps();

            $table->index(['status', 'starts_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shifts');
    }
};
