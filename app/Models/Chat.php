<?php

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Spatie\Activitylog\Models\Activity;

/**
 * Class Chat
 * This is the model class for table "chats"
 *
 * @property int                        $id
 * @property int                        $user_id
 * @property string|null                $type
 * @property string|null                $content
 * @property int                        $is_support
 * @property int                        $is_read
 * @property int|null                   $creator_id
 * @property mixed|null                 $created_at
 * @property mixed|null                 $updated_at
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @property-read User|null             $creator
 * @property-read User                  $user
 * @method static Builder|Chat newModelQuery()
 * @method static Builder|Chat newQuery()
 * @method static Builder|Chat query()
 * @method static Builder|Chat whereContent($value)
 * @method static Builder|Chat whereCreatedAt($value)
 * @method static Builder|Chat whereCreatorId($value)
 * @method static Builder|Chat whereId($value)
 * @method static Builder|Chat whereIsRead($value)
 * @method static Builder|Chat whereIsSupport($value)
 * @method static Builder|Chat whereType($value)
 * @method static Builder|Chat whereUpdatedAt($value)
 * @method static Builder|Chat whereUserId($value)
 * @property-read string $date
 * @property-read string $full_content
 * @property-read string $full_date
 * @property-read string $short_content
 * @property-read string|null $show_created_at
 * @property-read string|null $show_updated_at
 * @property-read string $time
 * @mixin Eloquent
 */
class Chat extends Model
{
    protected $table = 'chats';

    public $timestamps = TRUE;

    protected $guarded = [];

    public $appends = ['full_content','short_content','time','date','full_date','show_created_at', 'show_updated_at'];

    protected $casts = [
        'is_support' => 'integer',
        'is_read'    => 'integer',
    ];

    /**
     * @return string|null
     */
    public function getShowCreatedAtAttribute()
    {
        return changeDateFormat($this->created_at, UserCustomFormat());
    }

    /**
     * @return string|null
     */
    public function getShowUpdatedAtAttribute()
    {
        return changeDateFormat($this->updated_at, UserCustomFormat());
    }

    public static function columns()
    {
        $columns = ['user_id', 'type', 'content', 'is_support', 'is_read'];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    /**
     * @return string
     */
    public function getFullContentAttribute()
    {
        return $this->type == 'image' ? url('/').'/'.$this->content : $this->content;
    }


    /**
     * @return string
     */
    public function getShortContentAttribute()
    {
        return $this->type == 'image' ? __('Media Message') : shortText($this->content,30);
    }

    /**
     * @return string
     */
    public function getTimeAttribute()
    {
        return !empty($this->created_at) ? changeDateFormat($this->created_at, 'H:i') : NULL;
    }
    /**
     * @return string
     */
    public function getDateAttribute()
    {
        return !empty($this->created_at) ? changeDateFormat($this->created_at, 'Y-m-d') : NULL;
    }
    /**
     * @return string
     */
    public function getFullDateAttribute()
    {
        return $this->created_at;
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    /**
     * Scope a query to only include popular users.
     *
     * @param string $keyword
     * @param array  $columns
     *
     * @return Builder
     */
    public static function WhereLike($keyword = '', $columns = ['address', 'note'])
    {
        return self::Filter(request())->where(function (Builder $q) use ($keyword, $columns) {
            foreach ($columns as $column) {
                $q->orWhere($column, 'LIKE', "%{$keyword}%");
            }
        });
    }

    /**
     * Scope a query to only include popular users.
     *
     * @param       $request
     * @param array $columns
     *
     * @return Builder
     */
    public static function Filter($request, $columns = ['*'])
    {
        $q = self::query()->select($columns);
        if (!empty($request->id)) {
            $q->where('id', $request->id);
        }
        if ($request->is_chunk_apply) {
            $q->whereIn('user_id', $request->chunk_list_user_ids);
        }
        if (!empty($request->user_id)) {
            $q->where('user_id', $request->user_id);
        }
        if (!empty($request->is_read)) {
            $q->where('is_read', $request->is_read);
        }
        return $q;
    }
}
