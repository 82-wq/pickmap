<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\ApplyLabelDuration
 *
 * @property int $id
 * @property int $operator_id
 * @property int $label_id
 * @property int $apply_id
 * @property int|null $step_duration_by_apply
 * @property string|null $end_date
 * @property int|null $extends_date
 * @property string|null $final_end_date
 * @property string|null $who_request_extra_date
 * @property string|null $reason
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $exit_date
 * @property int|null $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Apply|null $apply
 * @property-read mixed $days_in_step
 * @property-read mixed $number_of_past_days
 * @property-read mixed $remaining_days
 * @property-read mixed $show_created_at
 * @property-read mixed $show_created_at_jalali
 * @property-read mixed $show_exit_date
 * @property-read mixed $show_final_end_date_jalali
 * @property-read mixed $show_updated_at
 * @property-read mixed $show_updated_at_jalali
 * @property-read \App\Models\Label|null $label
 * @property-read \App\Models\User|null $operator
 * @property-read \App\Models\User|null $user
 * @method static \Database\Factories\ApplyLabelDurationFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyLabelDuration newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyLabelDuration newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyLabelDuration query()
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyLabelDuration whereApplyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyLabelDuration whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyLabelDuration whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyLabelDuration whereEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyLabelDuration whereExitDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyLabelDuration whereExtendsDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyLabelDuration whereFinalEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyLabelDuration whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyLabelDuration whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyLabelDuration whereLabelId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyLabelDuration whereOperatorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyLabelDuration whereReason($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyLabelDuration whereStepDurationByApply($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyLabelDuration whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyLabelDuration whereWhoRequestExtraDate($value)
 * @mixin \Eloquent
 */
class ApplyLabelDuration extends Model
{
    use HasFactory;
    protected $guarded = [];

    public static function columns(array $array = [])
    {
        $columns = [
            'operator_id',
            'label_id',
            'apply_id',
            'step_duration_by_apply',
            'end_date',
            'extends_date',
            'final_end_date',
            'who_request_extra_date',
            'reason',
            'description',
            'exit_date',
            'is_active',
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }


    public $with = ['operator', 'apply', 'label'];

    protected $casts = [
        'created_at' => 'date:Y-m-d',
        'updated_at' => 'date:Y-m-d',
        'exit_date' => 'date:Y-m-d',
    ];

    public $appends = [
        'show_exit_date',
        'show_created_at',
        'show_created_at_jalali',
        'show_updated_at',
        'show_updated_at_jalali',
        'show_final_end_date_jalali',
        'remaining_days',
        'number_of_past_days',
        'days_in_step',
    ];



    public function getShowExitDateAttribute()
    {
        return !empty($this->exit_date) ? changeDateFormat($this->exit_date, UserCustomFormat()) : null;
    }

    public function getNumberOfPastDaysAttribute()
    {
        if($this->created_at != null){
            $created_at = Carbon::parse($this->created_at);
            if(!empty($this->exit_date)){
                $currentDate = Carbon::parse($this->exit_date);
            }else{
                $currentDate = Carbon::now();
            }
            $days = $currentDate->diffInDays($created_at, true);
            return round($days);
        }
        return 0;
    }

    public function getDaysInStepAttribute()
    {
        if(!empty($this->final_end_date)){
            if(!empty($this->exit_date)){
                $exit_date =  Carbon::parse($this->exit_date);
            }else{
                $exit_date = Carbon::now();
            }
            $created_at =  Carbon::parse($this->created_at);
            $days = $created_at->diffInDays($exit_date,true);
            return round($days);
        }
        return 0;
    }
    public function getRemainingDaysAttribute()
    {
        if($this->final_end_date != null){
            $date = Carbon::createFromFormat('Y-m-d', $this->final_end_date);
            $currentDate = Carbon::now();
            $days = $currentDate->diffInDays($date);
            return round($days);
        }
        return 0;
    }

    public function getShowCreatedAtAttribute()
    {
        return changeDateFormat($this->created_at, UserCustomFormat());
    }

    public function getShowFinalEndDateJalaliAttribute()
    {
        return $this->final_end_date ? date_to_jdate($this->final_end_date,false,'Y/m/d') : null;
    }
    public function getShowCreatedAtJalaliAttribute()
    {
        return date_to_jdate($this->created_at,false,'Y/m/d');
    }

    public function getShowUpdatedAtAttribute()
    {
        return changeDateFormat($this->updated_at, UserCustomFormat());
    }


    public function getShowUpdatedAtJalaliAttribute()
    {
        return date_to_jdate($this->updated_at, false,'Y/m/d');
    }

    public function operator()
    {
        return $this->belongsTo(User::class, 'operator_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'operator_id');
    }

    public function apply()
    {
        return $this->belongsTo(Apply::class, 'apply_id');
    }

    public function label()
    {
        return $this->belongsTo(Label::class,'label_id');
    }


    /**
     * Scope a query to only include popular users.
     *
     * @param string $keyword
     * @param array  $columns
     *
     * @return Builder
     */
    public static function WhereLike($keyword = '', $columns = [''])
    {
        return self::Filter(request())->where(function (Builder $q) use ($keyword, $columns) {
            foreach ($columns as $column) {
                $q->orWhere($column, 'LIKE', "%{$keyword}%");
            }
        });
    }


    /**
     * Scope a query to only include popular users.
     *
     * @param       $request
     * @param array $columns
     *
     * @return Builder
     */
    public static function Filter($request, $columns = ['*'])
    {
        $q = self::query()->select($columns);
        if (!empty($request->id)) {
            $q->where('id', $request->id);
        }
        if (!empty($request->user_id)) {
            $q->whereHas('apply' , function ($q) use ($request){
                $q->where('user_id', $request->user_id);
            });
        }
        if (!empty($request->visa_id)) {
            $q->whereHas('apply' , function ($q) use ($request){
                $q->where('visa_id', $request->visa_id);
            });
        }
        if (!empty($request->operator_id)) {
            $q->where('operator_id', $request->operator_id);
        }
        if (!empty($request->apply_id)) {
            $q->where('apply_id', $request->apply_id);
        }
        if (!empty($request->label_id)) {
            $q->where('label_id', $request->label_id);
        }
        return $q;
    }
}
