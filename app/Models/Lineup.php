<?php

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\Activitylog\Models\Activity;

/**
 * Class Lineup
 * This is the model class for table "lineups"
 *
 * @property int                        $id
 * @property string                     $name
 * @property string|null                $en_name
 * @property int                        $is_send_alert
 * @property int|null                   $max_month
 * @property int|null                   $period_month
 * @property string|null                $title
 * @property string|null                $text
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @property-read ApplyLineup|null      $apply
 * @property-read string                $full_name
 * @method static Builder|Lineup newModelQuery()
 * @method static Builder|Lineup newQuery()
 * @method static Builder|Lineup query()
 * @method static Builder|Lineup whereEnName($value)
 * @method static Builder|Lineup whereId($value)
 * @method static Builder|Lineup whereIsSendAlert($value)
 * @method static Builder|Lineup whereMaxMonth($value)
 * @method static Builder|Lineup whereName($value)
 * @method static Builder|Lineup wherePeriodMonth($value)
 * @method static Builder|Lineup whereText($value)
 * @method static Builder|Lineup whereTitle($value)
 * @property int|null $category_id
 * @property-read Collection<int, \App\Models\Apply> $applyLineup
 * @property-read int|null $apply_lineup_count
 * @property-read \App\Models\Category|null $category
 * @property-read Collection<int, \App\Models\Visa> $visas
 * @property-read int|null $visas_count
 * @method static \Database\Factories\LineupFactory factory(...$parameters)
 * @method static Builder|Lineup whereCategoryId($value)
 * @mixin Eloquent
 */
class Lineup extends Model
{
    use HasFactory;

    protected $table = 'lineups';

    public $timestamps = FALSE;

    protected $guarded = [];

    public $appends = ['full_name'];

    public static function columns(array $array = [])
    {
        $columns = ['category_id','name', 'en_name', 'is_send_alert', 'max_month', 'period_month', 'title', 'text'];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }


    /**
     * @return string
     */
    public function getFullNameAttribute()
    {
        if (auth()->check() && auth()->user()->lang == 'fa') {
            $fullName = $this->name;
        }
        else {
            $fullName = $this->en_name;
        }
        return $fullName;
    }


    /**
     * @return HasOne
     */
    public function apply()
    {
        return $this->hasOne(ApplyLineup::class);
    }

    /**
     * @return HasOne
     */
    public function visas()
    {
        return $this->belongsToMany(Visa::class,'visa_lineup','lineup_id','visa_id');
    }

    /**
     * @return HasMany
     */
    public function applyLineup()
    {
        return $this->belongsToMany(Apply::class,'apply_lineup','lineup_id','apply_id');
    }

    /**
     * @return BelongsTo
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }


    /**
     * Scope a query to only include popular users.
     *
     * @param string $keyword
     * @param array  $columns
     *
     * @return Builder
     */
    public static function WhereLike($keyword = '', $columns = ['name', 'en_name'])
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
        if (!empty($request->status)) {
            $q->where('status', $request->status);
        }
        if (!empty($request->category_id)) {
            $q->where('category_id', $request->category_id);
        }
        return $q;
    }
}
