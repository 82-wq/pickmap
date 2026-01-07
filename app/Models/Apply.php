<?php

namespace App\Models;

use App\Constants\ApplyConstant;
use Carbon\Carbon;
use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Models\Activity;


/**
 * App\Models\Apply
 *
 * @property int $id
 * @property int $user_id
 * @property int $visa_id
 * @property int $state_id
 * @property int|null $label_id
 * @property string|null $file_number
 * @property int $gift_wallet
 * @property int $introduction_gift_wallet
 * @property int $use_gift_wallet
 * @property string|null $description
 * @property string|null $lawyer_name
 * @property string|null $accountant_name
 * @property string|null $state_requirements
 * @property int|null $estimated_time
 * @property string $contact_type
 * @property string $status
 * @property int $expert_id
 * @property int $contract_duration
 * @property mixed|null $created_at
 * @property mixed|null $updated_at
 * @property-read Collection|Activity[] $activities
 * @property-read int|null $activities_count
 * @property-read Country $country
 * @property-read int $balance_gift_wallet
 * @property-read string|null $show_created_at
 * @property-read string|null $show_updated_at
 * @property-read array|string|null $status_fa
 * @property-read Label|null $label
 * @property-read Collection|ApplyLineup[] $lineup
 * @property-read int|null $lineup_count
 * @property-read State $state
 * @property-read User $user
 * @property-read Visa $visa
 * @method static Builder|Apply newModelQuery()
 * @method static Builder|Apply newQuery()
 * @method static Builder|Apply query()
 * @method static Builder|Apply whereAccountantName($value)
 * @method static Builder|Apply whereContactType($value)
 * @method static Builder|Apply whereCountryId($value)
 * @method static Builder|Apply whereCreatedAt($value)
 * @method static Builder|Apply whereDescription($value)
 * @method static Builder|Apply whereEstimatedTime($value)
 * @method static Builder|Apply whereExpertId($value)
 * @method static Builder|Apply whereFileNumber($value)
 * @method static Builder|Apply whereGiftWallet($value)
 * @method static Builder|Apply whereId($value)
 * @method static Builder|Apply whereLabelId($value)
 * @method static Builder|Apply whereLawyerName($value)
 * @method static Builder|Apply whereStateId($value)
 * @method static Builder|Apply whereStateRequirements($value)
 * @method static Builder|Apply whereStatus($value)
 * @method static Builder|Apply whereUpdatedAt($value)
 * @method static Builder|Apply whereUseGiftWallet($value)
 * @method static Builder|Apply whereUserId($value)
 * @method static Builder|Apply whereVisaId($value)
 * @property int|null $country_id
 * @property int|null $city_id
 * @property int|null $contract_package_id
 * @property string|null $en_state_requirements
 * @property string $contract_type
 * @property int|null $lawyer_id
 * @property int|null $execution_id
 * @property int|null $accountant_id
 * @property int|null $audit_agent_id
 * @property int|null $operator_id
 * @property string|null $main_applicant
 * @property string|null $regional
 * @property string|null $last_review_date
 * @property int|null $last_review_date_user_id
 * @property string|null $last_health_date
 * @property int|null $last_health_date_user_id
 * @property string|null $case_status
 * @property string|null $contract_status
 * @property string|null $case_number
 * @property int|null $is_active
 * @property-read Collection<int, \App\Models\Call> $Calls
 * @property-read int|null $calls_count
 * @property-read Collection<int, \App\Models\Contactus> $ContactUs
 * @property-read int|null $contact_us_count
 * @property-read Collection<int, \App\Models\Installment> $StoppedByFinance
 * @property-read int|null $stopped_by_finance_count
 * @property-read Collection<int, \App\Models\UserStructure> $UserStructure
 * @property-read int|null $user_structure_count
 * @property-read \App\Models\User|null $accountant
 * @property-read Collection<int, \App\Models\Admission> $admission
 * @property-read int|null $admission_count
 * @property-read Collection<int, \App\Models\ApplyLabelChanges> $applyLabelChanges
 * @property-read int|null $apply_label_changes_count
 * @property-read Collection<int, \App\Models\ApplyLabelDuration> $applyLabelDurations
 * @property-read int|null $apply_label_durations_count
 * @property-read Collection<int, \App\Models\ApplyLineup> $applyLineup
 * @property-read int|null $apply_lineup_count
 * @property-read Collection<int, \App\Models\UserMedia> $apply_medias
 * @property-read int|null $apply_medias_count
 * @property-read \App\Models\User|null $auditAgent
 * @property-read Collection<int, \App\Models\BusinessInformation> $businessInformation
 * @property-read int|null $business_information_count
 * @property-read \App\Models\City|null $city
 * @property-read \App\Models\ContractPackage|null $contractPackage
 * @property-read Collection<int, \App\Models\CriticsAndSuggestions> $criticsAndSuggestions
 * @property-read int|null $critics_and_suggestions_count
 * @property-read Collection<int, \App\Models\EOI_Invitation> $eoi
 * @property-read int|null $eoi_count
 * @property-read \App\Models\User|null $execution
 * @property-read Collection<int, \App\Models\User> $family
 * @property-read int|null $family_count
 * @property-read Collection<int, \App\Models\User> $familyUsers
 * @property-read int|null $family_users_count
 * @property-read string|null $case_status_translation
 * @property-read string|null $full_state_requirements
 * @property-read int|null $show_between_last_health_date_and_today
 * @property-read array|null $show_case_number
 * @property-read string|null $show_last_health_date
 * @property-read string|null $show_last_review_date
 * @property-read string|null $show_url
 * @property-read Collection<int, \App\Models\Group> $groups
 * @property-read int|null $groups_count
 * @property-read Collection<int, \App\Models\Installment> $installments
 * @property-read int|null $installments_count
 * @property-read Collection<int, \App\Models\Introduction> $introductions
 * @property-read int|null $introductions_count
 * @property-read Collection<int, \App\Models\ApplyLabelDuration> $labelDurations
 * @property-read int|null $label_durations_count
 * @property-read \App\Models\ApplyLabelDuration|null $lastLabelDuration
 * @property-read \App\Models\User|null $lastUserHealth
 * @property-read \App\Models\User|null $lastUserReview
 * @property-read \App\Models\User|null $lawyer
 * @property-read Collection<int, \App\Models\Media> $medias
 * @property-read int|null $medias_count
 * @property-read Collection<int, \App\Models\Note> $notes
 * @property-read int|null $notes_count
 * @property-read \App\Models\User|null $operator
 * @property-read \App\Models\ContractPackage|null $package
 * @property-read Collection<int, \App\Models\Reservation> $reservations
 * @property-read int|null $reservations_count
 * @property-read Collection<int, \App\Models\Ticket> $tickets
 * @property-read int|null $tickets_count
 * @method static \Database\Factories\ApplyFactory factory(...$parameters)
 * @method static Builder|Apply whereAccountantId($value)
 * @method static Builder|Apply whereAuditAgentId($value)
 * @method static Builder|Apply whereCaseNumber($value)
 * @method static Builder|Apply whereCaseStatus($value)
 * @method static Builder|Apply whereCityId($value)
 * @method static Builder|Apply whereContractDuration($value)
 * @method static Builder|Apply whereContractPackageId($value)
 * @method static Builder|Apply whereContractStatus($value)
 * @method static Builder|Apply whereContractType($value)
 * @method static Builder|Apply whereEnStateRequirements($value)
 * @method static Builder|Apply whereExecutionId($value)
 * @method static Builder|Apply whereIntroductionGiftWallet($value)
 * @method static Builder|Apply whereIsActive($value)
 * @method static Builder|Apply whereLastHealthDate($value)
 * @method static Builder|Apply whereLastHealthDateUserId($value)
 * @method static Builder|Apply whereLastReviewDate($value)
 * @method static Builder|Apply whereLastReviewDateUserId($value)
 * @method static Builder|Apply whereLawyerId($value)
 * @method static Builder|Apply whereMainApplicant($value)
 * @method static Builder|Apply whereOperatorId($value)
 * @method static Builder|Apply whereRegional($value)
 * @mixin Eloquent
 */
