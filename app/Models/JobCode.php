<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\JobCode
 *
 * @property int $id
 * @property string $code
 * @property string $name
 * @method static \Database\Factories\JobCodeFactory factory(...$parameters)
 * @method static Builder|JobCode newModelQuery()
 * @method static Builder|JobCode newQuery()
 * @method static Builder|JobCode query()
 * @method static Builder|JobCode whereCode($value)
 * @method static Builder|JobCode whereId($value)
 * @method static Builder|JobCode whereName($value)
 * @mixin \Eloquent
 */
class JobCode extends Model
{
    use HasFactory;
    protected $table = 'job_codes';

    public $timestamps = false;

    public $guarded = [];

    public static function columns()
    {
        $columns = ['code','name'];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }
    public static function WhereLike($keyword = '', $columns = ['code', 'name'])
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
        return $q;
    }
}
