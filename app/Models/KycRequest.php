<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use App\Models\KycDocument;
use App\Models\KycVerificationHistory;

class KycRequest extends Model
{
    

    /**
     * Nom de la table
     */
    protected $table = 'kyc_verifications';

    /**
     * Les attributs qui peuvent être assignés en masse
     */
    protected $fillable = [
        'user_id',
        'type',
        'status',
        'first_name',
        'last_name',
        'date_of_birth',
        'nationality',
        'address',
        'phone',
        'identity_document_type',
        'identity_document_number',
        'identity_document_front',
        'identity_document_back',
        'proof_of_address',
        'business_name',
        'business_registration_number',
        'business_address',
        'business_document',
        'business_type',
        'reviewed_by',
        'reviewed_at',
        'rejection_reason',
        'notes',
        'ip_address',
        'user_agent',
    ];

    /**
     * Les attributs qui doivent être castés
     */
    protected $casts = [
        'date_of_birth' => 'date',
        'reviewed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Les attributs cachés
     */
    protected $hidden = [
        'user_agent',
        'ip_address',
    ];

    /**
     * Constantes pour les types
     */
    const TYPE_INDIVIDUAL = 'individual';
    const TYPE_BUSINESS = 'business';

    /**
     * Constantes pour les statuts
     */
    const STATUS_PENDING = 'pending';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';

    /**
     * Constantes pour les types de documents
     */
    const DOCUMENT_PASSPORT = 'passport';
    const DOCUMENT_NATIONAL_ID = 'national_id';
    const DOCUMENT_DRIVING_LICENSE = 'driving_license';

    /**
     * Relation avec l'utilisateur
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation avec l'administrateur qui a validé
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * Relation avec les documents
     */
    public function documents(): HasMany
    {
        return $this->hasMany(KycDocument::class, 'kyc_verification_id');
    }

    /**
     * Relation avec l'historique
     */
    public function history(): HasMany
    {
        return $this->hasMany(KycVerificationHistory::class, 'kyc_verification_id');
    }

    /**
     * Scopes
     */
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    public function scopeRejected($query)
    {
        return $query->where('status', self::STATUS_REJECTED);
    }

    public function scopeIndividual($query)
    {
        return $query->where('type', self::TYPE_INDIVIDUAL);
    }

    public function scopeBusiness($query)
    {
        return $query->where('type', self::TYPE_BUSINESS);
    }

    public function scopeRecentFirst($query)
    {
        return $query->orderBy('created_at', 'desc');
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Accesseurs
     */
    public function getFullNameAttribute()
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }

    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            self::STATUS_PENDING => 'En attente',
            self::STATUS_APPROVED => 'Approuvé',
            self::STATUS_REJECTED => 'Rejeté',
            default => 'Inconnu'
        };
    }

    public function getTypeLabelAttribute()
    {
        return match($this->type) {
            self::TYPE_INDIVIDUAL => 'Particulier',
            self::TYPE_BUSINESS => 'Entreprise',
            default => 'Inconnu'
        };
    }

    public function getDocumentTypeLabelAttribute()
    {
        return match($this->identity_document_type) {
            self::DOCUMENT_PASSPORT => 'Passeport',
            self::DOCUMENT_NATIONAL_ID => 'Carte d\'identité nationale',
            self::DOCUMENT_DRIVING_LICENSE => 'Permis de conduire',
            default => 'Non spécifié'
        };
    }

    public function getAgeAttribute()
    {
        return $this->date_of_birth ? $this->date_of_birth->age : null;
    }

    public function getProcessingTimeAttribute()
    {
        if (!$this->reviewed_at) {
            return null;
        }

        return $this->created_at->diffForHumans($this->reviewed_at, true);
    }

    /**
     * Mutateurs
     */
    public function setFirstNameAttribute($value)
    {
        $this->attributes['first_name'] = ucfirst(strtolower(trim($value)));
    }

    public function setLastNameAttribute($value)
    {
        $this->attributes['last_name'] = strtoupper(trim($value));
    }

    public function setBusinessNameAttribute($value)
    {
        $this->attributes['business_name'] = $value ? trim($value) : null;
    }

    /**
     * Méthodes utilitaires
     */
    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    public function isRejected(): bool
    {
        return $this->status === self::STATUS_REJECTED;
    }

    public function isIndividual(): bool
    {
        return $this->type === self::TYPE_INDIVIDUAL;
    }

    public function isBusiness(): bool
    {
        return $this->type === self::TYPE_BUSINESS;
    }

    public function hasAllRequiredDocuments(): bool
    {
        $requiredDocuments = $this->getRequiredDocuments();

        foreach ($requiredDocuments as $docType) {
            if (!$this->hasDocument($docType)) {
                return false;
            }
        }

        return true;
    }

    public function hasDocument(string $documentType): bool
    {
        return $this->documents()->where('document_type', $documentType)->exists();
    }

    public function getRequiredDocuments(): array
    {
        $required = ['identity_front', 'proof_of_address'];

        // Ajout du verso pour certains types de documents
        if (in_array($this->identity_document_type, [self::DOCUMENT_NATIONAL_ID, self::DOCUMENT_DRIVING_LICENSE])) {
            $required[] = 'identity_back';
        }

        // Documents supplémentaires pour les entreprises
        if ($this->isBusiness()) {
            $required[] = 'business_document';
        }

        // Selfie si requis par les paramètres
        if ($this->isSelfieRequired()) {
            $required[] = 'selfie';
        }

        return $required;
    }

    public function isSelfieRequired(): bool
    {
        return KycSetting::getValue('require_selfie', true);
    }

    /**
     * Méthodes d'action
     */
    public function approve(User $reviewer, string $notes = null): bool
    {
        $this->update([
            'status' => self::STATUS_APPROVED,
            'reviewed_by' => $reviewer->id,
            'reviewed_at' => now(),
            'notes' => $notes,
        ]);

        // Mettre à jour le statut KYC de l'utilisateur
        $this->user->update([
            'kyc_status' => 'approved',
            'kyc_verified_at' => now(),
        ]);

        // Ajouter à l'historique
        $this->addToHistory(self::STATUS_APPROVED, $reviewer, 'Demande approuvée', $notes);

        return true;
    }

    public function reject(User $reviewer, string $reason, string $notes = null): bool
    {
        $this->update([
            'status' => self::STATUS_REJECTED,
            'reviewed_by' => $reviewer->id,
            'reviewed_at' => now(),
            'rejection_reason' => $reason,
            'notes' => $notes,
        ]);

        // Mettre à jour le statut KYC de l'utilisateur
        $this->user->update([
            'kyc_status' => 'rejected',
        ]);

        // Ajouter à l'historique
        $this->addToHistory(self::STATUS_REJECTED, $reviewer, $reason, $notes);

        return true;
    }

    public function resetToPending(): bool
    {
        $oldStatus = $this->status;

        $this->update([
            'status' => self::STATUS_PENDING,
            'reviewed_by' => null,
            'reviewed_at' => null,
            'rejection_reason' => null,
        ]);

        // Mettre à jour le statut KYC de l'utilisateur
        $this->user->update([
            'kyc_status' => 'pending',
        ]);

        return true;
    }

    public function addToHistory(string $newStatus, User $changedBy, string $reason = null, string $notes = null): void
    {
        $this->history()->create([
            'previous_status' => $this->getOriginal('status'),
            'new_status' => $newStatus,
            'changed_by' => $changedBy->id,
            'reason' => $reason,
            'notes' => $notes,
        ]);
    }

    /**
     * Méthodes pour les fichiers
     */
    public function getDocumentUrl(string $documentType): ?string
    {
        $document = $this->documents()->where('document_type', $documentType)->first();

        if (!$document) {
            return null;
        }

        return Storage::url($document->file_path);
    }

    public function getIdentityFrontUrlAttribute(): ?string
    {
        return $this->identity_document_front ? Storage::url($this->identity_document_front) : null;
    }

    public function getIdentityBackUrlAttribute(): ?string
    {
        return $this->identity_document_back ? Storage::url($this->identity_document_back) : null;
    }

    public function getProofOfAddressUrlAttribute(): ?string
    {
        return $this->proof_of_address ? Storage::url($this->proof_of_address) : null;
    }

    public function getBusinessDocumentUrlAttribute(): ?string
    {
        return $this->business_document ? Storage::url($this->business_document) : null;
    }

    /**
     * Méthodes statiques
     */
    public static function getStatuses(): array
    {
        return [
            self::STATUS_PENDING => 'En attente',
            self::STATUS_APPROVED => 'Approuvé',
            self::STATUS_REJECTED => 'Rejeté',
        ];
    }

    public static function getTypes(): array
    {
        return [
            self::TYPE_INDIVIDUAL => 'Particulier',
            self::TYPE_BUSINESS => 'Entreprise',
        ];
    }

    public static function getDocumentTypes(): array
    {
        return [
            self::DOCUMENT_PASSPORT => 'Passeport',
            self::DOCUMENT_NATIONAL_ID => 'Carte d\'identité nationale',
            self::DOCUMENT_DRIVING_LICENSE => 'Permis de conduire',
        ];
    }

    /**
     * Statistiques
     */
    public static function getStats(): array
    {
        return [
            'total' => self::count(),
            'pending' => self::pending()->count(),
            'approved' => self::approved()->count(),
            'rejected' => self::rejected()->count(),
            'individual' => self::individual()->count(),
            'business' => self::business()->count(),
        ];
    }

    /**
     * Boot method
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($kycRequest) {
            // Capturer l'IP et le User-Agent si disponibles
            if (request()) {
                $kycRequest->ip_address = request()->ip();
                $kycRequest->user_agent = request()->userAgent();
            }
        });

        static::updated(function ($kycRequest) {
            // Déclencher des événements ou notifications si nécessaire
            if ($kycRequest->wasChanged('status')) {
                // Ici vous pouvez déclencher des événements, notifications, etc.
            }
        });
    }
}
