<?php

namespace App\Models;

use Carbon\Carbon;
use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Models\Activity;

/**
 * Class Call
 * This is the model class for table "calls"
 *
 * @property int                        $id
 * @property int|null                   $apply_id
 * @property int                        $user_id
 * @property int                        $visa_id
 * @property mixed|null                 $date
 * @property string                     $contact_with
 * @property string|null                $contact_result
 * @property string|null                $message
 * @property int                        $expert_id
 * @property int                        $is_call
 * @property mixed|null                 $created_at
 * @property mixed|null                 $updated_at
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @property-read User                  $expert
 * @property-read string                $ago_date
 * @property-read string                $is_calling
 * @property-read array|string|null     $show_contact_with
 * @property-read string|null           $show_created_at
 * @property-read string|null           $show_date
 * @property-read string|null           $show_updated_at
 * @property-read User                  $user
 * @property-read Visa                  $visa
 * @method static Builder|Call newModelQuery()
 * @method static Builder|Call newQuery()
 * @method static Builder|Call query()
 * @method static Builder|Call whereApplyId($value)
 * @method static Builder|Call whereContactResult($value)
 * @method static Builder|Call whereContactWith($value)
 * @method static Builder|Call whereCreatedAt($value)
 * @method static Builder|Call whereDate($value)
 * @method static Builder|Call whereExpertId($value)
 * @method static Builder|Call whereId($value)
 * @method static Builder|Call whereIsCall($value)
 * @method static Builder|Call whereMessage($value)
 * @method static Builder|Call whereUpdatedAt($value)
 * @method static Builder|Call whereUserId($value)
 * @method static Builder|Call whereVisaId($value)
 * @property-read \App\Models\Apply|null $apply
 * @method static \Database\Factories\CallFactory factory(...$parameters)
 * @mixin Eloquent
 */
class Call extends Model
{
    use HasFactory;
    protected $table = 'calls';

    public $timestamps = TRUE;

    public $guarded = [];

    public static function columns()
    {
        $columns = ['apply_id','user_id', 'visa_id', 'date', 'contact_with', 'contact_result', 'message', 'expert_id', 'is_call'];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }


    public $appends = [
        'show_date',
        'ago_date',
        'show_contact_with',
        'is_calling',
        'show_created_at',
        'show_updated_at'
    ];

    protected $casts = [
        'date'       => 'date:Y-m-d',
        'created_at' => 'date:Y-m-d',
        'updated_at' => 'date:Y-m-d',
    ];

    /**
     * @return string
     */
    public function getAgoDateAttribute()
    {
        $date = Carbon::parse($this->date);
        $now = Carbon::now();
        $diff = $date->diffInDays($now);
        $text = $this->show_date . ' ( ' . ($date > $now ? ($diff . ' ' . __('Remaining days')) : ($diff . ' ' . __('Last days'))) . ' )';
        $class = ($date > $now && $diff > 7) ? 'text-secondary' : 'text-danger';
        return $this->makeCustomSpan($text, $class);
    }

    /**
     * @return array|string|null
     */
    public function getShowContactWithAttribute()
    {
        return $this->contact_with == 'user' ? __('Client call') : __('Accounting call');
    }

    /**
     * @return string
     */
    public function getIsCallingAttribute()
    {
        $text = $this->is_call == 1 ? __('Called') : __('No call yet');
        $class = $this->is_call == 1 ? 'text-success' : 'text-danger';
        return $this->makeCustomSpan($text, $class);
    }

    /**
     * @return string|null
     */
    public function getShowDateAttribute()
    {
        return changeDateFormat($this->date, UserCustomFormat());
    }

    /**
     * @return string|null
     */
    public function getShowCreatedAtAttribute()
    {
        return changeDateFormat($this->created_at, UserCustomFormat());
    }

    /**
     * @return string|null
     */
    public function getShowUpdatedAtAttribute()
    {
        return changeDateFormat($this->updated_at, UserCustomFormat());
    }


    /**
     * @return BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @return BelongsTo
     */
    public function visa()
    {
        return $this->belongsTo(Visa::class, 'visa_id');
    }
    /**
     * @return BelongsTo
     */
    public function apply()
    {
        return $this->belongsTo(Apply::class, 'apply_id');
    }

    /**
     * @return BelongsTo
     */
    public function expert()
    {
        return $this->belongsTo(User::class, 'expert_id');
    }

    /**
     * Scope a query to only include popular users.
     *
     * @param string $keyword
     * @param array  $columns
     *
     * @return Builder
     */
    public static function WhereLike($keyword = '', $columns = ['address', 'note'])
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
        if (!empty($request->status)) {
            $q->where('is_call', 0)->where('date', '<', Carbon::now()->addWeeks(1));
        }
        if (!empty($request->user_id)) {
            $q->where(['user_id' => $request->user_id]);
        }
        if (!empty($request->visa_id)) {
            $q->where(['visa_id' => $request->visa_id]);
        }
        if (!empty($request->apply_id)) {
            $q->where(['apply_id' => $request->apply_id]);
        }
        if (!is_null($request->is_call)) {
            $q->where(['is_call' => $request->is_call]);
        }
        return $q;
    }
}
