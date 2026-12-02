<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // buat nyari nanti apakah when a like b apakah sebelumnya b likes a juga
        // if yes berarti matches dan chat open untuk keduanya
        Schema::create('swipes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('swiper_id')
            ->constrained('users')
            ->cascadeOnDelete();
            $table->foreignId('target_id')
            ->constrained('users')
            ->cascadeOnDelete();
            $table->enum('type', ['like', 'pass']);
            $table->timestamps();
            $table->unique(['swiper_id', 'target_id']);
            $table->index(['target_id', 'type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('swipes');
    }
};
