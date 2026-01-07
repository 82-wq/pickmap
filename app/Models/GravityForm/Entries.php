<?php

namespace App\Models\GravityForm;

use App\Models\Model;
use Illuminate\Database\Eloquent\Builder;

class Entries extends Model
{
    protected $guarded = [];

    public static function columns(array $array = [])
    {
        $columns = [
            'form_id',
            'entry_id',
            'entry_created_at',
            'object',
            'send_to_didar_crm',
            ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }


}
