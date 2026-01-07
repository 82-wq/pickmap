<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\UserAssessmentMade
 *
 * @property int $id
 * @property int $user_id
 * @property string|null $assessment_result
 * @property string|null $final_course_code
 * @property \Illuminate\Support\Carbon|null $date_received
 * @property string|null $description
 * @property string|null $reference_number
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read string|null $show_created_at
 * @property-read string|null $show_date_received
 * @property-read string|null $show_updated_at
 * @property-read \App\Models\User|null $user
 * @method static \Database\Factories\UserAssessmentMadeFactory factory(...$parameters)
 * @method static Builder|UserAssessmentMade newModelQuery()
 * @method static Builder|UserAssessmentMade newQuery()
 * @method static Builder|UserAssessmentMade query()
 * @method static Builder|UserAssessmentMade whereAssessmentResult($value)
 * @method static Builder|UserAssessmentMade whereCreatedAt($value)
 * @method static Builder|UserAssessmentMade whereDateReceived($value)
 * @method static Builder|UserAssessmentMade whereDescription($value)
 * @method static Builder|UserAssessmentMade whereFinalCourseCode($value)
 * @method static Builder|UserAssessmentMade whereId($value)
 * @method static Builder|UserAssessmentMade whereReferenceNumber($value)
 * @method static Builder|UserAssessmentMade whereUpdatedAt($value)
 * @method static Builder|UserAssessmentMade whereUserId($value)
 * @mixin \Eloquent
 */
class UserAssessmentMade extends Model
{
    use HasFactory;

    protected $table = 'user_assessments_made';

    public static function columns(array $array = [])
    {
        $columns = [
            'user_id',
            'assessment_result',
            'final_course_code',
            'date_received',
            'description',
//            'reference_number',
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }

        return $columns;
    }
    protected $casts = [
        'date_received' => 'date:Y-m-d',
        'created_at' => 'date:Y-m-d',
        'updated_at' => 'date:Y-m-d',
    ];

    protected $guarded = [];

    protected $appends = [
        'show_date_received',
        'show_created_at',
        'show_updated_at'
    ];

    /**
     * @return string|null
     */
    public function getShowDateReceivedAttribute()
    {
        return changeDateFormat($this->date_received, UserCustomFormat());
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


    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }


    /**
     * Scope a query to only include popular users.
     *
     * @param string $keyword
     * @param array  $columns
     *
     * @return Builder
     */
    public static function WhereLike($keyword = '', $columns = ['final_course_code', 'description'])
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
            $q->where(['user_id' => $request->user_id]);
        }
        if (!empty($request->assessment_result)) {
            $q->where(['assessment_result' => $request->assessment_result]);
        }
        if (!empty($request->from_date)){
            $q->where('date_received', '>=', new Carbon($request->from_date));
        }

        if (!empty($request->to_date)){
            $q->where('date_received', '<=', new Carbon($request->to_date));
        }
        return $q;
    }



}
