<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Organizer extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'company_name',
        'description',
        'website',
        'phone',
        'address',
        'city',
        'country',
        'tax_number',
        'bank_details',
        'commission_rate',
        'status',
        'verified_at',
        'documents'
    ];

    protected $casts = [
        'verified_at' => 'datetime',
        'documents' => 'array',
        'bank_details' => 'array'
    ];

    /**
     * Relation avec l'utilisateur
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation avec les événements
     */
    public function events()
    {
        return $this->hasMany(Event::class);
    }

    /**
     * Événements publiés
     */
    public function publishedEvents()
    {
        return $this->events()->where('status', 'published');
    }

    /**
     * Événements à venir
     */
    public function upcomingEvents()
    {
        return $this->events()->where('start_date', '>', now());
    }

    /**
     * Scope pour organisateurs vérifiés
     */
    public function scopeVerified($query)
    {
        return $query->whereNotNull('verified_at');
    }

    /**
     * Scope pour organisateurs actifs
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Calculer le total des revenus
     */
    public function getTotalRevenueAttribute()
    {
        return $this->events()
            ->join('orders', 'events.id', '=', 'orders.event_id')
            ->where('orders.status', 'completed')
            ->sum('orders.total_amount');
    }

    /**
     * Calculer le nombre total de billets vendus
     */
    public function getTotalTicketsSoldAttribute()
    {
        return $this->events()
            ->join('tickets', 'events.id', '=', 'tickets.event_id')
            ->where('tickets.status', '!=', 'cancelled')
            ->count();
    }

    /**
     * Vérifier si l'organisateur est vérifié
     */
    public function isVerified()
    {
        return !is_null($this->verified_at);
    }

    /**
     * Vérifier si l'organisateur est actif
     */
    public function isActive()
    {
        return $this->status === 'active';
    }
}
