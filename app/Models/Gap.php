<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\Gap
 *
 * @property int $id
 * @property int $user_id
 * @property string|null $title
 * @property string|null $from_date
 * @property string|null $to_date
 * @property int|null $is_until_now
 * @property string|null $description
 * @property string|null $status
 * @property string|null $reject_note
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $show_from_date
 * @property-read mixed $show_to_date
 * @property-read \App\Models\User|null $user
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserMedia> $userMedias
 * @property-read int|null $user_medias_count
 * @method static \Database\Factories\GapFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|Gap newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Gap newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Gap query()
 * @method static \Illuminate\Database\Eloquent\Builder|Gap whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Gap whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Gap whereFromDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Gap whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Gap whereIsUntilNow($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Gap whereRejectNote($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Gap whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Gap whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Gap whereToDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Gap whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Gap whereUserId($value)
 * @mixin \Eloquent
 */
class Gap extends Model
{
    use HasFactory;

    protected $table = 'gaps';

    public static function columns(array $array = [])
    {
        $columns = [
            'user_id',
            'title',
            'from_date',
            'to_date',
            'is_until_now',
            'description'
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }

        return $columns;
    }

    protected $guarded = [];

    protected $appends = [
        'show_from_date',
        'show_to_date',
    ];


    public function getShowFromDateAttribute()
    {
        return changeDateFormat($this->from_date, UserCustomFormat());
    }

    public function getShowToDateAttribute()
    {
        return changeDateFormat($this->to_date, UserCustomFormat());
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function userMedias()
    {
        return $this->morphMany(UserMedia::class,'mediaable');
    }

}
