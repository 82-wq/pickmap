<?php

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\Activitylog\Models\Activity;

/**
 * Class Step
 * This is the model class for table "steps"
 *
 * @property int                        $id
 * @property int                        $visa_id
 * @property string                     $name
 * @property int                        $parent_id
 * @property int|null                   $position
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @property-read Collection|Step[]     $children
 * @property-read int|null              $children_count
 * @property-read Step                  $parent
 * @property-read UserStep|null         $userStep
 * @property-read Visa                  $visa
 * @method static Builder|Step newModelQuery()
 * @method static Builder|Step newQuery()
 * @method static Builder|Step query()
 * @method static Builder|Step whereId($value)
 * @method static Builder|Step whereName($value)
 * @method static Builder|Step whereParentId($value)
 * @method static Builder|Step wherePosition($value)
 * @method static Builder|Step whereVisaId($value)
 * @property string|null $en_name
 * @property-read string $full_name
 * @property-read string|null $show_created_at
 * @property-read string|null $show_updated_at
 * @method static Builder|Step whereEnName($value)
 * @mixin Eloquent
 */
class Step extends Model
{
    protected $connection = 'mysqlOld';

    protected $table = 'steps';

    public $timestamps = false;

    public $guarded = [];

    public static function columns()
    {
        $columns = ['visa_id', 'name','en_name', 'position', 'parent_id'];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    public $appends = ['full_name','show_created_at', 'show_updated_at'];

    /**
     * @return BelongsTo
     */
    public function visa()
    {
        return $this->belongsTo(Visa::class, 'visa_id');
    }

    /**
     * @return HasOne
     */
    public function userStep()
    {
        return $this->hasOne(UserStep::class);
    }

    /**
     * @return HasMany
     */
    public function children()
    {
        return $this->hasMany(Step::class, 'parent_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function parent()
    {
        return $this->belongsTo(Step::class, 'parent_id', 'id');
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
     * Scope a query to only include popular users.
     *
     * @param string $keyword
     * @param array  $columns
     *
     * @return Builder
     */
    public static function WhereLike($keyword = '', $columns = ['name'])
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
            $q->where('visa_id', $request->visa_id);
        }
        return $q;
    }

}
