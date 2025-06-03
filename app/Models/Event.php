<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

/**
 *
 *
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
        'registration_deadline' => 'datetime',
        'recurrence_pattern' => 'array',
        'gallery' => 'array',
        'tags' => 'array',
        'is_recurring' => 'boolean',
        'featured' => 'boolean',
        'registration_deadline' => 'datetime',
        'recurrence_pattern' => 'array',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    // Relations
    public function organizer()
    {
        return $this->belongsTo(User::class, 'organizer_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function ticketTypes()
    {
        return $this->hasMany(TicketType::class);
    }

    public function favorites()
    {
        return $this->hasMany(EventFavorite::class);
    }

    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'event_favorites');
    }

    // Scopes
    public function scopePublished(Builder $query)
    {
        return $query->where('status', 'published');
    }

    public function scopePublic(Builder $query)
    {
        return $query->where('visibility', 'public');
    }

    public function scopeFeatured(Builder $query)
    {
        return $query->where('featured', true);
    }

    public function scopeUpcoming(Builder $query)
    {
        return $query->where('start_date', '>=', now());
    }

    // Accessors
    public function getMinPriceAttribute()
    {
        return $this->ticketTypes()->min('price') ?? 0;
    }

    public function getMaxPriceAttribute()
    {
        return $this->ticketTypes()->max('price') ?? 0;
    }

    public function getAvailableTicketsAttribute()
    {
        return $this->ticketTypes()->sum('quantity_available') - $this->ticketTypes()->sum('quantity_sold');
    }

    public function getIsFavoritedAttribute()
    {
        /** @var \Illuminate\Contracts\Auth\Guard $auth */
        $auth = auth();

        if (!$auth->check()) {
            return false;
        }

        return $this->favorites()->where('user_id', $auth->id())->exists();
    }
}
