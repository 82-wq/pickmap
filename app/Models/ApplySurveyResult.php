<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * App\Models\ApplySurveyResult
 *
 * @property int $id
 * @property int $apply_survey_id
 * @property int $survey_question_id
 * @property int|null $survey_question_item_id
 * @property string|null $question_value
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\ApplySurvey|null $applySurvey
 * @property-read \App\Models\SurveyQuestion|null $surveyQuestion
 * @property-read \App\Models\SurveyQuestionItems|null $surveyQuestionItem
 * @method static \Database\Factories\ApplySurveyResultFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplySurveyResult newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ApplySurveyResult newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ApplySurveyResult query()
 * @method static \Illuminate\Database\Eloquent\Builder|ApplySurveyResult whereApplySurveyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplySurveyResult whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplySurveyResult whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplySurveyResult whereQuestionValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplySurveyResult whereSurveyQuestionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplySurveyResult whereSurveyQuestionItemId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplySurveyResult whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class ApplySurveyResult extends Model
{
    use HasFactory;
    protected $table = 'apply_survey_results';
    protected $guarded = [];

    protected $with = ['surveyQuestion','surveyQuestionItem'];
    /**
     * اگر سوال از نوع گزینه ایی بود ریلیشن میخوره به این ستون
     *  survey_question.type == input ? survey_question_item_id == null :  survey_question_item.id
     * اگر سوال از نوع گزینه ایی بود این ستون خالی میمونه  اما اگر از نوع متن بود این ستون پر میشه
     * survey.question.type == checkbox ? self::question_value == null : question_value == result
     *
     */
    public static function columns(array $array = []): array
    {
        $columns = ['apply_survey_id', 'survey_question_id', 'survey_question_item_id', 'question_value'];
        if (!empty($array[0])) $columns = array_merge($columns, $array);
        return $columns;
    }

    public function applySurvey(): BelongsTo
    {
        return $this->belongsTo(ApplySurvey::class,'apply_survey_id');
    }

    public function surveyQuestion(): BelongsTo
    {
        return $this->belongsTo(SurveyQuestion::class,'survey_question_id');
    }

    public function surveyQuestionItem(): BelongsTo
    {
        return $this->belongsTo(SurveyQuestionItems::class,'survey_question_item_id');
    }
    /**
     * Scope a query to only include popular users.
     *
     * @param       $request
     * @param array $columns
     *
     * @return \Illuminate\Database\Query\Builder
     */
    public static function Filter($request, $columns = ['*']): \Illuminate\Database\Query\Builder
    {
        $q = self::query()->select($columns);
        if (!empty($request->id)) {
            $q->where('id', $request->id);
        }
        if (!empty($request->apply_survey_id)) {
            $q->where('apply_survey_id', $request->apply_survey_id);
        }
        if (!empty($request->survey_question_id)) {
            $q->where('survey_question_id', $request->survey_question_id);
        }
        if (!empty($request->survey_question_item_id)) {
            $q->where('survey_question_item_id', $request->survey_question_item_id);
        }
        return $q;
    }
}
