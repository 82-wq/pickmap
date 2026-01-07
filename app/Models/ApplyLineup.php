<?php

namespace App\Models;

use Carbon\Carbon;
use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Spatie\Activitylog\Models\Activity;


/**
 * Class ApplyLineup
 * This is the model class for table "apply_lineup"
 *
 * @property int                        $id
 * @property int                        $apply_id
 * @property int                        $lineup_id
 * @property mixed|null                 $date
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @property-read Apply                 $apply
 * @property-read Collection|Bell[]     $bells
 * @property-read int|null              $bells_count
 * @property-read string|null           $show_date
 * @property-read Lineup                $lineup
 * @method static Builder|ApplyLineup newModelQuery()
 * @method static Builder|ApplyLineup newQuery()
 * @method static Builder|ApplyLineup query()
 * @method static Builder|ApplyLineup whereApplyId($value)
 * @method static Builder|ApplyLineup whereDate($value)
 * @method static Builder|ApplyLineup whereId($value)
 * @method static Builder|ApplyLineup whereLineupId($value)
 * @property int|null $user_id
 * @property string|null $done_date
 * @property string|null $cronjob
 * @property-read Collection<int, \App\Models\Description> $descriptions
 * @property-read int|null $descriptions_count
 * @property-read string|null $show_add_month_to_date
 * @property-read string|null $show_done_date
 * @property-read \App\Models\User|null $user
 * @method static \Database\Factories\ApplyLineupFactory factory(...$parameters)
 * @method static Builder|ApplyLineup whereCronjob($value)
 * @method static Builder|ApplyLineup whereDoneDate($value)
 * @method static Builder|ApplyLineup whereUserId($value)
 * @mixin Eloquent
 */
class ApplyLineup extends Model
{
    use HasFactory;

    protected $table = 'apply_lineup';

    public $timestamps = FALSE;

    protected $guarded = [];

    public static function columns(array $array = [])
    {
        $columns = ['apply_id', 'lineup_id', 'date','cronjob'];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    protected $casts = [
        'date' => 'date:Y-m-d',
    ];

    public $appends = ['show_date','show_done_date','show_add_month_to_date'];

    protected $with = ['lineup'];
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
    public function getShowAddMonthToDateAttribute()
    {
        $add_months = 6;
        $date = Carbon::parse($this->date);
        $add_months_to_date = $date->addMonths($add_months);
        $date_now = Carbon::now();
        $diffWithToday = Carbon::parse($add_months_to_date)->diffInDays(Carbon::now());
        return $diffWithToday;
    }


    /**
     * @return string|null
     */
    public function getShowDoneDateAttribute()
    {
        return !empty($this->done_date) ? changeDateFormat($this->done_date, UserCustomFormat()) : Null;
    }

    /**
     * @return BelongsTo
     */
    public function apply()
    {
        return $this->belongsTo(Apply::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo
     */
    public function lineup()
    {
        return $this->belongsTo(Lineup::class);
    }

    /**
     * @return MorphMany
     */
    public function bells()
    {
        return $this->morphMany(Bell::class, 'bellable')->orderBy('show_date', 'ASC');
    }

    /**
     * Scope a query to only include popular users.
     *
     * @param string $keyword
     * @param array  $columns
     *
     * @return Builder
     */
    public static function WhereLike($keyword = '', $columns = ['date'])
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
            $q->whereIn('apply_id', $request->chunk_list_apply_ids);
        }
        if (!empty($request->apply_id)) {
            $q->where('apply_id', $request->apply_id);
        }
        if (!empty($request->lineup_id)) {
            $q->where('lineup_id', $request->lineup_id);
        }
        if (!empty($request->category_id)) {
            $ids = Lineup::where('category_id', $request->category_id)->pluck('id');
            $q = $q->whereIn('lineup_id', $ids);
        }
        if (!empty($request->visa_id)) {
            $q->whereHas('apply', function ($query) use ($request) {
                $query->where('visa_id', $request->visa_id);
            });
        }
        if (!empty($request->contract_package_id)) {
            $q->whereHas('apply', function ($query) use ($request) {
                $query->where('contract_package_id', $request->contract_package_id);
            });
        }
        if (!empty($request->user_id)) {
            $q->whereHas('apply', function ($query) use ($request) {
                $query->where('user_id', $request->user_id);
            });
        }
        if (!empty($request->operator_id)) {
            $q->whereHas('apply', function ($query) use ($request) {
                $query->where('operator_id', $request->operator_id);
            });
        }
        if (!empty($request->from_date) && !empty($request->to_date)) {
            $q->whereBetween('date', [$request->from_date, $request->to_date]);
        }
        elseif (!empty($request->from_date)) {
            $q->whereDate('date', '>=', $request->from_date);
        }
        elseif (!empty($request->to_date)) {
            $q->whereDate('date', '<=', $request->to_date);
        }

        return $q;
    }

    public function descriptions()
    {
        return $this->morphMany(Description::class, 'related');
    }

    public function createDescription($description,$related_user_id,$apply_id = null)
    {
        $user = auth()->user();
        $data = ['description' => $description,'related_user_id' => $related_user_id,'creator_id' => $user->id];
        if ($apply_id)
            $data['apply_id'] = $apply_id;

        return $this->descriptions()->create($data);
    }
}
