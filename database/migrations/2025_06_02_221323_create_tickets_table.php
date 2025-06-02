<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();

            // Relations principales
            $table->foreignId('order_id')
                  ->constrained('orders')
                  ->onDelete('cascade');

            $table->foreignId('ticket_type_id')
                  ->constrained('ticket_types')
                  ->onDelete('cascade');

            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade');

            $table->foreignId('event_id')
                  ->constrained('events')
                  ->onDelete('cascade');

            // Informations du billet
            $table->string('ticket_number')->unique();
            $table->string('qr_code')->nullable();
            $table->decimal('price_paid', 10, 2);

            // Informations du détenteur
            $table->string('holder_name');
            $table->string('holder_email');

            // Statut du billet
            $table->enum('status', [
                'valid',
                'used',
                'cancelled',
                'refunded'
            ])->default('valid');

            // Contrôle d'accès
            $table->timestamp('checked_in_at')->nullable();

            // Timestamps
            $table->timestamps();

            // Index pour optimiser les requêtes
            $table->index(['user_id', 'status']);
            $table->index(['event_id', 'status']);
            $table->index(['order_id']);
            $table->index('ticket_number');
            $table->index(['qr_code']);
            $table->index('checked_in_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
