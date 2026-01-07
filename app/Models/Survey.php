<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * App\Models\Survey
 *
 * @property int $id
 * @property int $visa_id
 * @property int|null $label_id
 * @property string|null $title
 * @property int|null $is_for_visa
 * @property int|null $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property-read \App\Models\Label|null $label
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\SurveyQuestion> $surveyQuestion
 * @property-read int|null $survey_question_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\SurveyQuestion> $surveyQuestions
 * @property-read int|null $survey_questions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\SurveyQuestion> $surveyQuestionsCount
 * @property-read int|null $survey_questions_count_count
 * @property-read \App\Models\Visa|null $visa
 * @method static \Database\Factories\SurveyFactory factory(...$parameters)
 * @method static Builder|Survey newModelQuery()
 * @method static Builder|Survey newQuery()
 * @method static Builder|Survey query()
 * @method static Builder|Survey whereCreatedAt($value)
 * @method static Builder|Survey whereDeletedAt($value)
 * @method static Builder|Survey whereId($value)
 * @method static Builder|Survey whereIsActive($value)
 * @method static Builder|Survey whereIsForVisa($value)
 * @method static Builder|Survey whereLabelId($value)
 * @method static Builder|Survey whereTitle($value)
 * @method static Builder|Survey whereUpdatedAt($value)
 * @method static Builder|Survey whereVisaId($value)
 * @mixin \Eloquent
 */
class Survey extends Model
{
    use HasFactory;
    protected $table = 'survey';
    protected $guarded = [];

    /**
     *    is_for_visa == bool col  | true ? show in all label id : only show by label id
     **/
    public static function columns(array $array = []): array
    {
        $columns = ['title', 'visa_id', 'label_id', 'is_for_visa','is_active'];
        if (!empty($array[0])) $columns = array_merge($columns, $array);

        return $columns;
    }

    protected $with = ['visa','label','surveyQuestionsCount'];

    public function visa(): BelongsTo
    {
        return $this->belongsTo(Visa::class,'visa_id')->select(['id','name','en_name','type']);
    }

    public function label(): BelongsTo
    {
        return $this->belongsTo(Label::class,'label_id')->select(['id','name','en_name']);
    }

    public function surveyQuestions()
    {
        return $this->hasMany(SurveyQuestion::class,'survey_id')->whereNull('deleted_at')->orderBy('position','ASC');
    }

    /** only for test */
    public function surveyQuestion()
    {
        return $this->hasMany(SurveyQuestion::class,'survey_id')->whereNull('deleted_at')->orderBy('position','ASC');
    }

    public function surveyQuestionsCount()
    {
        return $this->hasMany(SurveyQuestion::class, 'survey_id')->whereNull('deleted_at');
    }

    /**
     * Scope a query to only include popular users.
     *
     * @param string $keyword
     * @param array  $columns
     *
     * @return Builder
     */
    public static function WhereLike($keyword = '', $columns = ['title'])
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
        if (!empty($request->visa_id)) {
            $q->where('visa_id', $request->visa_id);
        }
        if (!empty($request->label_id)) {
            $q->where('label_id', $request->label_id);
        }
        if (!empty($request->is_for_visa)) {
            $q->where('is_for_visa', $request->is_for_visa);
        }
        if (!empty($request->is_active)) {
            $q->where('is_active', $request->is_active);
        }
        return $q;
    }
}
