<?php

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Spatie\Activitylog\Models\Activity;

/**
 * Class ReservationLog
 * This is the model class for table "reservation_log"
 *
 * @property int                        $id
 * @property int                        $reservation_id
 * @property string                     $date_used
 * @property int|null                   $amount
 * @property string|null                $description
 * @property Carbon|null                $created_at
 * @property Carbon|null                $updated_at
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @property-read Reservation           $reservation
 * @method static Builder|ReservationLog newModelQuery()
 * @method static Builder|ReservationLog newQuery()
 * @method static Builder|ReservationLog query()
 * @method static Builder|ReservationLog whereAmount($value)
 * @method static Builder|ReservationLog whereCreatedAt($value)
 * @method static Builder|ReservationLog whereDateUsed($value)
 * @method static Builder|ReservationLog whereDescription($value)
 * @method static Builder|ReservationLog whereId($value)
 * @method static Builder|ReservationLog whereReservationId($value)
 * @method static Builder|ReservationLog whereUpdatedAt($value)
 * @property-read string|null $show_created_at
 * @property-read string|null $show_date_used
 * @property-read string|null $show_updated_at
 * @mixin Eloquent
 */
class ReservationLog extends Model
{

    protected $table = 'reservation_log';

    protected $guarded = [];

    public static function columns(array $array = [])
    {
        $columns = ['reservation_id', 'date_used', 'amount', 'description'];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    public $appends = ['show_date_used','show_created_at', 'show_updated_at'];

    protected $hidden = ['created_at','updated_at'];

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
     * @return string|null
     */
    public function getShowDateUsedAttribute()
    {
        return changeDateFormat($this->date_used, UserCustomFormat());
    }

    /**
     * @return BelongsTo
     */
    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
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
        if (!empty($request->status)) {
            $q->where('status', $request->status);
        }
        return $q;
    }
}
