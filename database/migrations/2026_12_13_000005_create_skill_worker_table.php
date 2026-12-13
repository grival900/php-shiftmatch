<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('skill_worker', function (Blueprint $table) {
            $table->foreignId('skill_id')->constrained()->cascadeOnDelete();
            $table->foreignId('worker_id')->index()->constrained()->cascadeOnDelete();
            $table->primary(['skill_id', 'worker_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('skill_worker');
    }
};
