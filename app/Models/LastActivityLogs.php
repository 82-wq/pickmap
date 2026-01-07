<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LastActivityLogs extends Model
{
    protected $table = 'last_activity_logs';
    protected $guarded = [];


    public function user()
    {
        return $this->belongsTo(User::class,'user_id');
    }
}
