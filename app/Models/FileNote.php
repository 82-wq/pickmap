<?php

namespace App\Models;

use Carbon\Carbon;
use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;
use Spatie\Activitylog\Models\Activity;

/**
 * Class FileNote
 * This is the model class for table "filenotes"
 *
 * @property int                        $id
 * @property int|null                   $apply_id
 * @property int                        $user_id
 * @property int                        $visa_id
 * @property int|null                   $reservation_id
 * @property string|null                $subject
 * @property string|null                $date_used
 * @property string|null                $description
 * @property int|null                   $amount
 * @property string|null                $unit
 * @property int                        $creator_id
 * @property mixed|null                 $created_at
 * @property mixed|null                 $updated_at
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @property-read User                  $creator
 * @property-read mixed|string|null     $reservation_link
 * @property-read mixed|null            $reservation_name
 * @property-read string                $show_amount
 * @property-read string|null           $show_created_at
 * @property-read string|null           $show_date_used
 * @property-read array|string|null     $show_unit
 * @property-read string|null           $show_updated_at
 * @property-read Reservation|null      $reservation
 * @property-read User                  $user
 * @property-read Visa                  $visa
 * @method static Builder|FileNote newModelQuery()
 * @method static Builder|FileNote newQuery()
 * @method static Builder|FileNote query()
 * @method static Builder|FileNote whereAmount($value)
 * @method static Builder|FileNote whereApplyId($value)
 * @method static Builder|FileNote whereCreatedAt($value)
 * @method static Builder|FileNote whereCreatorId($value)
 * @method static Builder|FileNote whereDateUsed($value)
 * @method static Builder|FileNote whereDescription($value)
 * @method static Builder|FileNote whereId($value)
 * @method static Builder|FileNote whereReservationId($value)
 * @method static Builder|FileNote whereSubject($value)
 * @method static Builder|FileNote whereUnit($value)
 * @method static Builder|FileNote whereUpdatedAt($value)
 * @method static Builder|FileNote whereUserId($value)
 * @method static Builder|FileNote whereVisaId($value)
 * @property string|null $department
 * @property-read \App\Models\Apply|null $apply
 * @property-read string|null $creator_name
 * @method static \Database\Factories\FileNoteFactory factory(...$parameters)
 * @method static Builder|FileNote whereDepartment($value)
 * @mixin Eloquent
 */
class FileNote extends Model
{
    use HasFactory;
    protected $table = 'filenotes';

    protected $guarded = [];

    public static function columns(array $array = [])
    {
        $columns = ['apply_id','user_id', 'visa_id', 'reservation_id', 'description', 'date_used', 'amount', 'unit', 'creator_id','department','level_of_important'];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    protected $casts = [
        'created_at' => 'date:Y-m-d',
        'updated_at' => 'date:Y-m-d',
    ];

    public $appends = [
        'creator_name',
        'reservation_name',
        'reservation_link',
        'show_date_used',
        'show_amount',
        'show_unit',
        'show_created_at',
        'show_updated_at'
    ];


    /**
     * @return string|null
     */
    public function getShowDateUsedAttribute()
    {
        return changeDateFormat($this->date_used, UserCustomFormat());
    }

    /**
     * @return string|null
     */
    public function getShowCreatedAtAttribute()
    {
        return changeDateFormat($this->created_at, UserCustomFormat());
    }

    /**
     * @return string|null
     */
    public function getShowUpdatedAtAttribute()
    {
        return changeDateFormat($this->updated_at, UserCustomFormat());
    }

    /**
     * @return string|null
     */
    public function getCreatorNameAttribute()
    {
        return !empty($this->creator) ? $this->creator->full_name : '';
    }

    /**
     * @return mixed|null
     */
    public function getReservationNameAttribute()
    {
        if ($this->reservation_id > 0 && !empty($this->reservation->service)) {
            $reservation_name = $this->reservation->service->name;
        }
        else {
            $groups = ['-1' => __("Monthly calls"), '-2' => __("Request a call")];
            $reservation_name = isset($groups[$this->reservation_id]) ? $groups[$this->reservation_id] : null;
        }
        return $reservation_name;
    }

    /**
     * @return mixed|string|null
     */
    public function getReservationLinkAttribute()
    {
//        if ($this->reservation_id > 0 && !empty($this->reservation->service)) {
//            $id = $this->reservation->id;
//            $reservation_name = $this->reservation->service->name;
//            $link = $this->showModalButton($id,'showReservationLogModal','reservations.show','text-primary font-13','',$reservation_name);
//        }
//        else {
//            $groups = ['-1' => __("Monthly calls"), '-2' => __("Request a call")];
//            $link = isset($groups[$this->reservation_id]) ? $groups[$this->reservation_id] : null;
//        }
//        return $link;
        return $this->showModalButton($this->id,'showFileNoteLogModal','filenotes.show','text-primary font-13','',$this->reservation_name);
    }

    /**
     * @return array|string|null
     */
    public function getShowUnitAttribute()
    {
        return __($this->unit);
    }

    /**
     * @return string
     */
    public function getShowAmountAttribute()
    {
        return $this->amount . ' ' . $this->show_unit;
    }

    /**
     * @return BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo
     */
    public function visa()
    {
        return $this->belongsTo(Visa::class);
    }

    /**
     * @return BelongsTo
     */
    public function apply()
    {
        return $this->belongsTo(Apply::class);
    }

    /**
     * @return BelongsTo
     */
    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }

    /**
     * @return BelongsTo
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    /**
     * Scope a query to only include popular users.
     *
     * @param array $data
     * @param null  $description
     * @param null  $reservation_id
     * @param null  $dateUsed
     *
     * @return string
     */
    public static function NewItem($data=[],$description=null,$reservation_id=null,$dateUsed=null)
    {
        $apply_id = $data['apply_id'];
        $user_id = $data['user_id'];
        $visa_id = $data['visa_id'];
        $date_used = !empty($dateUsed) ? $dateUsed : Carbon::now();
        if (!empty($apply_id) && !empty($user_id) && !empty($visa_id) && !empty($date_used) && !empty($description)){
            self::query()->insert([
                'apply_id'        => $apply_id,
                'user_id'        => $user_id,
                'visa_id'        => $visa_id,
                'reservation_id' => $reservation_id,
                'date_used'      => $date_used,
                'description'    => $description,
                'creator_id'     => Auth::Id(),
                'created_at'     => Carbon::now(),
                'updated_at'     => Carbon::now(),
            ]);
        }
        return 'Done';
    }

    /**
     * Scope a query to only include popular users.
     *
     * @param string $keyword
     * @param array  $columns
     *
     * @return Builder
     */
    public static function WhereLike($keyword = '', $columns = ['description'])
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
//        if ($request->is_chunk_apply) {
//            $q->whereIn('user_id', $request->chunk_list_user_ids);
//        }
        if ($request->level_of_important) {
            $q->where('level_of_important', $request->level_of_important);
        }
        if (!empty($request->user_id)) {
            $q->where(['user_id' => $request->user_id]);
        }
        if (!empty($request->visa_id)) {
            $q->where(['visa_id' => $request->visa_id]);
        }
        if (!empty($request->apply_id)) {
            $q->where(['apply_id' => $request->apply_id]);
        }
        if (!empty($request->reservation_id)) {
            $q->where(['reservation_id' => $request->reservation_id]);
        }
        if (!empty($request->department)) {
            $q->where(['department' => $request->department]);
        }
        if (!empty($request->creator_id)) {
            $q->where(['creator_id' => $request->creator_id]);
        }
        return $q;
    }
}
