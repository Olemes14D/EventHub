<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\DB;

/**
 * @property int $id
 * @property int $organizer_id
 * @property string $title
 * @property string $description
 * @property string $short_description
 * @property int $category_id
 * @property \Illuminate\Support\Carbon $start_date
 * @property \Illuminate\Support\Carbon $end_date
 * @property string $timezone
 * @property string $venue_type
 * @property string|null $venue_name
 * @property string|null $venue_address
 * @property string|null $venue_city
 * @property string|null $venue_country
 * @property string|null $latitude
 * @property string|null $longitude
 * @property int|null $max_capacity
 * @property bool $is_recurring
 * @property array<array-key, mixed>|null $recurrence_pattern
 * @property string|null $livestream_url
 * @property string|null $cover_image
 * @property array<array-key, mixed>|null $gallery
 * @property string $status
 * @property string $visibility
 * @property \Illuminate\Support\Carbon|null $registration_deadline
 * @property array<array-key, mixed>|null $tags
 * @property bool $featured
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Category $category
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $favoritedBy
 * @property-read int|null $favorited_by_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\EventFavorite> $favorites
 * @property-read int|null $favorites_count
 * @property-read mixed $available_tickets
 * @property-read mixed $is_favorited
 * @property-read mixed $max_price
 * @property-read mixed $min_price
 * @property-read \App\Models\User $organizer
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TicketType> $ticketTypes
 * @property-read int|null $ticket_types_count
 * @method static Builder<static>|Event featured()
 * @method static Builder<static>|Event newModelQuery()
 * @method static Builder<static>|Event newQuery()
 * @method static Builder<static>|Event public()
 * @method static Builder<static>|Event published()
 * @method static Builder<static>|Event query()
 * @method static Builder<static>|Event upcoming()
 * @method static Builder<static>|Event whereCategoryId($value)
 * @method static Builder<static>|Event whereCoverImage($value)
 * @method static Builder<static>|Event whereCreatedAt($value)
 * @method static Builder<static>|Event whereDescription($value)
 * @method static Builder<static>|Event whereEndDate($value)
 * @method static Builder<static>|Event whereFeatured($value)
 * @method static Builder<static>|Event whereGallery($value)
 * @method static Builder<static>|Event whereId($value)
 * @method static Builder<static>|Event whereIsRecurring($value)
 * @method static Builder<static>|Event whereLatitude($value)
 * @method static Builder<static>|Event whereLivestreamUrl($value)
 * @method static Builder<static>|Event whereLongitude($value)
 * @method static Builder<static>|Event whereMaxCapacity($value)
 * @method static Builder<static>|Event whereOrganizerId($value)
 * @method static Builder<static>|Event whereRecurrencePattern($value)
 * @method static Builder<static>|Event whereRegistrationDeadline($value)
 * @method static Builder<static>|Event whereShortDescription($value)
 * @method static Builder<static>|Event whereStartDate($value)
 * @method static Builder<static>|Event whereStatus($value)
 * @method static Builder<static>|Event whereTags($value)
 * @method static Builder<static>|Event whereTimezone($value)
 * @method static Builder<static>|Event whereTitle($value)
 * @method static Builder<static>|Event whereUpdatedAt($value)
 * @method static Builder<static>|Event whereVenueAddress($value)
 * @method static Builder<static>|Event whereVenueCity($value)
 * @method static Builder<static>|Event whereVenueCountry($value)
 * @method static Builder<static>|Event whereVenueName($value)
 * @method static Builder<static>|Event whereVenueType($value)
 * @method static Builder<static>|Event whereVisibility($value)
 * @mixin \Eloquent
 */
