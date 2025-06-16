<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Carbon\Carbon;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'reporter_id',
        'reported_type',
        'reported_id',
        'reason',
        'description',
        'status',
        'admin_notes'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Types de contenu signalable
     */
    const REPORTED_TYPES = [
        'event' => 'Événement',
        'user' => 'Utilisateur',
        'message' => 'Message'
    ];

    /**
     * Statuts possibles d'un signalement
     */
    const STATUSES = [
        'pending' => 'En attente',
        'reviewed' => 'Examiné',
        'resolved' => 'Résolu'
    ];

    /**
     * Raisons de signalement courantes
     */
    const REASONS = [
        'inappropriate_content' => 'Contenu inapproprié',
        'spam' => 'Spam',
        'harassment' => 'Harcèlement',
        'fake_event' => 'Événement frauduleux',
        'copyright' => 'Violation de droits d\'auteur',
        'violence' => 'Violence ou menaces',
        'hate_speech' => 'Discours de haine',
        'other' => 'Autre'
    ];

    /**
     * Relation avec l'utilisateur qui signale
     */
    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    /**
     * Relation polymorphique avec l'élément signalé
     */
    public function reported(): MorphTo
    {
        return $this->morphTo('reported', 'reported_type', 'reported_id');
    }

    /**
     * Obtenir l'événement signalé (si c'est un événement)
     */
    public function reportedEvent(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'reported_id')
                    ->where('reported_type', 'event');
    }

    /**
     * Obtenir l'utilisateur signalé (si c'est un utilisateur)
     */
    public function reportedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_id')
                    ->where('reported_type', 'user');
    }

    /**
     * Obtenir le message signalé (si c'est un message)
     */
    public function reportedMessage(): BelongsTo
    {
        return $this->belongsTo(Message::class, 'reported_id')
                    ->where('reported_type', 'message');
    }

    /**
     * Scope pour les signalements en attente
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope pour les signalements examinés
     */
    public function scopeReviewed($query)
    {
        return $query->where('status', 'reviewed');
    }

    /**
     * Scope pour les signalements résolus
     */
    public function scopeResolved($query)
    {
        return $query->where('status', 'resolved');
    }

    /**
     * Scope pour les signalements récents
     */
    public function scopeRecent($query, $days = 30)
    {
        return $query->where('created_at', '>=', Carbon::now()->subDays($days));
    }

    /**
     * Scope pour filtrer par type de contenu signalé
     */
    public function scopeOfType($query, string $type)
    {
        return $query->where('reported_type', $type);
    }

    /**
     * Marquer le signalement comme examiné
     */
    public function markAsReviewed(string $adminNotes = null): bool
    {
        return $this->update([
            'status' => 'reviewed',
            'admin_notes' => $adminNotes
        ]);
    }

    /**
     * Marquer le signalement comme résolu
     */
    public function markAsResolved(string $adminNotes = null): bool
    {
        return $this->update([
            'status' => 'resolved',
            'admin_notes' => $adminNotes
        ]);
    }

    /**
     * Obtenir le libellé du type signalé
     */
    public function getReportedTypeNameAttribute(): string
    {
        return self::REPORTED_TYPES[$this->reported_type] ?? 'Inconnu';
    }

    /**
     * Obtenir le libellé du statut
     */
    public function getStatusNameAttribute(): string
    {
        return self::STATUSES[$this->status] ?? 'Inconnu';
    }

    /**
     * Obtenir le libellé de la raison
     */
    public function getReasonNameAttribute(): string
    {
        return self::REASONS[$this->reason] ?? $this->reason;
    }

    /**
     * Obtenir la couleur du statut pour l'affichage
     */
    public function getStatusColorAttribute(): string
    {
        $colors = [
            'pending' => '#ffc048',
            'reviewed' => '#667eea',
            'resolved' => '#26de81'
        ];

        return $colors[$this->status] ?? '#6c757d';
    }

    /**
     * Obtenir l'icône du statut
     */
    public function getStatusIconAttribute(): string
    {
        $icons = [
            'pending' => 'fas fa-clock',
            'reviewed' => 'fas fa-eye',
            'resolved' => 'fas fa-check-circle'
        ];

        return $icons[$this->status] ?? 'fas fa-question-circle';
    }

    /**
     * Obtenir la priorité du signalement basée sur la raison
     */
    public function getPriorityAttribute(): string
    {
        $highPriority = ['harassment', 'violence', 'hate_speech'];
        $mediumPriority = ['fake_event', 'inappropriate_content'];

        if (in_array($this->reason, $highPriority)) {
            return 'high';
        } elseif (in_array($this->reason, $mediumPriority)) {
            return 'medium';
        }

        return 'low';
    }

    /**
     * Obtenir la couleur de la priorité
     */
    public function getPriorityColorAttribute(): string
    {
        $colors = [
            'high' => '#dc3545',
            'medium' => '#ffc107',
            'low' => '#28a745'
        ];

        return $colors[$this->priority] ?? '#6c757d';
    }

    /**
     * Créer un nouveau signalement
     */
    public static function createReport(
        int $reporterId,
        string $reportedType,
        int $reportedId,
        string $reason,
        string $description = null
    ): self {
        return self::create([
            'reporter_id' => $reporterId,
            'reported_type' => $reportedType,
            'reported_id' => $reportedId,
            'reason' => $reason,
            'description' => $description,
            'status' => 'pending'
        ]);
    }

    /**
     * Obtenir les statistiques des signalements
     */
    public static function getStats(): array
    {
        return [
            'total' => self::count(),
            'pending' => self::pending()->count(),
            'reviewed' => self::reviewed()->count(),
            'resolved' => self::resolved()->count(),
            'recent' => self::recent(7)->count()
        ];
    }

    /**
     * Obtenir les signalements par type
     */
    public static function getByType(): array
    {
        $stats = [];
        foreach (self::REPORTED_TYPES as $type => $name) {
            $stats[$type] = [
                'name' => $name,
                'count' => self::ofType($type)->count(),
                'pending' => self::ofType($type)->pending()->count()
            ];
        }
        return $stats;
    }

    /**
     * Formater la date de création pour l'affichage
     */
    public function getFormattedDateAttribute(): string
    {
        return $this->created_at->format('d/m/Y à H:i');
    }

    /**
     * Obtenir un résumé du signalement
     */
    public function getSummaryAttribute(): string
    {
        $reportedName = '';

        switch ($this->reported_type) {
            case 'event':
                $event = $this->reportedEvent;
                $reportedName = $event ? $event->title : 'Événement supprimé';
                break;
            case 'user':
                $user = $this->reportedUser;
                $reportedName = $user ? $user->first_name . ' ' . $user->last_name : 'Utilisateur supprimé';
                break;
            case 'message':
                $message = $this->reportedMessage;
                $reportedName = $message ? substr($message->content, 0, 50) . '...' : 'Message supprimé';
                break;
        }

        return "Signalement de {$this->reported_type_name} : {$reportedName}";
    }
}
