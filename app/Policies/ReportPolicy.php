<?php

namespace App\Policies;

use App\Models\Report;
use App\Models\User;

class ReportPolicy
{
    public function view(User $user, Report $report): bool
    {
        // Admin uniquement
        return $user->hasRole('admin');
    }

    public function create(User $user): bool
    {
        // Tout utilisateur connecté peut créer un rapport
        return $user !== null;
    }

    public function delete(User $user, Report $report): bool
    {
        // Admin uniquement
        return $user->hasRole('admin');
    }
}
