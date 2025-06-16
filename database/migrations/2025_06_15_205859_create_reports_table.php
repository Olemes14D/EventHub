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
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reporter_id')->constrained('users')->onDelete('cascade');
            $table->enum('reported_type', ['event', 'user', 'message'])->index();
            $table->unsignedBigInteger('reported_id'); // ID de l'élément signalé
            $table->string('reason'); // Raison du signalement
            $table->text('description')->nullable(); // Description détaillée
            $table->enum('status', ['pending', 'reviewed', 'resolved'])->default('pending')->index();
            $table->text('admin_notes')->nullable(); // Notes de l'administrateur
            $table->timestamp('created_at')->useCurrent();

            // Index composé pour optimiser les requêtes
            $table->index(['reported_type', 'reported_id']);
            $table->index(['status', 'created_at']);
            $table->index(['reporter_id', 'created_at']);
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
