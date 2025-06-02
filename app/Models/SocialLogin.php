<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * 
 *
 * @property int $id
 * @property int $user_id
 * @property string $provider
 * @property string $provider_id
 * @property string $access_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SocialLogin newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SocialLogin newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SocialLogin query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SocialLogin whereAccessToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SocialLogin whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SocialLogin whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SocialLogin whereProvider($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SocialLogin whereProviderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SocialLogin whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SocialLogin whereUserId($value)
 * @mixin \Eloquent
 */
class SocialLogin extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'provider',
        'provider_id',
        'access_token',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
