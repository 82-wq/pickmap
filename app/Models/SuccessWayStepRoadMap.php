<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuccessWayStepRoadMap extends Model
{
    protected $table = 'success_way_step_road_maps';

    protected $guarded = [];

    public static function columns(array $array = []) : array
    {
        $columns = [
            'success_way_steps_id',
            'name',
            'description',
            'position',
            'image',
            'link',
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    protected $appends = ['image_url'];

    public function successWayStep()
    {
        return $this->belongsTo(SuccessWayStep::class,'success_way_steps_id');
    }

    public function getImageUrlAttribute()
    {
        return !empty($this->image) ? url($this->image) : null;
    }



    public static function Filter($request, $columns = ['*'])
    {
        $q = self::query()->select($columns);
        if (!empty($request->id)) {
            $q->where('id', $request->id);
        }
        if (!empty($request->success_way_steps_id)) {
            $q->where('success_way_steps_id', $request->success_way_steps_id);
        }
        return $q;
    }

}
