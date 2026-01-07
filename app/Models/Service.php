<?php

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Carbon;
use Spatie\Activitylog\Models\Activity;

/**
 * Class Service
 * This is the model class for table "services"
 *
 * @property int                        $id
 * @property string                     $name
 * @property int|null                   $price
 * @property string|null                $unit
 * @property int|null                   $amount
 * @property int|null                   $discount_percent
 * @property string                     $type
 * @property Carbon|null                $created_at
 * @property Carbon|null                $updated_at
 * @property string|null                $deleted_at
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @property-read mixed                 $unit_fa
 * @method static Builder|Service newModelQuery()
 * @method static Builder|Service newQuery()
 * @method static Builder|Service query()
 * @method static Builder|Service whereAmount($value)
 * @method static Builder|Service whereCreatedAt($value)
 * @method static Builder|Service whereDeletedAt($value)
 * @method static Builder|Service whereDiscountPercent($value)
 * @method static Builder|Service whereId($value)
 * @method static Builder|Service whereName($value)
 * @method static Builder|Service wherePrice($value)
 * @method static Builder|Service whereType($value)
 * @method static Builder|Service whereUnit($value)
 * @method static Builder|Service whereUpdatedAt($value)
 * @property string|null $link
 * @property string|null $description
 * @method static \Database\Factories\ServiceFactory factory(...$parameters)
 * @method static Builder|Service whereDescription($value)
 * @method static Builder|Service whereLink($value)
 * @mixin Eloquent
 */
class Service extends Model
{
    use HasFactory;
    protected $guarded = [];

    protected $appends = ['unit_fa'];

    public static function columns(array $array = [])
    {
        $columns = ['name', 'price', 'unit', 'amount', 'discount_percent', 'type','link','description'];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    public function getUnitFaAttribute()
    {
        return __($this->unit);
    }

    /**
     * Scope a query to only include popular users.
     *
     * @param string $keyword
     * @param array  $columns
     *
     * @return Builder
     */
    public static function WhereLike($keyword = '', $columns = ['name', 'price', 'unit', 'amount', 'discount_percent'])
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
        return $q;
    }
}
