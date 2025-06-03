<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'date_of_birth',
        'role',
        'password_hash',  // ← Utiliser password_hash au lieu de password
        'bio',
        'profile_picture',
        'status',
        'email_verified'
    ];

    protected $hidden = [
        'password_hash',
        'remember_token',
    ];

    protected $casts = [
        'email_verified' => 'boolean',
        'date_of_birth' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ← SOLUTION 1 : Mutateur pour password
    public function setPasswordAttribute($value)
    {
        $this->attributes['password_hash'] = Hash::make($value);
    }

    // ← SOLUTION 2 : Accessor pour l'authentification
    public function getPasswordAttribute()
    {
        return $this->password_hash;
    }

    // ← SOLUTION 3 : Surcharger la méthode d'authentification
    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    // Relations basées sur votre structure
    public function organizedEvents()
    {
        return $this->hasMany(\App\Models\Event::class, 'organizer_id');
    }

    // public function orders()
    // {
    //     return $this->hasMany(\App\Models\Order::class);
    // }

    // public function tickets()
    // {
    //     return $this->hasMany(\App\Models\Ticket::class);
    // }

    // public function sentMessages()
    // {
    //     return $this->hasMany(\App\Models\Message::class, 'sender_id');
    // }

    // public function receivedMessages()
    // {
    //     return $this->hasMany(\App\Models\Message::class, 'recipient_id');
    // }

    // public function notifications()
    // {
    //     return $this->hasMany(\App\Models\Notification::class);
    // }

    public function loyaltyPoints()
    {
        return $this->hasMany(\App\Models\LoyaltyPoint::class);
    }

    public function userRewards()
    {
        return $this->hasMany(\App\Models\UserReward::class);
    }

    public function favoriteEvents()
    {
        return $this->belongsToMany(\App\Models\Event::class, 'event_favorites');
    }

    public function socialLogins()
    {
        return $this->hasMany(\App\Models\SocialLogin::class);
    }

    // public function eventTeams()
    // {
    //     return $this->hasMany(\App\Models\EventTeam::class);
    // }

    // public function reports()
    // {
    //     return $this->hasMany(\App\Models\Report::class, 'reporter_id');
    // }

    // Scopes utiles
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeVerified($query)
    {
        return $query->where('email_verified', true);
    }

    public function scopeByRole($query, $role)
    {
        return $query->where('role', $role);
    }

    // Méthodes utiles
    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isOrganizer()
    {
        return $this->role === 'organizer';
    }

    public function isParticipant()
    {
        return $this->role === 'participant';
    }

    public function isActive()
    {
        return $this->status === 'active';
    }

    public function isVerified()
    {
        return $this->email_verified;
    }

    /**
 * Événements organisés par l'utilisateur
 */


/**
 * Équipes d'événements auxquelles participe l'utilisateur
 */
public function eventTeams(): HasMany
{
    return $this->hasMany(EventTeam::class);
}

/**
 * Événements où l'utilisateur est membre de l'équipe
 */
public function teamEvents(): BelongsToMany
{
    return $this->belongsToMany(Event::class, 'event_team')
                ->withPivot(['role', 'permissions'])
                ->withTimestamps();
}

/**
 * Vérifier si l'utilisateur fait partie de l'équipe d'un événement
 */
public function isTeamMemberOf(int $eventId): bool
{
    return $this->eventTeams()->where('event_id', $eventId)->exists();
}

/**
 * Obtenir le rôle de l'utilisateur dans un événement
 */
public function getEventRole(int $eventId): ?string
{
    $teamMember = $this->eventTeams()->where('event_id', $eventId)->first();
    return $teamMember ? $teamMember->role : null;
}

/**
 * Vérifier si l'utilisateur peut gérer un événement
 */
public function canManageEvent(int $eventId): bool
{
    // Admin peut tout gérer
    if ($this->role === 'admin') {
        return true;
    }

    // Propriétaire de l'événement
    if ($this->organizedEvents()->where('id', $eventId)->exists()) {
        return true;
    }

    // Membre de l'équipe avec rôle organizer
    $teamRole = $this->getEventRole($eventId);
    return $teamRole === 'organizer';
}

//==============================================================================

// Relations à ajouter dans le modèle Event (App\Models\Event)

/**
 * Organisateur principal de l'événement
 */
public function organizer(): BelongsTo
{
    return $this->belongsTo(User::class, 'organizer_id');
}

/**
 * Équipe de l'événement
 */
public function team(): HasMany
{
    return $this->hasMany(EventTeam::class);
}

/**
 * Membres de l'équipe
 */
public function teamMembers(): BelongsToMany
{
    return $this->belongsToMany(User::class, 'event_team')
                ->withPivot(['role', 'permissions'])
                ->withTimestamps();
}

/**
 * Organisateurs de l'équipe
 */
public function teamOrganizers(): BelongsToMany
{
    return $this->belongsToMany(User::class, 'event_team')
                ->wherePivot('role', 'organizer')
                ->withPivot(['permissions'])
                ->withTimestamps();
}

/**
 * Modérateurs de l'équipe
 */
public function teamModerators(): BelongsToMany
{
    return $this->belongsToMany(User::class, 'event_team')
                ->wherePivot('role', 'moderator')
                ->withPivot(['permissions'])
                ->withTimestamps();
}

/**
 * Assistants de l'équipe
 */
public function teamAssistants(): BelongsToMany
{
    return $this->belongsToMany(User::class, 'event_team')
                ->wherePivot('role', 'assistant')
                ->withPivot(['permissions'])
                ->withTimestamps();
}

/**
 * Ajouter un membre à l'équipe
 */
public function addTeamMember(int $userId, string $role, array $permissions = []): EventTeam
{
    $permissions = $permissions ?: EventTeam::getDefaultPermissions($role);

    return $this->team()->create([
        'user_id' => $userId,
        'role' => $role,
        'permissions' => $permissions
    ]);
}

/**
 * Retirer un membre de l'équipe
 */
public function removeTeamMember(int $userId): bool
{
    return $this->team()->where('user_id', $userId)->delete() > 0;
}

/**
 * Vérifier si un utilisateur fait partie de l'équipe
 */
public function hasTeamMember(int $userId): bool
{
    return $this->team()->where('user_id', $userId)->exists();
}

/**
 * Obtenir le rôle d'un utilisateur dans l'équipe
 */
public function getUserTeamRole(int $userId): ?string
{
    $teamMember = $this->team()->where('user_id', $userId)->first();
    return $teamMember ? $teamMember->role : null;
}

/**
 * Vérifier si un utilisateur peut gérer cet événement
 */
public function canBeManageBy(int $userId): bool
{
    // Propriétaire de l'événement
    if ($this->organizer_id === $userId) {
        return true;
    }

    // Membre de l'équipe avec rôle organizer
    $teamRole = $this->getUserTeamRole($userId);
    return $teamRole === 'organizer';
}
}
