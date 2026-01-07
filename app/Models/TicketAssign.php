<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\TicketAssign
 *
 * @property int $id
 * @property int $from_user_id
 * @property int $to_user_id
 * @property int $ticket_id
 * @property int|null $is_archive
 * @property int|null $is_notif_avalible
 * @property int|null $is_pin
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $from_user
 * @property-read mixed $show_created_at
 * @property-read mixed $show_updated_at
 * @property-read \App\Models\Ticket|null $ticket
 * @property-read \App\Models\User|null $to_user
 * @property-read \App\Models\User|null $user
 * @method static \Database\Factories\TicketAssignFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketAssign newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TicketAssign newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TicketAssign query()
 * @method static \Illuminate\Database\Eloquent\Builder|TicketAssign whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketAssign whereFromUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketAssign whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketAssign whereIsArchive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketAssign whereIsNotifAvalible($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketAssign whereIsPin($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketAssign whereTicketId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketAssign whereToUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketAssign whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class TicketAssign extends Model
{
    use HasFactory;
    protected $table = 'ticket_assign';

    public static function columns(array $array = [])
    {
        $columns = ['from_user_id','to_user_id', 'ticket_id', 'is_archive','is_notif_avalible'];
        if (!empty($array[0])) $columns = array_merge($columns, $array);

        return $columns;
    }

    protected $appends = ['show_created_at', 'show_updated_at'];

    public function getShowCreatedAtAttribute()
    {
        return changeDateFormat($this->created_at, UserCustomFormat());
    }

    public function getShowUpdatedAtAttribute()
    {
        return changeDateFormat($this->updated_at, UserCustomFormat());
    }


    public function ticket()
    {
        return $this->belongsTo(Ticket::class,'ticket_id');
    }

    public function from_user()
    {
        return $this->belongsTo(User::class,'from_user_id');
    }

    public function to_user()
    {
        return $this->belongsTo(User::class,'to_user_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     * only for test
     */
    public function user()
    {
        return $this->belongsTo(User::class,'to_user_id');
    }
}
