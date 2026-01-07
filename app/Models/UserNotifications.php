<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\UserNotifications
 *
 * @property int $id
 * @property int $user_id
 * @property string|null $title
 * @property string|null $content
 * @property string|null $link
 * @property int|null $is_read
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $short_content
 * @property-read mixed $short_title
 * @property-read mixed $show_created_at
 * @property-read mixed $show_updated_at
 * @property-read \App\Models\User|null $user
 * @method static \Database\Factories\UserNotificationsFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|UserNotifications newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserNotifications newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserNotifications query()
 * @method static \Illuminate\Database\Eloquent\Builder|UserNotifications whereContent($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserNotifications whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserNotifications whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserNotifications whereIsRead($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserNotifications whereLink($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserNotifications whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserNotifications whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserNotifications whereUserId($value)
 * @mixin \Eloquent
 */
class UserNotifications extends Model
{
    use HasFactory;
    protected $table = 'user_notifications';
    protected $guarded = [];

    public static function columns(array $array = [])
    {
        $columns = [
            'user_id',
            'title',
            'content',
            'link',
            'is_read',
        ];
        if (!empty($array[0])) $columns = array_merge($columns, $array);

        return $columns;
    }

    protected $appends = ['show_created_at', 'show_updated_at','short_content','short_title'];

    public function getShortTitleAttribute()
    {
        return shortText($this->title,55);
    } public function getShortContentAttribute()
    {
        return shortText($this->content,55);
    }

    public function getShowCreatedAtAttribute()
    {
        return changeDateFormat($this->created_at, UserCustomFormat());
    }

    public function getShowUpdatedAtAttribute()
    {
        return changeDateFormat($this->updated_at, UserCustomFormat());
    }

    public function user()
    {
        return $this->belongsTo(User::class)->select(['id', 'first_name', 'last_name', 'en_first_name', 'en_last_name', 'avatar']);
    }
}
