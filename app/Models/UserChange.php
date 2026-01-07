<?php

namespace App\Models;

use App\Constants\UserChangeConstant;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Morilog\Jalali\CalendarUtils;

/**
 * App\Models\UserChange
 *
 * @property int $id
 * @property int $user_id
 * @property string $type
 * @property string|null $old
 * @property string|null $new
 * @property string|null $description
 * @property string|null $change_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $show_change_at
 * @property-read mixed $show_new
 * @property-read mixed $show_old
 * @property-read \App\Models\User|null $user
 * @method static \Database\Factories\UserChangeFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|UserChange newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserChange newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserChange query()
 * @method static \Illuminate\Database\Eloquent\Builder|UserChange whereChangeAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserChange whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserChange whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserChange whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserChange whereNew($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserChange whereOld($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserChange whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserChange whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserChange whereUserId($value)
 * @mixin \Eloquent
 */
class UserChange extends Model
{
    use HasFactory;

    protected $table = 'user_changes';

    public static function columns(array $array = [])
    {
        $columns = [
            'user_id',
            'type',
            'old',
            'new',
            'description',
            'change_at'
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }

        return $columns;
    }

    protected $guarded = [];

    protected $appends = [
        'show_old',
        'show_new',
        'show_change_at',
    ];

    public function getShowChangeAtAttribute()
    {
        if(!empty($this->change_at))
            return changeDateFormat($this->change_at, UserCustomFormat());
        return null;
    }


    public function getShowOldAttribute()
    {
        if ($this->type === UserChangeConstant::BIRTH_DATE) {
            return changeDateFormat(new Carbon($this->old), UserCustomFormat());
        }
        else {
            return $this->old;
        }
    }

    public function getShowNewAttribute()
    {
        if ($this->type === UserChangeConstant::BIRTH_DATE) {
            return changeDateFormat(new Carbon($this->new), UserCustomFormat());
        }
        else {
            return $this->new;
        }
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

}
