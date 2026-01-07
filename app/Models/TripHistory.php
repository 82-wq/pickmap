<?php

namespace App\Models;

use App\Constants\CitizenshipConstant;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Morilog\Jalali\CalendarUtils;

/**
 * App\Models\TripHistory
 *
 * @property int $id
 * @property int|null $is_visa_needed
 * @property int|null $country_id
 * @property int|null $state_id
 * @property int|null $city_id
 * @property string|null $enter_country_at
 * @property string|null $exit_country_at
 * @property string|null $families
 * @property string|null $travel_reason
 * @property int $user_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\City|null $city
 * @property-read \App\Models\Country|null $country
 * @property-read mixed $show_created_at
 * @property-read mixed $show_enter_country_at
 * @property-read mixed $show_enter_country_at_jalali
 * @property-read mixed $show_exit_country_at
 * @property-read mixed $show_exit_country_at_jalali
 * @property-read mixed $show_updated_at
 * @property-read \App\Models\State|null $state
 * @property-read \App\Models\User|null $user
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserMedia> $userMedias
 * @property-read int|null $user_medias_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserMediaArchive> $userMediasArchive
 * @property-read int|null $user_medias_archive_count
 * @method static \Database\Factories\TripHistoryFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|TripHistory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TripHistory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TripHistory query()
 * @method static \Illuminate\Database\Eloquent\Builder|TripHistory whereCityId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TripHistory whereCountryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TripHistory whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TripHistory whereEnterCountryAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TripHistory whereExitCountryAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TripHistory whereFamilies($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TripHistory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TripHistory whereIsVisaNeeded($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TripHistory whereStateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TripHistory whereTravelReason($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TripHistory whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TripHistory whereUserId($value)
 * @mixin \Eloquent
 */
class TripHistory extends Model
{
    use HasFactory;
    protected $table = 'trips_history';
    public $appends = ['show_created_at', 'show_updated_at', 'show_enter_country_at', 'show_exit_country_at','show_exit_country_at_jalali','show_enter_country_at_jalali'];
    public $guarded = [];

    public static function columns(array $array = [])
    {
        $columns = [
            'is_visa_needed',
            'country_id',
            'state_id',
            'city_id',
            'user_id',
            'enter_country_at',
            'exit_country_at',
            'families',
            'travel_reason',
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    public function getReadableName($readable = false)
    {
        return $readable ? __('TripsHistory') : 'TripsHistory';
    }


    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }
    public function state()
    {
        return $this->belongsTo(State::class, 'state_id');
    }
    public function city()
    {
        return $this->belongsTo(City::class, 'city_id');
    }

    public function getShowCreatedAtAttribute()
    {
        return changeDateFormat($this->created_at, UserCustomFormat());
    }

    public function getShowUpdatedAtAttribute()
    {
        return changeDateFormat($this->updated_at, UserCustomFormat());
    }

    public function getShowEnterCountryAtAttribute()
    {
        return changeDateFormat($this->enter_country_at, UserCustomFormat(),'Y-m-d');
    }
    public function getShowEnterCountryAtJalaliAttribute()
    {
        if(empty($this->enter_country_at))
            return null;
        $date = explode('-', \Illuminate\Support\Carbon::parse($this->enter_country_at)->format('Y-m-d'));
        $jalali = CalendarUtils::toJalali($date[0],$date[1],$date[2]);
        return  implode("/", $jalali);
    }
    public function getShowExitCountryAtJalaliAttribute()
    {
        if(empty($this->exit_country_at))
            return null;
        $date = explode('-', \Illuminate\Support\Carbon::parse($this->exit_country_at)->format('Y-m-d'));
        $jalali = CalendarUtils::toJalali($date[0],$date[1],$date[2]);
        return  implode("/", $jalali);
    }

    public function getShowExitCountryAtAttribute()
    {
        return changeDateFormat($this->exit_country_at, UserCustomFormat(),'Y-m-d');
    }

    public function userMedias()
    {
        return $this->morphMany(UserMedia::class,'mediaable');
    }

    public function userMediasArchive()
    {
        return $this->morphMany(UserMediaArchive::class, 'mediaable');
    }

}
