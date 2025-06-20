<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'event_id',
        'order_number',
        'total_amount',
        'currency',
        'status',
        'payment_method',
        'payment_id',
        'billing_address'
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'billing_address' => 'array'
    ];

    public function index()
    {
        // Récupérer les 5 dernières commandes
        $recentOrders = Order::latest()->take(5)->get();

        return view('organizer.orders.index', compact('recentOrders'));
    }
    /**
     * Boot du modèle pour générer automatiquement le numéro de commande
     */

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($order) {
            if (empty($order->order_number)) {
                $order->order_number = static::generateOrderNumber();
            }
        });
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
     * Relation avec les billets
     */
    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    /**
     * Relation avec les détails de commande (OrderItems)
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Scope pour commandes complétées
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope pour commandes en attente
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope pour commandes échouées
     */
    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    /**
     * Scope pour commandes remboursées
     */
    public function scopeRefunded($query)
    {
        return $query->where('status', 'refunded');
    }

    /**
     * Générer un numéro de commande unique
     */
    protected static function generateOrderNumber()
    {
        do {
            $orderNumber = 'ORD-' . date('Ymd') . '-' . strtoupper(Str::random(6));
        } while (static::where('order_number', $orderNumber)->exists());

        return $orderNumber;
    }

    /**
     * Calculer le nombre total de billets
     */
    public function getTotalTicketsAttribute()
    {
        return $this->tickets()->count();
    }

    /**
     * Calculer le nombre de billets par type
     */
    public function getTicketsByTypeAttribute()
    {
        return $this->tickets()
            ->with('ticketType')
            ->get()
            ->groupBy('ticket_type_id')
            ->map(function ($tickets) {
                return [
                    'type' => $tickets->first()->ticketType,
                    'count' => $tickets->count(),
                    'total_price' => $tickets->sum('price_paid')
                ];
            });
    }

    /**
     * Marquer la commande comme complétée
     */
    public function markAsCompleted($paymentId = null)
    {
        $this->update([
            'status' => 'completed',
            'payment_id' => $paymentId
        ]);

        // Générer les billets
        $this->generateTickets();

        return $this;
    }

    /**
     * Marquer la commande comme échouée
     */
    public function markAsFailed()
    {
        $this->update(['status' => 'failed']);
        return $this;
    }

    /**
     * Générer les billets pour cette commande
     */
    public function generateTickets()
    {
        foreach ($this->orderItems as $item) {
            for ($i = 0; $i < $item->quantity; $i++) {
                Ticket::create([
                    'order_id' => $this->id,
                    'ticket_type_id' => $item->ticket_type_id,
                    'user_id' => $this->user_id,
                    'event_id' => $this->event_id,
                    'price_paid' => $item->unit_price,
                    'holder_name' => $this->user->full_name,
                    'holder_email' => $this->user->email,
                    'status' => 'valid'
                ]);
            }
        }
    }

    /**
     * Calculer le montant total de la commande
     */
    public function calculateTotal()
    {
        $total = $this->orderItems->sum(function ($item) {
            return $item->quantity * $item->unit_price;
        });

        $this->update(['total_amount' => $total]);
        return $total;
    }

    /**
     * Vérifier si la commande peut être remboursée
     */
    public function canBeRefunded()
    {
        return $this->status === 'completed' &&
               $this->event->start_date > now()->addHours(24); // Remboursement possible jusqu'à 24h avant l'événement
    }

    /**
     * Rembourser la commande
     */
    public function refund()
    {
        if ($this->canBeRefunded()) {
            $this->update(['status' => 'refunded']);

            // Marquer tous les billets comme remboursés
            $this->tickets()->update(['status' => 'refunded']);

            return true;
        }
        return false;
    }

    /**
     * Obtenir le statut formaté
     */
    public function getStatusLabelAttribute()
    {
        $statuses = [
            'pending' => 'En attente',
            'completed' => 'Complétée',
            'failed' => 'Échouée',
            'refunded' => 'Remboursée'
        ];

        return $statuses[$this->status] ?? $this->status;
    }

    /**
     * Vérifier si la commande est complétée
     */
    public function isCompleted()
    {
        return $this->status === 'completed';
    }

    /**
     * Vérifier si la commande est en attente
     */
    public function isPending()
    {
        return $this->status === 'pending';
    }

    /**
     * Vérifier si la commande a échoué
     */
    public function isFailed()
    {
        return $this->status === 'failed';
    }

    /**
     * Vérifier si la commande est remboursée
     */
    public function isRefunded()
    {
        return $this->status === 'refunded';
    }
}
