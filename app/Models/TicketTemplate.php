<?php

namespace App\Models;

use App\Constants\TicketConstant;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\TicketTemplate
 *
 * @property int $id
 * @property int|null $user_id
 * @property string|null $title
 * @property string $content
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property-read \App\Models\User|null $user
 * @method static \Database\Factories\TicketTemplateFactory factory(...$parameters)
 * @method static Builder|TicketTemplate newModelQuery()
 * @method static Builder|TicketTemplate newQuery()
 * @method static Builder|TicketTemplate query()
 * @method static Builder|TicketTemplate whereContent($value)
 * @method static Builder|TicketTemplate whereCreatedAt($value)
 * @method static Builder|TicketTemplate whereId($value)
 * @method static Builder|TicketTemplate whereTitle($value)
 * @method static Builder|TicketTemplate whereUpdatedAt($value)
 * @method static Builder|TicketTemplate whereUserId($value)
 * @mixin \Eloquent
 */
class TicketTemplate extends Model
{
    use HasFactory;
    protected $table = 'ticket_template';
    protected $guarded = [];

    public static function columns(array $array = [])
    {
        $columns = ['user_id','title','content'];
        if (!empty($array[0])) $columns = array_merge($columns, $array);

        return $columns;
    }

    public function user()
    {
        return $this->belongsTo(User::class,'user_id');
    }


    public static function WhereLike($keyword = '', $columns = ['content'])
    {
        return self::Filter(request())->where(function (Builder $q) use ($keyword, $columns) {
            foreach ($columns as $column) {
                $q->orWhere($column, 'LIKE', "%{$keyword}%");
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
        return $q;
    }
}
