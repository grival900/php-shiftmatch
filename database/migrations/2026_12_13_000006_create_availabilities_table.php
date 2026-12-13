<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('availabilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('worker_id')->index()->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('weekday'); // 1 = Monday, 7 = Sunday

            // Local Belgian time, unlike shifts, which are in UTC.
            // "Free from 9:00" should still mean 9:00 after the clocks change.
            $table->time('from_time');
            $table->time('to_time');
            $table->timestamps();
        });

        DB::statement('ALTER TABLE availabilities ADD CHECK (weekday BETWEEN 1 AND 7)');
    }

    public function down(): void
    {
        Schema::dropIfExists('availabilities');
    }
};
