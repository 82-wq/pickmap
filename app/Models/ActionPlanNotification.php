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
use App\Http\Resources\Panel\V3\ActionPlanResource;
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
 * @property int|null $is_read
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
 * @mixin \Eloquent
 */
class ActionPlanNotification extends Model
{

    use HasFactory;
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'action_plan_notifications';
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
    public $appends = ['show_created_at', 'show_created_at_date_ago'];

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
    public function actionPlanUser() {
        return $this->belongsTo(User::class, 'action_plan_user_id');
    }

    /**
     * Define a relationship with the User model for operators.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function operator() {
        return $this->belongsTo(User::class, 'operator_id');
    }


    /**
     * Generate notification messages based on the provided data.
     *
     * @param array $data
     * @return array
     */
    public static function generateNotificationMessages ($data) {
        if(empty($data)) {
            return [];
        }

        $notifications = [];
        foreach ($data as $row) {
            $type = $row->type;
            if(in_array($type, ['add_user', 'remove_user'])) {
                $message = self::typeEditUser($row, $type);
            } elseif(in_array($type, ['incomplete', 'complete'])) {
                $message = self::typeEditComplete($row, $type);
            } elseif($type === 'comment') {
                $message = self::typeEditComment($row);
            } elseif($type === 'create') {
                $message = self::typeCreate($row);
            }else{
                $message = '';
            }

            $notification = [
                'id' => $row->id,
                'message' => $message,
                'is_read' => $row->is_read,
                'user_id' => $row->user_id,
                'action_plan_id' => $row->action_plan_id,
                'show_created_at' => $row->show_created_at,
            ];
            array_push($notifications, $notification);
        }

        return $notifications;
    }

    private static function typeEditUser($row, $type) {
        $message = 'در اکشن پلن: ';
        $message .= Str::limit($row->actionPlan->description, 10);
        $message .= ', اپراتور: ';
        $message .= $row->operator->full_name;
        $message .= ', کاربر: ';
        $message .= $row->actionPlanUser->full_name;

        if($type === 'add_user') {
            $message .= ', را اضافه کرد.';
        } else {
            $message .= ', را حذف کرد.';
        }

        return $message;
    }

    private static function typeEditComplete($row, $type) {
        $message = 'در اکشن پلن: ';
        $message .= Str::limit($row->actionPlan->description, 10);
        $message .= ', کاربر: ';
        $message .= $row->actionPlanUser->full_name;

        if($type === 'complete') {
            $message .= ', وضعیت اکشن پلن را به حالت کامل شده تغییر داد.';
        } else {
            $message .= ', وضعیت اکشن پلن را از حالت کامل شده خارج کرد.';
        }

        return $message;
    }

    private static function typeEditComment($row) {
        $message = 'در اکشن پلن: ';
        $message .= Str::limit($row->actionPlan->description, 10);
        $message .= ', کاربر: ';
        $message .= $row->actionPlanUser->full_name;
        $message .= ', دید گاهی ثبت کرد.';

        return $message;
    }

    private static function typeCreate($row) {
        $message = 'اکشن پلن: ';
        $message .= Str::limit($row->actionPlan->description, 10);
        $message .= ', توسط اپراتور: ';
        $message .= $row->actionPlanUser->full_name;
        $message .= ', ایجاد شد.';

        return $message;
    }

    public static function generateToolbarNotifications ($data) {
        if(empty($data)) {
            return [];
        }

        $notifications = [];
        foreach ($data as $row) {
            $type = $row->type;

            if($type === 'add_user') {
                $message = __('New user added');
            }
            elseif($type === 'remove_user') {
                $message = __('User deleted');
            }
            elseif($type === 'incomplete') {
                $message = __('The action plan started again');
            }
            elseif($type === 'complete') {
                $message = __('The action plan was completed');
            }
            elseif($type === 'comment') {
                $message = __('New comment');
            }
            else {
                $message = '';
            }

            $notification = [
                'id' => $row->id,
                'message' => $message,
                'type' => $type,
                'is_read' => $row->is_read,
                'user_id' => $row->user_id,
                'operator' => !empty($row->operator) ? new UserSimpleResource($row->operator) : NULL,
                'actionPlanUser' => !empty($row->actionPlanUser) ? new UserSimpleResource($row->actionPlanUser) : NULL,
                'actionPlan' => !empty($row->actionPlan) ? ActionPlanResource::make($row->actionPlan) : NULL,
                'action_plan_id' => $row->action_plan_id,
                'show_created_at' => $row->show_created_at,
                'show_created_at_date_ago' => $row->show_created_at_date_ago
            ];
            array_push($notifications, $notification);
        }

        return $notifications;
    }

}
