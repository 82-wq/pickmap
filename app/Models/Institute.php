<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;

/**
 * App\Models\Institute
 *
 * @property int $id
 * @property int|null $country_id
 * @property int|null $state_id
 * @property int|null $city_id
 * @property string|null $contact_person_firstname
 * @property string|null $contact_person_lastname
 * @property string|null $contact_person_email
 * @property string|null $contact_person_phone
 * @property string|null $name
 * @property string|null $code
 * @property float|null $latitude
 * @property string|null $longitude
 * @property string|null $type
 * @property string|null $site_address
 * @property string|null $world_rank
 * @property string|null $country_rank
 * @property string|null $iran_rank
 * @property string|null $rank_link
 * @property string|null $campuses
 * @property string|null $facility
 * @property string|null $bachelor_average_tuition_description
 * @property string|null $master_average_tuition
 * @property string|null $master_average_tuition_description
 * @property string|null $number_of_students
 * @property string|null $number_of_int_students
 * @property string|null $founded
 * @property string|null $description
 * @property int|null $create_user_id
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property string|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activities
 * @property-read int|null $activities_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Admission> $admission
 * @property-read int|null $admission_count
 * @property-read \App\Models\City|null $city
 * @property-read \App\Models\Country|null $country
 * @property-read \App\Models\State|null $state
 * @method static \Database\Factories\InstituteFactory factory(...$parameters)
 * @method static Builder|Institute newModelQuery()
 * @method static Builder|Institute newQuery()
 * @method static Builder|Institute query()
 * @method static Builder|Institute whereBachelorAverageTuitionDescription($value)
 * @method static Builder|Institute whereCampuses($value)
 * @method static Builder|Institute whereCityId($value)
 * @method static Builder|Institute whereCode($value)
 * @method static Builder|Institute whereContactPersonEmail($value)
 * @method static Builder|Institute whereContactPersonFirstname($value)
 * @method static Builder|Institute whereContactPersonLastname($value)
 * @method static Builder|Institute whereContactPersonPhone($value)
 * @method static Builder|Institute whereCountryId($value)
 * @method static Builder|Institute whereCountryRank($value)
 * @method static Builder|Institute whereCreateUserId($value)
 * @method static Builder|Institute whereCreatedAt($value)
 * @method static Builder|Institute whereDeletedAt($value)
 * @method static Builder|Institute whereDescription($value)
 * @method static Builder|Institute whereFacility($value)
 * @method static Builder|Institute whereFounded($value)
 * @method static Builder|Institute whereId($value)
 * @method static Builder|Institute whereIranRank($value)
 * @method static Builder|Institute whereLatitude($value)
 * @method static Builder|Institute whereLongitude($value)
 * @method static Builder|Institute whereMasterAverageTuition($value)
 * @method static Builder|Institute whereMasterAverageTuitionDescription($value)
 * @method static Builder|Institute whereName($value)
 * @method static Builder|Institute whereNumberOfIntStudents($value)
 * @method static Builder|Institute whereNumberOfStudents($value)
 * @method static Builder|Institute whereRankLink($value)
 * @method static Builder|Institute whereSiteAddress($value)
 * @method static Builder|Institute whereStateId($value)
 * @method static Builder|Institute whereType($value)
 * @method static Builder|Institute whereUpdatedAt($value)
 * @method static Builder|Institute whereWorldRank($value)
 * @mixin \Eloquent
 */
class Institute extends Model
{
    use HasFactory;

    protected $guarded = [];

	public $timestamps = false;

    public $appends = [];

	public function state()
	{
		return $this->belongsTo(State::class);
	}

	public function country()
	{
		return $this->belongsTo(Country::class);
	}

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function admission()
    {
        return $this->hasMany(Admission::class,'institute');
    }
}
