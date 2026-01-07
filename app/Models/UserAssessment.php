<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Carbon;
use Morilog\Jalali\CalendarUtils;

/**
 * App\Models\UserAssessment
 *
 * @property int $id
 * @property int|null $user_id
 * @property string|null $course_code
 * @property string|null $assessment_organization
 * @property string|null $assessment_date
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read mixed $show_assessment_date
 * @property-read \App\Models\User|null $user
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserMedia> $userMedias
 * @property-read int|null $user_medias_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserMediaArchive> $userMediasArchive
 * @property-read int|null $user_medias_archive_count
 * @method static \Database\Factories\UserAssessmentFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAssessment newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserAssessment newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserAssessment query()
 * @method static \Illuminate\Database\Eloquent\Builder|UserAssessment whereAssessmentDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAssessment whereAssessmentOrganization($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAssessment whereCourseCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAssessment whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAssessment whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAssessment whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAssessment whereUserId($value)
 * @mixin \Eloquent
 */
class UserAssessment extends Model
{
    use HasFactory;
    protected $table = 'user_assessments';

    public static function columns(array $array = [])
    {
        $columns = [
            'user_id',
            'course_code',
            'assessment_organization',
            'assessment_date'
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }

        return $columns;
    }

    protected $guarded = [];

    protected $appends = [
        'show_assessment_date',
    ];

    public function getShowAssessmentDateAttribute()
    {
        return changeDateFormat($this->assessment_date, UserCustomFormat());
    }


    // use case this method is in to class App\Http\Resources\Application\V3\UserVisaHistoryResource
    // and just return a readable text to know about current object
    public function getReadableName($readable = false)
    {
        return $readable ? __('assessment') : 'assessment';
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function userMedias()
    {
        return $this->morphMany(UserMedia::class,'mediaable');
    }
    public function userMediasArchive()
    {
        return $this->morphMany(UserMediaArchive::class, 'mediaable');
    }



}
