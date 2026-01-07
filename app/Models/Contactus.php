<?php

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Models\Activity;

/**
 * Class Contactus
 * This is the model class for table "contactus"
 *
 * @property int                        $id
 * @property int|null                   $apply_id
 * @property int                        $user_id
 * @property int|null                   $visa_id
 * @property string|null                $contact_with
 * @property string|null                $context
 * @property int|null                   $expert_id
 * @property string|null                $contact_result
 * @property string|null                $message
 * @property string                     $status
 * @property mixed|null                 $created_at
 * @property mixed|null                 $updated_at
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @property-read User|null             $expert
 * @property-read array|string|null     $show_contact_with
 * @property-read string|null           $show_created_at
 * @property-read string                $show_status
 * @property-read string|null           $show_updated_at
 * @property-read User                  $user
 * @property-read Visa|null             $visa
 * @method static Builder|Contactus newModelQuery()
 * @method static Builder|Contactus newQuery()
 * @method static Builder|Contactus query()
 * @method static Builder|Contactus whereApplyId($value)
 * @method static Builder|Contactus whereContactResult($value)
 * @method static Builder|Contactus whereContactWith($value)
 * @method static Builder|Contactus whereContext($value)
 * @method static Builder|Contactus whereCreatedAt($value)
 * @method static Builder|Contactus whereExpertId($value)
 * @method static Builder|Contactus whereId($value)
 * @method static Builder|Contactus whereMessage($value)
 * @method static Builder|Contactus whereStatus($value)
 * @method static Builder|Contactus whereUpdatedAt($value)
 * @method static Builder|Contactus whereUserId($value)
 * @method static Builder|Contactus whereVisaId($value)
 * @property-read \App\Models\Apply|null $apply
 * @method static \Database\Factories\ContactusFactory factory(...$parameters)
 * @mixin Eloquent
 */
class Contactus extends Model
{
    use HasFactory;

    protected $table = 'contactus';

    public $timestamps = TRUE;

    public $guarded = [];

    public static function columns()
    {
        $columns = [
            'apply_id',
            'user_id',
            'visa_id',
            'contact_with',
            'subject',
            'context',
            'expert_id',
            'contact_result',
            'status'
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    protected $casts = [
        'created_at' => 'date:Y-m-d',
        'updated_at' => 'date:Y-m-d',
    ];

    public $appends = ['show_contact_with', 'show_status', 'show_created_at', 'show_updated_at'];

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
     * @return array|string|null
     */
    public function getShowContactWithAttribute()
    {
        return __($this->contact_with);
    }

    /**
     * @return string
     */
    public function getShowStatusAttribute()
    {
        $text = $this->status == 'New' ? __('New message') : __('Answered');
        $class = $this->status == 'New' ? 'text-danger text-center' : 'text-success text-center';
        return $this->makeCustomSpan($text, $class);
    }

    /**
     * @return BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    /**
     * @return BelongsTo
     */
    public function apply()
    {
        return $this->belongsTo(Apply::class, 'apply_id');
    }

    /**
     * @return BelongsTo
     */
    public function visa()
    {
        return $this->belongsTo(Visa::class, 'visa_id');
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
     * @param string $keyword
     * @param array  $columns
     *
     * @return Builder
     */
    public static function WhereLike($keyword = '', $columns = ['subject', 'context', 'contact_result'])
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
        if (!empty($request->status)) {
            $q = $q->where('status', $request->status);
        }
        if (!empty($request->user_id)) {
            $q = $q->where('user_id', $request->user_id);
        }
        if (!empty($request->visa_id)) {
            $q = $q->where('visa_id', $request->visa_id);
        }
        return $q;
    }
}
