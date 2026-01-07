<?php

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Spatie\Activitylog\Models\Activity;

/**
 * Class Country
 * This is the model class for table "countries"
 *
 * @property int                        $id
 * @property string                     $name
 * @property string                     $name_fa
 * @property string                     $abbreviation
 * @property string                     $currency
 * @property int                        $is_visible
 * @property string|null                $slug
 * @property Carbon|null                $created_at
 * @property Carbon|null                $updated_at
 * @property string|null                $deleted_at
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @property-read string|null           $show_created_at
 * @property-read mixed                 $show_is_visible
 * @property-read string|null           $show_updated_at
 * @property-read Collection|State[]    $states
 * @property-read int|null              $states_count
 * @method static Builder|Country newModelQuery()
 * @method static Builder|Country newQuery()
 * @method static Builder|Country query()
 * @method static Builder|Country whereAbbreviation($value)
 * @method static Builder|Country whereCreatedAt($value)
 * @method static Builder|Country whereCurrency($value)
 * @method static Builder|Country whereDeletedAt($value)
 * @method static Builder|Country whereId($value)
 * @method static Builder|Country whereIsVisible($value)
 * @method static Builder|Country whereName($value)
 * @method static Builder|Country whereNameFa($value)
 * @method static Builder|Country whereSlug($value)
 * @method static Builder|Country whereUpdatedAt($value)
 * @property string|null $iso3
 * @property string|null $numeric_code
 * @property string|null $iso2
 * @property string|null $phonecode
 * @property string|null $phone
 * @property string|null $capital
 * @property string|null $currency_name
 * @property string|null $currency_symbol
 * @property string|null $tld
 * @property string|null $native
 * @property string|null $region
 * @property string|null $subregion
 * @property string|null $timezones
 * @property string|null $translations
 * @property string|null $latitude
 * @property string|null $longitude
 * @property string|null $emoji
 * @property string|null $emojiU
 * @property int $flag
 * @property string|null $wikiDataId Rapid API GeoDB Cities
 * @property-read Collection<int, \App\Models\Address> $address
 * @property-read int|null $address_count
 * @property-read Collection<int, \App\Models\Admission> $admission
 * @property-read int|null $admission_count
 * @property-read Collection<int, \App\Models\City> $city
 * @property-read int|null $city_count
 * @property-read mixed $show_is_flag
 * @property-read Collection<int, \App\Models\TripHistory> $tripHistory
 * @property-read int|null $trip_history_count
 * @property-read Collection<int, \App\Models\UserVisaHistory> $userVisaHistory
 * @property-read int|null $user_visa_history_count
 * @method static \Database\Factories\CountryFactory factory(...$parameters)
 * @method static Builder|Country whereCapital($value)
 * @method static Builder|Country whereCurrencyName($value)
 * @method static Builder|Country whereCurrencySymbol($value)
 * @method static Builder|Country whereEmoji($value)
 * @method static Builder|Country whereEmojiU($value)
 * @method static Builder|Country whereFlag($value)
 * @method static Builder|Country whereIso2($value)
 * @method static Builder|Country whereIso3($value)
 * @method static Builder|Country whereLatitude($value)
 * @method static Builder|Country whereLongitude($value)
 * @method static Builder|Country whereNative($value)
 * @method static Builder|Country whereNumericCode($value)
 * @method static Builder|Country wherePhone($value)
 * @method static Builder|Country wherePhonecode($value)
 * @method static Builder|Country whereRegion($value)
 * @method static Builder|Country whereSubregion($value)
 * @method static Builder|Country whereTimezones($value)
 * @method static Builder|Country whereTld($value)
 * @method static Builder|Country whereTranslations($value)
 * @method static Builder|Country whereWikiDataId($value)
 * @mixin Eloquent
 */
class Country extends Model
{

    use HasFactory;

    protected $guarded = [];

    public static function columns(array $array = [])
    {
        $columns = [
            'name',
            'iso3',
            'numeric_code',
            'iso2',
            'phonecode',
            'capital',
            'currency',
            'currency_name',
            'currency_symbol',
            'tld',
            'native',
            'region',
            'subregion',
            'timezones',
            'translations',
            'latitude',
            'longitude',
            'emoji',
            'emojiU',
            'flag',
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    public $appends = ['show_is_flag', 'show_created_at', 'show_updated_at','full_name','country_code'];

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
    public function getFullNameAttribute()
    {
        return $this->name;
    }

    public function getCountryCodeAttribute()
    {
        return $this->phone;
    }

    /**
     * @return string|null
     */
    public function getShowUpdatedAtAttribute()
    {
        return changeDateFormat($this->updated_at, UserCustomFormat());
    }
    public function getShowIsFlagAttribute()
    {
        $text = $this->flag == 1 ? __('Yes') : __('No');
        $class = $this->flag == 1 ? 'text-success' : 'text-danger';
        return $this->makeCustomSpan($text, $class);
    }

    /**
     * @return HasMany
     */
    public function states()
    {
        return $this->hasMany(State::class,'country_id');
    }

//    /**
//     * @return HasMany
//     */
//    public function state()
//    {
//        return $this->hasMany(State::class,'country_id');
//    }
    /**
     * @return HasMany
     */

    public function city()
    {
        return $this->hasMany(City::class,'country_id');
    }


    public function address()
    {
        return $this->hasMany(Address::class,'country_id');
    }

    public function admission()
    {
        return $this->hasMany(Admission::class, 'country_id');
    }


    public function userVisaHistory()
    {
        return $this->hasMany(UserVisaHistory::class,'country_id');
    }

    public function tripHistory(): HasMany
    {
        return $this->hasMany(TripHistory::class,'country_id');
    }
    /**
     * Scope a query to only include popular users.
     *
     * @param string $keyword
     * @param array  $columns
     *
     * @return Builder
     */
    public static function WhereLike($keyword = '', $columns = ['name'])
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
        return $q;
    }
}
