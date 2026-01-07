<?php

/**
 * Class ActionPlanNotification
 *
 * This model represents the notifications related to action plans in the application.
 * It interacts with the `action_plan_notifications` table in the database.
 *
 * @package App\Models
 */
namespace App\Models;

use App\Http\Resources\Panel\V1\UserSimpleResource;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
//use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * App\Models\ActionPlanNotification
 *
 * @property int $id
 * @property int|null $action_plan_id
 * @property int|null $user_id
 * @property int|null $action_plan_user_id
 * @property int|null $operator_id
 * @property string|null $type
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\ActionPlan|null $actionPlan
 * @property-read \App\Models\User|null $actionPlanUser
 * @property-read string $show_created_at
 * @property-read string $show_created_at_date_ago
 * @property-read \App\Models\User|null $operator
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanNotification newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanNotification newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanNotification query()
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanNotification whereActionPlanId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanNotification whereActionPlanUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanNotification whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanNotification whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanNotification whereIsRead($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanNotification whereOperatorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanNotification whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanNotification whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanNotification whereUserId($value)
 * @property string|null $comment
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanUser whereComment($value)
 * @mixin \Eloquent
 */
class ActionPlanUser extends Model
{

    use HasFactory;
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'action_plan_user';
    /**
     * Indicates if the model should be mass assignable.
     *
     * @var array
     */
    public $guarded = [];
    /**
     * The attributes that should be appended to the model's array form.
     *
     * @var array
     */
    public $appends = ['show_created_at', 'show_created_at_date_ago','show_updated_at','show_updated_at_jalali'];

    /**
     * Get the 'created at' timestamp formatted as a "time ago" string.
     *
     * @return string
     */
    public function getShowCreatedAtDateAgoAttribute()
    {
        return date_ago($this->created_at, auth()->user()->lang ?? 'en');
    }

    /**
     * Get the 'created at' timestamp formatted according to user preferences.
     *
     * @return string
     */
    public function getShowCreatedAtAttribute()
    {
        return changeDateFormat($this->created_at, UserCustomFormat() . ' - H:i');
    }

    /**
     * Get the 'created at' timestamp formatted according to user preferences.
     *
     * @return string
     */
    public function getShowUpdatedAtAttribute()
    {
        if(!empty($this->updated_at)){
            return Carbon::parse($this->updated_at)->timezone('Asia/Tehran')->format('Y/m/d H:i');
        }
        return null;
    }
    /**
     * Get the 'created at' timestamp formatted according to user preferences.
     *
     * @return string
     */
    public function getShowUpdatedAtJalaliAttribute()
    {
        if(!empty($this->updated_at)){
            return ConvertDateMiladiToJalali(Carbon::parse($this->updated_at)->timezone('Asia/Tehran')->format('Y/m/d H:i'),'Y/m/d H:i');
        }
        return null;
    }

    /**
     * Define a relationship with the ActionPlan model.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function actionPlan() {
        return $this->belongsTo(ActionPlan::class, 'action_plan_id');
    }

    /**
     * Define a relationship with the User model for action plan users.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }

}
