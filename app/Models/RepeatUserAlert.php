<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\RepeatUserAlert
 *
 * @property int $id
 * @property int|null $user_alert_id
 * @property int|null $number
 * @property string|null $date_type
 * @property string|null $action_type
 * @property string|null $title
 * @property string|null $text
 * @property string|null $en_title
 * @property string|null $en_text
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|RepeatUserAlert newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|RepeatUserAlert newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|RepeatUserAlert query()
 * @method static \Illuminate\Database\Eloquent\Builder|RepeatUserAlert whereActionType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RepeatUserAlert whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RepeatUserAlert whereDateType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RepeatUserAlert whereEnText($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RepeatUserAlert whereEnTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RepeatUserAlert whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RepeatUserAlert whereNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RepeatUserAlert whereText($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RepeatUserAlert whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RepeatUserAlert whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RepeatUserAlert whereUserAlertId($value)
 * @mixin \Eloquent
 */
class RepeatUserAlert extends Model
{
    use HasFactory;
    protected $table = 'repeat_user_alert';
    protected $guarded = [];

    public static function columns(array $array = [])
    {
        $columns = ['user_alert_id', 'number', 'date_type', 'title', 'text', 'en_title', 'en_text', 'action_type'];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

}
