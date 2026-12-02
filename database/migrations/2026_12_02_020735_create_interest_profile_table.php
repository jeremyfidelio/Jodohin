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
        // boleh update 
        Schema::create('interest_profile', function (Blueprint $table) {
            $table->foreignId('profile_id')
            ->constrained()
            ->cascadeOnDelete();
            $table->foreignId('interest_id')
            ->constrained()
            ->restrictOnDelete();
            $table->primary(['profile_id', 'interest_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interest_profile');
    }
};
