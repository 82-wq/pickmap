<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserSuccessWay extends Model
{
    use SoftDeletes;
    protected $table = 'user_success_ways';
    protected $guarded = [];


    public static function columns(array $array = []) : array
    {
        $columns = [
            'user_id',
            'apply_id',
            'success_ways_id',
            'started_at',
            'finished_at',

            'self_target_id', // success way category
            'reward_id', // success way category
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user() : BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function successWay() : BelongsTo
    {
        return $this->belongsTo(SuccessWay::class, 'success_ways_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function userSuccessWayStep() : HasMany
    {
        return $this->hasMany(UserSuccessWayStep::class, 'user_success_ways_id');
    }

    /**
     * @return BelongsTo
     */
    public function selfTarget() : BelongsTo
    {
        return $this->belongsTo(SuccessWayCategory::class, 'self_target_id');
    }

    /**
     * @return BelongsTo
     */
    public function reward() : BelongsTo
    {
        return $this->belongsTo(SuccessWayCategory::class, 'reward_id');
    }
}
