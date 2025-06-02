<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * 
 *
 * @property int $id
 * @property int $user_id
 * @property int $reward_id
 * @property string|null $redeemed_at
 * @property string|null $used_at
 * @property string $status
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserReward newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserReward newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserReward query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserReward whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserReward whereRedeemedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserReward whereRewardId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserReward whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserReward whereUsedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserReward whereUserId($value)
 * @mixin \Eloquent
 */
class UserReward extends Model
{
    //
}
