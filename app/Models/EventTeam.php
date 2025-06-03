<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventTeam extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'event_team';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'event_id',
        'user_id',
        'role',
        'permissions',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'permissions' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Les rôles possibles dans une équipe d'événement
     */
    const ROLES = [
        'organizer' => 'organizer',
        'moderator' => 'moderator',
        'assistant' => 'assistant',
    ];

    /**
     * Relation avec le modèle Event
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Relation avec le modèle User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope pour filtrer par rôle
     */
    public function scopeByRole($query, string $role)
    {
        return $query->where('role', $role);
    }

    /**
     * Scope pour filtrer par événement
     */
    public function scopeForEvent($query, int $eventId)
    {
        return $query->where('event_id', $eventId);
    }

    /**
     * Scope pour filtrer par utilisateur
     */
    public function scopeForUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Vérifier si le membre a une permission spécifique
     */
    public function hasPermission(string $permission): bool
    {
        if (!$this->permissions) {
            return false;
        }

        return in_array($permission, $this->permissions);
    }

    /**
     * Ajouter une permission
     */
    public function addPermission(string $permission): void
    {
        $permissions = $this->permissions ?? [];

        if (!in_array($permission, $permissions)) {
            $permissions[] = $permission;
            $this->permissions = $permissions;
            $this->save();
        }
    }

    /**
     * Retirer une permission
     */
    public function removePermission(string $permission): void
    {
        $permissions = $this->permissions ?? [];

        $permissions = array_filter($permissions, function($p) use ($permission) {
            return $p !== $permission;
        });

        $this->permissions = array_values($permissions);
        $this->save();
    }

    /**
     * Obtenir les permissions par défaut selon le rôle
     */
    public static function getDefaultPermissions(string $role): array
    {
        $defaultPermissions = [
            'organizer' => [
                'manage_event',
                'manage_tickets',
                'view_participants',
                'send_messages',
                'view_analytics',
                'manage_team'
            ],
            'moderator' => [
                'view_event',
                'moderate_content',
                'send_messages',
                'view_participants'
            ],
            'assistant' => [
                'view_event',
                'send_messages',
                'basic_support'
            ]
        ];

        return $defaultPermissions[$role] ?? [];
    }

    /**
     * Vérifier si l'utilisateur est le propriétaire de l'événement
     */
    public function isEventOwner(): bool
    {
        return $this->event && $this->event->organizer_id === $this->user_id;
    }

    /**
     * Obtenir le niveau hiérarchique du rôle
     */
    public function getRoleLevel(): int
    {
        $levels = [
            'assistant' => 1,
            'moderator' => 2,
            'organizer' => 3,
        ];

        return $levels[$this->role] ?? 0;
    }

    /**
     * Vérifier si ce membre peut gérer un autre membre
     */
    public function canManage(EventTeam $otherMember): bool
    {
        // Le propriétaire de l'événement peut gérer tout le monde
        if ($this->isEventOwner()) {
            return true;
        }

        // Un membre ne peut pas se gérer lui-même via cette méthode
        if ($this->id === $otherMember->id) {
            return false;
        }

        // On peut gérer seulement les membres de niveau inférieur
        return $this->getRoleLevel() > $otherMember->getRoleLevel();
    }

    /**
     * Boot method pour définir les événements du modèle
     */
    protected static function boot()
    {
        parent::boot();

        // Assigner les permissions par défaut lors de la création
        static::creating(function ($eventTeam) {
            if (!$eventTeam->permissions) {
                $eventTeam->permissions = self::getDefaultPermissions($eventTeam->role);
            }
        });

        // Vérifier les contraintes avant la sauvegarde
        static::saving(function ($eventTeam) {
            // Valider le rôle
            if (!in_array($eventTeam->role, array_keys(self::ROLES))) {
                throw new \InvalidArgumentException("Rôle invalide: {$eventTeam->role}");
            }
        });
    }
}
