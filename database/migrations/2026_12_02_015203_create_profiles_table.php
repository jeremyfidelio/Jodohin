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
        // user's profile
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
            ->unique()
            ->constrained()
            ->cascadeOnDelete();
            $table->date('birth_date');
            $table->enum('gender', ['male', 'female']);
            $table->string('bio', 300)->nullable();
            $table->string('photo')->nullable();
            $table->foreignId('campus_id')
            ->nullable()
            ->constrained()
            ->nullOnDelete();
            $table->foreignId('relationship_goal_id')
            ->nullable()
            ->constrained()
            ->nullOnDelete();
            $table->decimal('lat', 10, 7)->nullable();
            $table->decimal('lng', 10, 7)->nullable();
            $table->enum('pref_gender', ['male', 'female', 'all'])->default('all');
            $table->unsignedTinyInteger('pref_age_min')->default(18);
            $table->unsignedTinyInteger('pref_age_max')->default(30);
            $table->unsignedSmallInteger('max_distance')->default(30);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
