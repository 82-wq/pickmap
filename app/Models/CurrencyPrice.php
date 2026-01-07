<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class CurrencyPrice extends Model
{
    protected $table = 'currency_prices';

    protected $fillable = ['id','user_id','price'];

    public static function columns(array $array = [])
    {
        $columns = [
            'user_id',
            'price'
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }


    public $appends = ['show_created_at', 'show_updated_at'];

    /**
     * @return string|null
     */
    public function getShowCreatedAtAttribute()
    {
        if(!empty($this->created_at))
            return Carbon::parse($this->created_at)->format('Y/m/d');
        return null;
    }

    /**
     * @return string|null
     */
    public function getShowUpdatedAtAttribute()
    {
        if(!empty($this->updated_at))
            return Carbon::parse($this->updated_at)->format('Y/m/d');
        return null;
    }
    public function user() : \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class,'user_id');
    }


    /**
     * Scope a query to only include popular users.
     *
     * @param string $keyword
     * @param array  $columns
     *
     * @return Builder
     */
    public static function WhereLike($keyword = '', $columns = ['price'])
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
        if (!empty($request->user_id)) {
            $q->where('user_id', $request->user_id);
        }
        if (!empty($request->price)) {
            $q->where('price', $request->price);
        }
        return $q;
    }

}
