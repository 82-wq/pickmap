<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\DiscountCode
 *
 * @property int $id
 * @property string $code
 * @property string $price
 * @property int|null $is_used
 * @method static \Database\Factories\DiscountCodeFactory factory(...$parameters)
 * @method static Builder|DiscountCode newModelQuery()
 * @method static Builder|DiscountCode newQuery()
 * @method static Builder|DiscountCode query()
 * @method static Builder|DiscountCode whereCode($value)
 * @method static Builder|DiscountCode whereId($value)
 * @method static Builder|DiscountCode whereIsUsed($value)
 * @method static Builder|DiscountCode wherePrice($value)
 * @mixin \Eloquent
 */
class DiscountCode extends Model
{
    use HasFactory;
    protected $table = 'discount_codes';

    public $timestamps = false;

    public $guarded = [];

    public static function columns()
    {
        $columns = ['code','price'];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }
    public static function WhereLike($keyword = '', $columns = ['code', 'price'])
    {
        return self::Filter(request())->where(function (Builder $q) use ($keyword, $columns) {
            foreach ($columns as $column) {
                $q->orWhere($column, 'LIKE', "%{$keyword}%");
            }
        });
    }


    public static function Filter($request, $columns = ['*'])
    {
        $q = self::query()->select($columns);
        if (!empty($request->id)) {
            $q->where('id', $request->id);
        }
        if (!empty($request->code)) {
            $q->where('code', $request->code);
        }
        if (!empty($request->price)) {
            $q->where('price', $request->price);
        }
        return $q;
    }
}
