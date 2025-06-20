<?php

namespace App\Policies;

use App\Models\Ticket;
use App\Models\User;

class TicketPolicy
{
    public function view(User $user, Ticket $ticket): bool
    {
        // L’utilisateur propriétaire ou admin peut voir
        return $user->id === $ticket->user_id || $user->hasRole('admin');
    }

    public function create(User $user): bool
    {
        // Un utilisateur authentifié peut créer un ticket
        return $user !== null;
    }

    public function update(User $user, Ticket $ticket): bool
    {
        // Propriétaire ou admin
        return $user->id === $ticket->user_id || $user->hasRole('admin');
    }

    public function delete(User $user, Ticket $ticket): bool
    {
        // Propriétaire ou admin
        return $user->id === $ticket->user_id || $user->hasRole('admin');
    }
}
