<?php
// database/migrations/2025_06_20_150000_seed_kyc_settings_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        $settings = [
            [
                'key_name' => 'max_file_size',
                'value' => '5242880',
                'description' => 'Taille maximale des fichiers en bytes (5MB)',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'key_name' => 'allowed_document_types',
                'value' => 'jpg,jpeg,png,pdf',
                'description' => 'Types de fichiers autorisés',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'key_name' => 'auto_approve_individual',
                'value' => '0',
                'description' => 'Approbation automatique pour les particuliers',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'key_name' => 'auto_approve_business',
                'value' => '0',
                'description' => 'Approbation automatique pour les entreprises',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'key_name' => 'require_selfie',
                'value' => '1',
                'description' => 'Selfie obligatoire pour la vérification',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ];

        DB::table('kyc_settings')->insert($settings);
    }

    public function down()
    {
        DB::table('kyc_settings')->whereIn('key_name', [
            'max_file_size',
            'allowed_document_types',
            'auto_approve_individual',
            'auto_approve_business',
            'require_selfie'
        ])->delete();
    }
};
