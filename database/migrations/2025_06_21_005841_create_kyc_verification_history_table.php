<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('kyc_verification_history', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('kyc_verification_id');
            $table->enum('previous_status', ['pending', 'approved', 'rejected'])->nullable();
            $table->enum('new_status', ['pending', 'approved', 'rejected']);
            $table->unsignedBigInteger('changed_by');
            $table->text('reason')->nullable();
            $table->text('notes')->nullable();

            $table->timestamp('created_at')->useCurrent();

            // Clés étrangères
            $table->foreign('kyc_verification_id')
                  ->references('id')
                  ->on('kyc_verifications')
                  ->onDelete('cascade');
            $table->foreign('changed_by')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');

            // Index
            $table->index('kyc_verification_id');
            $table->index('changed_by');
            $table->index('created_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('kyc_verification_history');
    }
};
