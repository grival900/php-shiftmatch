<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('timesheets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->unique()->constrained();
            $table->dateTime('clock_in');
            $table->dateTime('clock_out')->nullable();
            $table->string('status');
            $table->timestamps();
        });

        DB::statement('ALTER TABLE timesheets ADD CHECK (clock_out > clock_in)');
    }

    public function down(): void
    {
        Schema::dropIfExists('timesheets');
    }
};
