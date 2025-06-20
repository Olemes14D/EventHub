<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function view(User $user, User $model): bool
    {
        // Un utilisateur peut voir son propre profil ou si admin
        return $user->id === $model->id || $user->hasRole('admin');
    }

    public function update(User $user, User $model): bool
    {
        // Un utilisateur peut modifier son propre profil ou si admin
        return $user->id === $model->id || $user->hasRole('admin');
    }

    public function delete(User $user, User $model): bool
    {
        // Seul admin peut supprimer un utilisateur
        return $user->hasRole('admin');
    }
}
