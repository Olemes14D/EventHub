<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketType extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'name',
        'description',
        'price',
        'currency',
        'quantity_available',
        'quantity_sold',
        'sale_start_date',
        'sale_end_date',
        'min_quantity_per_order',
        'max_quantity_per_order',
        'access_type',
        'status'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'sale_start_date' => 'datetime',
        'sale_end_date' => 'datetime'
    ];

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
     * Relation avec les éléments de commande
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Scope pour types de billets actifs
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope pour types de billets disponibles à la vente
     */
    public function scopeAvailableForSale($query)
    {
        return $query->where('status', 'active')
                    ->where('sale_start_date', '<=', now())
                    ->where('sale_end_date', '>=', now())
                    ->whereRaw('quantity_sold < quantity_available');
    }

    /**
     * Calculer les billets restants
     */
    public function getRemainingTicketsAttribute()
    {
        return $this->quantity_available - $this->quantity_sold;
    }

    /**
     * Vérifier si le type de billet est disponible
     */
    public function isAvailable($quantity = 1)
    {
        return $this->status === 'active' &&
               $this->sale_start_date <= now() &&
               $this->sale_end_date >= now() &&
               $this->remaining_tickets >= $quantity;
    }

    /**
     * Vérifier si les ventes ont commencé
     */
    public function salesStarted()
    {
        return $this->sale_start_date <= now();
    }

    /**
     * Vérifier si les ventes sont terminées
     */
    public function salesEnded()
    {
        return $this->sale_end_date < now();
    }

    /**
     * Vérifier si épuisé
     */
    public function isSoldOut()
    {
        return $this->quantity_sold >= $this->quantity_available;
    }

    /**
     * Réserver des billets (incrementer quantity_sold)
     */
    public function reserveTickets($quantity)
    {
        if ($this->isAvailable($quantity)) {
            $this->increment('quantity_sold', $quantity);

            // Marquer comme épuisé si nécessaire
            if ($this->isSoldOut()) {
                $this->update(['status' => 'sold_out']);
            }

            return true;
        }
        return false;
    }

    /**
     * Libérer des billets (décrémenter quantity_sold)
     */
    public function releaseTickets($quantity)
    {
        $this->decrement('quantity_sold', $quantity);

        // Réactiver si ce n'était marqué épuisé que pour quantité
        if ($this->status === 'sold_out' && !$this->isSoldOut()) {
            $this->update(['status' => 'active']);
        }
    }

    /**
     * Obtenir le pourcentage de vente
     */
    public function getSalesPercentageAttribute()
    {
        if ($this->quantity_available == 0) {
            return 0;
        }
        return round(($this->quantity_sold / $this->quantity_available) * 100, 2);
    }

    /**
     * Formater le prix avec la devise
     */
    public function getFormattedPriceAttribute()
    {
        return number_format($this->price, 2) . ' ' . strtoupper($this->currency);
    }
}
