<?php

namespace App\Policies;

use App\Models\Message;
use App\Models\User;

class MessagePolicy
{
    public function view(User $user, Message $message): bool
    {
        // Propriétaire (expéditeur ou destinataire) ou admin
        return $user->id === $message->sender_id
            || $user->id === $message->recipient_id
            || $user->hasRole('admin');
    }

    public function create(User $user): bool
    {
        return $user !== null;
    }

    public function delete(User $user, Message $message): bool
    {
        // Propriétaire ou admin
        return $user->id === $message->sender_id || $user->hasRole('admin');
    }
}
