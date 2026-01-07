<?php

namespace App\Models;

use Carbon\Carbon;
use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Models\Activity;

/**
 * Class Reservation
 * This is the model class for table "reservations"
 *
 * @property int                                  $id
 * @property int|null                             $apply_id
 * @property int                                  $user_id
 * @property int                                  $visa_id
 * @property int                                  $service_id
 * @property string                               $unit
 * @property int                                  $max_amount
 * @property int|null                             $original_price
 * @property int|null                             $discount_percent
 * @property int|null                             $price_paid
 * @property string|null                          $maximum_usage_time
 * @property string                               $type
 * @property \Illuminate\Support\Carbon|null      $created_at
 * @property \Illuminate\Support\Carbon|null      $updated_at
 * @property-read Collection|Activity[]           $activities
 * @property-read int|null                        $activities_count
 * @property-read int                             $days_left
 * @property-read string|null                     $show_created_at
 * @property-read string|null                     $show_updated_at
 * @property-read array|string|null               $unit_fa
 * @property-read Collection|ReservationLog[]     $reservationLogs
 * @property-read int|null                        $reservation_logs_count
 * @property-read Collection|ReservationSession[] $reservationSessions
 * @property-read int|null                        $reservation_sessions_count
 * @property-read Service                         $service
 * @property-read User                            $user
 * @property-read Visa                            $visa
 * @method static Builder|Reservation newModelQuery()
 * @method static Builder|Reservation newQuery()
 * @method static Builder|Reservation query()
 * @method static Builder|Reservation whereApplyId($value)
 * @method static Builder|Reservation whereCreatedAt($value)
 * @method static Builder|Reservation whereDiscountPercent($value)
 * @method static Builder|Reservation whereId($value)
 * @method static Builder|Reservation whereMaxAmount($value)
 * @method static Builder|Reservation whereMaximumUsageTime($value)
 * @method static Builder|Reservation whereOriginalPrice($value)
 * @method static Builder|Reservation wherePricePaid($value)
 * @method static Builder|Reservation whereServiceId($value)
 * @method static Builder|Reservation whereType($value)
 * @method static Builder|Reservation whereUnit($value)
 * @method static Builder|Reservation whereUpdatedAt($value)
 * @method static Builder|Reservation whereUserId($value)
 * @method static Builder|Reservation whereVisaId($value)
 * @property string|null $description
 * @property-read Collection<int, \App\Models\FileNote> $fileNotes
 * @property-read int|null $file_notes_count
 * @property-read array|string|null $service_name
 * @property-read array|string|null $show_unit
 * @property-read array|string|null $show_unit_price
 * @method static Builder|Reservation whereDescription($value)
 * @mixin Eloquent
 */
class Reservation extends Model
{

    protected $guarded = [];

    public static function columns(array $array = [])
    {
        $columns = [
            'apply_id',
            'user_id',
            'visa_id',
            'service_id',
            'unit',
            'max_amount',
            'original_price',
            'discount_percent',
            'price_paid',
            'maximum_usage_time',
            'type'
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    public $with = ['service'];

    public $appends = ['service_name','show_unit', 'days_left','show_unit_price', 'show_created_at', 'show_updated_at'];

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
     * @return array|string|null
     */
    public function getServiceNameAttribute()
    {
        return !empty($this->service) ? $this->service->name : '';
    }

    /**
     * @return array|string|null
     */
    public function getShowUnitAttribute()
    {
        return __($this->unit);
    }


    /**
     * @return array|string|null
     */
    public function getShowUnitPriceAttribute()
    {
        return ' AUD';
    }

    /**
     * @return int
     */
    public function getDaysLeftAttribute()
    {
        $date = Carbon::parse($this->maximum_usage_time);
        $diff = $date->diffInDays(Carbon::now());
        return ($diff + 1);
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
     * @return BelongsTo
     */
    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * @return HasMany
     */
    public function fileNotes()
    {
        return $this->hasMany(FileNote::class)->orderBy('id', 'DESC');
    }

    /**
     * @return HasMany
     */
    public function reservationLogs()
    {
        return $this->hasMany(ReservationLog::class)->orderBy('id', 'DESC');
    }

    /**
     * @return HasMany
     */
    public function reservationSessions()
    {
        return $this->hasMany(ReservationSession::class)->orderBy('id', 'ASC');
    }

    /**
     * Scope a query to only include popular users.
     *
     * @param string $keyword
     * @param array  $columns
     *
     * @return Builder
     */
    public static function WhereLike($keyword = '', $columns = ['unit', 'max_amount', 'original_price'])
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
        if ($request->apply_id) {
            $q->where('apply_id', $request->apply_id);
        }
        if (!empty($request->user_id)) {
            $q->where('user_id', $request->user_id);
        }
        if (!empty($request->visa_id)) {
            $q->where('visa_id', $request->visa_id);
        }
        if (!empty($request->service_id)) {
            $q->where('service_id', $request->service_id);
        }
        if (!empty($request->type)) {
            $q->where('type', $request->type);
        }

        return $q;
    }

    /**
     * Scope a query to only include popular users.
     *
     * @param       $request
     * @param       $Reservation_id
     *
     * @return int
     */
    public static function MakeReservationSession($request, $Reservation_id)
    {
        if ($request->unit == 'Session') {
            for ($i = 1; $i <= $request->max_amount; $i++) {
                ReservationSession::insert([
                    'reservation_id' => $Reservation_id,
                    'session_number' => $i,
                    'participate'    => 0
                ]);
            }
        }
        return 1;
    }



}
