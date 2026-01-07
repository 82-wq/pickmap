<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
//use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\Ticket
 *
 * @property int $id
 * @property int $user_id
 * @property int|null $apply_id
 * @property string|null $subject
 * @property string|null $department
 * @property string|null $priority
 * @property string|null $ticket_number
 * @property string $status
 * @property int|null $client_can_send_file
 * @property int|null $apply_time_label_id_start_ticket
 * @property int|null $apply_time_label_id_end_ticket
 * @property int|null $apply_time_operator_id_start_ticket
 * @property int|null $apply_time_operator_id_end_ticket
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property-read \App\Models\TicketMessage|null $LastMessage
 * @property-read \App\Models\Apply|null $apply
 * @property-read \App\Models\Label|null $applyTimeLabelEndTicket
 * @property-read \App\Models\Label|null $applyTimeLabelStartTicket
 * @property-read \App\Models\User|null $applyTimeOperatorEndTicker
 * @property-read \App\Models\User|null $applyTimeOperatorStartTicker
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TicketAssign> $assign
 * @property-read int|null $assign_count
 * @property-read mixed $show_created_at
 * @property-read mixed $show_updated_at
 * @property-read mixed $url
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TicketMessage> $messages
 * @property-read int|null $messages_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TicketMessage> $messagesUnReadForClient
 * @property-read int|null $messages_un_read_for_client_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TicketMessage> $messagesUnReadForSupport
 * @property-read int|null $messages_un_read_for_support_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TicketAdminNote> $ticketAdminNote
 * @property-read int|null $ticket_admin_note_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TicketAssign> $ticketAssign
 * @property-read int|null $ticket_assign_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TicketMessage> $ticketMessage
 * @property-read int|null $ticket_message_count
 * @property-read \App\Models\User|null $user
 * @method static \Database\Factories\TicketFactory factory(...$parameters)
 * @method static Builder|Ticket newModelQuery()
 * @method static Builder|Ticket newQuery()
 * @method static Builder|Ticket query()
 * @method static Builder|Ticket whereApplyId($value)
 * @method static Builder|Ticket whereApplyTimeLabelIdEndTicket($value)
 * @method static Builder|Ticket whereApplyTimeLabelIdStartTicket($value)
 * @method static Builder|Ticket whereApplyTimeOperatorIdEndTicket($value)
 * @method static Builder|Ticket whereApplyTimeOperatorIdStartTicket($value)
 * @method static Builder|Ticket whereClientCanSendFile($value)
 * @method static Builder|Ticket whereCreatedAt($value)
 * @method static Builder|Ticket whereDeletedAt($value)
 * @method static Builder|Ticket whereDepartment($value)
 * @method static Builder|Ticket whereId($value)
 * @method static Builder|Ticket wherePriority($value)
 * @method static Builder|Ticket whereStatus($value)
 * @method static Builder|Ticket whereSubject($value)
 * @method static Builder|Ticket whereTicketNumber($value)
 * @method static Builder|Ticket whereUpdatedAt($value)
 * @method static Builder|Ticket whereUserId($value)
 * @mixin \Eloquent
 */
class Ticket extends Model
{
    use HasFactory;
    protected $table = 'tickets';
    protected $guarded = [];


    public static function columns(array $array = [])
    {
        $columns = ['user_id', 'apply_id', 'subject', 'department', 'priority', 'ticket_number', 'status','client_can_send_file','apply_time_label_id_start_ticket','apply_time_label_id_end_ticket','apply_time_operator_id_start_ticket','apply_time_operator_id_end_ticket','creator_id'];
        if (!empty($array[0])) $columns = array_merge($columns, $array);

        return $columns;
    }

    protected $with = ['user'];
    protected $appends = ['show_created_at', 'show_updated_at','url'];

    public function getShowCreatedAtAttribute()
    {
        return Carbon::createFromFormat( 'Y-m-d H:i:s', $this->created_at)->setTimezone('Asia/Tehran')->format('Y-m-d H:i:s');
//        return changeDateFormat($this->created_at, UserCustomFormat());
    }
    public function getUrlAttribute()
    {
        return url('/') .'/tickets/'.$this->id;
    }

