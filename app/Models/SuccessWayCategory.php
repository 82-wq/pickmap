<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class SuccessWayCategory extends Model
{
    use SoftDeletes;

    protected $table = 'success_way_categories';

    protected $guarded = [];

    public static function columns(array $array = []) : array
    {
        $columns = [
            'parent_id',
            'name',
            'type',
            'for_step',
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    /**
     * @return BelongsTo
     */
    public function parent() : BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    /**
     * @return HasMany
     */
    public function children() : HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }


    public static function Filter($request, $columns = ['*'])
    {
        $q = self::query()->select($columns);
        if (!empty($request->id)) {
            $q->where('id', $request->id);
        }
        if (!empty($request->type)) {
            $q->where('type', $request->type);
        }
        return $q;
    }

}
