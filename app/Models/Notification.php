<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'title',
        'message',
        'data',
        'is_read'
    ];

    protected $casts = [
        'data' => 'array',
        'is_read' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Relation avec l'utilisateur
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope pour les notifications non lues
     */
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    /**
     * Scope pour les notifications récentes
     */
    public function scopeRecent($query, $days = 7)
    {
        return $query->where('created_at', '>=', Carbon::now()->subDays($days));
    }

    /**
     * Marquer la notification comme lue
     */
    public function markAsRead()
    {
        $this->update(['is_read' => true]);
    }

    /**
     * Obtenir la couleur du type de notification pour l'affichage
     */
    public function getTypeColorAttribute(): string
    {
        $colors = [
            'event_created' => '#d4edda',
            'ticket_sold' => '#d1ecf1',
            'new_participant' => '#fff3cd',
            'payment_received' => '#d4edda',
            'event_reminder' => '#f8d7da',
            'system' => '#e2e3e5',
            'default' => '#e0e0e0'
        ];

        return $colors[$this->type] ?? $colors['default'];
    }

    /**
     * Obtenir l'icône du type de notification
     */
    public function getIconClassAttribute(): string
    {
        $icons = [
            'event_created' => 'fas fa-calendar-plus',
            'ticket_sold' => 'fas fa-ticket-alt',
            'new_participant' => 'fas fa-user-plus',
            'payment_received' => 'fas fa-euro-sign',
            'event_reminder' => 'fas fa-bell',
            'system' => 'fas fa-cog',
            'default' => 'fas fa-info-circle'
        ];

        return $icons[$this->type] ?? $icons['default'];
    }

    /**
     * Obtenir la couleur de l'icône
     */
    public function getIconColorAttribute(): string
    {
        $colors = [
            'event_created' => '#155724',
            'ticket_sold' => '#0c5460',
            'new_participant' => '#856404',
            'payment_received' => '#155724',
            'event_reminder' => '#721c24',
            'system' => '#383d41',
            'default' => '#333'
        ];

        return $colors[$this->type] ?? $colors['default'];
    }

    /**
     * Obtenir la couleur de fond de l'icône
     */
    public function getIconBgColorAttribute(): string
    {
        $colors = [
            'event_created' => '#26de81',
            'ticket_sold' => '#667eea',
            'new_participant' => '#ffc048',
            'payment_received' => '#26de81',
            'event_reminder' => '#fd79a8',
            'system' => '#6c757d',
            'default' => '#e0e0e0'
        ];

        return $colors[$this->type] ?? $colors['default'];
    }

    /**
     * Créer une notification pour un événement créé
     */
    public static function createEventNotification(int $userId, string $eventTitle, int $eventId): self
    {
        return self::create([
            'user_id' => $userId,
            'type' => 'event_created',
            'title' => 'Nouvel événement créé',
            'message' => "L'événement '{$eventTitle}' a été créé avec succès.",
            'data' => ['event_id' => $eventId],
            'is_read' => false
        ]);
    }

    /**
     * Créer une notification pour un billet vendu
     */
    public static function createTicketSoldNotification(int $userId, string $eventTitle, int $quantity = 1): self
    {
        $message = $quantity > 1
            ? "{$quantity} billets ont été vendus pour '{$eventTitle}'"
            : "Un billet a été vendu pour '{$eventTitle}'";

        return self::create([
            'user_id' => $userId,
            'type' => 'ticket_sold',
            'title' => 'Vente de billet',
            'message' => $message,
            'data' => ['quantity' => $quantity],
            'is_read' => false
        ]);
    }

    /**
     * Créer une notification pour un nouveau participant
     */
    public static function createNewParticipantNotification(int $userId, string $eventTitle, string $participantName): self
    {
        return self::create([
            'user_id' => $userId,
            'type' => 'new_participant',
            'title' => 'Nouveau participant',
            'message' => "{$participantName} s'est inscrit à '{$eventTitle}'",
            'data' => ['participant_name' => $participantName],
            'is_read' => false
        ]);
    }

    /**
     * Créer une notification pour un paiement reçu
     */
    public static function createPaymentNotification(int $userId, float $amount, string $currency = 'EUR'): self
    {
        return self::create([
            'user_id' => $userId,
            'type' => 'payment_received',
            'title' => 'Paiement reçu',
            'message' => "Paiement de {$amount} {$currency} reçu",
            'data' => ['amount' => $amount, 'currency' => $currency],
            'is_read' => false
        ]);
    }

    /**
     * Formater la date de création pour l'affichage
     */
    public function getFormattedDateAttribute(): string
    {
        return $this->created_at->diffForHumans();
    }
}
