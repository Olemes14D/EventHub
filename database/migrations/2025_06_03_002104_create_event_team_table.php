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
        Schema::create('event_team', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('role', ['organizer', 'moderator', 'assistant']);
            $table->json('permissions')->nullable();
            $table->timestamps();

            // Index pour optimiser les requêtes
            $table->index(['event_id', 'user_id']);
            $table->index(['user_id', 'role']);

            // Contrainte unique pour éviter les doublons
            $table->unique(['event_id', 'user_id'], 'event_team_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_team');
    }
};
