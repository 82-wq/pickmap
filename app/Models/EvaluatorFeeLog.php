<?php

namespace App\Models;

use Eloquent;
use Illuminate\Contracts\Routing\UrlGenerator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Spatie\Activitylog\Models\Activity;

/**
 * Class EvaluatorFeeLog
 * This is the model class for table "evaluator_fee_log"
 *
 * @property int                           $id
 * @property int                           $evaluator_fee_id
 * @property string                        $status
 * @property mixed|null                    $date
 * @property string|null                   $description
 * @property string|null                   $link
 * @property int|null                      $creator_id
 * @property Carbon|null                   $created_at
 * @property Carbon|null                   $updated_at
 * @property-read Collection|Activity[]    $activities
 * @property-read int|null                 $activities_count
 * @property-read User|null                $creator
 * @property-read string|null              $show_created_at
 * @property-read string|null              $show_date
 * @property-read string|null              $show_updated_at
 * @property-read array|string|null        $status_fa
 * @property-read UrlGenerator|string|null $url
 * @property-read EvaluatorFee              $evaluatorFee
 * @method static Builder|EvaluatorFeeLog newModelQuery()
 * @method static Builder|EvaluatorFeeLog newQuery()
 * @method static Builder|EvaluatorFeeLog query()
 * @method static Builder|EvaluatorFeeLog whereCreatedAt($value)
 * @method static Builder|EvaluatorFeeLog whereCreatorId($value)
 * @method static Builder|EvaluatorFeeLog whereDate($value)
 * @method static Builder|EvaluatorFeeLog whereDescription($value)
 * @method static Builder|EvaluatorFeeLog whereId($value)
 * @method static Builder|EvaluatorFeeLog whereInstallmentId($value)
 * @method static Builder|EvaluatorFeeLog whereLink($value)
 * @method static Builder|EvaluatorFeeLog whereStatus($value)
 * @method static Builder|EvaluatorFeeLog whereUpdatedAt($value)
 * @method static Builder|EvaluatorFeeLog whereEvaluatorFeeId($value)
 * @mixin Eloquent
 */
class EvaluatorFeeLog extends Model
{

    protected $table = 'evaluator_fee_log';

    protected $guarded = [];


    public static function columns(array $array = [])
    {
        $columns = [
            'evaluator_fee_id',
            'status',
            'date',
            'description',
            'link',
            'creator_id'];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    protected $casts = [
        'date' => 'date:Y-m-d',
    ];

    public $appends = [
        'url',
        'status_fa',
        'show_date',
        'show_created_at',
        'show_updated_at'
    ];

    /**
     * @return string|null
     */
    public function getShowDateAttribute()
    {
        return changeDateFormat($this->date, UserCustomFormat());
    }

    /**
     * @return string|null
     */
    public function getShowCreatedAtAttribute()
    {
        return changeDateFormat($this->created_at, UserCustomFormat());
    }

    /**
     * @return string|null
     */
    public function getShowUpdatedAtAttribute()
    {
        return changeDateFormat($this->updated_at, UserCustomFormat());
    }

    /**
     * @return array|string|null
     */
    public function getStatusFaAttribute()
    {
        return __($this->status);
    }

    /**
     * @return UrlGenerator|string|null
     */
    public function getUrlAttribute()
    {
        return !empty($this->link) ? url($this->link) : null;
    }

    /**
     * @return BelongsTo
     */
    public function evaluatorFee()
    {
        return $this->belongsTo(EvaluatorFee::class);
    }

    /**
     * @return BelongsTo
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    /**
     * Scope a query to only include popular users.
     *
     * @param string $keyword
     * @param array  $columns
     *
     * @return Builder
     */
    public static function WhereLike($keyword = '', $columns = ['description'])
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
        if (!empty($request->evaluator_fee_id)) {
            $q->where('evaluator_fee_id', $request->evaluator_fee_id);
        }
        return $q;
    }
}
