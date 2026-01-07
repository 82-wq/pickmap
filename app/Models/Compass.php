<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletes;

class Compass extends Model
{
    use SoftDeletes;

    protected $table = 'compasses';

    protected $fillable = [];

    public function columns(array $array = []) : array
    {
        $columns = [
            'user_id', // creator id
            'title', // text
            'content', // text
            //'file', // file path
            'file_link', // file path
            'cover', // image path
            'url', // link to other url
            'type', // [video,image,audio]
            'sort',  // num 1 - 10
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    protected $appends = ['cover_url','show_created_at','show_updated_at'];

    //    public function getFileUrlAttribute()
    //    {
    //        return !empty($this->file) ? url($this->file) : null;
    //    }

    public function getCoverUrlAttribute()
    {
        return !empty($this->cover) ? url($this->cover) : null;
    }

    public function getShowCreatedAtAttribute()
    {
        return !empty($this->created_at) ? Carbon::parse($this->created_at)->format('Y/m/d') : null;
    }

    public function getShowUpdatedAtAttribute(){
        return !empty($this->updated_at) ? Carbon::parse($this->updated_at)->format('Y/m/d') : null;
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
        if (!empty($request->country_id)) {
            $q = $q->where('country_id', $request->country_id);
        }
        return $q;
    }
}
