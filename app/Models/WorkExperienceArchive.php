<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Morilog\Jalali\Jalalian;
use Spatie\Activitylog\Models\Activity;
use Morilog\Jalali\CalendarUtils;

/**
 * App\Models\WorkExperienceArchive
 *
 * @property int $id
 * @property int $user_id
 * @property int|null $work_experiences_id
 * @property string|null $archive_name
 * @property string|null $title
 * @property string|null $code
 * @property string|null $code_description
 * @property string|null $used_for
 * @property string|null $company
 * @property int|null $has_insurance
 * @property int|null $country_id
 * @property int|null $state_id
 * @property int|null $city_id
 * @property string|null $address
 * @property string|null $from_date
 * @property string|null $to_date
 * @property int|null $is_until_now
 * @property string|null $description
 * @property string|null $type
 * @property int|null $hours
 * @property string|null $user_draft
 * @property string|null $user_draft_status
 * @property string|null $user_draft_reject_note
 * @property string $status
 * @property string|null $reject_note
 * @property int|null $is_scenario
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Activity> $activities
 * @property-read int|null $activities_count
 * @property-read \App\Models\City|null $city
 * @property-read \App\Models\Country|null $country
 * @property-read mixed $show_from_date
 * @property-read mixed $show_to_date
 * @property-read \App\Models\State|null $state
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Template> $templates
 * @property-read int|null $templates_count
 * @property-read \App\Models\User|null $user
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserMedia> $userMedias
 * @property-read int|null $user_medias_count
 * @property-read \App\Models\WorkExperience|null $workExperience
 * @method static \Database\Factories\WorkExperienceArchiveFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive query()
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereArchiveName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereCityId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereCodeDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereCompany($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereCountryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereFromDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereHasInsurance($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereHours($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereIsScenario($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereIsUntilNow($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereRejectNote($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereStateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereToDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereUsedFor($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereUserDraft($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereUserDraftRejectNote($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereUserDraftStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereWorkExperiencesId($value)
 * @mixin \Eloquent
 */
class WorkExperienceArchive extends Model
{

    use HasFactory;
    protected $table = 'work_experiences_archive';

    public static function columns(array $array = [])
    {
        $columns = [
            'user_id',
            'work_experiences_id',
            'title',
            'code',
            'code_description',
            'used_for',
            'company',
            'has_insurance',
            'country_id',
            'state_id',
            'city_id',
            'address',
            'from_date',
            'to_date',
            'is_until_now',
            'description',
            'type',
            'hours',
            'user_draft',
            'user_draft_status',
            'user_draft_reject_note',
            'status',
            'reject_note',
            'is_scenario',
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }

        return $columns;
    }

    protected $guarded = [];

    protected $appends = [
        'show_from_date',
        'show_to_date',
    ];



    public function getShowFromDateAttribute()
    {
        return changeDateFormat($this->from_date, UserCustomFormat());
    }

    public function getShowToDateAttribute()
    {
        return changeDateFormat($this->to_date, UserCustomFormat());
    }

    public function workExperience()
    {
        return $this->belongsTo(WorkExperience::class,'work_experiences_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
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

    public function userMedias()
    {
        return $this->morphMany(UserMedia::class,'mediaable');
    }

    public function templates() {
        return $this->belongsToMany(Template::class,'work_experience_template', 'work_experience_id', 'template_id');
    }

}
