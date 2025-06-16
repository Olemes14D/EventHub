<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class ApiKey extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     */
    protected $table = 'api_keys';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'name',
        'key',
        'permissions',
        'status',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'permissions' => 'array',
        'last_used_at' => 'datetime',
        'created_at' => 'datetime',
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'key',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->key)) {
                $model->key = $model->generateApiKey();
            }
        });
    }

    /**
     * Relation avec le modèle User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope pour les clés actives
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope pour les clés inactives
     */
    public function scopeInactive($query)
    {
        return $query->where('status', 'inactive');
    }

    /**
     * Générer une nouvelle clé API
     */
    public function generateApiKey(): string
    {
        do {
            $key = 'ew_' . Str::random(40); // ew_ pour Event World
        } while (static::where('key', $key)->exists());

        return $key;
    }

    /**
     * Régénérer la clé API
     */
    public function regenerate(): void
    {
        $this->update(['key' => $this->generateApiKey()]);
    }

    /**
     * Vérifier si la clé API a une permission spécifique
     */
    public function hasPermission(string $permission): bool
    {
        if (!$this->permissions) {
            return false;
        }

        return in_array($permission, $this->permissions) || in_array('*', $this->permissions);
    }

    /**
     * Ajouter une permission
     */
    public function addPermission(string $permission): void
    {
        $permissions = $this->permissions ?? [];

        if (!in_array($permission, $permissions)) {
            $permissions[] = $permission;
            $this->update(['permissions' => $permissions]);
        }
    }

    /**
     * Supprimer une permission
     */
    public function removePermission(string $permission): void
    {
        $permissions = $this->permissions ?? [];

        $permissions = array_filter($permissions, fn($p) => $p !== $permission);

        $this->update(['permissions' => array_values($permissions)]);
    }

    /**
     * Marquer la clé comme utilisée
     */
    public function markAsUsed(): void
    {
        $this->update(['last_used_at' => now()]);
    }

    /**
     * Activer la clé API
     */
    public function activate(): void
    {
        $this->update(['status' => 'active']);
    }

    /**
     * Désactiver la clé API
     */
    public function deactivate(): void
    {
        $this->update(['status' => 'inactive']);
    }

    /**
     * Vérifier si la clé est active
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Obtenir une version masquée de la clé pour l'affichage
     */
    public function getMaskedKeyAttribute(): string
    {
        if (!$this->key) {
            return '';
        }

        return substr($this->key, 0, 8) . '...' . substr($this->key, -8);
    }

    /**
     * Trouver une clé API par sa valeur
     */
    public static function findByKey(string $key): ?self
    {
        return static::where('key', $key)->active()->first();
    }

    /**
     * Permissions disponibles par défaut
     */
    public static function getAvailablePermissions(): array
    {
        return [
            'events:read' => 'Lire les événements',
            'events:write' => 'Créer/Modifier les événements',
            'events:delete' => 'Supprimer les événements',
            'tickets:read' => 'Lire les billets',
            'tickets:write' => 'Créer/Modifier les billets',
            'participants:read' => 'Lire les participants',
            'statistics:read' => 'Lire les statistiques',
            'messages:read' => 'Lire les messages',
            'messages:write' => 'Envoyer des messages',
            '*' => 'Accès complet (Administrateur)',
        ];
    }
}
