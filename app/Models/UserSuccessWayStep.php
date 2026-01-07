<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserSuccessWayStep extends Model
{
    use SoftDeletes;
    protected $table = 'user_success_way_steps';
    protected $guarded = [];

    public static function columns(array $array = []) : array
    {
        $columns = [
            'user_success_ways_id',
            'success_way_steps_id',
            'self_target_id', // success way category
            'reward_id', // success way category
            'self_target_description',
            'reward_description',
            'status',
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    //protected $appends = ['show_status'];


//    public function getShowStatusAttribute()
//    {
//        return $this->status;
//        if(!empty($this->self_target_id) && !empty($this->reward_id)){
//            return 'DONE';
//        }
//        if(!empty($this->self_target_id) && !empty($this->reward_description)){
//            return 'DONE';
//        }
//        if(!empty($this->reward_id) && !empty($this->self_target_description)){
//            return 'DONE';
//        }
//        if(!empty($this->reward_description) && !empty($this->self_target_description)){
//            return 'DONE';
//        }

//    }

    public function userSuccessWay()
    {
        return $this->belongsTo(UserSuccessWay::class, 'user_success_ways_id');
    }

    public function successWayStep()
    {
        return $this->belongsTo(SuccessWayStep::class, 'success_way_steps_id');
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
