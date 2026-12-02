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

        // laporan user ke admin
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reporter_id')
            ->constrained('users')
            ->cascadeOnDelete();
            $table->foreignId('reported_id')
            ->constrained('users')
            ->cascadeOnDelete();
            $table->string('reason', 50);
            $table->text('note')->nullable();
            $table->enum('status', ['baru', 'selesai', 'diabaikan'])->default('baru');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
