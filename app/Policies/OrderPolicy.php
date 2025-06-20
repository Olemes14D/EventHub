<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function view(User $user, Order $order): bool
    {
        // Propriétaire ou admin
        return $user->id === $order->user_id || $user->hasRole('admin');
    }

    public function create(User $user): bool
    {
        return $user !== null;
    }

    public function update(User $user, Order $order): bool
    {
        // Souvent, les commandes ne sont pas modifiables sauf par admin
        return $user->hasRole('admin');
    }

    public function delete(User $user, Order $order): bool
    {
        return $user->hasRole('admin');
    }
}
