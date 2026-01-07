<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\ApplyAssessment
 *
 * @property int $id
 * @property int $user_id
 * @property int $apply_id
 * @property int $visa_id
 * @property int|null $apply_assessment_operator_id کارشناس پرونده اسسمنت
 * @property int $job_code_id کد شغلی
 * @property int|null $submit_assessment_operator_id کارشناس ثبت اسسمنت
 * @property int $appraiser_organization_id سازمان ارزیاب
 * @property string|null $assessment_submit_date تاریخ ثبت اسسمنت
 * @property string|null $reference_number کد مرجع
 * @property int|null $appraiser_organization_has_comment سازمان ارزیاب کامنت دارد؟
 * @property string|null $appraiser_organization_comment_date تاریخ کامنت سازمان ارزیاب
 * @property string|null $assessment_result نتیجه اسسمنت
 * @property string|null $assessment_result_date تاریخ دریافت نتیجه اسسمنت
 * @property string|null $assessment_score امتیاز تحصیلی اسسمنت
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property-read \App\Models\Apply|null $apply
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ApplyAssessmentWorkExperienceScore> $applyAssessmentWorkExperienceScore
 * @property-read int|null $apply_assessment_work_experience_score_count
 * @property-read \App\Models\User|null $apply_assessment_operator
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ApplyAssessmentWorkExperienceScore> $apply_assessment_work_experience_score
 * @property-read \App\Models\AppraiserOrganization|null $appraiser_organization
 * @property-read mixed $show_appraiser_organization_comment_date
 * @property-read mixed $show_assessment_result_date
 * @property-read mixed $show_assessment_submit_date
 * @property-read \App\Models\JobCode|null $job_code
 * @property-read \App\Models\User|null $submit_assessment_operator
 * @property-read \App\Models\User|null $user
 * @property-read \App\Models\Visa|null $visa
 * @method static \Database\Factories\ApplyAssessmentFactory factory(...$parameters)
 * @method static Builder|ApplyAssessment newModelQuery()
 * @method static Builder|ApplyAssessment newQuery()
 * @method static Builder|ApplyAssessment query()
 * @method static Builder|ApplyAssessment whereApplyAssessmentOperatorId($value)
 * @method static Builder|ApplyAssessment whereApplyId($value)
 * @method static Builder|ApplyAssessment whereAppraiserOrganizationCommentDate($value)
 * @method static Builder|ApplyAssessment whereAppraiserOrganizationHasComment($value)
 * @method static Builder|ApplyAssessment whereAppraiserOrganizationId($value)
 * @method static Builder|ApplyAssessment whereAssessmentResult($value)
 * @method static Builder|ApplyAssessment whereAssessmentResultDate($value)
 * @method static Builder|ApplyAssessment whereAssessmentScore($value)
 * @method static Builder|ApplyAssessment whereAssessmentSubmitDate($value)
 * @method static Builder|ApplyAssessment whereCreatedAt($value)
 * @method static Builder|ApplyAssessment whereId($value)
 * @method static Builder|ApplyAssessment whereJobCodeId($value)
 * @method static Builder|ApplyAssessment whereReferenceNumber($value)
 * @method static Builder|ApplyAssessment whereSubmitAssessmentOperatorId($value)
 * @method static Builder|ApplyAssessment whereUpdatedAt($value)
 * @method static Builder|ApplyAssessment whereUserId($value)
 * @method static Builder|ApplyAssessment whereVisaId($value)
 * @mixin \Eloquent
 */
class ApplyAssessment extends Model
{
    use HasFactory;
    protected $table = 'apply_assessments';

    public $timestamps = false;

    public $guarded = [];

