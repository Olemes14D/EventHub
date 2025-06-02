<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * 
 *
 * @property int $id
 * @property int $user_id
 * @property int $points
 * @property string $action_type
 * @property int|null $reference_id
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LoyaltyPoint newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LoyaltyPoint newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LoyaltyPoint query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LoyaltyPoint whereActionType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LoyaltyPoint whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LoyaltyPoint whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LoyaltyPoint whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LoyaltyPoint wherePoints($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LoyaltyPoint whereReferenceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LoyaltyPoint whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LoyaltyPoint whereUserId($value)
 * @mixin \Eloquent
 */
class LoyaltyPoint extends Model
{
    //
}
