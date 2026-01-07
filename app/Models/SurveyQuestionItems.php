<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * App\Models\SurveyQuestionItems
 *
 * @property int $id
 * @property int $survey_question_id
 * @property string|null $item_label
 * @property string|null $item_value
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property-read \App\Models\SurveyQuestion|null $surveyQuestion
 * @method static \Database\Factories\SurveyQuestionItemsFactory factory(...$parameters)
 * @method static Builder|SurveyQuestionItems newModelQuery()
 * @method static Builder|SurveyQuestionItems newQuery()
 * @method static Builder|SurveyQuestionItems query()
 * @method static Builder|SurveyQuestionItems whereCreatedAt($value)
 * @method static Builder|SurveyQuestionItems whereDeletedAt($value)
 * @method static Builder|SurveyQuestionItems whereId($value)
 * @method static Builder|SurveyQuestionItems whereItemLabel($value)
 * @method static Builder|SurveyQuestionItems whereItemValue($value)
 * @method static Builder|SurveyQuestionItems whereSurveyQuestionId($value)
 * @method static Builder|SurveyQuestionItems whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class SurveyQuestionItems extends Model
{
    use HasFactory;
    protected $table = 'survey_question_items';
    protected $guarded = [];

    protected $fillable = ['survey_question_id', 'item_label', 'item_value'];
    public static function columns(array $array = []): array
    {
        $columns = ['survey_question_id', 'item_label', 'item_value'];
        if (!empty($array[0])) $columns = array_merge($columns, $array);

        return $columns;
    }


    public function surveyQuestion(): BelongsTo
    {
        return $this->belongsTo(SurveyQuestion::class,'survey_question_id');
    }

    /**
     * Scope a query to only include popular users.
     *
     * @param string $keyword
     * @param array  $columns
     *
     * @return Builder
     */
    public static function WhereLike($keyword = '', $columns = ['item_label'])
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
        if (!empty($request->survey_question_id )) {
            $q->where('survey_question_id ', $request->survey_question_id );
        }
        return $q;
    }
}
