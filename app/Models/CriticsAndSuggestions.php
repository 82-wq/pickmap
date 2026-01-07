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
 * @property int $id
 * @property int $user_id
 * @property string|null $content
 * @property int $status
 * @property int|null $apply_id
 * @property int|null $operator_id
 * @property string|null $type
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property-read Collection<int, Activity> $activities
 * @property-read int|null $activities_count
 * @property-read \App\Models\Apply|null $apply
 * @property-read string|null $show_created_at
 * @property-read string|null $show_created_at_time
 * @property-read string|null $show_updated_at
 * @property-read \App\Models\User|null $operator
 * @property-read \App\Models\User|null $user
 * @method static \Database\Factories\CriticsAndSuggestionsFactory factory(...$parameters)
 * @method static Builder|CriticsAndSuggestions newModelQuery()
 * @method static Builder|CriticsAndSuggestions newQuery()
 * @method static Builder|CriticsAndSuggestions query()
 * @method static Builder|CriticsAndSuggestions whereApplyId($value)
 * @method static Builder|CriticsAndSuggestions whereContent($value)
 * @method static Builder|CriticsAndSuggestions whereCreatedAt($value)
 * @method static Builder|CriticsAndSuggestions whereId($value)
 * @method static Builder|CriticsAndSuggestions whereOperatorId($value)
 * @method static Builder|CriticsAndSuggestions whereStatus($value)
 * @method static Builder|CriticsAndSuggestions whereType($value)
 * @method static Builder|CriticsAndSuggestions whereUpdatedAt($value)
 * @method static Builder|CriticsAndSuggestions whereUserId($value)
 * @mixin Eloquent
 */
class CriticsAndSuggestions extends Model
{
    protected $guarded = [];

    protected $table = 'critics_and_suggestions';

    public static function columns(array $array = [])
    {
        $columns = ['user_id', 'content', 'status', 'apply_id', 'operator_id', 'type'];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    protected $casts = [
        'created_at' => 'date:Y-m-d',
        'updated_at' => 'date:Y-m-d',
    ];

    public $appends = ['show_created_at', 'show_created_at_time', 'show_updated_at'];

    protected $with = ['apply', 'operator'];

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
    public function getShowCreatedAtTimeAttribute()
    {
        return changeDateFormat($this->created_at, 'Y/m/d H:m');
    }

    /**
     * @return string|null
     */
    public function getShowUpdatedAtAttribute()
    {
        return changeDateFormat($this->updated_at, UserCustomFormat());
    }


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function operator()
    {
        return $this->belongsTo(User::class, 'operator_id')->select(['id','first_name','last_name']);
    }

    public function apply()
    {
        return $this->belongsTo(Apply::class, 'apply_id')->select(['id','case_status','file_number','status','visa_id']);
    }

    /**
     * Scope a query to only include popular users.
     *
     * @param string $keyword
     * @param array $columns
     *
     * @return Builder
     */
    public static function WhereLike($keyword = '', $columns = ['content'])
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
        if (!empty($request->apply_id)) {
            $q->where('apply_id', $request->apply_id);
        }
        if (!empty($request->operator_id)) {
            $q->where('operator_id', $request->operator_id);
        }
        if (!empty($request->type)) {
            $q->where('type', $request->type);
        }
        if (!empty($request->status)) {
            $q->where('status', (int)$request->status);
        }
        return $q;
    }
}
