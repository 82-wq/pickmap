<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * App\Models\SurveyQuestion
 *
 * @property int $id
 * @property int $survey_id
 * @property string|null $type
 * @property string $title
 * @property int $is_required
 * @property int|null $position
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ApplySurveyResult> $ApplySurveyResult
 * @property-read int|null $apply_survey_result_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\SurveyQuestionItems> $questionItems
 * @property-read int|null $question_items_count
 * @property-read \App\Models\Survey|null $survey
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\SurveyQuestionItems> $surveyQuestionItem
 * @property-read int|null $survey_question_item_count
 * @method static \Database\Factories\SurveyQuestionFactory factory(...$parameters)
 * @method static Builder|SurveyQuestion newModelQuery()
 * @method static Builder|SurveyQuestion newQuery()
 * @method static Builder|SurveyQuestion query()
 * @method static Builder|SurveyQuestion whereCreatedAt($value)
 * @method static Builder|SurveyQuestion whereDeletedAt($value)
 * @method static Builder|SurveyQuestion whereId($value)
 * @method static Builder|SurveyQuestion whereIsRequired($value)
 * @method static Builder|SurveyQuestion wherePosition($value)
 * @method static Builder|SurveyQuestion whereSurveyId($value)
 * @method static Builder|SurveyQuestion whereTitle($value)
 * @method static Builder|SurveyQuestion whereType($value)
 * @method static Builder|SurveyQuestion whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class SurveyQuestion extends Model
{
    use HasFactory;
    protected $table = 'survey_questions';

    protected $fillable = ['survey_id', 'type', 'title', 'is_required','position'];

    public static function columns(array $array = []): array
    {
        $columns = ['survey_id', 'type', 'title', 'is_required','position'];
        if (!empty($array[0])) $columns = array_merge($columns, $array);

        return $columns;
    }

    protected $with = ['questionItems'];

    public function survey(): BelongsTo
    {
        return $this->belongsTo(Survey::class,'survey_id')->select(['id','title']);
    }

    public function questionItems(): HasMany
    {
        return $this->hasMany(SurveyQuestionItems::class,'survey_question_id')->whereNull('deleted_at');
    }

    /** only for test */
    public function surveyQuestionItem()
    {
        return $this->hasMany(SurveyQuestionItems::class,'survey_question_id')->whereNull('deleted_at');
    }

    public function ApplySurveyResult()
    {
        return $this->hasMany(ApplySurveyResult::class,'survey_question_id');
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
        if (!empty($request->survey_id)) {
            $q->where('survey_id', $request->survey_id);
        }
        if (!empty($request->type)) {
            $q->where('type', $request->type);
        }
        if (!empty($request->is_required)) {
            $q->where('is_required', $request->is_required);
        }
        return $q;
    }
}
