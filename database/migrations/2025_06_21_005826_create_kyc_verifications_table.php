<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('kyc_verifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->enum('type', ['individual', 'business']);
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');

            // Informations personnelles
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('nationality', 100)->nullable();
            $table->text('address')->nullable();
            $table->string('phone', 20)->nullable();

            // Documents d'identité
            $table->enum('identity_document_type', ['passport', 'national_id', 'driving_license'])->nullable();
            $table->string('identity_document_number', 100)->nullable();
            $table->string('identity_document_front', 500)->nullable();
            $table->string('identity_document_back', 500)->nullable();
            $table->string('proof_of_address', 500)->nullable();

            // Informations business
            $table->string('business_name')->nullable();
            $table->string('business_registration_number', 100)->nullable();
            $table->text('business_address')->nullable();
            $table->string('business_document', 500)->nullable();
            $table->string('business_type', 100)->nullable();

            // Validation
            $table->unsignedBigInteger('reviewed_by')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->text('notes')->nullable();

            // Métadonnées
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();

            $table->timestamps();

            // Clés étrangères
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('reviewed_by')->references('id')->on('users')->onDelete('set null');

            // Index
            $table->index('user_id');
            $table->index('status');
            $table->index('type');
            $table->index('created_at');
            $table->index(['status', 'type']);
            $table->index(['user_id', 'status']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('kyc_verifications');
    }
};
