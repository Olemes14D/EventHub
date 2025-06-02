<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'ticket_type_id',
        'user_id',
        'event_id',
        'ticket_number',
        'qr_code',
        'price_paid',
        'holder_name',
        'holder_email',
        'status',
        'checked_in_at'
    ];

    protected $casts = [
        'checked_in_at' => 'datetime',
        'price_paid' => 'decimal:2'
    ];

    /**
     * Boot du modèle pour générer automatiquement le numéro de billet
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($ticket) {
            if (empty($ticket->ticket_number)) {
                $ticket->ticket_number = static::generateTicketNumber();
            }
            if (empty($ticket->qr_code)) {
                $ticket->qr_code = static::generateQRCode($ticket);
            }
        });
    }

    /**
     * Relation avec la commande
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Relation avec le type de billet
     */
    public function ticketType()
    {
        return $this->belongsTo(TicketType::class);
    }

    /**
     * Relation avec l'utilisateur
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation avec l'événement
     */
    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Scope pour billets valides
     */
    public function scopeValid($query)
    {
        return $query->where('status', 'valid');
    }

    /**
     * Scope pour billets utilisés
     */
    public function scopeUsed($query)
    {
        return $query->where('status', 'used');
    }

    /**
     * Scope pour billets non annulés
     */
    public function scopeNotCancelled($query)
    {
        return $query->where('status', '!=', 'cancelled');
    }

    /**
     * Générer un numéro de billet unique
     */
    protected static function generateTicketNumber()
    {
        do {
            $ticketNumber = 'TKT-' . strtoupper(Str::random(8));
        } while (static::where('ticket_number', $ticketNumber)->exists());

        return $ticketNumber;
    }

    /**
     * Générer un code QR unique
     */
    protected static function generateQRCode($ticket)
    {
        $data = [
            'ticket_id' => $ticket->id ?? 'temp',
            'event_id' => $ticket->event_id,
            'user_id' => $ticket->user_id,
            'timestamp' => now()->timestamp
        ];

        return base64_encode(json_encode($data));
    }

    /**
     * Vérifier si le billet peut être utilisé
     */
    public function canBeUsed()
    {
        return $this->status === 'valid' &&
               $this->event->start_date <= now() &&
               $this->event->end_date >= now();
    }

    /**
     * Marquer le billet comme utilisé (check-in)
     */
    public function checkIn()
    {
        if ($this->canBeUsed()) {
            $this->update([
                'status' => 'used',
                'checked_in_at' => now()
            ]);
            return true;
        }
        return false;
    }

    /**
     * Annuler le billet
     */
    public function cancel()
    {
        if ($this->status === 'valid') {
            $this->update(['status' => 'cancelled']);
            return true;
        }
        return false;
    }

    /**
     * Rembourser le billet
     */
    public function refund()
    {
        if (in_array($this->status, ['valid', 'used'])) {
            $this->update(['status' => 'refunded']);
            return true;
        }
        return false;
    }

    /**
     * Générer l'URL du QR code pour l'affichage
     */
    public function getQrCodeUrlAttribute()
    {
        // Utiliser une bibliothèque comme SimpleSoftwareIO/simple-qrcode
        // return 'data:image/svg+xml;base64,' . base64_encode(QrCode::format('svg')->size(200)->generate($this->qr_code));
        return route('ticket.verify', ['qr_code' => $this->qr_code]);
    }

    /**
     * Vérifier si le billet est valide
     */
    public function isValid()
    {
        return $this->status === 'valid';
    }

    /**
     * Vérifier si le billet a été utilisé
     */
    public function isUsed()
    {
        return $this->status === 'used';
    }

    /**
     * Vérifier si le billet a été annulé
     */
    public function isCancelled()
    {
        return $this->status === 'cancelled';
    }
}
