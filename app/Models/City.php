<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

/**
 * Class City
 *
 * @package App\Models
 * @property int    id
 * @property int    state_id
 * @property string name
 * @property string description
 * @property string slug
 * @property string|null $welsh_name
 * @property string|null $state_code
 * @property int $country_id
 * @property string|null $country_code
 * @property string|null $latitude
 * @property string|null $longitude
 * @property int $flag
 * @property string|null $wikiDataId Rapid API GeoDB Cities
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activities
 * @property-read int|null $activities_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Address> $address
 * @property-read int|null $address_count
 * @property-read \App\Models\Country|null $country
 * @property-read \App\Models\State|null $state
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TripHistory> $tripHistory
 * @property-read int|null $trip_history_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserVisaHistory> $userVisaHistory
 * @property-read int|null $user_visa_history_count
 * @method static \Database\Factories\CityFactory factory(...$parameters)
 * @method static Builder|City newModelQuery()
 * @method static Builder|City newQuery()
 * @method static Builder|City query()
 * @method static Builder|City whereCountryCode($value)
 * @method static Builder|City whereCountryId($value)
 * @method static Builder|City whereFlag($value)
 * @method static Builder|City whereId($value)
 * @method static Builder|City whereLatitude($value)
 * @method static Builder|City whereLongitude($value)
 * @method static Builder|City whereName($value)
 * @method static Builder|City whereStateCode($value)
 * @method static Builder|City whereStateId($value)
 * @method static Builder|City whereWelshName($value)
 * @method static Builder|City whereWikiDataId($value)
 * @mixin \Eloquent
 */
class City extends Model
{
    use HasFactory;

	protected $guarded = [];

	public $timestamps = false;

	public static function columns(array $array = [])
	{
		$columns = [
		    'state_id',
            'name',
            'state_code',
            'country_id',
            'country_code',
            'latitude',
            'longitude',
            'flag',
        ];
		if (!empty($array[0])) {
			$columns = array_merge($columns, $array);
		}
		return $columns;
	}

    public $appends = [];


	public function state()
	{
		return $this->belongsTo(State::class,'state_id');
	}


	public function country()
	{
        return $this->belongsTo(Country::class,'country_id');
//		$state = $this->state->country();
	}

    /***
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function address() : HasMany
	{
        return $this->hasMany(Address::class);
	}


    public function userVisaHistory()
    {
        return $this->hasMany(UserVisaHistory::class,'city_id');
    }

    public function tripHistory(): HasMany
    {
        return $this->hasMany(TripHistory::class,'city_id');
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
        if (!empty($request->state_id)) {
            $q->where('state_id', $request->state_id);
        }
        if (!empty($request->country_id)) {
            $q->whereIn('state_id', State::where('country_id',$request->country_id)->pluck('id'));
        }
        return $q;
    }
}
