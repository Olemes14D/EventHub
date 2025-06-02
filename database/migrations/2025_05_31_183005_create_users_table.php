<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // public function up(): void
    // {
    //    Schema::create('users', function (Blueprint $table) {
    //         $table->id();
    //         $table->string('email')->unique();
    //         $table->string('password_hash');
    //         $table->string('first_name');
    //         $table->string('last_name');
    //         $table->string('phone')->nullable();
    //         $table->date('date_of_birth')->nullable();
    //         $table->string('profile_picture')->nullable();
    //         $table->text('bio')->nullable();
    //         $table->enum('role', ['participant', 'organizer', 'admin'])->default('participant');
    //         $table->enum('status', ['active', 'inactive', 'suspended'])->default('active');
    //         $table->boolean('email_verified')->default(false);
    //         $table->timestamps();
    //     });
    // }

    // /**
    //  * Reverse the migrations.
    //  */
    // public function down(): void
    // {
    //     Schema::dropIfExists('users');
    // }
};
