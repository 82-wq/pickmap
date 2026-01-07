<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class SuccessWay extends Model
{
    use SoftDeletes;
    protected $table = 'success_ways';
    protected $guarded = [];

    public static function columns(array $array = []) : array
    {
        $columns = [
            'visa_id',
            'name',
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    /**
     * @return BelongsTo
     */
    public function visa() : BelongsTo
    {
        return $this->belongsTo(Visa::class,'visa_id');
    }

    public function successWaySteps()
    {
        return $this->hasMany(SuccessWayStep::class,'success_ways_id')->orderBy('position');
    }

    public static function Filter($request, $columns = ['*'])
    {
        $q = self::query()->select($columns);
        if (!empty($request->id)) {
            $q->where('id', $request->id);
        }
        if (!empty($request->type)) {
            $q->where('visa_id', $request->visa_id);
        }
        return $q;
    }

}
