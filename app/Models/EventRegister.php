<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * App\Models\BanIp
 *
 * @property int $id
 * @property string $ip
 * @property string $expired_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @method static \Database\Factories\BanIpFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|BanIp newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BanIp newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BanIp query()
 * @method static \Illuminate\Database\Eloquent\Builder|BanIp whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BanIp whereExpiredAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BanIp whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BanIp whereIp($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BanIp whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class EventRegister extends Model
{
    use HasFactory;
    protected $fillable = ['event_id','user_id'];
    protected $table = 'event_register';
    public $appends = ['show_created_at', 'show_updated_at'];


    /**
     * @return string|null
     */
    public function getShowCreatedAtAttribute()
    {
        if(!empty($this->created_at))
            return Carbon::parse($this->created_at)->format('Y/m/d');
        return null;
    }

    /**
     * @return string|null
     */
    public function getShowUpdatedAtAttribute()
    {
        if(!empty($this->updated_at))
            return Carbon::parse($this->updated_at)->format('Y/m/d');
        return null;
    }

    /**
     * relation to user
     *
     * @return BelongsTo
     */
    public function user() : BelongsTo
    {
        return $this->belongsTo(User::class,'user_id');
    }

    /**
     * relation to event
     *
     * @return BelongsTo
     */
    public function event() : BelongsTo
    {
        return $this->belongsTo(Event::class,'event_id');
    }
}
