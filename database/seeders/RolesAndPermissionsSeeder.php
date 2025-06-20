<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ========== CRÉATION DES PERMISSIONS ==========

        // Dans un seeder ou une migration
        Role::create(['name' => 'admin']);
        Role::create(['name' => 'organizer']);
        Role::create(['name' => 'participant']);

        Permission::create(['name' => 'delete events permanently']);
        Permission::create(['name' => 'restore events']);
        Permission::create(['name' => 'create-events']);
        Permission::create(['name' => 'manage-ticket-types']);
        Permission::create(['name' => 'view-event-analytics']);
        Permission::create(['name' => 'send-notifications']);
        // Permissions pour les événements
        $eventPermissions = [
            'view-events',
            'create-events',
            'edit-events',
            'delete-events',
            'publish-events',
            'manage-event-team',
        ];

        // Permissions pour les utilisateurs
        $userPermissions = [
            'view-users',
            'create-users',
            'edit-users',
            'delete-users',
            'manage-user-roles',
        ];

        // Permissions pour les commandes/billets
        $orderPermissions = [
            'view-orders',
            'create-orders',
            'edit-orders',
            'delete-orders',
            'refund-orders',
        ];

        // Permissions pour les rapports
        $reportPermissions = [
            'view-reports',
            'create-reports',
            'export-reports',
        ];

        // Permissions pour les notifications
        $notificationPermissions = [
            'send-notifications',
            'manage-notifications',
        ];

        // Permissions système
        $systemPermissions = [
            'access-admin-panel',
            'manage-settings',
            'view-system-logs',
        ];

        // Créer toutes les permissions
        $allPermissions = array_merge(
            $eventPermissions,
            $userPermissions,
            $orderPermissions,
            $reportPermissions,
            $notificationPermissions,
            $systemPermissions
        );

        foreach ($allPermissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // ========== CRÉATION DES RÔLES ==========

        // Rôle PARTICIPANT
        $participantRole = Role::firstOrCreate(['name' => 'participant']);
        $participantRole->givePermissionTo([
            'view-events',
            'create-orders',
            'view-orders',
        ]);

        // Rôle ORGANISATEUR
        $organizerRole = Role::firstOrCreate(['name' => 'organizer']);
        $organizerRole->givePermissionTo([
            'view-events',
            'create-events',
            'edit-events',
            'delete-events',
            'publish-events',
            'manage-event-team',
            'view-orders',
            'edit-orders',
            'refund-orders',
            'view-reports',
            'create-reports',
            'export-reports',
            'send-notifications',
            'view-users', // Peut voir les participants à ses événements
        ]);

        // Rôle ADMIN
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $adminRole->givePermissionTo(Permission::all()); // Toutes les permissions

        // ========== MIGRATION DES UTILISATEURS EXISTANTS ==========

        $this->migrateExistingUsers();

        $this->command->info('Rôles et permissions créés avec succès !');
        $this->command->info('Utilisateurs existants migrés vers Spatie Permission.');
    }

    /**
     * Migrer les utilisateurs existants vers le système Spatie
     */
    private function migrateExistingUsers(): void
    {
        $users = User::whereNotNull('role')->get();

        foreach ($users as $user) {
            // Éviter les doublons
            if ($user->hasAnyRole(['admin', 'organizer', 'participant'])) {
                continue;
            }

            // Assigner le rôle basé sur le champ role existant
            switch ($user->role) {
                case 'admin':
                    $user->assignRole('admin');
                    break;
                case 'organizer':
                    $user->assignRole('organizer');
                    break;
                case 'participant':
                default:
                    $user->assignRole('participant');
                    break;
            }
        }

        // Assigner participant aux utilisateurs sans rôle
        $usersWithoutRole = User::whereDoesntHave('roles')->get();
        foreach ($usersWithoutRole as $user) {
            $user->assignRole('participant');
        }

        $this->command->info("Migré {$users->count()} utilisateurs existants.");
    }
}
