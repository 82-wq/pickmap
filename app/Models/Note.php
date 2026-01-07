<?php

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Models\Activity;

/**
 * Class Note
 * This is the model class for table "notes"
 *
 * @property int                        $id
 * @property int|null                   $apply_id
 * @property int                        $user_id
 * @property int                        $visa_id
 * @property string|null                $title
 * @property string|null                $text
 * @property mixed|null                 $date_written
 * @property string                     $for
 * @property int|null                   $expert_id
 * @property mixed|null                 $created_at
 * @property mixed|null                 $updated_at
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @property-read User|null             $expert
 * @property-read string|null           $show_created_at
 * @property-read string|null           $show_date_written
 * @property-read array|string|null     $show_for
 * @property-read string|null           $show_updated_at
 * @property-read User                  $user
 * @property-read Visa                  $visa
 * @method static Builder|Note newModelQuery()
 * @method static Builder|Note newQuery()
 * @method static Builder|Note query()
 * @method static Builder|Note whereApplyId($value)
 * @method static Builder|Note whereCreatedAt($value)
 * @method static Builder|Note whereDateWritten($value)
 * @method static Builder|Note whereExpertId($value)
 * @method static Builder|Note whereFor($value)
 * @method static Builder|Note whereId($value)
 * @method static Builder|Note whereText($value)
 * @method static Builder|Note whereTitle($value)
 * @method static Builder|Note whereUpdatedAt($value)
 * @method static Builder|Note whereUserId($value)
 * @method static Builder|Note whereVisaId($value)
 * @property int $is_seen
 * @property-read mixed $show_is_read
 * @method static Builder|Note whereIsSeen($value)
 * @mixin Eloquent
 */
class Note extends Model
{
    protected $guarded = [];

    protected $casts = [
        'created_at'   => 'date:Y-m-d',
        'updated_at'   => 'date:Y-m-d',
    ];

    public $appends = ['show_for', 'show_date_written', 'show_created_at', 'show_updated_at'];

    /**
     * @param array $array
     *
     * @return array
     */
    public static function columns(array $array = [])
    {
        $columns = ['apply_id', 'user_id', 'visa_id', 'text'];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    /**
     * @return array|string|null
     */
    public function getShowForAttribute()
    {
        return __($this->for);
    }

    /**
     * @return string|null
     */
    public function getShowDateWrittenAttribute()
    {
        return changeDateFormat($this->created_at, UserCustomFormat());
    }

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

    /**
     * @return BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo
     */
    public function visa()
    {
        return $this->belongsTo(Visa::class);
    }

    /**
     * Scope a query to only include popular users.
     *
     * @param string $keyword
     * @param array  $columns
     *
     * @return Builder
     */
    public static function WhereLike($keyword = '', $columns = ['title', 'text', 'date_written'])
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
        if (!empty($request->visa_id)) {
            $q->where('visa_id', $request->visa_id);
        }
        if (!empty($request->apply_id)) {
            $q->where('apply_id', $request->apply_id);
        }
        if (!empty($request->status)) {
            $q->where('status', $request->status);
        }
        return $q;
    }

    public function getShowIsReadAttribute()
    {
        return $this->is_seen == 1 ? "Read" : "Unread";
    }
}
