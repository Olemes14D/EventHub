<?php
// database/migrations/2025_06_20_140000_create_kyc_settings_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('kyc_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key_name', 100)->unique();
            $table->text('value')->nullable();
            $table->text('description')->nullable();

            $table->timestamps();

            // Index
            $table->index('key_name');
        });
    }

    public function down()
    {
        Schema::dropIfExists('kyc_settings');
    }
};
