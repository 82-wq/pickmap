<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LastLoginLogs extends Model
{
    protected $table = 'last_login_logs';
    protected $guarded = [];


    public function user()
    {
        return $this->belongsTo(User::class,'user_id');
    }
}
