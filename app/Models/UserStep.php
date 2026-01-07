<?php

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Spatie\Activitylog\Models\Activity;

/**
 * Class UserStep
 * This is the model class for table "user_step"
 *
 * @property int                        $id
 * @property int|null                   $apply_id
 * @property int                        $user_id
 * @property int                        $visa_id
 * @property int                        $step_id
 * @property int|null                   $expert_id
 * @property Carbon|null                $created_at
 * @property Carbon|null                $updated_at
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @property-read User|null             $expert
 * @property-read string|null           $show_created_at
 * @property-read string|null           $show_updated_at
 * @property-read Step                  $step
 * @property-read User                  $user
 * @property-read Visa                  $visa
 * @method static Builder|UserStep newModelQuery()
 * @method static Builder|UserStep newQuery()
 * @method static Builder|UserStep query()
 * @method static Builder|UserStep whereApplyId($value)
 * @method static Builder|UserStep whereCreatedAt($value)
 * @method static Builder|UserStep whereExpertId($value)
 * @method static Builder|UserStep whereId($value)
 * @method static Builder|UserStep whereStepId($value)
 * @method static Builder|UserStep whereUpdatedAt($value)
 * @method static Builder|UserStep whereUserId($value)
 * @method static Builder|UserStep whereVisaId($value)
 * @property-read \App\Models\Apply|null $apply
 * @mixin Eloquent
 */
class UserStep extends Model
{
    protected $connection = 'mysqlOld';

    protected $table = 'user_step';

    protected $guarded = [];


    public static function columns(array $array = [])
    {
        $columns = ['apply_id', 'user_id', 'visa_id', 'step_id', 'expert_id'];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    public $appends = ['show_created_at', 'show_updated_at'];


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
     * @return BelongsTo
     */
    public function apply()
    {
        return $this->belongsTo(Apply::class);
    }

    /**
     * @return BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo
     */
    public function visa()
    {
        return $this->belongsTo(Visa::class);
    }

    /**
     * @return BelongsTo
     */
    public function step()
    {
        return $this->belongsTo(Step::class);
    }

    /**
     * @return BelongsTo
     */
    public function expert()
    {
        return $this->belongsTo(User::class, 'expert_id');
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
        if ($request->is_chunk_apply) {
            $q->whereIn('user_id', $request->chunk_list_user_ids);
        }
        if (!empty($request->user_id)) {
            $q->where('user_id', $request->user_id);
        }
        if (!empty($request->status)) {
            $q->where('status', $request->status);
        }
        return $q;
    }
}
