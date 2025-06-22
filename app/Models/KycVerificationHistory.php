<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KycVerificationHistory extends Model
{
    /**
     * Nom de la table
     */
    protected $table = 'kyc_verification_history';

    /**
     * Désactiver les timestamps updated_at
     */
    const UPDATED_AT = null;

    /**
     * Les attributs qui peuvent être assignés en masse
     */
    protected $fillable = [
        'kyc_verification_id',
        'previous_status',
        'new_status',
        'changed_by',
        'reason',
        'notes',
    ];

    /**
     * Les attributs qui doivent être castés
     */
    protected $casts = [
        'created_at' => 'datetime',
    ];

    /**
     * Relation avec la vérification KYC
     */
    public function kycVerification(): BelongsTo
    {
        return $this->belongsTo(KycRequest::class, 'kyc_verification_id');
    }

    /**
     * Relation avec l'utilisateur qui a effectué le changement
     */
    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }

    /**
     * Accesseurs
     */
    public function getPreviousStatusLabelAttribute(): ?string
    {
        if (!$this->previous_status) {
            return null;
        }

        return match($this->previous_status) {
            'pending' => 'En attente',
            'approved' => 'Approuvé',
            'rejected' => 'Rejeté',
            default => 'Inconnu'
        };
    }

    public function getNewStatusLabelAttribute(): string
    {
        return match($this->new_status) {
            'pending' => 'En attente',
            'approved' => 'Approuvé',
            'rejected' => 'Rejeté',
            default => 'Inconnu'
        };
    }

    public function getActionLabelAttribute(): string
    {
        if (!$this->previous_status) {
            return 'Demande créée';
        }

        return match($this->new_status) {
            'approved' => 'Demande approuvée',
            'rejected' => 'Demande rejetée',
            'pending' => 'Remise en attente',
            default => 'Statut modifié'
        };
    }

    /**
     * Scopes
     */
    public function scopeRecentFirst($query)
    {
        return $query->orderBy('created_at', 'desc');
    }

    public function scopeByVerification($query, $verificationId)
    {
        return $query->where('kyc_verification_id', $verificationId);
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('changed_by', $userId);
    }
}
