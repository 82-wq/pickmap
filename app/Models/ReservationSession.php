<?php

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Spatie\Activitylog\Models\Activity;

/**
 * Class ReservationSession
 * This is the model class for table "reservation_session"
 *
 * @property int                        $id
 * @property int                        $reservation_id
 * @property int|null                   $session_number
 * @property int                        $participate
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @property-read mixed                 $participate_fa
 * @property-read mixed                 $title
 * @property-read Reservation           $reservation
 * @method static Builder|ReservationSession newModelQuery()
 * @method static Builder|ReservationSession newQuery()
 * @method static Builder|ReservationSession query()
 * @method static Builder|ReservationSession whereId($value)
 * @method static Builder|ReservationSession whereParticipate($value)
 * @method static Builder|ReservationSession whereReservationId($value)
 * @method static Builder|ReservationSession whereSessionNumber($value)
 * @mixin Eloquent
 */
class ReservationSession extends Model
{

    protected $table = 'reservation_session';

    public $timestamps = false;

    protected $guarded = [];

    protected $appends = ['title', 'participate_fa'];

    public static function columns(array $array = [])
    {
        $columns = ['reservation_id', 'title', 'participate'];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }


    public function getTitleAttribute()
    {
        return 'جلسه ' . NumberToSort($this->session_number);
    }

    public function getParticipateFaAttribute()
    {
        switch ($this->participate) {
            case "1":
                $result = 'شرکت کرده';
                break;
            case "-1":
                $result = 'هنوز شرکت نکرده';
                break;
            default:
                $result = 'نامشخص';
        }

        //		$result = $this->participate == 1 ? 'شرکت کرده' : 'هنوز شرکت نکرده';
        return $result;
    }

    /**
     * Scope a query to only include popular users.
     *
     * @param string $keyword
     * @param array  $columns
     *
     * @return Builder
     */
    public static function WhereLike($keyword = '', $columns = ['address', 'note'])
    {
        return self::Filter(request())->where(function (Builder $q) use ($keyword, $columns) {
            foreach ($columns as $column) {
                $q->orWhere($column, 'LIKE', "%{$keyword}%");
            }
        });
    }

    /**
     * Scope a query to only include popular users.
     *
     * @param       $request
     * @param array $columns
     *
     * @return Builder
     */
    public static function Filter($request, $columns = ['*'])
    {
        $q = self::query()->select($columns);
        if (!empty($request->id)) {
            $q->where('id', $request->id);
        }
        if ($request->is_chunk_apply) {
            $q->whereIn('user_id', $request->chunk_list_user_ids);
        }
        if (!empty($request->user_id)) {
            $q->where('user_id', $request->user_id);
        }
        if (!empty($request->status)) {
            $q->where('status', $request->status);
        }
        return $q;
    }
}
