<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class SuccessWayStep extends Model
{
    use SoftDeletes;
    protected $table = 'success_way_steps';
    protected $guarded = [];

    public static function columns(array $array = []) : array
    {
        $columns = [
            'success_ways_id',
            'name',
            'description',
            'position',
            'image',
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    protected $appends = ['image_url'];

    public function getImageUrlAttribute(){
        return !empty($this->image) ? url($this->image) : null;
    }
    /**
     * @return BelongsTo
     */
    public function successWay() : BelongsTo
    {
        return $this->belongsTo(SuccessWay::class, 'success_ways_id');
    }

    public function SuccessWayStepRoadMap()
    {
        return $this->hasMany(SuccessWayStepRoadMap::class,'success_way_steps_id');
    }


}
