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
        Schema::create('meetups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('match_id')
            ->constrained('matches')
            ->cascadeOnDelete();
            $table->foreignId('inviter_id')
            ->constrained('users')
            ->cascadeOnDelete();
            $table->foreignId('place_id')
            ->constrained()
            ->restrictOnDelete();
            $table->dateTime('scheduled_at');
            $table->enum('status', ['pending', 'accepted', 'declined', 'cancelled'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meetups');
    }
};
