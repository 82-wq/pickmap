<?php

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Spatie\Activitylog\Models\Activity;

/**
 * App\Models\Event
 *
 * @property int $id
 * @property boolean $hide_for_client
 * @property int|null $user_id_created users.id created
 * @property int|null $visa_id visa id
 * @property int|null $label_id label id
 * @property int $is_for_visa if only for visa == 1 else == 0
 * @property int $is_active check event is active or not
 * @property string|null $name the name of event
 * @property string|null $description details of event | description
 * @property string|null $start_date start date event
 * @property string|null $start_date_jalali start date event jalali
 * @property string|null $end_date end date event
 * @property string|null $end_date_jalali end date event jalali
 * @property string|null $day days comment like monday to friday ...
 * @property string|null $start_time_ir IR start time
 * @property string|null $end_time_ir IR End time
 * @property string|null $start_time_aud AUD start time
 * @property string|null $end_time_aud AUD End time
 * @property string|null $link event link or meet link or ...
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property-read Collection<int, Activity> $activities
 * @property-read int|null $activities_count
 * @property-read string|null $show_created_at
 * @property-read string|null $show_updated_at
 * @method static \Database\Factories\EventFactory factory(...$parameters)
 * @method static Builder|Event newModelQuery()
 * @method static Builder|Event newQuery()
 * @method static Builder|Event query()
 * @method static Builder|Event whereCreatedAt($value)
 * @method static Builder|Event whereDay($value)
 * @method static Builder|Event whereDeletedAt($value)
 * @method static Builder|Event whereDescription($value)
 * @method static Builder|Event whereEndDate($value)
 * @method static Builder|Event whereEndDateJalali($value)
 * @method static Builder|Event whereEndTimeAud($value)
 * @method static Builder|Event whereEndTimeIr($value)
 * @method static Builder|Event whereId($value)
 * @method static Builder|Event whereIsActive($value)
 * @method static Builder|Event whereIsForVisa($value)
 * @method static Builder|Event whereLabelId($value)
 * @method static Builder|Event whereLink($value)
 * @method static Builder|Event whereName($value)
 * @method static Builder|Event whereStartDate($value)
 * @method static Builder|Event whereStartDateJalali($value)
 * @method static Builder|Event whereStartTimeAud($value)
 * @method static Builder|Event whereStartTimeIr($value)
 * @method static Builder|Event whereUpdatedAt($value)
 * @method static Builder|Event whereUserIdCreated($value)
 * @method static Builder|Event whereVisaId($value)
 * @mixin Eloquent
 */
class Event extends Model
{
    use HasFactory;
    protected $table = 'events';

    protected $guarded = [];

    public static function columns(array $array = [])
    {
        $columns = [
            'user_id_created',
//            'visa_id',
//            'label_id',
//            'is_for_visa',
            'is_active',
            'hide_for_client',
            'name',
            'description',
            'start_date',
            'start_date_jalali',
            'end_date',
            'end_date_jalali',
            'day_ir',
            'day_aud',
            'start_time_ir',
            'end_time_ir',
            'start_time_aud',
            'end_time_aud',
            'link',
//            'is_public',
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    public $appends = ['show_created_at', 'show_updated_at','show_start_date','show_end_date'];


    /**
     * @return string|null
     */
    public function getShowStartDateAttribute()
    {
        if(!empty($this->start_date))
            return Carbon::parse($this->start_date)->format('Y/m/d');
        return null;
    }

      /**
     * @return string|null
     */
    public function getShowEndDateAttribute()
    {
        if(!empty($this->end_date))
            return Carbon::parse($this->end_date)->format('Y/m/d');
        return null;
    }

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
     * list of user id registered in event
     * event_register.event_id == events.id
     * event_register.user_id == users.id
     *
     * @return HasMany
     */
    public function eventRegister() : HasMany
    {
        return $this->hasMany(EventRegister::class,'event_id');
    }


    /**
     * relation to user.id
     * user created event
     *
     * @return BelongsTo
     */
    public function userCreated() : BelongsTo
    {
        return $this->belongsTo(User::class,'user_id_created');
    }

    /**
     * relation to user.id
     * user created event
     *
     * @return BelongsTo
     */
    public function label() : BelongsTo
    {
        return $this->belongsTo(Label::class,'label_id');
    }

    /**
     * Scope a query to only include popular users.
     *
     * @param string $keyword
     * @param array  $columns
     *
     * @return Builder
     */
    public static function WhereLike($keyword = '', $columns = ['name', 'description'])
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
        if (!empty($request->user_id_created)) {
            $q->where('user_id_created', $request->user_id_created);
        }
        if (!empty($request->visa_id)) {
            $q->where('visa_id', $request->visa_id);
        }
        if (!empty($request->label_id)) {
            $q->where('label_id', $request->label_id);
        }
        if (!empty($request->is_for_visa)) {
            $q->where('is_for_visa', $request->is_for_visa);
        }
        if (!empty($request->is_active)) {
            $q->where('is_active', $request->is_active);
        }
        if (!empty($request->hide_for_client)) {
            $q->where('hide_for_client', $request->hide_for_client);
        }
        return $q;
    }
}
