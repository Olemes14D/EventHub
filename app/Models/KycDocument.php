<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class KycDocument extends Model
{
    /**
     * Nom de la table
     */
    protected $table = 'kyc_documents';

    /**
     * Les attributs qui peuvent être assignés en masse
     */
    protected $fillable = [
        'kyc_verification_id',
        'document_type',
        'file_path',
        'original_filename',
        'file_size',
        'mime_type',
        'is_verified',
    ];

    /**
     * Les attributs qui doivent être castés
     */
    protected $casts = [
        'is_verified' => 'boolean',
        'file_size' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Constantes pour les types de documents
     */
    const TYPE_IDENTITY_FRONT = 'identity_front';
    const TYPE_IDENTITY_BACK = 'identity_back';
    const TYPE_PROOF_OF_ADDRESS = 'proof_of_address';
    const TYPE_BUSINESS_DOCUMENT = 'business_document';
    const TYPE_SELFIE = 'selfie';

    /**
     * Relation avec la vérification KYC
     */
    public function kycVerification(): BelongsTo
    {
        return $this->belongsTo(KycRequest::class, 'kyc_verification_id');
    }

    /**
     * Accesseurs
     */
    public function getUrlAttribute(): string
    {
        return Storage::url($this->file_path);
    }

    public function getFileSizeHumanAttribute(): string
    {
        if (!$this->file_size) {
            return 'Taille inconnue';
        }

        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = $this->file_size;

        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, 2) . ' ' . $units[$i];
    }

    public function getTypeLabelAttribute(): string
    {
        return match($this->document_type) {
            self::TYPE_IDENTITY_FRONT => 'Pièce d\'identité (recto)',
            self::TYPE_IDENTITY_BACK => 'Pièce d\'identité (verso)',
            self::TYPE_PROOF_OF_ADDRESS => 'Justificatif de domicile',
            self::TYPE_BUSINESS_DOCUMENT => 'Document d\'entreprise',
            self::TYPE_SELFIE => 'Selfie',
            default => 'Document inconnu'
        };
    }

    /**
     * Méthodes utilitaires
     */
    public function isImage(): bool
    {
        return str_starts_with($this->mime_type, 'image/');
    }

    public function isPdf(): bool
    {
        return $this->mime_type === 'application/pdf';
    }

    public function exists(): bool
    {
        return Storage::exists($this->file_path);
    }

    public function delete(): bool
    {
        // Supprimer le fichier physique
        if ($this->exists()) {
            Storage::delete($this->file_path);
        }

        // Supprimer l'enregistrement
        return parent::delete();
    }

    /**
     * Méthodes statiques
     */
    public static function getDocumentTypes(): array
    {
        return [
            self::TYPE_IDENTITY_FRONT => 'Pièce d\'identité (recto)',
            self::TYPE_IDENTITY_BACK => 'Pièce d\'identité (verso)',
            self::TYPE_PROOF_OF_ADDRESS => 'Justificatif de domicile',
            self::TYPE_BUSINESS_DOCUMENT => 'Document d\'entreprise',
            self::TYPE_SELFIE => 'Selfie',
        ];
    }
}
