<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('kyc_status', ['not_submitted', 'pending', 'approved', 'rejected'])
                  ->default('not_submitted')
                  ->after('status');
            $table->timestamp('kyc_verified_at')->nullable()->after('kyc_status');
            $table->boolean('is_business_account')->default(false)->after('kyc_verified_at');
            $table->string('nationality', 100)->nullable()->after('is_business_account');
            $table->text('address')->nullable()->after('nationality');

            // Index pour les performances
            $table->index('kyc_status');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['kyc_status']);
            $table->dropColumn([
                'kyc_status',
                'kyc_verified_at',
                'is_business_account',
                'nationality',
                'address'
            ]);
        });
    }
};
