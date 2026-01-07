<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\WorkExperience
 *
 * @property int $id
 * @property int $user_id
 * @property int|null $visa_id
 * @property int|null $apply_id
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
 * @property string|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activities
 * @property-read int|null $activities_count
 * @property-read \App\Models\Apply|null $apply
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\WorkExperienceArchive> $archive
 * @property-read int|null $archive_count
 * @property-read \App\Models\City|null $city
 * @property-read \App\Models\Country|null $country
 * @property-read mixed $show_from_date
 * @property-read mixed $show_to_date
 * @property-read \App\Models\State|null $state
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Template> $template
 * @property-read int|null $template_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Template> $templates
 * @property-read int|null $templates_count
 * @property-read \App\Models\User|null $user
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserMedia> $userMedias
 * @property-read int|null $user_medias_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserMediaArchive> $userMediasArchive
 * @property-read int|null $user_medias_archive_count
 * @property-read \App\Models\Visa|null $visa
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\WorkExperienceArchive> $workExperienceArchive
 * @property-read int|null $work_experience_archive_count
 * @method static \Database\Factories\WorkExperienceFactory factory(...$parameters)
 * @method static Builder|WorkExperience newModelQuery()
 * @method static Builder|WorkExperience newQuery()
 * @method static Builder|WorkExperience query()
 * @method static Builder|WorkExperience whereAddress($value)
 * @method static Builder|WorkExperience whereApplyId($value)
 * @method static Builder|WorkExperience whereCityId($value)
 * @method static Builder|WorkExperience whereCode($value)
 * @method static Builder|WorkExperience whereCodeDescription($value)
 * @method static Builder|WorkExperience whereCompany($value)
 * @method static Builder|WorkExperience whereCountryId($value)
 * @method static Builder|WorkExperience whereCreatedAt($value)
 * @method static Builder|WorkExperience whereDeletedAt($value)
 * @method static Builder|WorkExperience whereDescription($value)
 * @method static Builder|WorkExperience whereFromDate($value)
 * @method static Builder|WorkExperience whereHasInsurance($value)
 * @method static Builder|WorkExperience whereHours($value)
 * @method static Builder|WorkExperience whereId($value)
 * @method static Builder|WorkExperience whereIsScenario($value)
 * @method static Builder|WorkExperience whereIsUntilNow($value)
 * @method static Builder|WorkExperience whereRejectNote($value)
 * @method static Builder|WorkExperience whereStateId($value)
 * @method static Builder|WorkExperience whereStatus($value)
 * @method static Builder|WorkExperience whereTitle($value)
 * @method static Builder|WorkExperience whereToDate($value)
 * @method static Builder|WorkExperience whereType($value)
 * @method static Builder|WorkExperience whereUpdatedAt($value)
 * @method static Builder|WorkExperience whereUsedFor($value)
 * @method static Builder|WorkExperience whereUserDraft($value)
 * @method static Builder|WorkExperience whereUserDraftRejectNote($value)
 * @method static Builder|WorkExperience whereUserDraftStatus($value)
 * @method static Builder|WorkExperience whereUserId($value)
 * @method static Builder|WorkExperience whereVisaId($value)
 * @mixin \Eloquent
 */
class WorkExperience extends Model
{

    use HasFactory;
    protected $table = 'work_experiences';


    public static function columns(array $array = [])
    {
        $columns = [
            'user_id',
            'visa_id',
            'apply_id',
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
            'status',
            'reject_note',
            'user_draft',
            'user_draft_status',
            'user_draft_reject_note',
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


    protected $with = ['visa'];



    public function getShowFromDateAttribute()
    {
        return changeDateFormat($this->from_date, UserCustomFormat());
    }

    public function getShowToDateAttribute()
    {
        return changeDateFormat($this->to_date, UserCustomFormat());
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function visa()
    {
        return $this->belongsTo(Visa::class);
    }
    public function apply()
    {
        return $this->belongsTo(Apply::class);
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

    public function userMediasArchive()
    {
        return $this->morphMany(UserMediaArchive::class, 'mediaable');
    }

    public function templates() {
        return $this->belongsToMany(Template::class,'work_experience_template', 'work_experience_id', 'template_id');
    }

    /** only for test */
    public function template() {
        return $this->belongsToMany(Template::class,'work_experience_template', 'work_experience_id', 'template_id');
    }

    public function archive()
    {
        return $this->hasMany(WorkExperienceArchive::class,'work_experiences_id');
    }

    /** only for test */
    public function workExperienceArchive()
    {
        return $this->hasMany(WorkExperienceArchive::class,'work_experiences_id');
    }



    /**
     * Scope a query to only include popular users.
     *
     * @param string $keyword
     * @param array  $columns
     *
     * @return Builder
     */
    public static function WhereLike($keyword = '', $columns = ['code', 'title'])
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
        if (!empty($request->user_id)) {
            $q->where('user_id', $request->user_id);
        }
        if (!empty($request->country_id)) {
            $q->where('country_id', $request->country_id);
        }
        if (!empty($request->state_id)) {
            $q->where('state_id', $request->state_id);
        }
        if (!empty($request->city_id)) {
            $q->where('city_id', $request->city_id);
        }
        if (!empty($request->type)) {
            $q->where('type', $request->type);
        }
        if (!empty($request->status)) {
            $q->where('status', $request->status);
        }
        if (!empty($request->code)) {
            $q->where('code', $request->code);
        }
        if (!empty($request->has_insurance)) {
            $q->where('has_insurance', $request->has_insurance);
        }
        return $q;
    }
}
