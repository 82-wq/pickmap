<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;


/**
 * App\Models\UserAlert
 *
 * @property int $id
 * @property string|null $en_name
 * @property string|null $fa_name
 * @property string|null $en_slug
 * @property int|null $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\RepeatUserAlert> $repeat
 * @property-read int|null $repeat_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Visa> $visas
 * @property-read int|null $visas_count
 * @method static \Database\Factories\UserAlertFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAlert newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserAlert newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserAlert query()
 * @method static \Illuminate\Database\Eloquent\Builder|UserAlert whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAlert whereEnName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAlert whereEnSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAlert whereFaName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAlert whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAlert whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAlert whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class UserAlert extends Model
{
    use HasFactory;
    protected $table = 'user_alerts';
    protected $guarded = [];

    public function visas() {
        return $this->belongsToMany(Visa::class, 'user_alert_visa', 'user_alert_id', 'visa_id');
    }

    public function repeat() {
        return $this->hasMany(RepeatUserAlert::class, 'user_alert_id');
    }

    public static function columns(array $array = [])
    {
        $columns = ['fa_name', 'en_name', 'en_slug', 'is_active'];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

}
