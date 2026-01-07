<?php

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Carbon;
use Spatie\Activitylog\Models\Activity;

/**
 * Class Item
 * This is the model class for table "items"
 *
 * @property string|null                                       $itemable_type
 * @property int|null                                          $itemable_id
 * @property int|null                                          $parent_id
 * @property string                                            $name
 * @property string                                            $type
 * @property array|null                                        $enum
 * @property string|null                                       $description
 * @property string|null                                       $link
 * @property int                                               $more_info
 * @property int                                               $position
 * @property string                                            $for
 * @property Carbon|null                                       $created_at
 * @property Carbon|null                                       $updated_at
 * @property-read Collection|Activity[]                        $activities
 * @property-read int|null                                     $activities_count
 * @property-read Collection|Item[]                            $children
 * @property-read int|null                                     $children_count
 * @property-read array|string|null                            $for_name
 * @property-read \Illuminate\Database\Eloquent\Model|Eloquent $itemable
 * @property-read Item|null                                    $parent
 * @property-read UserItem|null                                $userItem
 * @method static Builder|Item newModelQuery()
 * @method static Builder|Item newQuery()
 * @method static Builder|Item query()
 * @method static Builder|Item whereCreatedAt($value)
 * @method static Builder|Item whereDescription($value)
 * @method static Builder|Item whereEnum($value)
 * @method static Builder|Item whereFor($value)
 * @method static Builder|Item whereId($value)
 * @method static Builder|Item whereItemableId($value)
 * @method static Builder|Item whereItemableType($value)
 * @method static Builder|Item whereLink($value)
 * @method static Builder|Item whereMoreInfo($value)
 * @method static Builder|Item whereName($value)
 * @method static Builder|Item whereParentId($value)
 * @method static Builder|Item wherePosition($value)
 * @method static Builder|Item whereType($value)
 * @method static Builder|Item whereUpdatedAt($value)
 * @property int $id
 * @property string|null $en_name
 * @property-read string $full_name
 * @property-read \App\Models\Visa|null $visa
 * @method static Builder|Item whereEnName($value)
 * @mixin Eloquent
 */
class Item extends Model
{
    protected $connection = 'mysqlOld';

    protected $guarded = [];


    public static function columns(array $array = [])
    {
        $columns = ['itemable_type', 'itemable_id', 'parent_id', 'name','en_name', 'type', 'description', 'more_info', 'for'];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    public $appends = ['for_name','full_name'];

    protected $casts = [
        'enum' => 'array',
    ];

    /**
     * @return MorphTo
     */
    public function itemable()
    {
        return $this->morphTo();
    }

    /**
     * @return HasMany
     */
    public function children()
    {
        return $this->hasMany(Item::class, 'parent_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function parent()
    {
        return $this->belongsTo(Item::class, 'parent_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function visa()
    {
        return $this->belongsTo(Visa::class, 'itemable_id', 'id');
    }

    /**
     * @return HasOne
     */
    public function userItem()
    {
        return $this->hasOne(UserItem::class);
    }

    /**
     * @return array|string|null
     */
    public function getForNameAttribute()
    {
        return __($this->for);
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
     * Scope a query to only include popular users.
     *
     * @param string $keyword
     * @param array  $columns
     *
     * @return Builder
     */
    public static function WhereLike($keyword = '', $columns = ['name','en_name'])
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
        if (!empty($request->visa_id)) {
            $q->where('itemable_type','App\Models\Visa');
            $q->where('itemable_id', $request->visa_id);
        }
        if ($request->parent_id >= 0) {
            $q->where('parent_id', $request->parent_id);
        }
        if (!empty($request->for)) {
            $q->where('for', $request->for);
        }
        return $q;
    }
}
