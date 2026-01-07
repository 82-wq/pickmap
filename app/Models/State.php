<?php

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Spatie\Activitylog\Models\Activity;

/**
 * Class State
 * This is the model class for table "states"
 *
 * @property int                        $id
 * @property int                        $country_id
 * @property string                     $name
 * @property string|null                $description
 * @property string|null                $slug
 * @property Carbon|null                $created_at
 * @property Carbon|null                $updated_at
 * @property string|null                $deleted_at
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @property-read Country               $country
 * @method static Builder|State newModelQuery()
 * @method static Builder|State newQuery()
 * @method static Builder|State query()
 * @method static Builder|State whereCountryId($value)
 * @method static Builder|State whereCreatedAt($value)
 * @method static Builder|State whereDeletedAt($value)
 * @method static Builder|State whereDescription($value)
 * @method static Builder|State whereId($value)
 * @method static Builder|State whereName($value)
 * @method static Builder|State whereSlug($value)
 * @method static Builder|State whereUpdatedAt($value)
 * @property string|null $country_code
 * @property string|null $fips_code
 * @property string|null $iso2
 * @property string|null $type
 * @property string|null $latitude
 * @property string|null $longitude
 * @property int $flag
 * @property string|null $wikiDataId Rapid API GeoDB Cities
 * @property-read Collection<int, \App\Models\Address> $address
 * @property-read int|null $address_count
 * @property-read Collection<int, \App\Models\City> $cities
 * @property-read int|null $cities_count
 * @property-read Collection<int, \App\Models\TripHistory> $tripHistory
 * @property-read int|null $trip_history_count
 * @property-read Collection<int, \App\Models\UserVisaHistory> $userVisaHistory
 * @property-read int|null $user_visa_history_count
 * @method static \Database\Factories\StateFactory factory(...$parameters)
 * @method static Builder|State whereCountryCode($value)
 * @method static Builder|State whereFipsCode($value)
 * @method static Builder|State whereFlag($value)
 * @method static Builder|State whereIso2($value)
 * @method static Builder|State whereLatitude($value)
 * @method static Builder|State whereLongitude($value)
 * @method static Builder|State whereType($value)
 * @method static Builder|State whereWikiDataId($value)
 * @mixin Eloquent
 */
class State extends Model
{
    use HasFactory;
    protected $guarded = [];

    protected $fillable = ['country_id'];

    public static function columns(array $array = [])
    {
        $columns = [
            'country_id',
            'name',
            'country_code',
            'fips_code',
            'iso2',
            'type',
            'latitude',
            'longitude',
            'flag',
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    /**
     * @return BelongsTo
     */
    public function country()
    {
        return $this->belongsTo(Country::class,'country_id');
    }

    /**
     * @return HasMany
     */
    public function cities()
    {
        return $this->hasMany(City::class);
    }

    /**
     * @return HasMany
     */
    public function address()
    {
        return $this->hasMany(Address::class);
    }

    public function userVisaHistory()
    {
        return $this->hasMany(UserVisaHistory::class,'state_id');
    }


    public function tripHistory(): HasMany
    {
        return $this->hasMany(TripHistory::class,'state_id');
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
            $q = $q->where('id', $request->state_id);
        }
        if (!empty($request->country_id)) {
            $q = $q->where('country_id', $request->country_id);
        }
        return $q;
    }

}
