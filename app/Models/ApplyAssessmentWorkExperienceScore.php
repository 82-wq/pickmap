<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\ApplyAssessmentWorkExperienceScore
 *
 * @property int $id
 * @property int $apply_assessment_id
 * @property string|null $job_line
 * @property string|null $start_work_experience_date
 * @property string|null $end_work_experience_date
 * @property string|null $country
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property-read \App\Models\ApplyAssessment|null $applyAssessment
 * @property-read \App\Models\ApplyAssessment|null $apply_assessment
 * @property-read mixed $show_end_work_experience_date
 * @property-read mixed $show_start_work_experience_date
 * @method static \Database\Factories\ApplyAssessmentWorkExperienceScoreFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyAssessmentWorkExperienceScore newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyAssessmentWorkExperienceScore newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyAssessmentWorkExperienceScore query()
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyAssessmentWorkExperienceScore whereApplyAssessmentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyAssessmentWorkExperienceScore whereCountry($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyAssessmentWorkExperienceScore whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyAssessmentWorkExperienceScore whereEndWorkExperienceDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyAssessmentWorkExperienceScore whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyAssessmentWorkExperienceScore whereJobLine($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyAssessmentWorkExperienceScore whereStartWorkExperienceDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyAssessmentWorkExperienceScore whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class ApplyAssessmentWorkExperienceScore extends Model
{
    use HasFactory;
    protected $table = 'apply_assessment_work_experience_scores';

    public $timestamps = false;

    public $guarded = [];

    public static function columns()
    {
        $columns = [
            'apply_assessment_id',
            'job_line',
            'start_work_experience_date',
            'end_work_experience_date',
            'country',
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }


    protected $appends = [
        'show_start_work_experience_date',
        'show_end_work_experience_date',
    ];

    public function getShowStartWorkExperienceDateAttribute()
    {
        if(!empty($this->start_work_experience_date))
            return changeDateFormat($this->start_work_experience_date, UserCustomFormat(),'Y-m-d');
        return null;
    }

    public function getShowEndWorkExperienceDateAttribute()
    {
        if(!empty($this->end_work_experience_date))
            return changeDateFormat($this->end_work_experience_date, UserCustomFormat(),'Y-m-d');
        return null;
    }

    public function apply_assessment()
    {
        return $this->belongsTo(ApplyAssessment::class);
    }

    public function applyAssessment()
    {
        return $this->belongsTo(ApplyAssessment::class);
    }
}