class Apply extends Model
{
    use HasFactory;

    /**
     * The attributes that should be mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    /**
     * Define the default columns that can be retrieved for the model.
     *
     * @param array $array Additional columns to merge.
     * @return array
     */

    public static function columns(array $array = [])
    {
        $columns = [
            'user_id',
            'visa_id',
            'country_id',
            'state_id',
            'city_id',
            'contract_package_id',
            'file_number',
            'gift_wallet',
            'description',
            'state_requirements',
            'en_state_requirements',
            'estimated_time',
            'status',
            'contract_type',
            'lawyer_id',
            'accountant_id',
            'execution_id',
            'audit_agent_id',
            'operator_id',
            'main_applicant',
            'regional',
            'case_status',
            'contract_status',
            'case_number',
            'is_active',
            'contract_duration',
            'contract_end_date',
            'sign_contract_date',
            'contract_start_date',
            'delivery_date_to_executive',
            'delivery_date_to_client',
            'contract_renewal_date',
            'contract_renewal_end_date',
            'contract_description',
            'visa_lodge_date',
            'visa_get_result_date',
            'visa_status',
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    /**
     * The relationships that should always be eager loaded by the model.
     *
     * @var array
     */
    public $with = ['user', 'visa', 'state', 'operator', 'package'];

    /**
     * The attributes that should be appended to the model's array form.
     *
     * @var array
     */
    public $appends = [
        'status_fa',
        'case_status_translation',
        'full_state_requirements',
        'balance_gift_wallet',
        'show_created_at',
        'show_updated_at',
        'show_contract_end_date',
        'show_contract_start_date',
        'show_sign_contract_date',
        'show_last_review_date',
        'show_last_health_date',
        'show_delivery_date_to_executive',
        'show_delivery_date_to_client',
        'show_between_last_health_date_and_today',
        'show_case_number',
        'show_contract_renewal_date',
        'show_contract_renewal_end_date',
        'show_apply_url',
        'show_visa_lodge_date',
        'show_visa_get_result_date',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'created_at' => 'date:Y-m-d',
        'updated_at' => 'date:Y-m-d',
        'sign_contract_date' => 'date:Y-m-d',
        'contract_start_date' => 'date:Y-m-d',
        'contract_end_date' => 'date:Y-m-d',
        'delivery_date_to_executive' => 'date:Y-m-d',
        'delivery_date_to_client' => 'date:Y-m-d',
        'contract_renewal_date' => 'date:Y-m-d',
        'contract_renewal_end_date' => 'date:Y-m-d',
        'visa_lodge_date' => 'date:Y-m-d',
        'visa_get_result_date' => 'date:Y-m-d',
    ];

    //    protected static function boot(){
    //        parent::boot();
    //        static::updating(function($apply) {
    //            $q = self::query()->select(['status','visa_id','id']);
    //            if (request()->is_chunk_apply) {
    //                $q->whereIn('id', request()->chunk_list_apply_all_ids);
    //            }
    //            $List = $q->get();
    //           cache()->put('apply_cache',$List);
    //        });
    //    }

    public function getShowVisaLodgeDateAttribute()
    {
        return changeDateFormat($this->visa_lodge_date,'Y/m/d');
    }

    public function getShowVisaGetResultDateAttribute()
    {
        return changeDateFormat($this->visa_get_result_date,'Y/m/d');
    }

    public function getShowSignContractDateAttribute()
    {
        return changeDateFormat($this->sign_contract_date,'Y/m/d');
    }
    public function getShowApplyUrlAttribute()
    {
        if($this->user_id && $this->visa_id && $this->id){
            return url('/applies/'.$this->id.'?section=filenote&visa_id='.$this->visa_id.'&user_id='.$this->user_id.'&apply_id='.$this->id);
        }
        return null;
    }
    /**
     * Check if the application has been stopped by finance.
     *
     * @return bool
     */
    public function StoppedByFinance()
    {
        $today = Carbon::now()->format('Y-m-d');
        return $this->hasMany(Installment::class, 'apply_id')
            ->whereNotNull('stopped_by_finance')
            ->where('stopped_by_finance', '<=', $today);
        $stopped_by_finance = false;
        $installments = Installment::query()
            ->where(['apply_id' => $this->id])
            ->whereNotNull('stopped_by_finance')
            ->pluck('stopped_by_finance')->toArray();
        if ($installments && !empty($installments)) {
            foreach ($installments as $installment) {
                if ($today >= $installment) $stopped_by_finance = true;
            }
        }
        return false;
    }

    /**
     * Get the translated case status.
     *
     * @return string|null
     */
    public function getCaseStatusTranslationAttribute()
    {
        return __($this->case_status);
    }

    /**
     * Generate and return the show URL for the application.
     *
     * @return string|null
     */
    public function getShowUrlAttribute()
    {
        $apply_id = $this->id;
        $visa_id = $this->visa_id;
        $user_id = $this->user_id;
        if ($apply_id && $visa_id && $user_id) {
            return url('/applies');
        }
        return __($this->case_status);
    }

    /**
     * Get the formatted creation date for display.
     *
     * @return string|null
     */
    public function getShowCreatedAtAttribute()
    {
        return changeDateFormat($this->created_at, UserCustomFormat());
    }

    /**
     * Get the display representation of the case number.
     *
     * @return array|null
     */
    public function getShowCaseNumberAttribute()
    {

        if (!empty($this->case_number) && array_key_exists($this->case_number, ApplyConstant::ApplyCaseNumberArray)) {
            foreach (ApplyConstant::ApplyCaseNumberArray as $k => $v) {
                if ($k == ($this->case_number)) {
                    return ['key' => $k, 'value' => $v, 'translation' => __($v)];
                }
            }
        }
        return null;
    }

    /**
     * Get the formatted last updated date for display.
     *
     * @return string|null
     */
    public function getShowUpdatedAtAttribute()
    {
        return changeDateFormat($this->updated_at, UserCustomFormat());
    }

    /**
     * Get the formatted last updated date for display.
     *
     * @return string|null
     */
    public function getShowContractStartDateAttribute()
    {
        if(!empty($this->contract_start_date))
            return Carbon::parse($this->contract_start_date)->format('Y/m/d');
        return null;
    }

    /**
     * Get the formatted last updated date for display.
     *
     * @return string|null
     */
    public function getShowContractRenewalEndDateAttribute()
    {
        if(!empty($this->contract_renewal_end_date))
            return Carbon::parse($this->contract_renewal_end_date)->format('Y/m/d');
        return null;
    }

    public function getShowContractRenewalDateAttribute()
    {
        if(!empty($this->contract_renewal_date))
            return Carbon::parse($this->contract_renewal_date)->format('Y/m/d');
        return null;
    }

    /**
     * Get the formatted last updated date for display.
     *
     * @return string|null
     */
    public function getShowDeliveryDateToExecutiveAttribute()
    {
        if(!empty($this->delivery_date_to_executive))
            return Carbon::parse($this->delivery_date_to_executive)->format('Y/m/d');
        return null;
    }

    /**
     * Get the formatted last updated date for display.
     *
     * @return string|null
     */
    public function getShowDeliveryDateToClientAttribute()
    {
        if(!empty($this->delivery_date_to_client))
            return Carbon::parse($this->delivery_date_to_client)->format('Y/m/d');
        return null;
    }
    /**
     * Get the formatted last updated date for display.
     *
     * @return string|null
     */
    public function getShowContractEndDateAttribute()
    {
        if(!empty($this->contract_end_date))
            return Carbon::parse($this->contract_end_date)->format('Y/m/d');
        return null;
    }

    /**
     * Get the formatted last review date for display.
     *
     * @return string|null
     */
    public function getShowLastReviewDateAttribute()
    {
        return changeDateFormat($this->last_review_date, UserCustomFormat() . ' H:i');
    }

    /**
     * Get the formatted last health date for display.
     *
     * @return string|null
     */
    public function getShowLastHealthDateAttribute()
    {
        return changeDateFormat($this->last_health_date, UserCustomFormat() . ' H:i');
    }

    /**
     * Get the number of days between the last health date and today.
     *
     * @return int|null
     */
    public function getShowBetweenLastHealthDateAndTodayAttribute()
    {
        if (!empty($this->last_health_date))
            return Carbon::parse($this->last_health_date)->diffInDays(Carbon::now());
        return null;
    }

    /**
     * Define a one-to-many relationship with the ApplyLabelDuration model.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function labelDurations()
    {
        return $this->hasMany(ApplyLabelDuration::class, 'apply_id')->orderBy('id', 'asc');
    }

    /**
     * Define a one-to-one relationship to get the last active label duration.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function lastLabelDuration()
    {
        return $this->hasOne(ApplyLabelDuration::class, 'apply_id')->where('is_active', 1);
    }

 /**
     * Define a one-to-one relationship to get the last active label duration.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function sponsorInfo()
    {
        return $this->hasOne(SponsorInfo::class, 'apply_id');
    }

    /**
     * Get the EOI invitations associated with the application.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function eoi()
    {
        return $this->hasMany(EOI_Invitation::class, 'apply_id')->whereNull('parent_id');
    }

    /**
     * Get the tickets associated with the application.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function tickets()
    {
        return $this->hasMany(Ticket::class, 'apply_id');
    }

    /**
     * Get the admission details associated with the application.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function admission()
    {
        return $this->hasMany(Admission::class, 'apply_id');
    }

    /**
     * Get the business information associated with the application.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function businessInformation()
    {
        return $this->hasMany(BusinessInformation::class, 'apply_id');
    }

    /**
     * Get critiques and suggestions associated with the application.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function criticsAndSuggestions()
    {
        return $this->hasMany(CriticsAndSuggestions::class, 'apply_id');
    }

    /**
     * Get the user associated with the application.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the operator associated with the application.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function operator()
    {
        return $this->belongsTo(User::class, 'operator_id');
    }

    /**
     * Get the user who last reviewed the application.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function lastUserReview()
    {
        return $this->belongsTo(User::class, 'last_review_date_user_id');
    }


    /**
     * Get the user who last updated the health date.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function lastUserHealth()
    {
        return $this->belongsTo(User::class, 'last_health_date_user_id');
    }

    /**
     * Get the contract package associated with the application.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function package()
    {
        return $this->belongsTo(ContractPackage::class, 'contract_package_id');
    }

    /**
     * Get the lawyer associated with the application.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function contractPackage()
    {
        return $this->belongsTo(ContractPackage::class, 'contract_package_id');
    }

    /**
     * Get the accountant associated with the application.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function familyUsers()
    {
        return $this->belongsToMany(User::class, 'apply_family', 'user_id');
    }

    /**
     * Get the lawyer user  associated with the application.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function lawyer()
    {
        return $this->belongsTo(User::class, 'lawyer_id');
    }


    /**
     * Get the accountant user  associated with the application.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function accountant()
    {
        return $this->belongsTo(User::class, 'accountant_id');
    }


    /**
     * Get the execution user  associated with the application.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function execution()
    {
        return $this->belongsTo(User::class, 'execution_id');
    }


    /**
     * Get the audit Agent user  associated with the application.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function auditAgent()
    {
        return $this->belongsTo(User::class, 'audit_agent_id');
    }

    /**
     * Get the visa associated with the application.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function visa()
    {
        return $this->belongsTo(Visa::class);
    }

    /**
     * Get the label associated with the application.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function label()
    {
        return $this->belongsTo(Label::class);
    }


    /**
     * Get changes related to labels associated with the application.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function applyLabelChanges()
    {
        return $this->hasMany(ApplyLabelChanges::class, 'apply_id')->orderBy('label_id', 'ASC');
    }

    /**
     * Get durations for label changes associated with the application.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function applyLabelDurations()
    {
        return $this->hasMany(ApplyLabelDuration::class, 'apply_id')->orderBy('label_id', 'ASC')->orderBy('created_at', 'DESC');
    }

    /**
     * Get the application lineup associated with the application.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function applyLineup()
    {
        return $this->hasMany(ApplyLineup::class)->orderBy('date', 'DESC');
    }


    /**
     * Get the installments associated with the application.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function installments()
    {
        return $this->hasMany(Installment::class);
    }

    /**
     * Get the reservations associated with the application.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    /**
     * Get the media associated with the application.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function medias()
    {
        return $this->hasMany(Media::class);
    }


    /**
     * Get user media associated with the application.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function apply_medias()
    {
        return $this->hasMany(UserMedia::class);
    }

    /**
     * Get the user structure associated with the application.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function UserStructure()
    {
        return $this->hasMany(UserStructure::class);
    }

    /**
     * Get the contact inquiries associated with the application.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function ContactUs()
    {
        return $this->hasMany(ContactUs::class);
    }

    /**
     * Get the calls associated with the application.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function Calls()
    {
        return $this->hasMany(Call::class);
    }

    /**
     * Get the groups associated with the application.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function groups()
    {
        return $this->belongsToMany(Group::class, 'apply_group', 'apply_id', 'group_id')->withPivot('status', 'reject_note');
    }

    //    /**
    //     * @return BelongsToMany
    //     */
    //    public function applyGroup()
    //    {
    //        return $this->belongsToMany(ApplyGroup::class, 'apply_group', 'apply_id', 'group_id')
    //            ->withPivot('status', 'reject_note');
    //    }

    /**
     * Get the family members associated with the application.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function family()
    {
        return $this->belongsToMany(User::class, 'apply_family', 'apply_id', 'user_id');
    }


    /**
     * Get the introductions associated with the application.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function introductions()
    {
        return $this->hasMany(Introduction::class);
    }

    /**
     * Get the notes associated with the application.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function notes()
    {
        return $this->hasMany(Note::class);
    }

    /**
     * Get the country associated with the application.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    /**
     * Get the state associated with the application.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function state()
    {
        return $this->belongsTo(State::class);
    }

    /**
     * Get the city associated with the application.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function city()
    {
        return $this->belongsTo(City::class);
    }

    /**
     * Get the status in Persian language.
     *
     * @return string|null
     */
    public function getStatusFaAttribute()
    {
        return __($this->status);
    }

    /**
     * Get the state requirements based on user language.
     *
     * @return string|null
     */
    public function getFullStateRequirementsAttribute()
    {
        if (auth()->check() && auth()->user()->lang == 'fa') {
            return $this->state_requirements;
        } else {
            return $this->en_state_requirements;
        }
    }

    /**
     * Calculate the balance of the gift wallet.
     *
     * @return int
     */
    public function getBalanceGiftWalletAttribute()
    {
        return (($this->gift_wallet + $this->introduction_gift_wallet) - $this->use_gift_wallet);
    }


    /**
     * Scope a query to only include applications that match a given keyword.
     *
     * @param string $keyword
     * @param array $columns
     * @return Builder
     */
    public static function WhereLike($keyword = '', $columns = ['file_number', 'description'])
    {
        return self::Filter(request())->where(function (Builder $q) use ($keyword, $columns) {
            foreach ($columns as $column) {
                $q->orWhere($column, 'LIKE', "%{$keyword}%");
            }
        });
    }

    /**
     * Filter the application query based on request parameters.
     *
     * @param mixed $request
     * @param array $columns
     * @return Builder
     */
    public static function Filter($request, $columns = ['*'])
    {
        $q = self::query()->select($columns);
        if (!empty($request->id)) {
            $q->where('id', $request->id);
        }
        if (!empty($request->user_name)) {
            $q->whereIn('user_id', User::whereLike($request->user_name)->pluck('id'));
        }
        if (!empty($request->user_id)) {
            if (is_array($request->user_id)) {
                $q->whereIn('user_id', $request->user_id);
            } else {
                $q->where('user_id', $request->user_id);
            }
        }
        if (!empty($request->label_id)) {
            $q->where('label_id', $request->label_id);
        }
        if (!empty($request->operator_id)) {
            $q->where('operator_id', $request->operator_id);
        }
        if (!empty($request->audit_agent_id)) {
            $q->where('audit_agent_id', $request->audit_agent_id);
        }
        if (!empty($request->accountant_id)) {
            $q->where('accountant_id', $request->accountant_id);
        }
        if (!empty($request->execution_id)) {
            $q->where('execution_id', $request->execution_id);
        }
        if (!empty($request->lawyer_id)) {
            $q->where('lawyer_id', $request->lawyer_id);
        }
        if (!empty($request->visa_id)) {
            $q->where('visa_id', $request->visa_id);
        }
        if (!empty($request->country_id)) {
            $q->where('country_id', $request->country_id);
        }
        if (!empty($request->state_id)) {
            $q->where('state_id', $request->state_id);
        }
        if (!empty($request->contract_type) && in_array($request->contract_type, ['Dollar', 'Rial'])) {
            $q->where('contract_type', $request->contract_type);
        }
        if (!empty($request->null_operator)) {
            $q->whereNull('operator_id');
        }
        if (!empty($request->contract_package_id)) {
            $q->where('contract_package_id', $request->contract_package_id);
        }
        if (!empty($request->without_contract_start_date) && $request->without_contract_start_date == 1) {
            $q->whereNull('contract_start_date');
        }
        if (!empty($request->without_contract_end_date) && $request->without_contract_end_date == 1) {
            $q->whereNull('contract_end_date');
        }
        if (!empty($request->without_delivery_date_to_executive) && $request->without_delivery_date_to_executive == 1) {
            $q->whereNull('delivery_date_to_executive');
        }
        if (!empty($request->without_delivery_date_to_client) && $request->without_delivery_date_to_client == 1) {
            $q->whereNull('delivery_date_to_client');
        }
        if (!empty($request->without_contract_renewal_end_date) && $request->without_contract_renewal_end_date == 1) {
            $q->whereNull('contract_renewal_end_date');
        }
        if (!empty($request->with_out)) {
            switch ($request->with_out) {
                case 'instalment':
                    $q->has('installments', '=', 0);
                    break;
                case 'applyLineup':
                    $q->has('applyLineup', '=', 0);
                    break;
                case 'reservation':
                    $q->has('reservations', '=', 0);
                    break;
                case 'media':
                    $q->has('medias', '=', 0);
                    break;
                case 'sendMedia':
                    $q->whereDoesntHave('medias', function ($query) {
                        $query->whereIn('status', ['pendding', 'accept', 'reject']);
                    })->whereHas('medias', function ($query) {
                        $query->whereIn('status', ['notsend']);
                    });
                    break;
                case 'needConfirmByUser':
                    $documentsId = Document::where('need_confirm_by_user', 1)->pluck('id')->toArray();
                    $q->whereHas('apply_medias', function ($query) use ($documentsId) {
                        $query->where('status', 'pending')->whereIn('document_id', $documentsId);
                    });
                    break;
                case 'haveChildrenOver21':
                    $q->whereHas('user', function ($query) {
                        $query->whereHas('motherChildren', function ($q) {
                            $q->where('birth_date', '<=', Carbon::now()->subYear(21));
                        })->orWhereHas('fatherChildren', function ($q) {
                            $q->where('birth_date', '<=', Carbon::now()->subYear(21));
                        });
                    });
                    break;
                case 'haveChildrenOver22':
                    $q->whereHas('user', function ($query) {
                        $query->whereHas('motherChildren', function ($q) {
                            $q->where('birth_date', '<=', Carbon::now()->subYear(22));
                        })->orWhereHas('fatherChildren', function ($q) {
                            $q->where('birth_date', '<=', Carbon::now()->subYear(22));
                        });
                    });
                    break;
                default:
                    break;
            }
        }

        if (!empty($request->status)) {
            if ($request->is_chunk_apply) {
                if ($request->status == 'open') {
                    $q->whereIn('id', $request->chunk_list_apply_open_ids);
                } elseif ($request->status == 'close') {
                    $q->whereIn('id', $request->chunk_list_apply_close_ids);
                }
            } else {
                $q->where('status', $request->status);
            }
        } elseif ($request->is_chunk_apply) {
            $q->whereIn('id', $request->chunk_list_apply_ids);
        }

        return $q;
    }
}
