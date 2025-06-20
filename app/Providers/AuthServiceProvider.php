<?php

namespace App\Providers;

use App\Models\Event;
use App\Models\User;
use App\Models\Ticket;
use App\Models\Order;
use App\Models\Message;
use App\Models\Report;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;


class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Event::class => \App\Policies\EventPolicy::class,
        User::class => \App\Policies\UserPolicy::class,
        Ticket::class => \App\Policies\TicketPolicy::class,
        Order::class => \App\Policies\OrderPolicy::class,
        Message::class => \App\Policies\MessagePolicy::class,
        Report::class => \App\Policies\ReportPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // ============== GATES POUR LES ÉVÉNEMENTS ==============

        // Créer des événements
        Gate::define('create-events', function (User $user) {
            return $user->hasRole(['admin', 'organizer']) ||
                   $user->hasPermissionTo('create-events');
        });

        // Gérer les types de billets
        Gate::define('manage-ticket-types', function (User $user, Event $event = null) {
            if ($user->hasRole('admin')) {
                return true;
            }

            if ($event) {
                return $user->canManageEvent($event);
            }

            return $user->hasRole('organizer') ||
                   $user->hasPermissionTo('manage-ticket-types');
        });

        // Voir les analytics des événements
        Gate::define('view-event-analytics', function (User $user, Event $event = null) {
            if ($user->hasRole('admin')) {
                return true;
            }

            if ($event) {
                return $user->canManageEvent($event);
            }

            return $user->hasRole('organizer') ||
                   $user->hasPermissionTo('view-event-analytics');
        });

        // Envoyer des notifications
        Gate::define('send-notifications', function (User $user, Event $event = null) {
            if ($user->hasRole('admin')) {
                return true;
            }

            if ($event) {
                return $user->canManageEvent($event);
            }

            return $user->hasRole('organizer') ||
                   $user->hasPermissionTo('send-notifications');
        });

        // Modérer les événements
        Gate::define('moderate-events', function (User $user) {
            return $user->hasRole(['admin']) ||
                   $user->hasPermissionTo('moderate-events');
        });

        // ============== GATES POUR LES UTILISATEURS ==============

        // Gérer les utilisateurs
        Gate::define('manage-users', function (User $user) {
            return $user->hasRole('admin') ||
                   $user->hasPermissionTo('manage-users');
        });

        // Voir les profils des utilisateurs
        Gate::define('view-user-profiles', function (User $user, User $targetUser) {
            if ($user->id === $targetUser->id) {
                return true; // Peut voir son propre profil
            }

            return $user->hasRole('admin') ||
                   $user->hasPermissionTo('view-user-profiles');
        });

        // Suspendre des utilisateurs
        Gate::define('suspend-users', function (User $user) {
            return $user->hasRole('admin') ||
                   $user->hasPermissionTo('suspend-users');
        });

        // ============== GATES POUR LA BILLETTERIE ==============

        // Gérer les commandes
        Gate::define('manage-orders', function (User $user, Order $order = null) {
            if ($user->hasRole('admin')) {
                return true;
            }

            if ($order) {
                return $user->id === $order->user_id ||
                       $user->canManageEvent($order->event);
            }

            return $user->hasRole('organizer') ||
                   $user->hasPermissionTo('manage-orders');
        });

        // Rembourser des billets
        Gate::define('refund-tickets', function (User $user, Event $event = null) {
            if ($user->hasRole('admin')) {
                return true;
            }

            if ($event) {
                return $user->canManageEvent($event);
            }

            return $user->hasRole('organizer') ||
                   $user->hasPermissionTo('refund-tickets');
        });

        // Vérifier les billets (check-in)
        Gate::define('checkin-tickets', function (User $user, Event $event = null) {
            if ($user->hasRole('admin')) {
                return true;
            }

            if ($event) {
                return $user->canManageEvent($event) ||
                       $user->eventTeam()->where('event_id', $event->id)
                           ->whereIn('role', ['organizer', 'moderator', 'assistant'])
                           ->exists();
            }

            return $user->hasRole('organizer') ||
                   $user->hasPermissionTo('checkin-tickets');
        });

        // ============== GATES POUR LES COMMUNICATIONS ==============

        // Envoyer des messages directs
        Gate::define('send-direct-messages', function (User $user) {
            return $user->status === 'active' &&
                   !$user->hasRole('suspended');
        });

        // Modérer les messages
        Gate::define('moderate-messages', function (User $user) {
            return $user->hasRole('admin') ||
                   $user->hasPermissionTo('moderate-messages');
        });

        // ============== GATES POUR LE PROGRAMME DE FIDÉLITÉ ==============

        // Gérer les récompenses
        Gate::define('manage-rewards', function (User $user) {
            return $user->hasRole('admin') ||
                   $user->hasPermissionTo('manage-rewards');
        });

        // Attribuer des points de fidélité
        Gate::define('award-loyalty-points', function (User $user) {
            return $user->hasRole(['admin', 'organizer']) ||
                   $user->hasPermissionTo('award-loyalty-points');
        });

        // ============== GATES POUR L'ADMINISTRATION ==============

        // Accéder au panel d'administration
        Gate::define('access-admin-panel', function (User $user) {
            return $user->hasRole('admin') ||
                   $user->hasPermissionTo('access-admin-panel');
        });

        // Gérer les paramètres système
        Gate::define('manage-system-settings', function (User $user) {
            return $user->hasRole('admin') ||
                   $user->hasPermissionTo('manage-system-settings');
        });

        // Voir les rapports système
        Gate::define('view-system-reports', function (User $user) {
            return $user->hasRole('admin') ||
                   $user->hasPermissionTo('view-system-reports');
        });

        // Gérer les API keys
        Gate::define('manage-api-keys', function (User $user, User $targetUser = null) {
            if ($user->hasRole('admin')) {
                return true;
            }

            if ($targetUser) {
                return $user->id === $targetUser->id;
            }

            return $user->hasPermissionTo('manage-api-keys');
        });

        // ============== GATES POUR LA MODÉRATION ==============

        // Traiter les signalements
        Gate::define('handle-reports', function (User $user) {
            return $user->hasRole('admin') ||
                   $user->hasPermissionTo('handle-reports');
        });

        // Bannir des utilisateurs
        Gate::define('ban-users', function (User $user) {
            return $user->hasRole('admin') ||
                   $user->hasPermissionTo('ban-users');
        });

        // ============== GATES POUR LES CATÉGORIES ==============

        // Gérer les catégories d'événements
        Gate::define('manage-categories', function (User $user) {
            return $user->hasRole('admin') ||
                   $user->hasPermissionTo('manage-categories');
        });

        // ============== GATES CONDITIONNELS ==============

        // Super Admin - accès complet
        Gate::before(function (User $user, string $ability) {
            if ($user->hasRole('super-admin')) {
                return true;
            }
        });

        // Utilisateurs suspendus - accès restreint
        Gate::after(function (User $user, string $ability) {
            if ($user->status === 'suspended' &&
                !in_array($ability, ['view-user-profiles', 'send-direct-messages'])) {
                return false;
            }
        });
    }
}