    public static function columns()
    {
        $columns = [
            'user_id',
            'apply_id',
            'visa_id',
            'apply_assessment_operator_id',
            'job_code_id',
            'submit_assessment_operator_id',
            'appraiser_organization_id',
            'assessment_submit_date',
            'reference_number',
            'appraiser_organization_has_comment',
            'appraiser_organization_comment_date',
            'assessment_result',
            'reason_of_negative',
            'assessment_result_date',
            'complete_document_date',
            'assessment_score',
            'score_study_in_aus',
            'study_by_research',
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    protected $with = ['apply_assessment_work_experience_score'];

    protected $appends = [
        'show_assessment_submit_date',
        'show_appraiser_organization_comment_date',
        'show_assessment_result_date',
        'show_complete_document_date',
    ];

    public function getShowCompleteDocumentDateAttribute()
    {
        if(!empty($this->complete_document_date))
            return changeDateFormat($this->complete_document_date, UserCustomFormat(),'Y-m-d');
        return null;
    }

    public function getShowAssessmentResultDateAttribute()
    {
        if(!empty($this->assessment_result_date))
            return changeDateFormat($this->assessment_result_date, UserCustomFormat(),'Y-m-d');
        return null;
    }
    public function getShowAppraiserOrganizationCommentDateAttribute()
    {
        if(!empty($this->appraiser_organization_comment_date))
            return changeDateFormat($this->appraiser_organization_comment_date, UserCustomFormat(),'Y-m-d');
        return null;
    }
    public function getShowAssessmentSubmitDateAttribute()
    {
        if(!empty($this->assessment_submit_date))
            return changeDateFormat($this->assessment_submit_date, UserCustomFormat(),'Y-m-d');
        return null;
    }


    public function apply()
    {
        return $this->belongsTo(Apply::class,'apply_id');
    }

    public function visa()
    {
        return $this->belongsTo(Visa::class,'visa_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class,'user_id');
    }
    public function apply_assessment_work_experience_score()
    {
        return $this->hasMany(ApplyAssessmentWorkExperienceScore::class);
    }

    public function applyAssessmentWorkExperienceScore()
    {
        return $this->hasMany(ApplyAssessmentWorkExperienceScore::class);
    }
    public function apply_assessment_operator()
    {
        return $this->belongsTo(User::class,'apply_assessment_operator_id');
    }
    public function submit_assessment_operator()
    {
        return $this->belongsTo(User::class,'submit_assessment_operator_id');
    }
    public function job_code()
    {
        return $this->belongsTo(JobCode::class,'job_code_id');
    }

    public function appraiser_organization()
    {
        return $this->belongsTo(AppraiserOrganization::class,'appraiser_organization_id');
    }


    public static function WhereLike($keyword = '', $columns = ['score_eoi'])
    {
        return self::Filter(request())->where(function (Builder $q) use ($keyword, $columns) {
            foreach ($columns as $column) {
                $q->orWhere($column, 'LIKE', "%{$keyword}%");
            }
        });
    }


    public static function Filter($request, $columns = ['*'])
    {
        $q = self::query()->select($columns);
        if (!empty($request->id)) {
            $q->where('id', $request->id);
        }
        if (!empty($request->user_id)) {
            $q->where('user_id', $request->user_id);
        }
        if (!empty($request->apply_id)) {
            $q->where('apply_id', $request->apply_id);
        }
        if (!empty($request->visa_id)) {
            $q->where('visa_id', $request->visa_id);
        }
        if (!empty($request->apply_assessment_operator_id)) {
            $q->where('apply_assessment_operator_id', $request->apply_assessment_operator_id);
        }
        if (!empty($request->submit_assessment_operator_id)) {
            $q->where('submit_assessment_operator_id', $request->submit_assessment_operator_id);
        }
        if (!empty($request->job_code_id)) {
            $q->where('job_code_id', $request->job_code_id);
        }
        if (!empty($request->appraiser_organization_id)) {
            $q->where('appraiser_organization_id', $request->appraiser_organization_id);
        }
        if (!empty($request->assessment_submit_date)) {
            $q->where('assessment_submit_date', $request->assessment_submit_date);
        }
        if (!empty($request->assessment_result)) {
            $q->where('assessment_result', $request->assessment_result);
        }
        if (!empty($request->assessment_result_date)) {
            $q->where('assessment_result_date', $request->assessment_result_date);
        }
        if (!empty($request->assessment_score)) {
            $q->where('assessment_score', $request->assessment_score);
        }

        return $q;
    }
}
