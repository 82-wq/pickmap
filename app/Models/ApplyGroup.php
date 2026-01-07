<?php

namespace App\Models;

use Carbon\Carbon;
use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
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
 * @property int $group_id
 * @property string $status
 * @property string|null $reject_note
 * @property-read \App\Models\Group|null $group
 * @method static \Database\Factories\ApplyGroupFactory factory(...$parameters)
 * @method static Builder|ApplyGroup whereGroupId($value)
 * @method static Builder|ApplyGroup whereRejectNote($value)
 * @method static Builder|ApplyGroup whereStatus($value)
 * @mixin Eloquent
 */
class ApplyGroup extends Model
{

    protected $table = 'apply_group';

    public $timestamps = FALSE;

    protected $guarded = [];

    public static function columns(array $array = [])
    {
        $columns = ['apply_id', 'group_id', 'status','reject_note'];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }



    /**
     * @return BelongsTo
     */
    public function apply()
    {
        return $this->belongsTo(Apply::class);
    }

    /**
     * @return BelongsTo
     */
    public function group()
    {
        return $this->belongsTo(Group::class);
    }


    /**
     * Scope a query to only include popular users.
     *
     * @param string $keyword
     * @param array  $columns
     *
     * @return Builder
     */
    public static function WhereLike($keyword = '', $columns = ['reject_note'])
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
        if ($request->apply_id) {
            $q->whereIn('apply_id', $request->apply_id);
        }
        if (!empty($request->group_id)) {
            $q->where('group_id', $request->group_id);
        }

        if (!empty($request->status)) {
            $q->where('status', $request->status);
        }

        return $q;
    }

}
