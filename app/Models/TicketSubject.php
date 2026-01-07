<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\TicketSubject
 *
 * @property int $id
 * @property string|null $name
 * @property string|null $group
 * @method static \Database\Factories\TicketSubjectFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketSubject newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TicketSubject newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TicketSubject query()
 * @method static \Illuminate\Database\Eloquent\Builder|TicketSubject whereGroup($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketSubject whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketSubject whereName($value)
 * @mixin \Eloquent
 */
class TicketSubject extends Model
{
    use HasFactory;
    public $table      = 'ticket_subject';
    public $timestamps = false;
    protected $guarded = [];
}
