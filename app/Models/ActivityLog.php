<?php

namespace App\Models;

use App\Traits\HasDateTimeFields;
use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Spatie\Activitylog\Models\Activity;

/**
 * Class ActivityLog
 * This is the model class for table "activity_log"
 *
 * @property int                 $id
 * @property string|null         $log_name
 * @property string              $description
 * @property string|null         $subject_type
 * @property int|null            $subject_id
 * @property string|null         $causer_type
 * @property int|null            $causer_id
 * @property Collection|null     $properties
 * @property Carbon|null         $created_at
 * @property Carbon|null         $updated_at
 * @property-read Model|Eloquent $causer
 * @property-read Collection     $changes
 * @property-read Model|Eloquent $subject
 * @method static Builder|Activity causedBy(Model $causer)
 * @method static Builder|Activity forSubject(Model $subject)
 * @method static Builder|Activity inLog($logNames)
 * @method static Builder|ActivityLog newModelQuery()
 * @method static Builder|ActivityLog newQuery()
 * @method static Builder|ActivityLog query()
 * @method static Builder|ActivityLog whereCauserId($value)
 * @method static Builder|ActivityLog whereCauserType($value)
 * @method static Builder|ActivityLog whereCreatedAt($value)
 * @method static Builder|ActivityLog whereDescription($value)
 * @method static Builder|ActivityLog whereId($value)
 * @method static Builder|ActivityLog whereLogName($value)
 * @method static Builder|ActivityLog whereProperties($value)
 * @method static Builder|ActivityLog whereSubjectId($value)
 * @method static Builder|ActivityLog whereSubjectType($value)
 * @method static Builder|ActivityLog whereUpdatedAt($value)
 * @mixin Eloquent
 */
class ActivityLog extends Activity
{
    use HasDateTimeFields;

    /**
     * @return Model|MorphTo|object|null
     */
    public function user()
    {
        return $this->causer()->first();
    }
}
