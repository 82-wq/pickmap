<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
//use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\TicketMessageFile
 *
 * @property int $id
 * @property int $ticket_message_id
 * @property string|null $name
 * @property string|null $url
 * @property string|null $size
 * @property string|null $type
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $show_created_at
 * @property-read mixed $show_updated_at
 * @property-read mixed $show_url
 * @property-read \App\Models\TicketMessage|null $ticketMessage
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanFile newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanFile newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanFile query()
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanFile whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanFile whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanFile whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanFile whereSize($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanFile whereTicketMessageId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanFile whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanFile whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanFile whereUrl($value)
 * @mixin \Eloquent
 */
class ActionPlanFile extends Model
{
    use HasFactory;
    protected $table = 'action_plan_files';
    protected $guarded = [];

    public static function columns(array $array = [])
    {
        $columns = [
            'action_plan_id',
            'user_id',
            'name',
            'url',
            'type',
            'size',
        ];
        if (!empty($array[0])) $columns = array_merge($columns, $array);

        return $columns;
    }

    protected $appends = ['show_created_at', 'show_updated_at','show_url'];

    public function getShowCreatedAtAttribute()
    {
        return changeDateFormat($this->created_at, UserCustomFormat());
    }

    public function getShowUpdatedAtAttribute()
    {
        return changeDateFormat($this->updated_at, UserCustomFormat());
    }
    public function getShowUrlAttribute()
    {
        return !empty($this->url) ? url($this->url) . '?_t='.time().rand(1111,9999): null;
    }

    public function actionPlan()
    {
        return $this->belongsTo(TicketMessage::class,'action_plan_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class,'user_id');
    }


}
