<?php

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Models\Activity;

/**
 * Class Address
 * This is the model class for table "addresses"
 *
 * @property int                        $id
 * @property int|null                   $user_id
 * @property mixed|null                 $from_date
 * @property mixed|null                 $to_date
 * @property string|null                $address
 * @property string                     $status
 * @property string|null                $note
 * @property mixed|null                 $created_at
 * @property mixed|null                 $updated_at
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @property-read string|null           $show_created_at
 * @property-read string|null           $show_from_date
 * @property-read string|null           $show_to_date
 * @property-read string|null           $show_updated_at
 * @property-read User|null             $user
 * @method static Builder|Address newModelQuery()
 * @method static Builder|Address newQuery()
 * @method static Builder|Address query()
 * @method static Builder|Address whereAddress($value)
 * @method static Builder|Address whereCreatedAt($value)
 * @method static Builder|Address whereFromDate($value)
 * @method static Builder|Address whereId($value)
 * @method static Builder|Address whereNote($value)
 * @method static Builder|Address whereStatus($value)
 * @method static Builder|Address whereToDate($value)
 * @method static Builder|Address whereUpdatedAt($value)
 * @method static Builder|Address whereUserId($value)
 * @property int|null $country_id
 * @property int|null $state_id
 * @property int|null $city_id
 * @property string|null $zip_code
 * @property int|null $is_until_now
 * @property-read \App\Models\City|null $city
 * @property-read \App\Models\Country|null $country
 * @property-read string|null $show_from_date_jalali
 * @property-read string|null $show_to_date_jalali
 * @property-read \App\Models\State|null $state
 * @method static \Database\Factories\AddressFactory factory(...$parameters)
 * @method static Builder|Address whereCityId($value)
 * @method static Builder|Address whereCountryId($value)
 * @method static Builder|Address whereIsUntilNow($value)
 * @method static Builder|Address whereStateId($value)
 * @method static Builder|Address whereZipCode($value)
 * @mixin Eloquent
 */
class Address extends Model
{
    use HasFactory;
    protected $guarded = [];

    public static function columns(array $array = [])
    {
        $columns = ['user_id','zip_code','country_id','state_id','city_id', 'from_date', 'to_date', 'is_until_now', 'address', 'status', 'note'];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    protected $casts = [
        'from_date'  => 'date:Y-m-d',
        'to_date'    => 'date:Y-m-d',
        'created_at' => 'date:Y-m-d',
        'updated_at' => 'date:Y-m-d',
    ];

    public $appends = [
        'show_from_date',
        'show_from_date_jalali',
        'show_to_date',
        'show_to_date_jalali',
        'show_created_at',
        'show_updated_at'];


    /**
     * @return string|null
     */
    public function getShowFromDateAttribute()
    {
        return changeDateFormat($this->from_date, UserCustomFormat());
    }
    /**
     * @return string|null
     */
    public function getShowFromDateJalaliAttribute()
    {
        return date_to_jdate($this->from_date,false);
    }

    /**
     * @return string|null
     */
    public function getShowToDateAttribute()
    {
        return changeDateFormat($this->to_date, UserCustomFormat());
    } /**
     * @return string|null
     */
    public function getShowToDateJalaliAttribute()
    {
        return date_to_jdate($this->to_date,false);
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


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function state()
    {
        return $this->belongsTo(State::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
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
        if (!empty($request->country_id)) {
            $q->where('country_id', $request->country_id);
        }
        if (!empty($request->state_id)) {
            $q->where('state_id', $request->state_id);
        }
        if (!empty($request->city_id)) {
            $q->where('city_id', $request->city_id);
        }
        if (!empty($request->user_id)) {
            $q->where('user_id', $request->user_id);
        }
        if (!empty($request->status)) {
            $q->where('status', $request->status);
        }
        return $q;
    }

    //    public function apply(Builder $builder, Model $model)
    //    {
    //        $builder->where('user_id', '=', 53);
    //    }
    //    public function scopePopular($query)
    //    {
    //        return $query->where('votes', '>', 100);
    //    }


}
