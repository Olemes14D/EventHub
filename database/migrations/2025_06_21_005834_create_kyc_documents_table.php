<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('kyc_documents', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('kyc_verification_id');
            $table->enum('document_type', [
                'identity_front',
                'identity_back',
                'proof_of_address',
                'business_document',
                'selfie'
            ]);
            $table->string('file_path', 500);
            $table->string('original_filename')->nullable();
            $table->unsignedInteger('file_size')->nullable();
            $table->string('mime_type', 100)->nullable();
            $table->boolean('is_verified')->default(false);

            $table->timestamps();

            // Clé étrangère
            $table->foreign('kyc_verification_id')
                  ->references('id')
                  ->on('kyc_verifications')
                  ->onDelete('cascade');

            // Index
            $table->index('kyc_verification_id');
            $table->index('document_type');
        });
    }

    public function down()
    {
        Schema::dropIfExists('kyc_documents');
    }
};
