<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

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
class BanIp extends Model
{
    use HasFactory;
    protected $fillable = ['ip'];
    protected $table = 'ban_ips';
}
