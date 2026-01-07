<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Carbon;
use Morilog\Jalali\CalendarUtils;

/**
 * App\Models\UserVisaHistory
 *
 * @property int $id
 * @property int $user_id
 * @property int $is_rejected
 * @property int|null $country_id
 * @property int|null $state_id
 * @property int|null $city_id
 * @property string|null $visa_type
 * @property string|null $get_at
 * @property string|null $expired_at
 * @property string|null $enter_country_at
 * @property string|null $exit_country_at
 * @property string|null $families
 * @property string|null $travel_reason
 * @property string|null $rejected_at
 * @property string|null $reject_reason
 * @property int|null $has_assessment
 * @property Carbon $created_at
 * @property Carbon|null $updated_at
 * @property-read \App\Models\City|null $city
 * @property-read \App\Models\Country|null $country
 * @property-read mixed $show_enter_country_at
 * @property-read mixed $show_enter_country_at_jalali
 * @property-read mixed $show_exit_country_at
 * @property-read mixed $show_exit_country_at_jalali
 * @property-read mixed $show_expired_at
 * @property-read mixed $show_expired_at_jalali
 * @property-read mixed $show_get_at
 * @property-read mixed $show_get_at_jalali
 * @property-read mixed $show_rejected_at
 * @property-read mixed $show_rejected_at_jalali
 * @property-read \App\Models\State|null $state
 * @property-read \App\Models\User|null $user
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserMedia> $userMedias
 * @property-read int|null $user_medias_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserMediaArchive> $userMediasArchive
 * @property-read int|null $user_medias_archive_count
 * @method static \Database\Factories\UserVisaHistoryFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|UserVisaHistory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserVisaHistory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserVisaHistory query()
 * @method static \Illuminate\Database\Eloquent\Builder|UserVisaHistory whereCityId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserVisaHistory whereCountryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserVisaHistory whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserVisaHistory whereEnterCountryAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserVisaHistory whereExitCountryAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserVisaHistory whereExpiredAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserVisaHistory whereFamilies($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserVisaHistory whereGetAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserVisaHistory whereHasAssessment($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserVisaHistory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserVisaHistory whereIsRejected($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserVisaHistory whereRejectReason($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserVisaHistory whereRejectedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserVisaHistory whereStateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserVisaHistory whereTravelReason($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserVisaHistory whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserVisaHistory whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserVisaHistory whereVisaType($value)
 * @mixin \Eloquent
 */
class UserVisaHistory extends Model
{
    use HasFactory;
    protected $table = 'user_visa_histories';

    public static function columns(array $array = [])
    {
        $columns = [
            'user_id',
            'is_rejected',
            'country_id',
            'state_id',
            'city_id',
            'visa_type',
            'get_at',
            'expired_at',
            'rejected_at',
            'reject_reason',
            'enter_country_at',
            'exit_country_at',
            'families',
            'travel_reason',
            'has_assessment'
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }

        return $columns;
    }

    protected $guarded = [];

    protected $appends = [
        'show_get_at',
        'show_get_at_jalali',
        'show_expired_at',
        'show_expired_at_jalali',
        'show_rejected_at',
        'show_rejected_at_jalali',
    ];

    public function getShowGetAtAttribute()
    {
        return changeDateFormat($this->get_at, UserCustomFormat());
    }
    public function getShowExpiredAtAttribute()
    {
        return changeDateFormat($this->expired_at, UserCustomFormat());
    }
    public function getShowExpiredAtJalaliAttribute()
    {
        if(empty($this->expired_at))
            return null;
        $date = explode('-',Carbon::parse($this->expired_at)->format('Y-m-d'));
        $jalali = CalendarUtils::toJalali($date[0],$date[1],$date[2]);
        return  implode("/", $jalali);
    }
    public function getShowGetAtJalaliAttribute()
    {
        if(empty($this->get_at))
            return null;
        $date = explode('-',Carbon::parse($this->get_at)->format('Y-m-d'));
        $jalali = CalendarUtils::toJalali($date[0],$date[1],$date[2]);
        return  implode("/", $jalali);
    }

    public function getShowEnterCountryAtAttribute()
    {
        return changeDateFormat($this->enter_country_at, UserCustomFormat());
    }
    public function getShowEnterCountryAtJalaliAttribute()
    {
        if(empty($this->enter_country_at))
            return null;
        $date = explode('-',Carbon::parse($this->enter_country_at)->format('Y-m-d'));
        $jalali = CalendarUtils::toJalali($date[0],$date[1],$date[2]);
        return  implode("/", $jalali);
    }

    public function getShowExitCountryAtAttribute()
    {
        return changeDateFormat($this->exit_country_at, UserCustomFormat());
    }

    public function getShowExitCountryAtJalaliAttribute()
    {
        if(empty($this->exit_country_at))
            return null;
        $date = explode('-',Carbon::parse($this->exit_country_at)->format('Y-m-d'));
        $jalali = CalendarUtils::toJalali($date[0],$date[1],$date[2]);
        return  implode("/", $jalali);
    }

    public function getShowRejectedAtAttribute()
    {
        return changeDateFormat($this->rejected_at, UserCustomFormat());
    }

    public function getShowRejectedAtJalaliAttribute()
    {
        if(empty($this->rejected_at))
            return null;
        $date = explode('-',Carbon::parse($this->rejected_at)->format('Y-m-d'));
        $jalali = CalendarUtils::toJalali($date[0],$date[1],$date[2]);
        return  implode("/", $jalali);
    }

    // use case this method is in to class App\Http\Resources\Application\V3\UserVisaHistoryResource
    // and just return a readable text to know about current object
    public function getReadableName($readable = false)
    {
        return $readable ? __('visa') : 'visa';
    }

    public function country()
    {
//        if($this->country_id == 0){
//            return ['id'=>0,'full_name'=>'Shingen visa'];
//        }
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

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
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
