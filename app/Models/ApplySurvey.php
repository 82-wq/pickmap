<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * App\Models\ApplySurvey
 *
 * @property int $id
 * @property int $user_id
 * @property int $apply_id
 * @property int $visa_id
 * @property int $survey_id
 * @property int $label_id
 * @property int $operator_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Apply|null $apply
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ApplySurveyResult> $applySurveyResult
 * @property-read int|null $apply_survey_result_count
 * @property-read mixed $show_created_at
 * @property-read mixed $show_updated_at
 * @property-read \App\Models\Label|null $label
 * @property-read \App\Models\User|null $operator
 * @property-read \App\Models\Survey|null $survey
 * @property-read \App\Models\User|null $user
 * @property-read \App\Models\Visa|null $visa
 * @method static \Database\Factories\ApplySurveyFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplySurvey newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ApplySurvey newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ApplySurvey query()
 * @method static \Illuminate\Database\Eloquent\Builder|ApplySurvey whereApplyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplySurvey whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplySurvey whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplySurvey whereLabelId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplySurvey whereOperatorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplySurvey whereSurveyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplySurvey whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplySurvey whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplySurvey whereVisaId($value)
 * @mixin \Eloquent
 */
class ApplySurvey extends Model
{
    use HasFactory;
    protected $table = 'apply_surveys';
    protected $guarded = [];


    public static function columns(array $array = []): array
    {
        $columns = ['user_id', 'apply_id', 'visa_id', 'survey_id','label_id','operator_id'];
        if (!empty($array[0])) $columns = array_merge($columns, $array);

        return $columns;
    }

    protected $appends = ['show_created_at', 'show_updated_at'];


    public function getShowCreatedAtAttribute()
    {
        if($this->created_at)
            return Carbon::createFromFormat( 'Y-m-d H:i:s', $this->created_at)->setTimezone('Asia/Tehran')->format('Y-m-d H:i:s');
        return null;
    }

    public function getShowUpdatedAtAttribute()
    {
        if($this->created_at)
            return Carbon::createFromFormat( 'Y-m-d H:i:s', $this->updated_at)->setTimezone('Asia/Tehran')->format('Y-m-d H:i:s');
        return null;
    }

    public function user():BelongsTo
    {
        return $this->belongsTo(User::class,'user_id')
            ->select(['id','first_name','last_name','en_first_name','en_last_name']);
    }

    public function operator():BelongsTo
    {
        return $this->belongsTo(User::class,'operator_id')
            ->select(['id','first_name','last_name','en_first_name','en_last_name']);
    }

    public function apply():BelongsTo
    {
        return $this->belongsTo(Apply::class,'apply_id')->select(['id']);
    }

    public function visa():BelongsTo
    {
        return $this->belongsTo(Visa::class,'visa_id')->select(['id','name','en_name','short_name']);
    }

    public function survey():BelongsTo
    {
        return $this->belongsTo(Survey::class,'survey_id');
    }

    public function label():BelongsTo
    {
        return $this->belongsTo(Label::class,'label_id')->select(['id','name','en_name']);
    }
    public function applySurveyResult():HasMany
    {
        return $this->hasMany(ApplySurveyResult::class,'apply_survey_id');
    }

    /**
     * Scope a query to only include popular users.
     *
     * @param       $request
     * @param array $columns
     *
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
        if (!empty($request->visa_id)) {
            $q->where('visa_id', $request->visa_id);
        }
        if (!empty($request->apply_id)) {
            $q->where('apply_id', $request->apply_id);
        }
        if (!empty($request->label_id)) {
            $q->where('label_id', $request->label_id);
        }
        if (!empty($request->survey_id)) {
            $q->where('survey_id', $request->survey_id);
        }
        if (!empty($request->operator_id)) {
            $q->where('operator_id', $request->operator_id);
        }
        return $q;
    }

}
