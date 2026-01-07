<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;

/**
 * App\Models\Description
 *
 * @property int $id
 * @property string $description
 * @property int $related_id
 * @property string $related_type
 * @property int $creator_id
 * @property int $related_user_id
 * @property int|null $apply_id
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activities
 * @property-read int|null $activities_count
 * @property-read \App\Models\User|null $creator
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent $descriptionable
 * @property-read \App\Models\Lineup|null $importantDates
 * @method static Builder|Description newModelQuery()
 * @method static Builder|Description newQuery()
 * @method static Builder|Description query()
 * @method static Builder|Description whereApplyId($value)
 * @method static Builder|Description whereCreatedAt($value)
 * @method static Builder|Description whereCreatorId($value)
 * @method static Builder|Description whereDescription($value)
 * @method static Builder|Description whereId($value)
 * @method static Builder|Description whereRelatedId($value)
 * @method static Builder|Description whereRelatedType($value)
 * @method static Builder|Description whereRelatedUserId($value)
 * @method static Builder|Description whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Description extends Model
{
	protected $guarded = [];

    public function importantDates()
    {
        return $this->morphOne(Lineup::class,'');
    }

    public function descriptionable()
    {
        return $this->morphTo();
    }

    public function creator()
    {
        return $this->belongsTo(User::class,'creator_id');
    }


    /**
     * Scope a query to only include popular users.
     *
     * @param string $keyword
     * @param array  $columns
     *
     * @return Builder
     */
    public static function WhereLike($keyword = '', $columns = ['description'])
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
        if (!empty($request->creator_id)) {
            $q->where('creator_id', $request->creator_id);
        }
        if (!empty($request->related_id)) {
            $q->where('related_id', $request->related_id);
        }
        if (!empty($request->related_user_id)) {
            $q->where('related_user_id', $request->related_user_id);
        }
        if (!empty($request->apply_id)) {
            $q->where('apply_id', $request->apply_id);
        }
        return $q;
    }
}
