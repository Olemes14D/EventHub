<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFedapayTransactionsTable extends Migration
{
    public function up()
    {
        Schema::create('fedapay_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('fedapay_id')->unique();
            $table->decimal('montant', 10, 2);
            $table->string('devise', 3)->default('XOF');
            $table->string('statut')->default('pending');
            $table->text('raison_echec')->nullable();
            $table->timestamp('date_completion')->nullable();
            $table->json('donnees_brutes');
            $table->timestamps();

            $table->index(['statut', 'created_at']);
            $table->index('fedapay_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('fedapay_transactions');
    }
}
