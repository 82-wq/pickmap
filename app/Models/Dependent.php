<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\Dependent
 *
 * @property int $id
 * @property int $user_id
 * @property string $relative
 * @property string $first_name
 * @property string $last_name
 * @property string|null $passport_number
 * @property int $is_alive
 * @property \Illuminate\Support\Carbon|null $date_of_birth
 * @property string|null $date_of_death
 * @property int|null $country_of_birth
 * @property int|null $state_of_birth
 * @property int|null $city_of_birth
 * @property int|null $country_of_residence
 * @property int|null $state_of_residence
 * @property int|null $city_of_residence
 * @property string|null $residence_address
 * @property string|null $phone_number
 * @property string|null $email
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\DependentCertificateChange> $certificateChanges
 * @property-read int|null $certificate_changes_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\DependentCitizenship> $citizenship
 * @property-read int|null $citizenship_count
 * @property-read \App\Models\City|null $city
 * @property-read \App\Models\City|null $cityOfBirth
 * @property-read \App\Models\City|null $cityOfResidence
 * @property-read \App\Models\Country|null $country
 * @property-read \App\Models\Country|null $countryOfBirth
 * @property-read \App\Models\Country|null $countryOfResidence
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\DependentCertificateChange> $dependentCertificateChange
 * @property-read int|null $dependent_certificate_change_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\DependentCitizenship> $dependentCitizenship
 * @property-read int|null $dependent_citizenship_count
 * @property-read string|null $show_date_of_birth
 * @property-read \App\Models\State|null $state
 * @property-read \App\Models\State|null $stateOfBirth
 * @property-read \App\Models\State|null $stateOfResidence
 * @property-read \App\Models\User|null $user
 * @method static \Database\Factories\DependentFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|Dependent newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Dependent newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Dependent query()
 * @method static \Illuminate\Database\Eloquent\Builder|Dependent whereCityOfBirth($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dependent whereCityOfResidence($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dependent whereCountryOfBirth($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dependent whereCountryOfResidence($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dependent whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dependent whereDateOfBirth($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dependent whereDateOfDeath($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dependent whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dependent whereFirstName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dependent whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dependent whereIsAlive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dependent whereLastName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dependent wherePassportNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dependent wherePhoneNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dependent whereRelative($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dependent whereResidenceAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dependent whereStateOfBirth($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dependent whereStateOfResidence($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dependent whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dependent whereUserId($value)
 * @mixin \Eloquent
 */
class Dependent extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $hidden = [
        'country_of_birth_relation',
        'state_of_birth_relation',
        'city_of_birth_relation',
        'country_of_residence_relation'
    ];



    public static function columns(array $array = [])
    {
        $columns = [
            'user_id',
            'relative',
            'first_name',
            'last_name',
            'passport_number',
            'is_alive',
            'date_of_birth',
            'date_of_death',
            'country_of_birth',
            'state_of_birth',
            'city_of_birth',
            'country_of_residence',
            'state_of_residence',
            'city_of_residence',
            'residence_address',
            'phone_number',
            'email',
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }

        return $columns;
    }

    protected $with = [
        'countryOfBirth',
        'stateOfBirth',
        'cityOfBirth',
        'countryOfResidence',
        'stateOfResidence',
        'cityOfResidence',
        'certificateChanges',
        'citizenship',
    ];
    protected $casts = [
        'date_of_birth' => 'date:Y-m-d',
    ];

    public $appends = [
        'show_date_of_birth',
    ];

    /**
     * @return string|null
     */
    public function getShowDateOfBirthAttribute()
    {
        return changeDateFormat($this->date_of_birth, UserCustomFormat());
    }

    public function user()
    {
        return $this->belongsTo(User::class,'user_id');
    }
    public static function alreadyExists($userId,$relative)
    {
        return self::query()
                ->where('user_id',$userId)
                ->where('relative',$relative)
                ->first();
    }




    public function countryOfBirth()
    {
        return $this->belongsTo(Country::class,'country_of_birth');
    }

    public function stateOfBirth()
    {
        return $this->belongsTo(State::class,'state_of_birth');
    }

    public function cityOfBirth()
    {
        return $this->belongsTo(City::class,'city_of_birth');
    }

    public function countryOfResidence()
    {
        return $this->belongsTo(Country::class,'country_of_residence');
    }

    public function stateOfResidence()
    {
        return $this->belongsTo(State::class,'state_of_residence');
    }

    public function cityOfResidence()
    {
        return $this->belongsTo(City::class,'city_of_residence');
    }

    public function certificateChanges()
    {
        return $this->hasMany(DependentCertificateChange::class,'dependent_id');
    }

    public function citizenship()
    {
        return $this->hasMany(DependentCitizenship::class,'dependent_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     * @test
     */
    public function country()
    {
        return $this->belongsTo(Country::class,'country_of_birth');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     * @test
     */
    public function state()
    {
        return $this->belongsTo(State::class,'state_of_birth');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     * @test
     */
    public function city()
    {
        return $this->belongsTo(City::class,'city_of_birth');
    }


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     * @test
     */
    public function dependentCertificateChange()
    {
        return $this->hasMany(DependentCertificateChange::class,'dependent_id');
    }


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     * @test
     */
    public function dependentCitizenship()
    {
        return $this->hasMany(DependentCitizenship::class,'dependent_id');
    }
}
