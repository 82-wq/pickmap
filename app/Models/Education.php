<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;


/**
 * App\Models\Education
 *
 * @property int $id
 * @property int $user_id
 * @property string $type
 * @property string|null $name
 * @property int|null $university_section
 * @property int|null $country_id
 * @property int|null $state_id
 * @property int|null $city_id
 * @property string|null $from_date
 * @property string|null $to_date
 * @property int|null $is_until_now
 * @property string|null $address
 * @property float|null $average
 * @property string|null $field
 * @property string|null $campus_name
 * @property string|null $degree_type
 * @property string $status
 * @property string|null $reject_note
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property-read \App\Models\City|null $city
 * @property-read \App\Models\Country|null $country
 * @property-read mixed $show_from_date
 * @property-read mixed $show_to_date
 * @property-read \App\Models\State|null $state
 * @property-read \App\Models\User|null $user
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserMedia> $userMedias
 * @property-read int|null $user_medias_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserMediaArchive> $userMediasArchive
 * @property-read int|null $user_medias_archive_count
 * @method static \Database\Factories\EducationFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|Education newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Education newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Education query()
 * @method static \Illuminate\Database\Eloquent\Builder|Education whereAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Education whereAverage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Education whereCampusName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Education whereCityId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Education whereCountryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Education whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Education whereDegreeType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Education whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Education whereField($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Education whereFromDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Education whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Education whereIsUntilNow($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Education whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Education whereRejectNote($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Education whereStateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Education whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Education whereToDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Education whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Education whereUniversitySection($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Education whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Education whereUserId($value)
 * @mixin \Eloquent
 */
class Education extends Model
{
    use HasFactory;
    protected $table = 'educations';

    public static function columns(array $array = [])
    {
        $columns = [
            'user_id',
            'type',
            'name',
            'university_section',
            'country_id',
            'state_id',
            'city_id',
            'from_date',
            'to_date',
            'is_until_now',
            'address',
            'average',
            'field',
            'campus_name',
            'degree_type',
            'status',
            'reject_note',
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }

        return $columns;
    }

    protected $guarded = [];

    protected $appends = [
        'show_from_date',
        'show_to_date'
    ];


    public function getShowFromDateAttribute()
    {
        return changeDateFormat($this->from_date, UserCustomFormat());
    }

    public function getShowToDateAttribute()
    {
        return changeDateFormat($this->to_date, UserCustomFormat());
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

    public function user()
    {
        return $this->belongsTo(User::class);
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
