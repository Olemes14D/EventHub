<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Admin par défaut
        User::create([
            'first_name' => 'Admin',
            'last_name' => 'Event World',
            'email' => 'admin@eventworld.com',
            'password_hash' => Hash::make('password123'), // Changé de 'password' à 'password_hash'
            'role' => 'admin',
            'email_verified' => true,
            'status' => 'active', // Ajouté le status
            // Supprimé 'email_verified_at' car cette colonne n'existe pas
        ]);

        // Organisateur de test
        User::create([
            'first_name' => 'John',
            'last_name' => 'Organizer',
            'email' => 'organizer@eventworld.com',
            'password_hash' => Hash::make('password123'), // Changé de 'password' à 'password_hash'
            'role' => 'organizer',
            'email_verified' => true,
            'status' => 'active', // Ajouté le status
        ]);

        // Participant de test
        User::create([
            'first_name' => 'Jane',
            'last_name' => 'Participant',
            'email' => 'participant@eventworld.com',
            'password_hash' => Hash::make('password123'), // Changé de 'password' à 'password_hash'
            'role' => 'participant',
            'email_verified' => true,
            'status' => 'active', // Ajouté le status
        ]);

        $this->command->info('3 utilisateurs créés avec succès!');
    }
}
