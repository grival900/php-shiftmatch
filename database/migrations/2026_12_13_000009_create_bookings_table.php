<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shift_id')->constrained();
            $table->foreignId('worker_id')->index()->constrained();
            $table->timestamps();

            // A worker can only take one spot per shift.
            $table->unique(['shift_id', 'worker_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
