<?php

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Spatie\Activitylog\Models\Activity;

/**
 * Class Address
 * This is the model class for table "addresses"
 *
 * @property int                        $id
 * @property int|null                   $user_id
 * @property mixed|null                 $from_date
 * @property mixed|null                 $to_date
 * @property string|null                $address
 * @property string                     $status
 * @property string|null                $note
 * @property mixed|null                 $created_at
 * @property mixed|null                 $updated_at
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @property-read string|null           $show_created_at
 * @property-read string|null           $show_from_date
 * @property-read string|null           $show_to_date
 * @property-read string|null           $show_updated_at
 * @property-read User|null             $user
 * @method static Builder|Address newModelQuery()
 * @method static Builder|Address newQuery()
 * @method static Builder|Address query()
 * @method static Builder|Address whereAddress($value)
 * @method static Builder|Address whereCreatedAt($value)
 * @method static Builder|Address whereFromDate($value)
 * @method static Builder|Address whereId($value)
 * @method static Builder|Address whereNote($value)
 * @method static Builder|Address whereStatus($value)
 * @method static Builder|Address whereToDate($value)
 * @method static Builder|Address whereUpdatedAt($value)
 * @method static Builder|Address whereUserId($value)
 * @property int $operator_id
 * @property int $apply_id
 * @property int $visa_id
 * @property int $label_id
 * @property-read \App\Models\Apply|null $apply
 * @property-read mixed $show_created_at_jalali
 * @property-read mixed $show_updated_at_jalali
 * @property-read \App\Models\Label|null $label
 * @property-read \App\Models\User|null $operator
 * @property-read \App\Models\Visa|null $visa
 * @method static Builder|ApplyLabelChanges whereApplyId($value)
 * @method static Builder|ApplyLabelChanges whereLabelId($value)
 * @method static Builder|ApplyLabelChanges whereOperatorId($value)
 * @method static Builder|ApplyLabelChanges whereVisaId($value)
 * @mixin Eloquent
 */
class ApplyLabelChanges extends Model
{
    protected $guarded = [];

    public static function columns(array $array = [])
    {
        $columns = [
            'operator_id',
            'user_id',
            'apply_id',
            'visa_id',
            'label_id',
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    protected $casts = [
        'created_at' => 'date:Y-m-d',
        'updated_at' => 'date:Y-m-d',
    ];

    public $appends = [
        'show_created_at',
        'show_created_at_jalali',
        'show_updated_at',
        'show_updated_at_jalali',
    ];

    public function getShowCreatedAtAttribute()
    {
        return changeDateFormat($this->created_at, UserCustomFormat());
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
        return $this->belongsTo(User::class, 'user_id');
    }

    public function apply()
    {
        return $this->belongsTo(Apply::class, 'apply_id');
    }

    public function visa()
    {
        return $this->belongsTo(Visa::class, 'visa_id');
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
        if ($request->is_chunk_apply) {
            $q->whereIn('user_id', $request->chunk_list_user_ids);
        }
        if (!empty($request->user_id)) {
            $q->where('user_id', $request->user_id);
        }
        if (!empty($request->operator_id)) {
            $q->where('operator_id', $request->operator_id);
        }
        if (!empty($request->apply_id)) {
            $q->where('apply_id', $request->apply_id);
        }
        if (!empty($request->visa_id)) {
            $q->where('visa_id', $request->visa_id);
        }
        if (!empty($request->label_id)) {
            $q->where('label_id', $request->label_id);
        }
        return $q;
    }

}
