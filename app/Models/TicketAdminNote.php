<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\TicketAdminNote
 *
 * @property int $id
 * @property int $ticket_id
 * @property int $user_id
 * @property string|null $content
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $show_created_at
 * @property-read mixed $show_updated_at
 * @property-read \App\Models\Ticket|null $ticket
 * @property-read \App\Models\User|null $user
 * @method static \Database\Factories\TicketAdminNoteFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketAdminNote newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TicketAdminNote newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TicketAdminNote query()
 * @method static \Illuminate\Database\Eloquent\Builder|TicketAdminNote whereContent($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketAdminNote whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketAdminNote whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketAdminNote whereTicketId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketAdminNote whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketAdminNote whereUserId($value)
 * @mixin \Eloquent
 */
class TicketAdminNote extends Model
{
    use HasFactory;
    protected $table = 'ticket_admin_note';
    protected $guarded = [];

    public static function columns(array $array = [])
    {
        $columns = [
            'ticket_id',
            'user_id',
            'content',
        ];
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

    public function user()
    {
        return $this->belongsTo(User::class)->select(['id', 'first_name', 'last_name', 'en_first_name', 'en_last_name', 'avatar']);
    }
    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }


}
