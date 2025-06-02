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
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();

            // Relations principales
            $table->foreignId('order_id')
                  ->constrained('orders')
                  ->onDelete('cascade');

            $table->foreignId('ticket_type_id')
                  ->constrained('ticket_types')
                  ->onDelete('cascade');

            $table->foreignId('event_id')
                  ->constrained('events')
                  ->onDelete('cascade');

            // Détails de l'article
            $table->string('item_name'); // Nom du type de billet au moment de l'achat
            $table->text('item_description')->nullable(); // Description au moment de l'achat
            $table->integer('quantity');
            $table->decimal('unit_price', 10, 2); // Prix unitaire au moment de l'achat
            $table->decimal('total_price', 10, 2); // Prix total (quantity * unit_price)
            $table->string('currency', 3)->default('XOF');

            // Informations supplémentaires
            $table->json('ticket_type_snapshot')->nullable(); // Snapshot des données du ticket_type
            $table->enum('status', [
                'pending',
                'confirmed',
                'cancelled',
                'refunded'
            ])->default('pending');

            // Timestamps
            $table->timestamps();

            // Index pour optimiser les requêtes
            $table->index(['order_id']);
            $table->index(['ticket_type_id']);
            $table->index(['event_id']);
            $table->index(['status']);
            $table->index(['order_id', 'status']);

            // Contraintes pour assurer la cohérence
            // $table->check('quantity > 0');
            // $table->check('unit_price >= 0');
            // $table->check('total_price >= 0');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
