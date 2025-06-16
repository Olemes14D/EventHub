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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('type')->index(); // Type de notification (event_created, ticket_sold, etc.)
            $table->string('title');
            $table->text('message');
            $table->json('data')->nullable(); // Données supplémentaires en format JSON
            $table->boolean('is_read')->default(false)->index();
            $table->timestamp('created_at')->useCurrent();

            // Index pour optimiser les requêtes
            $table->index(['user_id', 'is_read']);
            $table->index(['user_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
