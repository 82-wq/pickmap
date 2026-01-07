<?php

namespace App\Models;


class ConsultRequest extends Model
{
    protected $table = 'consult_requests';

    public $timestamps = TRUE;

    public $guarded = [];

    public static function columns()
    {
        $columns = [
            'user_id',
            'visa_name',
            'description',
            'send_to_didar',
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }


    public function visa()
    {
        return $this->belongsTo(Visa::class, 'visa_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
