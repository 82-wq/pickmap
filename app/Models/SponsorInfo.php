<?php

namespace App\Models;


class SponsorInfo extends Model
{
    protected $table = 'sponsor_infos';

    protected $guarded = [];

    public static function columns()
    {
        $columns = [
            'uuid',
            'apply_id',
            'first_name',
            'last_name',
            'email',
            'phone_number',
            'description',
            ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }


    public function apply()
    {
        return $this->belongsTo(Apply::class,'apply_id');
    }
}
