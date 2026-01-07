<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserCurrentLocation extends Model
{
    use HasFactory;

    protected $table = 'user_current_location';

    public static function columns(array $array = [])
    {
        $columns = [
            'user_id',
            'country_id',
            'state_id',
            'city_id',
            'visa_id',
            'expired_at',
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }

        return $columns;
    }

    protected $guarded = [];

    protected $appends = [
        'is_expired'
    ];

    public function getIsExpiredAttribute() {
        $expired_at = Carbon::parse($this->expired_at);
        $now = Carbon::now();
        return $now > $expired_at;
    }

    public function country() : BelongsTo
    {
        return  $this->belongsTo(Country::class,'country_id')->select(['id','name']);
    }
    public function state() : BelongsTo
    {
        return  $this->belongsTo(State::class,'state_id')->select(['id','name']);
    }
    public function city() : BelongsTo
    {
        return  $this->belongsTo(City::class,'city_id')->select(['id','name']);
    }
    public function user() : BelongsTo
    {
        return $this->belongsTo(User::class,'user_id');
    }

    public function visa() : BelongsTo
    {
        return $this->belongsTo(Visa::class,'visa_id');
    }

}
