<?php

namespace App\Models;

use App\Constants\IntroductionConstant;
use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Models\Activity;

/**
 * Class Introduction
 * This is the model class for table "introductions"
 *
 * @property int                        $id
 * @property int|null                   $apply_id
 * @property int                        $user_id
 * @property int                        $visa_id
 * @property string|null                $full_name
 * @property string|null                $mobile
 * @property string|null                $description
 * @property string                     $status
 * @property string|null                $note
 * @property string|null                $final_result
 * @property mixed|null                 $created_at
 * @property mixed|null                 $updated_at
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @property-read User                  $user
 * @property-read Visa                  $visa
 * @method static Builder|Introduction newModelQuery()
 * @method static Builder|Introduction newQuery()
 * @method static Builder|Introduction query()
 * @method static Builder|Introduction whereApplyId($value)
 * @method static Builder|Introduction whereCreatedAt($value)
 * @method static Builder|Introduction whereDescription($value)
 * @method static Builder|Introduction whereFinalResult($value)
 * @method static Builder|Introduction whereFullName($value)
 * @method static Builder|Introduction whereId($value)
 * @method static Builder|Introduction whereMobile($value)
 * @method static Builder|Introduction whereNote($value)
 * @method static Builder|Introduction whereStatus($value)
 * @method static Builder|Introduction whereUpdatedAt($value)
 * @method static Builder|Introduction whereUserId($value)
 * @method static Builder|Introduction whereVisaId($value)
 * @property string|null $referred_visa_name
 * @property int|null $rewarded_visas_id
 * @property int|null $price
 * @property string|null $paid_status
 * @property int|null $introduction_reward_id
 * @property int|null $discount_code_id
 * @property-read \App\Models\Apply|null $apply
 * @property-read \App\Models\DiscountCode|null $discountCode
 * @property-read string $paid_status_name
 * @property-read mixed $selected_visa_name
 * @property-read string|null $show_created_at
 * @property-read string $show_price
 * @property-read string|null $show_updated_at
 * @property-read string $status_name
 * @property-read \App\Models\IntroductionReward|null $introductionReward
 * @property-read \App\Models\RewardedVisas|null $rewardedVisas
 * @method static \Database\Factories\IntroductionFactory factory(...$parameters)
 * @method static Builder|Introduction whereDiscountCodeId($value)
 * @method static Builder|Introduction whereIntroductionRewardId($value)
 * @method static Builder|Introduction wherePaidStatus($value)
 * @method static Builder|Introduction wherePrice($value)
 * @method static Builder|Introduction whereReferredVisaName($value)
 * @method static Builder|Introduction whereRewardedVisasId($value)
 * @mixin Eloquent
 */
class Introduction extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $fillable = ['full_name','user_id','full_name',
                           'mobile',
                           'description',
                           'price',
                           'status',
                           'note',
                           'final_result',
                           'paid_status',
                           'introduction_reward_id',
                           'referred_visa_name',
                           'rewarded_visas_id',
                           'discount_code_id',];
    public static function columns(array $array = [])
    {
        $columns = [
//            'apply_id',
            'user_id',
//            'visa_id',
            'full_name',
            'mobile',
            'description',
            'price',
            'status',
            'note',
            'final_result',
            'referred_visa_name',
            'rewarded_visas_id',
            'discount_code_id',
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

    public $appends = ['show_price','status_name','paid_status_name', 'show_created_at', 'show_updated_at'];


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
     * @return string
     */
    public function getStatusNameAttribute()
    {
        $status = $this->checkHasCommission('introductions');
        return !empty($this->status) ? $this->makeSpan($status.$this->status) : '';
    }

    /**
     * @return string
     */
    public function getPaidStatusNameAttribute()
    {
        return !empty($this->paid_status) ? $this->makeSpan('introductions'.$this->paid_status) : '';
    }

    /**
     * @return string
     */
    public function getShowPriceAttribute()
    {
        return !empty($this->price) ? ($this->price . ' ' . __('AUD')) : '';
    }

    public function getSelectedVisaNameAttribute()
    {
        $visaName = $this->rewardedVisas()->first();
        return ($visaName) ? $visaName->name : __('not defined');
    }

    // RELATION WITH 'rewarded_visas' TABLE
    // 'rewarded_visas' TABLE IS JUST LIST OF VISAS HAS REWARD
    public function rewardedVisas()
    {
       return $this->belongsTo(RewardedVisas::class);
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
    public function discountCode()
    {
        return $this->belongsTo(DiscountCode::class,'discount_code_id');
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

    public function introductionReward()
    {
        return $this->belongsTo(IntroductionReward::class)->withTrashed();
    }

    private function checkHasCommission($status)
    {
        $isCommission = $this->status == IntroductionConstant::STATUS_COMMISSION;
        $findVisa = $this->rewardedVisas()->first();

        if( $isCommission && $findVisa && ! $findVisa->hasAnyReward())
        {
            // ATTACH 'no' FOR GIVEN 'introductionsnocommission' FROM 'lang' files
            $status .= 'no' ;
        }

        return $status;
    }

    /**
     * Scope a query to only include popular users.
     *
     * @param string $keyword
     * @param array  $columns
     *
     * @return Builder
     */
    public static function WhereLike($keyword = '', $columns = ['full_name', 'mobile', 'description', 'status', 'note', 'final_result'])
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
        if (!empty($request->paid_status)) {
            $q = $q->where('paid_status', $request->paid_status);
        }
        if (!empty($request->user_id)) {
            $q = $q->where('user_id', $request->user_id);
        }
//        if (!empty($request->visa_id)) {
//            $q = $q->where('visa_id', $request->visa_id);
//        }
//        if (!empty($request->apply_id)) {
//            $q = $q->where('apply_id', $request->apply_id);
//        }
        return $q;
    }
}