    public function getShowUpdatedAtAttribute()
    {
        return Carbon::createFromFormat( 'Y-m-d H:i:s', $this->updated_at)->setTimezone('Asia/Tehran')->format('Y-m-d H:i:s');
//        return changeDateFormat($this->updated_at, UserCustomFormat());
    }

    public function apply()
    {
        return $this->belongsTo(Apply::class);
    }

    public function messages()
    {
        return $this->hasMany(TicketMessage::class);
    }

    public function ticketMessage()
    {
        return $this->hasMany(TicketMessage::class);
    }
    public function LastMessage()
    {
        return $this->hasOne(TicketMessage::class,'ticket_id')
            ->whereNull('deleted_at')
            ->orderBy('id','DESC');
    }

    public function messagesUnReadForSupport()
    {
        return $this->hasMany(TicketMessage::class)->whereNull('deleted_at')->where(['is_read'=>0,'role'=>'support']);
    }
    public function messagesUnReadForClient()
    {
        return $this->hasMany(TicketMessage::class)
            ->whereNull('deleted_at')
            ->where(['is_read'=>0,'role'=>'client']);
    }

    public function user()
    {
        return $this->belongsTo(User::class,'user_id')->select(['id', 'first_name', 'last_name', 'en_first_name', 'en_last_name', 'avatar']);
    }


    public function applyTimeOperatorStartTicker()
    {
        return $this->belongsTo(User::class,'apply_time_operator_id_start_ticket')->select(['id', 'first_name', 'last_name', 'en_first_name', 'en_last_name', 'avatar']);
    }

    public function applyTimeOperatorEndTicker()
    {
        return $this->belongsTo(User::class,'apply_time_operator_id_end_ticket')->select(['id', 'first_name', 'last_name', 'en_first_name', 'en_last_name', 'avatar']);
    }


    public function applyTimeLabelStartTicket()
    {
        return $this->belongsTo(Label::class,'apply_time_label_id_start_ticket')->select(['id', 'name', 'en_name', 'bg_color', 'text_color']);
    }


    public function applyTimeLabelEndTicket()
    {
        return $this->belongsTo(Label::class,'apply_time_label_id_end_ticket')->select(['id', 'name', 'en_name', 'bg_color', 'text_color']);
    }

    public function assign()
    {
        return $this->hasMany(TicketAssign::class, 'ticket_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     * only for test
     */
    public function ticketAssign()
    {
        return $this->hasMany(TicketAssign::class, 'ticket_id');
    }

    public function ticketAdminNote()
    {
        return $this->hasMany(TicketAdminNote::class, 'ticket_id');
    }


    public static function WhereLike($keyword = '', $columns = ['subject', 'ticket_number'])
    {
        return self::Filter(request())->where(function (Builder $q) use ($keyword, $columns) {
            foreach ($columns as $column) {
                $q->orWhereLike($column, "%{$keyword}%");
            }
        });
    }


    public static function Filter($request, $columns = ['*'])
    {
        $q = self::query()->select($columns);
        if (!empty($request->id)) {
            $q->where('id', $request->id);
        }
        if (!empty($request->user_id)) {
            $q->where('user_id', $request->user_id);
        }
        if (!empty($request->apply_id)) {
            $q->where('apply_id', $request->apply_id);
        }
        if (!empty($request->status)) {
            $q->where('status', $request->status);
        }
        if (!empty($request->priority)) {
            $q->where('priority', $request->priority);
        }
        if (!empty($request->is_pin) && $request->is_pin ==1) {
            $q->whereHas('assign', function ($ee){
                $ee->where('is_pin', 1);
            });
        }
//        if (!empty($request->department)) {
//            $q->where('department', $request->department);
//        }
        if (!empty($request->is_read_for_support)) {
            $q->with(['messagesUnReadForSupport']);
        }
        if (!empty($request->is_read_for_client)) {
            $q->with(['messagesUnReadForClient']);
        }
        return $q;
    }
}
