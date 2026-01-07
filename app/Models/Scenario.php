<?php

namespace App\Models;

use App\Constants\UserChangeConstant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\Scenario
 *
 * @property int $id
 * @property int|null $user_id
 * @property int|null $age
 * @property int|null $single
 * @property int|null $education
 * @property int|null $language_certificate
 * @property int|null $work_experience
 * @property int|null $naati
 * @property int|null $partner
 * @property string|null $final_work_experience_code
 * @property string|null $appraiser_organization
 * @property string|null $course_title
 * @property string|null $description
 * @property int|null $is_partner_has_assessment
 * @property string|null $reference_number
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $user
 * @method static \Database\Factories\ScenarioFactory factory(...$parameters)
 * @method static Builder|Scenario newModelQuery()
 * @method static Builder|Scenario newQuery()
 * @method static Builder|Scenario query()
 * @method static Builder|Scenario whereAge($value)
 * @method static Builder|Scenario whereAppraiserOrganization($value)
 * @method static Builder|Scenario whereCourseTitle($value)
 * @method static Builder|Scenario whereCreatedAt($value)
 * @method static Builder|Scenario whereDescription($value)
 * @method static Builder|Scenario whereEducation($value)
 * @method static Builder|Scenario whereFinalWorkExperienceCode($value)
 * @method static Builder|Scenario whereId($value)
 * @method static Builder|Scenario whereIsPartnerHasAssessment($value)
 * @method static Builder|Scenario whereLanguageCertificate($value)
 * @method static Builder|Scenario whereNaati($value)
 * @method static Builder|Scenario wherePartner($value)
 * @method static Builder|Scenario whereReferenceNumber($value)
 * @method static Builder|Scenario whereSingle($value)
 * @method static Builder|Scenario whereUpdatedAt($value)
 * @method static Builder|Scenario whereUserId($value)
 * @method static Builder|Scenario whereWorkExperience($value)
 * @mixin \Eloquent
 */
class Scenario extends Model
{
    use HasFactory;
    protected $table = 'scenarios';

    public static function columns(array $array = [])
    {
        $columns = [
            'user_id',
            'age',
            'single',
            'education',
            'language_certificate',
            'work_experience',
            'naati',
            'partner',
            'final_work_experience_code',
            'appraiser_organization',
            'course_title',
            'description',
            'is_partner_has_assessment',
            'reference_number',
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }

        return $columns;
    }

    protected $guarded = [];

    protected $appends = [];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }


    public static function WhereLike($keyword = '', $columns = ['final_work_experience_code','appraiser_organization','reference_number'])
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
        if (!empty($request->final_work_experience_code)) {
            $q->where('final_work_experience_code', $request->final_work_experience_code);
        }
        if (!empty($request->appraiser_organization)) {
            $q->where('appraiser_organization', $request->appraiser_organization);
        }
        return $q;
    }

}
