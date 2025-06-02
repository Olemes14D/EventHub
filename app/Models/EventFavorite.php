<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * 
 *
 * @property int $id
 * @property int $user_id
 * @property int $event_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Event $event
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EventFavorite newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EventFavorite newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EventFavorite query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EventFavorite whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EventFavorite whereEventId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EventFavorite whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EventFavorite whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EventFavorite whereUserId($value)
 * @mixin \Eloquent
 */
class EventFavorite extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'event_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
