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
use Illuminate\Database\Eloquent\Relations\HasOne;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use App\Models\KycVerificationHistory;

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
        'email_verified',
        // Nouveaux champs KYC
        'kyc_status',
        'kyc_verified_at',
        'is_business_account',
        'nationality',
        'address'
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
        // Nouveaux casts KYC
        'kyc_verified_at' => 'datetime',
        'is_business_account' => 'boolean',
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

    // ========== RELATIONS EXISTANTES ==========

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

    public function events()
    {
        return $this->hasMany(Event::class, 'organizer_id');
    }

    // ========== NOUVELLES RELATIONS KYC ==========

    /**
     * Relation avec les vérifications KYC
     */
    public function kycVerifications(): HasMany
    {
        return $this->hasMany(KycVerificationHistory::class);
    }

    /**
     * Dernière vérification KYC
     */
    public function latestKycVerification(): HasOne
    {
        return $this->hasOne(KycVerificationHistory::class)->latestOfMany();
    }

    /**
     * Vérification KYC approuvée
     */
    public function approvedKycVerification(): HasOne
    {
        return $this->hasOne(KycVerificationHistory::class)->where('status', 'approved');
    }

    /**
     * Vérifications KYC que cet utilisateur a examinées (pour les admins)
     */
    public function reviewedKycVerifications(): HasMany
    {
        return $this->hasMany(KycVerificationHistory::class, 'reviewed_by');
    }

    // ========== SCOPES EXISTANTS ==========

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

    // ========== NOUVEAUX SCOPES KYC ==========

    public function scopeKycVerified($query)
    {
        return $query->where('kyc_status', 'approved');
    }

    public function scopeKycPending($query)
    {
        return $query->where('kyc_status', 'pending');
    }

    public function scopeKycRejected($query)
    {
        return $query->where('kyc_status', 'rejected');
    }

    public function scopeKycNotSubmitted($query)
    {
        return $query->where('kyc_status', 'not_submitted');
    }

    public function scopeBusinessAccounts($query)
    {
        return $query->where('is_business_account', true);
    }

    public function scopeIndividualAccounts($query)
    {
        return $query->where('is_business_account', false);
    }

    public function scopeByKycStatus($query, $status)
    {
        return $query->where('kyc_status', $status);
    }

    // ========== ATTRIBUTS CALCULÉS EXISTANTS ==========

    public function getFullNameAttribute()
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }

    public function getAvatarAttribute(): string
    {
        if ($this->profile_picture) {
            return asset('storage/' . $this->profile_picture);
        }

        return 'https://www.gravatar.com/avatar/' . md5(strtolower($this->email)) . '?d=mp&s=200';
    }

    // ========== NOUVEAUX ATTRIBUTS CALCULÉS KYC ==========

    public function getKycStatusLabelAttribute(): string
    {
        return match($this->kyc_status) {
            'not_submitted' => 'Non soumis',
            'pending' => 'En attente',
            'approved' => 'Approuvé',
            'rejected' => 'Rejeté',
            default => 'Inconnu'
        };
    }

    public function getKycStatusColorAttribute(): string
    {
        return match($this->kyc_status) {
            'not_submitted' => 'gray',
            'pending' => 'yellow',
            'approved' => 'green',
            'rejected' => 'red',
            default => 'gray'
        };
    }

    public function getAccountTypeAttribute(): string
    {
        return $this->is_business_account ? 'Entreprise' : 'Particulier';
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

    // ========== MÉTHODES UTILITAIRES EXISTANTES ==========

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isVerified(): bool
    {
        return $this->email_verified;
    }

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

    // ========== NOUVELLES MÉTHODES KYC ==========

    /**
     * Vérifier si l'utilisateur a une vérification KYC approuvée
     */
    public function isKycVerified(): bool
    {
        return $this->kyc_status === 'approved';
    }

    /**
     * Vérifier si l'utilisateur a une vérification KYC en attente
     */
    public function hasKycPending(): bool
    {
        return $this->kyc_status === 'pending';
    }

    /**
     * Vérifier si l'utilisateur a une vérification KYC rejetée
     */
    public function isKycRejected(): bool
    {
        return $this->kyc_status === 'rejected';
    }

    /**
     * Vérifier si l'utilisateur n'a pas encore soumis de KYC
     */
    public function hasNotSubmittedKyc(): bool
    {
        return $this->kyc_status === 'not_submitted';
    }

    /**
     * Vérifier si l'utilisateur peut soumettre une nouvelle demande KYC
     */
    public function canSubmitKyc(): bool
    {
        return in_array($this->kyc_status, ['not_submitted', 'rejected']);
    }

    /**
     * Vérifier si l'utilisateur nécessite une vérification KYC
     */
    public function requiresKycVerification(): bool
    {
        return !$this->isKycVerified() && $this->isOrganizer();
    }

    /**
     * Vérifier si l'utilisateur peut participer à des événements nécessitant KYC
     */
    public function canParticipateInKycEvents(): bool
    {
        return $this->isKycVerified();
    }

    /**
     * Obtenir la dernière demande de vérification KYC
     */
    public function getLatestKycVerification()
    {
        return $this->kycVerifications()->latest()->first();
    }

    /**
     * Obtenir le motif de rejet de la dernière vérification KYC
     */
    public function getKycRejectionReason(): ?string
    {
        $latestKyc = $this->getLatestKycVerification();
        return $latestKyc && $latestKyc->status === 'rejected'
            ? $latestKyc->rejection_reason
            : null;
    }

    /**
     * Marquer le KYC comme approuvé
     */
    public function approveKyc(?int $reviewedBy = null): void
    {
        $this->update([
            'kyc_status' => 'approved',
            'kyc_verified_at' => now()
        ]);

        // Mettre à jour la dernière vérification
        $latestKyc = $this->getLatestKycVerification();
        if ($latestKyc) {
            $latestKyc->update([
                'status' => 'approved',
                'reviewed_by' => $reviewedBy,
                'reviewed_at' => now()
            ]);
        }
    }

    /**
     * Marquer le KYC comme rejeté
     */
    public function rejectKyc(?string $reason = null, ?int $reviewedBy = null): void
    {
        $this->update([
            'kyc_status' => 'rejected',
            'kyc_verified_at' => null
        ]);

        // Mettre à jour la dernière vérification
        $latestKyc = $this->getLatestKycVerification();
        if ($latestKyc) {
            $latestKyc->update([
                'status' => 'rejected',
                'rejection_reason' => $reason,
                'reviewed_by' => $reviewedBy,
                'reviewed_at' => now()
            ]);
        }
    }

    /**
     * Vérifier si l'utilisateur peut examiner les KYC (admin ou organizer avec permission)
     */
    public function canReviewKyc(): bool
    {
        return $this->hasRole('admin') ||
               ($this->hasRole('organizer') && $this->hasPermissionTo('review_kyc'));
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
