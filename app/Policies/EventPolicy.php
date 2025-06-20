<?php

namespace App\Policies;

use App\Models\Event;
use App\Models\User;

class EventPolicy
{
    /**
     * Détermine si l'utilisateur peut voir un événement.
     */
    public function view(User $user, Event $event): bool
    {
        // Admin peut tout voir
        if ($user->hasRole('admin')) {
            return true;
        }

        // Organisateur peut voir ses propres événements
        if ($user->id === $event->organizer_id) {
            return true;
        }

        // Événements publics visibles par tous
        if ($event->visibility === 'public') {
            return true;
        }

        // Événements privés visibles si utilisateur a un ticket
        if ($event->visibility === 'private') {
            return $user->tickets()->where('event_id', $event->id)->exists();
        }

        return false;
    }

    /**
     * Détermine si l'utilisateur peut créer un événement.
     */
    public function create(User $user): bool
    {
        return $user->hasRole(['admin', 'organizer']);
    }

    /**
     * Détermine si l'utilisateur peut modifier un événement.
     */
    public function update(User $user, Event $event): bool
    {
        return $user->hasRole('admin') || $user->id === $event->organizer_id;
    }

    /**
     * Détermine si l'utilisateur peut supprimer un événement.
     */
    public function delete(User $user, Event $event): bool
    {
        return $user->hasRole('admin') || $user->id === $event->organizer_id;
    }
}
