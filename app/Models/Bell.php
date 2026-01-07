<?php

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Spatie\Activitylog\Models\Activity;

/**
 * Class Bell
 * This is the model class for table "bells"
 *
 * @property int                                               $id
 * @property int|null                                          $apply_id
 * @property int|null                                          $user_id
 * @property int|null                                          $visa_id
 * @property string|null                                       $bellable_type
 * @property int|null                                          $bellable_id
 * @property string|null                                       $title
 * @property string|null                                       $text
 * @property string                                            $type
 * @property int                                               $is_read
 * @property int|null                                          $expert_id
 * @property mixed|null                                        $show_date
 * @property mixed|null                                        $created_at
 * @property Carbon|null                                       $updated_at
 * @property-read Collection|Activity[]                        $activities
 * @property-read int|null                                     $activities_count
 * @property-read \Illuminate\Database\Eloquent\Model|Eloquent $bellable
 * @property-read User|null                                    $expert
 * @property-read User|null                                    $user
 * @property-read Visa|null                                    $visa
 * @method static Builder|Bell newModelQuery()
 * @method static Builder|Bell newQuery()
 * @method static Builder|Bell query()
 * @method static Builder|Bell whereApplyId($value)
 * @method static Builder|Bell whereBellableId($value)
 * @method static Builder|Bell whereBellableType($value)
 * @method static Builder|Bell whereCreatedAt($value)
 * @method static Builder|Bell whereExpertId($value)
 * @method static Builder|Bell whereId($value)
 * @method static Builder|Bell whereIsRead($value)
 * @method static Builder|Bell whereShowDate($value)
 * @method static Builder|Bell whereText($value)
 * @method static Builder|Bell whereTitle($value)
 * @method static Builder|Bell whereType($value)
 * @method static Builder|Bell whereUpdatedAt($value)
 * @method static Builder|Bell whereUserId($value)
 * @method static Builder|Bell whereVisaId($value)
 * @property string|null $en_title
 * @property string|null $en_text
 * @property-read \App\Models\Apply|null $apply
 * @property-read mixed $full_text
 * @property-read mixed $full_title
 * @property-read string|null $is_show_date
 * @property-read string|null $show_created_at
 * @property-read string|null $show_is_read
 * @property-read string|null $show_show_date
 * @property-read string|null $show_updated_at
 * @property-read \App\Models\RepeatUserAlert|null $repeatAlert
 * @method static Builder|Bell whereEnText($value)
 * @method static Builder|Bell whereEnTitle($value)
 * @mixin Eloquent
 */
class Bell extends Model
{
    protected $guarded = [];


    public static function columns(array $array = [])
    {
        $columns = [
            'apply_id',
            'user_id',
            'visa_id',
            'bellable_type',
            'bellable_id',
            'title',
            'en_title',
            'text',
            'en_text',
            'type',
            'is_read',
            'expert_id',
            'show_date'
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    protected $casts = [
        'show_date'  => 'date:Y-m-d',
        'created_at' => 'date:Y-m-d',
        'updated_at' => 'date:Y-m-d',
    ];

    public $appends = ['full_title','full_text','show_is_read','is_show_date','show_show_date', 'show_created_at', 'show_updated_at'];


    public function getFullTitleAttribute()
    {
        if (!empty($this->title) && (auth()->check() && auth()->user()->lang == 'fa')){
            return $this->title;
        }
        elseif (!empty($this->en_title) && (auth()->check() && auth()->user()->lang == 'en')){
            return $this->en_title;
        }
        else{
            return __("VisaPick automatic messaging");
        }
    }

    public function getFullTextAttribute()
    {
        if (!empty($this->text) && (auth()->check() && auth()->user()->lang == 'fa')){
            return $this->text;
        }
        elseif (!empty($this->en_text) && (auth()->check() && auth()->user()->lang == 'en')){
            return $this->en_text;
        }
        else{
            return Null;
        }
    }


    /**
     * @return string|null
     */
    public function getShowIsReadAttribute()
    {
        return $this->is_read == 1 ? "Read" : "Unread";
    }

    /**
     * @return string|null
     */
    public function getIsShowDateAttribute()
    {
        return ($this->show_date <= Carbon::now()) ? true : false;
    }

    /**
     * @return string|null
     */
    public function getShowShowDateAttribute()
    {
        return changeDateFormat($this->show_date, UserCustomFormat());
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
     * @return MorphTo
     */
    public function bellable()
    {
        return $this->morphTo();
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

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo
     */
    public function repeatAlert()
    {
        return $this->belongsTo(RepeatUserAlert::class);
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
    public function expert()
    {
        return $this->belongsTo(User::class, 'expert_id');
    }

    /**
     * Scope a query to only include popular users.
     *
     * @param array  $data
     * @param null   $title
     * @param null   $text
     * @param null   $showDate
     * @param string $type
     *
     * @return string
     */
    public static function NewItem($data = [], $title = null, $text = null, $showDate = null, $type = 'normal')
    {
        $bellable_type = get_class($data);
        $bellable_id = $data['id'];
        $apply_id = $data['apply_id'];
        $user_id = $data['user_id'];
        $visa_id = $data['visa_id'];
        $show_date = !empty($showDate) ? $showDate : Carbon::now();
        if (!empty($bellable_type) && !empty($bellable_id) && !empty($apply_id) && !empty($user_id) && !empty($visa_id) && !empty($title) && !empty($text)) {
            self::create([
                'apply_id'      => $apply_id,
                'user_id'       => $user_id,
                'visa_id'       => $visa_id,
                'bellable_type' => $bellable_type,
                'bellable_id'   => $bellable_id,
                'title'         => $title,
                'text'          => $text,
                'type'          => $type,
                'is_read'       => 0,
                'show_date'     => $show_date,
                'expert_id'     => Auth::id(),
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
    public static function WhereLike($keyword = '', $columns = ['title', 'text'])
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
        $q = self::query()->select($columns)->where('show_date','<=',Carbon::now());
        if (!empty($request->id)) {
            $q->where('id', $request->id);
        }
        if ($request->is_chunk_apply) {
            $q->whereIn('user_id', $request->chunk_list_user_ids);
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
        return $q;
    }
}
