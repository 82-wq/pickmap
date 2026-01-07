<?php

namespace App\Models;


/**
 * App\Models\AustralianFamily
 *
 * @property int $id
 * @property int $user_id
 * @property string $relation
 * @property string|null $first_name
 * @property string|null $last_name
 * @property string|null $birth_date
 * @property int|null $birth_country_id
 * @property int|null $birth_state_id
 * @property int|null $birth_city_id
 * @property int|null $state_id
 * @property int|null $city_id
 * @property string|null $address
 * @property string|null $phone
 * @property string|null $email
 * @property string|null $postal_code
 * @property string|null $employed
 * @property string|null $job_address
 * @property string|null $job_title
 * @property int|null $job_state_id
 * @property int|null $job_city_id
 * @property string|null $job_postal_code
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\City|null $birthCity
 * @property-read \App\Models\Country|null $birthCountry
 * @property-read \App\Models\State|null $birthState
 * @property-read \App\Models\City|null $city
 * @property-read mixed $show_birth_date
 * @property-read \App\Models\City|null $jobCity
 * @property-read \App\Models\State|null $jobState
 * @property-read \App\Models\State|null $state
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily query()
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily whereAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily whereBirthCityId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily whereBirthCountryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily whereBirthDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily whereBirthStateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily whereCityId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily whereEmployed($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily whereFirstName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily whereJobAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily whereJobCityId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily whereJobPostalCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily whereJobStateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily whereJobTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily whereLastName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily wherePostalCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily whereRelation($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily whereStateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily whereUserId($value)
 * @mixin \Eloquent
 */
class AustralianFamily extends Model
{

    protected $table = 'australian_families';

    public static function columns(array $array = [])
    {
        $columns = [
            'user_id',
            'relation',
            'first_name',
            'last_name',
            'birth_date',
            'birth_country_id',
            'birth_state_id',
            'birth_city_id',
            'state_id',         //living
            'city_id',          //living
            'address',          //living
            'phone',            //living
            'email',            //living
            'postal_code',      //living
            'employed',         // job
            'job_address',      // job
            'job_title',        // job
            'job_state_id',     // job
            'job_city_id',      // job
            'job_postal_code',  // job
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }

        return $columns;
    }

    protected $guarded = [];

    protected $appends = [
        'show_birth_date',
    ];

    public function getShowBirthDateAttribute()
    {
        return changeDateFormat($this->birth_date, UserCustomFormat());
    }

    public function birthCountry()
    {
        return $this->belongsTo(Country::class, 'birth_country_id');
    }

    public function birthState()
    {
        return $this->belongsTo(State::class, 'birth_state_id');
    }

    public function birthCity()
    {
        return $this->belongsTo(City::class, 'birth_city_id');
    }

    public function state()
    {
        return $this->belongsTo(State::class, 'state_id');
    }

    public function jobState()
    {
        return $this->belongsTo(State::class, 'job_state_id');
    }

    public function city()
    {
        return $this->belongsTo(City::class, 'city_id');
    }

    public function jobCity()
    {
        return $this->belongsTo(City::class, 'job_city_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

}
