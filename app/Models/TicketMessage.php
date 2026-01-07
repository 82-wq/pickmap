<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
//use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\TicketMessage
 *
 * @property int $id
 * @property int $ticket_id
 * @property int $user_id
 * @property string|null $role
 * @property string|null $content
 * @property int|null $is_read
 * @property int|null $is_send_alert
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TicketMessageFile> $files
 * @property-read int|null $files_count
 * @property-read mixed $show_created_at
 * @property-read mixed $show_updated_at
 * @property-read \App\Models\Ticket|null $ticket
 * @property-read \App\Models\User|null $user
 * @method static \Database\Factories\TicketMessageFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketMessage newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TicketMessage newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TicketMessage query()
 * @method static \Illuminate\Database\Eloquent\Builder|TicketMessage whereContent($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketMessage whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketMessage whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketMessage whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketMessage whereIsRead($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketMessage whereRole($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketMessage whereTicketId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketMessage whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketMessage whereUserId($value)
 * @mixin \Eloquent
 */
class TicketMessage extends Model
{
    use HasFactory;
    protected $table = 'ticket_messages';
    protected $guarded = [];

    public static function columns(array $array = [])
    {
        $columns = [
            'ticket_id',
            'user_id',
            'role',
            'content',
            'is_read',
            'is_sent_alert',
        ];
        if (!empty($array[0])) $columns = array_merge($columns, $array);

        return $columns;
    }

    protected $appends = ['show_created_at', 'show_updated_at','link'];

    public function getShowCreatedAtAttribute()
    {
        return Carbon::createFromFormat( 'Y-m-d H:i:s', $this->created_at)->setTimezone('Asia/Tehran')->format('Y-m-d H:i:s');
//        return changeDateFormat($this->created_at, UserCustomFormat());
    }

    public function getLinkAttribute()
    {

        return url('/tickets/'.$this->ticket_id);
    }

    public function getShowUpdatedAtAttribute()
    {
        return Carbon::createFromFormat( 'Y-m-d H:i:s', $this->updated_at)->setTimezone('Asia/Tehran')->format('Y-m-d H:i:s');
//        return changeDateFormat($this->updated_at, UserCustomFormat());
    }

    public function user()
    {
        return $this->belongsTo(User::class)->select(['id', 'first_name', 'last_name', 'en_first_name', 'en_last_name', 'avatar']);
    }
    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public function files()
    {
        return $this->hasMany(TicketMessageFile::class,'ticket_message_id');
    }



}
