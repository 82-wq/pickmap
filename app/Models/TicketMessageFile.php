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
 * @method static \Database\Factories\TicketMessageFileFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketMessageFile newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TicketMessageFile newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TicketMessageFile query()
 * @method static \Illuminate\Database\Eloquent\Builder|TicketMessageFile whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketMessageFile whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketMessageFile whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketMessageFile whereSize($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketMessageFile whereTicketMessageId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketMessageFile whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketMessageFile whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketMessageFile whereUrl($value)
 * @mixin \Eloquent
 */
class TicketMessageFile extends Model
{
    use HasFactory;
    protected $table = 'ticket_message_files';
    protected $guarded = [];

    public static function columns(array $array = [])
    {
        $columns = [
            'ticket_message_id',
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
        return !empty($this->url) ? url($this->url) : null;
        //return !empty($this->url) ? getStorageTemporaryUrl($this->url) : null;
    }

    public function ticketMessage()
    {
        return $this->belongsTo(TicketMessage::class,'ticket_message_id');
    }


}
