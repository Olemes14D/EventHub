<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class KycSubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'first_name',
        'last_name',
        'date_of_birth',
        'nationality',
        'phone',
        'address',
        'business_name',
        'business_registration_number',
        'business_type',
        'business_address',
        'identity_document_type',
        'identity_document_number',
        'documents',
        'status',
        'submitted_at',
        'reviewed_at',
        'reviewed_by',
        'rejection_reason',
        'admin_notes',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'reviewed_at' => 'datetime',
        'date_of_birth' => 'date',
        'documents' => 'array',
    ];

    /**
     * Relation avec l'utilisateur
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation avec l'admin qui a traité la demande
     */
    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * Scope pour les demandes en attente
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope pour les demandes approuvées
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope pour les demandes rejetées
     */
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    /**
     * Scope pour les demandes de ce mois
     */
    public function scopeThisMonth($query)
    {
        return $query->whereMonth('submitted_at', now()->month)
                    ->whereYear('submitted_at', now()->year);
    }

    /**
     * Accesseur pour le nom complet
     */
    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    /**
     * Accesseur pour le statut formaté
     */
    public function getStatusBadgeAttribute()
    {
        $badges = [
            'pending' => '<span class="badge badge-warning">En attente</span>',
            'approved' => '<span class="badge badge-success">Approuvé</span>',
            'rejected' => '<span class="badge badge-danger">Rejeté</span>',
        ];

        return $badges[$this->status] ?? '<span class="badge badge-secondary">Inconnu</span>';
    }

    /**
     * Accesseur pour le type formaté
     */
    public function getTypeFormattedAttribute()
    {
        return $this->type === 'individual' ? 'Particulier' : 'Entreprise';
    }

    /**
     * Accesseur pour l'âge calculé
     */
    public function getAgeAttribute()
    {
        return $this->date_of_birth ? $this->date_of_birth->age : null;
    }

    /**
     * Mutateur pour nettoyer le numéro de téléphone
     */
    public function setPhoneAttribute($value)
    {
        $this->attributes['phone'] = preg_replace('/[^+\d]/', '', $value);
    }

    /**
     * Mutateur pour nettoyer le numéro de document
     */
    public function setIdentityDocumentNumberAttribute($value)
    {
        $this->attributes['identity_document_number'] = strtoupper(trim($value));
    }

    /**
     * Mutateur pour nettoyer le numéro SIRET
     */
    public function setBusinessRegistrationNumberAttribute($value)
    {
        $this->attributes['business_registration_number'] = preg_replace('/[^\d]/', '', $value);
    }

    /**
     * Vérifier si la demande peut être modifiée
     */
    public function canBeModified()
    {
        return $this->status === 'rejected';
    }

    /**
     * Vérifier si la demande peut être traitée
     */
    public function canBeProcessed()
    {
        return $this->status === 'pending';
    }

    /**
     * Obtenir la liste des documents uploadés
     */
    public function getUploadedDocuments()
    {
        $documents = $this->documents ?? [];
        $result = [];

        $documentLabels = [
            'identity_front' => 'Recto pièce d\'identité',
            'identity_back' => 'Verso pièce d\'identité',
            'proof_of_address' => 'Justificatif de domicile',
            'business_document' => 'Document entreprise',
            'selfie' => 'Selfie',
        ];

        foreach ($documents as $key => $document) {
            if (isset($documentLabels[$key])) {
                $result[] = [
                    'key' => $key,
                    'label' => $documentLabels[$key],
                    'filename' => $document['original_name'] ?? 'Fichier inconnu',
                    'size' => $this->formatFileSize($document['size'] ?? 0),
                    'path' => $document['path'] ?? null,
                ];
            }
        }

        return $result;
    }

    /**
     * Formater la taille du fichier
     */
    private function formatFileSize($bytes)
    {
        if ($bytes == 0) return '0 Bytes';

        $k = 1024;
        $sizes = ['Bytes', 'KB', 'MB', 'GB'];
        $i = floor(log($bytes) / log($k));

        return round($bytes / pow($k, $i), 2) . ' ' . $sizes[$i];
    }

    /**
     * Obtenir le délai de traitement
     */
    public function getProcessingTimeAttribute()
    {
        if (!$this->reviewed_at) {
            return $this->submitted_at->diffForHumans();
        }

        $processingTime = $this->submitted_at->diffInBusinessDays($this->reviewed_at);
        return $processingTime . ' jour(s) ouvrés';
    }

    /**
     * Vérifier si la demande est expirée (plus de 30 jours sans traitement)
     */
    public function isExpired()
    {
        return $this->status === 'pending' &&
               $this->submitted_at->addDays(30)->isPast();
    }

    /**
     * Obtenir les statistiques par mois
     */
    public static function getMonthlyStats($year = null)
    {
        $year = $year ?? now()->year;

        return static::selectRaw('
            MONTH(submitted_at) as month,
            COUNT(*) as total,
            SUM(CASE WHEN status = "approved" THEN 1 ELSE 0 END) as approved,
            SUM(CASE WHEN status = "rejected" THEN 1 ELSE 0 END) as rejected,
            SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) as pending
        ')
        ->whereYear('submitted_at', $year)
        ->groupBy('month')
        ->orderBy('month')
        ->get();
    }

    /**
     * Boot method pour les événements du modèle
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($submission) {
            if (!$submission->submitted_at) {
                $submission->submitted_at = now();
            }
        });

        static::updating(function ($submission) {
            // Si le statut change vers approved ou rejected, enregistrer la date de révision
            if ($submission->isDirty('status') && in_array($submission->status, ['approved', 'rejected'])) {
                if (!$submission->reviewed_at) {
                    $submission->reviewed_at = now();
                }
                if (!$submission->reviewed_by) {
                    $submission->reviewed_by = auth()->id();
                }
            }
        });
    }
}
