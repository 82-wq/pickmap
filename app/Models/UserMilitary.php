<?php

namespace App\Models;

use Illuminate\Support\Carbon;
use Morilog\Jalali\CalendarUtils;

/**
 * App\Models\UserMilitary
 *
 * @property int $id
 * @property int|null $user_id
 * @property string|null $status
 * @property int|null $country_id
 * @property int|null $state_id
 * @property int|null $city_id
 * @property string|null $from_date
 * @property string|null $to_date
 * @property string|null $description
 * @property string|null $military_body
 * @property string|null $service_body
 * @property int|null $training_country_id
 * @property int|null $training_state_id
 * @property int|null $training_city_id
 * @property string|null $training_from_date
 * @property string|null $training_to_date
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read \App\Models\City|null $city
 * @property-read \App\Models\Country|null $country
 * @property-read mixed $show_from_date
 * @property-read mixed $show_from_date_jalali
 * @property-read mixed $show_to_date
 * @property-read mixed $show_to_date_jalali
 * @property-read mixed $show_training_from_date
 * @property-read mixed $show_training_from_date_jalali
 * @property-read mixed $show_training_to_date
 * @property-read mixed $show_training_to_date_jalali
 * @property-read \App\Models\State|null $state
 * @property-read \App\Models\City|null $trainingCity
 * @property-read \App\Models\Country|null $trainingCountry
 * @property-read \App\Models\State|null $trainingState
 * @property-read \App\Models\User|null $user
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserMedia> $userMedias
 * @property-read int|null $user_medias_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserMediaArchive> $userMediasArchive
 * @property-read int|null $user_medias_archive_count
 * @method static \Illuminate\Database\Eloquent\Builder|UserMilitary newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserMilitary newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserMilitary query()
 * @method static \Illuminate\Database\Eloquent\Builder|UserMilitary whereCityId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMilitary whereCountryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMilitary whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMilitary whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMilitary whereFromDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMilitary whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMilitary whereMilitaryBody($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMilitary whereServiceBody($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMilitary whereStateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMilitary whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMilitary whereToDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMilitary whereTrainingCityId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMilitary whereTrainingCountryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMilitary whereTrainingFromDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMilitary whereTrainingStateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMilitary whereTrainingToDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMilitary whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMilitary whereUserId($value)
 * @mixin \Eloquent
 */
class UserMilitary extends Model
{

    protected $table = 'user_militaries';

    public static function columns(array $array = [])
    {
        $columns = [
            'user_id',
            'status',
            'country_id',
            'state_id',
            'city_id',
            'from_date',
            'to_date',
            'description',
            'training_country_id',
            'training_state_id',
            'training_city_id',
            'training_from_date',
            'training_to_date',
            'military_body',
            'service_body',
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }

        return $columns;
    }

    protected $guarded = [];

    protected $appends = [
        'show_from_date',
        'show_from_date_jalali',
        'show_to_date',
        'show_to_date_jalali',
        'show_training_from_date',
        'show_training_from_date_jalali',
        'show_training_to_date',
        'show_training_to_date_jalali',
    ];


    public function getShowFromDateAttribute()
    {
        return changeDateFormat($this->from_date, UserCustomFormat());
    }
    public function getShowFromDateJalaliAttribute()
    {
        if(empty($this->from_date))
            return null;
        $date = explode('-',Carbon::parse($this->from_date)->format('Y-m-d'));
        $jalali = CalendarUtils::toJalali($date[0],$date[1],$date[2]);
        return  implode("/", $jalali);
    }

    public function getShowToDateAttribute()
    {
        return changeDateFormat($this->to_date, UserCustomFormat());
    }
    public function getShowToDateJalaliAttribute()
    {
        if(empty($this->to_date))
            return null;
        $date = explode('-',Carbon::parse($this->to_date)->format('Y-m-d'));
        $jalali = CalendarUtils::toJalali($date[0],$date[1],$date[2]);
        return  implode("/", $jalali);
    }
    public function getShowTrainingFromDateAttribute()
    {
        return changeDateFormat($this->training_from_date, UserCustomFormat());
    }

    public function getShowTrainingFromDateJalaliAttribute()
    {
        if(empty($this->training_from_date))
            return null;
        $date = explode('-',Carbon::parse($this->training_from_date)->format('Y-m-d'));
        $jalali = CalendarUtils::toJalali($date[0],$date[1],$date[2]);
        return  implode("/", $jalali);
    }

    public function getShowTrainingToDateAttribute()
    {
        return changeDateFormat($this->training_to_date, UserCustomFormat());
    }
    public function getShowTrainingToDateJalaliAttribute()
    {
        if(empty($this->training_to_date))
            return null;
        $date = explode('-',Carbon::parse($this->training_to_date)->format('Y-m-d'));
        $jalali = CalendarUtils::toJalali($date[0],$date[1],$date[2]);
        return  implode("/", $jalali);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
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

    public function trainingCountry()
    {
        return $this->belongsTo(Country::class);
    }

    public function trainingState()
    {
        return $this->belongsTo(State::class);
    }

    public function trainingCity()
    {
        return $this->belongsTo(City::class);
    }

    public function userMedias()
    {
        return $this->morphMany(UserMedia::class, 'mediaable');
    }

    public function userMediasArchive()
    {
        return $this->morphMany(UserMediaArchive::class, 'mediaable');
    }

}