class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'organizer_id',
        'title',
        'description',
        'short_description',
        'category_id',
        'start_date',
        'end_date',
        'timezone',
        'venue_type',
        'venue_name',
        'venue_address',
        'venue_city',
        'venue_country',
        'latitude',
        'longitude',
        'max_capacity',
        'is_recurring',
        'recurrence_pattern',
        'livestream_url',
        'cover_image',
        'gallery',
        'status',
        'visibility',
        'registration_deadline',
        'tags',
        'featured'
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'registration_deadline' => 'datetime', // ERREUR CORRIGÉE: était dupliqué
        'recurrence_pattern' => 'array',
        'gallery' => 'array',
        'tags' => 'array',
        'is_recurring' => 'boolean',
        'featured' => 'boolean',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    // Relations
    public function organizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'organizer_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function ticketTypes(): HasMany
    {
        return $this->hasMany(TicketType::class);
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(EventFavorite::class);
    }

    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'event_favorites');
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    /**
     * Relation avec les commandes
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Relation avec les vues d'événements
     */
    public function eventViews(): HasMany
    {
        return $this->hasMany(EventView::class);
    }

    /**
     * Relation avec l'équipe d'événement
     */
    public function eventTeam(): HasMany
    {
        return $this->hasMany(EventTeam::class);
    }
    public function team()
    {
        return $this->belongsToMany(User::class, 'event_user')->withPivot('role')->withTimestamps();
    }

    public function getTagsAttribute($value)
        {
            $decoded = json_decode($value, true);
            return is_array($decoded) ? $decoded : [];
        }


    // Scopes
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function scopePublic(Builder $query): Builder
    {
        return $query->where('visibility', 'public');
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('featured', true);
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('start_date', '>=', now());
    }

    /**
     * Scope pour les événements populaires (les plus vus)
     */
    public function scopePopular(Builder $query, int $limit = 8): Builder
    {
        return $query->select('events.*')
            ->withCount('eventViews')
            ->published()
            ->public()
            ->upcoming()
            ->orderBy('event_views_count', 'desc')
            ->limit($limit);
    }

    // Accessors
    public function getMinPriceAttribute()
    {
        $minPrice = $this->ticketTypes()->where('status', 'active')->min('price');
        return $minPrice ?? 0;
    }

    public function getMaxPriceAttribute()
    {
        $maxPrice = $this->ticketTypes()->where('status', 'active')->max('price');
        return $maxPrice ?? 0;
    }

    public function getAvailableTicketsAttribute(): int
    {
        return $this->ticketTypes()
            ->where('status', 'active')
            ->get()
            ->sum(function($ticketType) {
                return $ticketType->quantity_available - $ticketType->quantity_sold;
            });
    }

    public function getIsFavoritedAttribute(): bool
    {
        if (!auth()->check()) {
            return false;
        }

        return $this->favorites()
            ->where('user_id', auth()->id())
            ->exists();
    }

    /**
     * Vérifier si l'événement est complet
     */
    public function getIsFullAttribute(): bool
    {
        if (!$this->max_capacity) {
            return false;
        }

        $totalSold = $this->ticketTypes()->sum('quantity_sold');
        return $totalSold >= $this->max_capacity;
    }

    /**
     * Obtenir le statut de l'événement
     */
    public function getEventStatusAttribute(): string
    {
        if ($this->status === 'cancelled') {
            return 'cancelled';
        }

        if ($this->end_date < now()) {
            return 'completed';
        }

        if ($this->start_date <= now() && $this->end_date >= now()) {
            return 'ongoing';
        }

        if ($this->start_date > now()) {
            return 'upcoming';
        }

        return 'unknown';
    }

    // Méthodes statiques pour les événements populaires

    /**
     * Méthode statique pour récupérer les événements les plus populaires
     */
    public static function getMostPopular(int $limit = 8)
    {
        return static::select('events.*')
            ->withCount('eventViews')
            ->where('status', 'published')
            ->where('visibility', 'public')
            ->where('start_date', '>', now())
            ->orderBy('event_views_count', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Méthode alternative avec sous-requête pour éviter le problème GROUP BY
     * SOLUTION RECOMMANDÉE pour résoudre l'erreur SQL
     */
    public static function getPopularEvents(int $limit = 8)
    {
        try {
            // Récupérer les IDs des événements les plus vus
            $popularEventIds = DB::table('event_views')
                ->select('event_id', DB::raw('COUNT(*) as views_count'))
                ->groupBy('event_id')
                ->orderBy('views_count', 'desc')
                ->limit($limit * 2) // Prendre plus d'IDs pour filtrer ensuite
                ->pluck('event_id');

            if ($popularEventIds->isEmpty()) {
                // Si aucune vue n'existe, retourner les événements récents
                return static::where('status', 'published')
                    ->where('visibility', 'public')
                    ->where('start_date', '>', now())
                    ->with(['category', 'organizer', 'ticketTypes'])
                    ->latest('created_at')
                    ->limit($limit)
                    ->get();
            }

            // Récupérer les événements complets avec leurs relations
            return static::whereIn('id', $popularEventIds)
                ->where('status', 'published')
                ->where('visibility', 'public')
                ->where('start_date', '>', now())
                ->with(['category', 'organizer', 'ticketTypes'])
                ->withCount('eventViews')
                ->get()
                ->sortByDesc('event_views_count')
                ->take($limit)
                ->values(); // ERREUR CORRIGÉE: ajout de values() pour réindexer la collection

        } catch (\Exception $e) {
            // En cas d'erreur, retourner les événements récents
            return static::where('status', 'published')
                ->where('visibility', 'public')
                ->where('start_date', '>', now())
                ->with(['category', 'organizer', 'ticketTypes'])
                ->latest('created_at')
                ->limit($limit)
                ->get();
        }
    }

    /**
     * Méthode pour enregistrer une vue sur un événement
     */
    public function recordView(?int $userId = null, ?string $ipAddress = null, ?string $userAgent = null, ?string $referrer = null): bool
    {
        try {
            // Éviter les vues multiples du même utilisateur/IP dans les 24h
            $existingView = $this->eventViews()
                ->where(function($query) use ($userId, $ipAddress) {
                    if ($userId) {
                        $query->where('user_id', $userId);
                    } elseif ($ipAddress) {
                        $query->where('ip_address', $ipAddress);
                    }
                })
                ->where('viewed_at', '>', now()->subDay())
                ->first();

            if (!$existingView) {
                $this->eventViews()->create([
                    'user_id' => $userId,
                    'ip_address' => $ipAddress,
                    'user_agent' => $userAgent,
                    'referrer' => $referrer,
                    'viewed_at' => now(),
                ]);
                return true;
            }

            return false;
        } catch (\Exception $e) {
            // Log l'erreur si nécessaire
            \Log::error('Erreur lors de l\'enregistrement de la vue: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Vérifier si l'utilisateur peut s'inscrire à l'événement
     */
    public function canUserRegister(?int $userId = null): bool
    {
        // Vérifier si l'événement est publié et public
        if ($this->status !== 'published' || $this->visibility !== 'public') {
            return false;
        }

        // Vérifier si la date limite d'inscription n'est pas dépassée
        if ($this->registration_deadline && $this->registration_deadline < now()) {
            return false;
        }

        // Vérifier si l'événement n'a pas commencé
        if ($this->start_date <= now()) {
            return false;
        }

        // Vérifier s'il reste des billets disponibles
        if ($this->available_tickets <= 0) {
            return false;
        }

        // Si un utilisateur est spécifié, vérifier s'il n'est pas déjà inscrit
        if ($userId) {
            $existingOrder = $this->orders()
                ->where('user_id', $userId)
                ->where('status', 'completed')
                ->exists();

            if ($existingOrder) {
                return false;
            }
        }

        return true;
    }

    /**
     * Obtenir les événements similaires
     */
    public function getSimilarEvents(int $limit = 4)
    {
        return static::where('id', '!=', $this->id)
            ->where('category_id', $this->category_id)
            ->where('status', 'published')
            ->where('visibility', 'public')
            ->where('start_date', '>', now())
            ->with(['category', 'organizer', 'ticketTypes'])
            ->limit($limit)
            ->get();
    }

    public function views()
    {
        return $this->hasMany(\App\Models\EventView::class);
    }
}
