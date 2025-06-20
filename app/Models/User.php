<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable 
{
    use HasRoles, HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'date_of_birth',
        'role', // Gardé pour compatibilité mais Spatie sera prioritaire
        'password_hash',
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

    // ========== GESTION DU MOT DE PASSE ==========

    public function setPasswordAttribute($value)
    {
        $this->attributes['password_hash'] = Hash::make($value);
    }

    public function getPasswordAttribute()
    {
        return $this->password_hash;
    }

    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    // ========== RELATIONS ==========

    public function organizedEvents()
    {
        return $this->hasMany(\App\Models\Event::class, 'organizer_id');
    }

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

    public function eventTeams(): HasMany
    {
        return $this->hasMany(EventTeam::class);
    }

    public function teamEvents(): BelongsToMany
    {
        return $this->belongsToMany(Event::class, 'event_team')
                    ->withPivot(['role', 'permissions'])
                    ->withTimestamps();
    }

    // Relations pour les autres modèles (décommentez si nécessaire)
    // public function orders()
    // {
    //     return $this->hasMany(\App\Models\Order::class);
    // }

    // public function tickets()
    // {
    //     return $this->hasMany(\App\Models\Ticket::class);
    // }

    // ========== SCOPES ==========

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

    // Scopes Spatie
    public function scopeOrganizers($query)
    {
        return $query->role('organizer');
    }

    public function scopeParticipants($query)
    {
        return $query->role('participant');
    }

    public function scopeAdmins($query)
    {
        return $query->role('admin');
    }

    // ========== ATTRIBUTS CALCULÉS ==========

    public function getFullNameAttribute()
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }

    public function getAvatarAttribute(): string
    {
        if ($this->profile_picture) {
            return asset('storage/' . $this->profile_picture);
        }

        // Retourner un avatar par défaut ou utiliser Gravatar
        return 'https://www.gravatar.com/avatar/' . md5(strtolower($this->email)) . '?d=mp&s=200';
    }

    // ========== MÉTHODES DE RÔLE (SPATIE) ==========

    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    public function isOrganizer(): bool
    {
        return $this->hasRole('organizer');
    }

    public function isParticipant(): bool
    {
        return $this->hasRole('participant');
    }

    // ========== MÉTHODES UTILITAIRES ==========

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isVerified(): bool
    {
        return $this->email_verified;
    }

    /**
     * Obtenir le tableau de bord approprié selon le rôle Spatie
     */
    public function getDashboardRoute(): string
    {
        if ($this->hasRole('admin')) {
            return route('admin.dashboard');
        } elseif ($this->hasRole('organizer')) {
            return route('organizer.dashboard');
        } elseif ($this->hasRole('participant')) {
            return route('participant.dashboard');
        }

        return route('home');
    }

    // ========== GESTION DES ÉQUIPES ==========

    public function isTeamMemberOf(int $eventId): bool
    {
        return $this->eventTeams()->where('event_id', $eventId)->exists();
    }

    public function getEventRole(int $eventId): ?string
    {
        $teamMember = $this->eventTeams()->where('event_id', $eventId)->first();
        return $teamMember ? $teamMember->role : null;
    }

    public function canManageEvent($event): bool
    {
        $eventId = is_object($event) ? $event->id : $event;

        // Admin peut tout gérer
        if ($this->hasRole('admin')) {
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

    // ========== ÉVÉNEMENTS DU MODÈLE ==========

    protected static function boot()
    {
        parent::boot();

        // Assigner automatiquement le rôle 'participant' lors de la création
        static::created(function ($user) {
            if (!$user->hasAnyRole(['admin', 'organizer', 'participant'])) {
                $user->assignRole('participant');
            }
        });

        // Synchroniser le champ role avec Spatie lors de l'assignation de rôle
        static::updating(function ($user) {
            // Si le rôle Spatie change, mettre à jour le champ role pour compatibilité
            if ($user->hasRole('admin')) {
                $user->role = 'admin';
            } elseif ($user->hasRole('organizer')) {
                $user->role = 'organizer';
            } elseif ($user->hasRole('participant')) {
                $user->role = 'participant';
            }
        });
    }
}
