<?php

namespace App\Models;

use App\Constants\ActionPlanConstant;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use phpDocumentor\Reflection\Types\Object_;

//use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\ActionPlan
 *
 * @property int $id
 * @property array|null $tags
 * @property int|null $apply_id
 * @property int|null $client_id
 * @property string|null $description
 * @property string|null $priority
 * @property string|null $deadline_date
 * @property string|null $completed_at
 * @property int|null $completer_id
 * @property int|null $creator_id
 * @property string|null $type
 * @property string|null $file
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $rejected_at
 * @property int|null $rejected_id
 * @property-read \App\Models\Apply|null $apply
 * @property-read \App\Models\User|null $client
 * @property-read \App\Models\User|null $completer
 * @property-read \App\Models\User|null $creator
 * @property-read string $action_plan_status
 * @property-read string|null $file_url
 * @property-read string $show_completed_at
 * @property-read string $show_created_at
 * @property-read string $show_deadline_date
 * @property-read string $show_rejected_at
 * @property-read string $show_updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ActionPlanNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \App\Models\User|null $rejecter
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $users
 * @property-read int|null $users_count
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlan byUser($userID)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlan newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlan newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlan query()
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlan whereApplyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlan whereClientId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlan whereCompletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlan whereCompleterId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlan whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlan whereCreatorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlan whereDeadlineDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlan whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlan whereFile($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlan whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlan wherePriority($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlan whereRejectedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlan whereRejectedId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlan whereTags($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlan whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlan whereUpdatedAt($value)
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ActionPlanUser> $actionPlanUser
 * @property-read int|null $action_plan_user_count
 * @mixin \Eloquent
 */
class ActionPlan extends Model
{
    use HasFactory;

    /**
     * The associated table for the model.
     *
     * @var string
     */
    protected $table = 'action_plans';
    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = ['tags' => 'array','deadline_date'=>'date:Y-m-d'];
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    public $guarded = [];
    /**
     * The attributes that will be appended to the model's array and JSON forms.
     *
     * @var array
     */
    public $appends = ['action_plan_status',
                       'show_created_at',
                       'show_updated_at',
                       'show_deadline_date',
                       'show_completed_at',
                       'file_url',
                       'show_rejected_at'];


    /**
     * Scope a query to only include action plans by a specific user.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $userID
     * @return \Illuminate\Database\Eloquent\Builder
     */
    // This method creates a query to display user tasks based on ID
    public function scopeByUser($query, $userID)
    {
        return $query
            ->join('action_plan_user', 'action_plan_user.action_plan_id', 'action_plans.id')
            ->select('action_plans.*', 'action_plan_user.action_plan_id')
            ->where('action_plan_user.user_id', $userID);
    }


    public function actionPlanFiles()
    {
        return $this->hasMany(ActionPlanFile::class, 'action_plan_id');
    }
    /**
     * Get the file URL attribute.
     *
     * @return string|null
     */
    public function getFileUrlAttribute()
    {
        return !empty($this->file) ? (url('/') . '/' . $this->file) : null;
    }

    /**
     * Get the created_at attribute formatted for display.
     *
     * @return string
     */
    public function getShowCreatedAtAttribute()
    {
        return changeDateFormat($this->created_at, UserCustomFormat() . ' - H:i');
    }

    /**
     * Get the updated_at attribute formatted for display.
     *
     * @return string
     */
    public function getShowUpdatedAtAttribute()
    {
        if(!empty($this->updated_at)){
            return Carbon::parse($this->updated_at)->format('Y/m/d - H:i');
        }
        return null;
    }

    /**
     * Get the deadline_date attribute formatted for display.
     *
     * @return string
     */
    public function getShowDeadlineDateAttribute()
    {
        if(!empty($this->deadline_date)){
            return Carbon::parse($this->deadline_date)->format('Y/m/d');
        }
        return null;
    }

    /**
     * Get the completed_at attribute formatted for display.
     *
     * @return string
     */
    public function getShowCompletedAtAttribute()
    {
        if(!empty($this->completed_at)){
            return Carbon::parse($this->completed_at)->format('Y/m/d - H:i');
        }
        return null;
    }

    /**
     * Get the rejected_at attribute formatted for display.
     *
     * @return string
     */
    public function getShowRejectedAtAttribute()
    {
        if(!empty($this->rejected_at)){
            return Carbon::parse($this->rejected_at)->format('Y/m/d - H:i');
        }
        return null;
    }


    /**
     * Get the action plan status based on various attributes.
     *
     * @return string
     */
    public function getActionPlanStatusAttribute()
    {
        if ($this->rejected_at != null){
            //رد شده
            return ActionPlanConstant::Status_Reject;
        }
        if (empty($this->completed_at)){
            // در حال انجام
            return ActionPlanConstant::Status_Process;
        }elseif(!empty($this->completed_at)){
            // انجام شده
            return ActionPlanConstant::Status_Complete;
        }
        return '';
//        if (empty($this->completed_at) && $this->deadline_date >= Carbon::now()){
//            return ActionPlanConstant::Status_Process;
//        } elseif (empty($this->completed_at) && $this->deadline_date < Carbon::now()){
//            return ActionPlanConstant::Status_Not_Finished_Deadline_Passed;
//        } elseif ($this->completed_at > $this->deadline_date){
//            return ActionPlanConstant::Status_Finished_Deadline_Passed;
//        } elseif ($this->completed_at <= $this->deadline_date){
//            return ActionPlanConstant::Status_Complete;
//        }
//        return '';
    }

    /**
     * Get the users associated with this action plan.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function users()
    {
        return $this->belongsToMany(User::class, 'action_plan_user', 'action_plan_id', 'user_id')->withPivot('comment', 'type', 'created_at', 'updated_at')->where('action_plan_user.type','assignee');

//        return $this->belongsToMany(User::class, 'action_plan_user', 'action_plan_id', 'user_id')
//            ->withPivot('comment', 'type', 'created_at', 'updated_at')->withTimestamps();
    }

    public function actionPlanUser()
    {
        return $this->hasMany(ActionPlanUser::class,'action_plan_id')
            ->select(['id', 'first_name', 'last_name','en_first_name','en_last_name','avatar']);
    }

    /**
     * Get the client associated with this action plan.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function client()
    {
        return $this->belongsTo(User::class, 'client_id')
            ->select(['id', 'first_name', 'last_name','en_first_name','en_last_name','avatar']);
    }

    /**
     * Get the completer associated with this action plan.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function completer()
    {
        return $this->belongsTo(User::class, 'completer_id')
            ->select(['id', 'first_name', 'last_name','en_first_name','en_last_name','avatar']);
    }

    /**
     * Get the rejecter associated with this action plan.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function rejecter()
    {
        return $this->belongsTo(User::class, 'rejected_id')
            ->select(['id', 'first_name', 'last_name','en_first_name','en_last_name','avatar']);
    }

    /**
     * Get the creator associated with this action plan.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id')
            ->select(['id', 'first_name', 'last_name','en_first_name','en_last_name','avatar']);
    }

    /**
     * Get the application associated with this action plan.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function apply()
    {
        return $this->belongsTo(Apply::class, 'apply_id')->select(['id','visa_id','user_id']);
    }

    /**
     * Get the notifications associated with this action plan.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function notifications()
    {
        return $this->hasMany(ActionPlanNotification::class, 'action_plan_id');
    }


    public function comments()
    {
        return $this->hasMany(ActionPlanComment::class, 'action_plan_id')->orderBy('id','DESC');
    }
    /**
     * Get the columns for the action plan model.
     *
     * @param array $array
     * @return array
     */
    public static function columns(array $array = [])
    {
        $columns = [
            'tags',
            'apply_id',
            'client_id',
            'description',
            'priority',
            'deadline_date',
            'completed_at',
            'completer_id',
            'creator_id',
            'type',
        ];
        if (!empty($array[0]))
            $columns = array_merge($columns, $array);

        return $columns;
    }


    /**
     * Scope a query to only include applications that match a given keyword.
     *
     * @param string $keyword
     * @param array $columns
     * @return Builder
     */
    public static function WhereLike($keyword = '', $columns = ['description']) : Builder
    {
        return self::Filter(request())->where(function (Builder $q) use ($keyword, $columns) {
            foreach ($columns as $column) {
                $q->orWhere($column, 'LIKE', "%{$keyword}%");
            }
        });
    }

    /**
     * Filter the application query based on request parameters.
     *
     * @param object $request
     * @param array $columns
     * @return Builder
     */
    public static function Filter($request, $columns = ['*']) : Builder
    {
        $q = self::query()->select($columns);
        if (!empty($request->id)) {
            $q->where('id', $request->id);
        }
        if (!empty($request->apply_id)) {
            $q->where('apply_id', $request->apply_id);
        }
        if (!empty($request->client_id)) {
            $q->where('client_id', $request->client_id);
        }
        if (!empty($request->priority)) {
            $q->where('priority', $request->priority);
        }
        if (!empty($request->creator_id)) {
            $q->where('creator_id', $request->creator_id);
        }
        if (!empty($request->type)) {
            $q->where('type', $request->type);
        }
        if (!empty($request->rejected_id)) {
            $q->where('rejected_id', $request->rejected_id);
        }
        if (!empty($request->assignee_id)) {
            $q->whereHas('actionPlanUser', function ($q) use ($request) {
                $q->where(['type'=>'assignee','user_id'=>$request->assignee_id]);
            });
        }
        if (!empty($request->action_status)) {
            if($request->action_status === ActionPlanConstant::Status_Not_Finished_Deadline_Passed) {
                $q->whereNull('completed_at')->where('deadline_date', '<', Carbon::now());
            }
            elseif($request->action_status === ActionPlanConstant::Status_Finished_Deadline_Passed) {
                $q->whereColumn('completed_at', '>', 'deadline_date');
            }
            elseif($request->action_status === ActionPlanConstant::Status_Complete) {
                $q->whereColumn('completed_at', '<=', 'deadline_date');
            }
            elseif($request->action_status === ActionPlanConstant::Status_Reject) {
                $q->whereNotNull('rejected_at');
            }
            elseif($request->action_status === ActionPlanConstant::Status_Process) {
                $q->whereNull('completed_at')
                    ->where('deadline_date', '!=', null);
            }
            elseif($request->action_status === ActionPlanConstant::STATUS_PASSED_DEADLINE) {
                $q->whereDate('deadline_date','<',now()->format('Y-m-d'));
            }
        }


        return $q;
    }

}
