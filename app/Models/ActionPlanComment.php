<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActionPlanComment extends Model
{
    protected $table = 'action_plan_comments';

    public $timestamps = true;

    public $fillable = [
        'action_plan_id',
        'user_id',
        'content',
    ];
    public static function columns() : array
    {
        $columns = [
            'user_id',
            'action_plan_id',
            'content',
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    public $appends = ['show_created_at','show_updated_at','show_updated_at_jalali'];



    /**
     * Get the 'created at' timestamp formatted according to user preferences.
     *
     * @return string
     */
    public function getShowCreatedAtAttribute()
    {
        return changeDateFormat($this->created_at, UserCustomFormat() . ' - H:i');
    }

    /**
     * Get the 'created at' timestamp formatted according to user preferences.
     *
     * @return string
     */
    public function getShowUpdatedAtAttribute()
    {
        if(!empty($this->updated_at)){
            return Carbon::parse($this->updated_at)->timezone('Asia/Tehran')->format('Y/m/d H:i');
        }
        return null;
    }
    /**
     * Get the 'created at' timestamp formatted according to user preferences.
     *
     * @return string
     */
    public function getShowUpdatedAtJalaliAttribute()
    {
        if(!empty($this->updated_at)){
            return ConvertDateMiladiToJalali(Carbon::parse($this->updated_at)->timezone('Asia/Tehran')->format('Y/m/d H:i'),'Y/m/d H:i');
        }
        return null;
    }

    /**
     * @return BelongsTo
     */
    public function actionPlan() : BelongsTo
    {
        return $this->belongsTo(ActionPlan::class, 'action_plan_id');
    }


    /**
     * @return BelongsTo
     */
    public function user() : BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
