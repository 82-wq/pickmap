<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\BusinessInformation
 *
 * @property int $id
 * @property int $apply_id
 * @property int $user_id
 * @property int $visa_id
 * @property string|null $invitation_date_188
 * @property string|null $first_arrival_to_state
 * @property string|null $date_of_grant
 * @property string|null $length_of_stay
 * @property int $nominated_by
 * @property string|null $state_requirements_link
 * @property string|null $eoi_date
 * @property string|null $state_status
 * @property string|null $business_type
 * @property string|null $business_acquisition_date_of_commencement
 * @property string|null $price_of_purchase_business
 * @property string|null $goodwill
 * @property string|null $equipment
 * @property string|null $business_acquisition_primary_address_of_business
 * @property string|null $business_acquisition_description
 * @property string|null $tenant
 * @property string|null $term_of_the_lease
 * @property string|null $lease_agreement_date_of_commencement
 * @property string|null $lease_expire_date
 * @property string|null $lease_agreement_primary_address_of_business
 * @property string|null $lease_agreement_description
 * @property string|null $plan_to_apply
 * @property string|null $employee_status
 * @property string|null $net_assets
 * @property int|null $number_of_employees
 * @property int|null $state_employee_requirement
 * @property string|null $employee_requirement_description
 * @property string|null $additional_information
 * @property string|null $migration_agent_comment_1
 * @property string|null $migration_agent_comment_2
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Apply|null $apply
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\BusinessNameInformation> $businessNameInformation
 * @property-read int|null $business_name_information_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\BusinessStartOperating> $businessStartOperating
 * @property-read int|null $business_start_operating_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\CompanyInformation> $companyInformation
 * @property-read int|null $company_information_count
 * @property-read mixed $show_business_acquisition_date_of_commencement
 * @property-read mixed $show_date_of_grant
 * @property-read mixed $show_eoi_date
 * @property-read mixed $show_first_arrival_to_state
 * @property-read mixed $show_invitation_date188
 * @property-read mixed $show_lease_agreement_date_of_commencement
 * @property-read mixed $show_lease_expire_date
 * @property-read mixed $show_length_of_stay
 * @property-read \App\Models\User|null $user
 * @property-read \App\Models\Visa|null $visa
 * @method static \Database\Factories\BusinessInformationFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessInformation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessInformation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessInformation query()
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessInformation whereAdditionalInformation($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessInformation whereApplyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessInformation whereBusinessAcquisitionDateOfCommencement($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessInformation whereBusinessAcquisitionDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessInformation whereBusinessAcquisitionPrimaryAddressOfBusiness($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessInformation whereBusinessType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessInformation whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessInformation whereDateOfGrant($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessInformation whereEmployeeRequirementDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessInformation whereEmployeeStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessInformation whereEoiDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessInformation whereEquipment($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessInformation whereFirstArrivalToState($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessInformation whereGoodwill($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessInformation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessInformation whereInvitationDate188($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessInformation whereLeaseAgreementDateOfCommencement($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessInformation whereLeaseAgreementDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessInformation whereLeaseAgreementPrimaryAddressOfBusiness($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessInformation whereLeaseExpireDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessInformation whereLengthOfStay($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessInformation whereMigrationAgentComment1($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessInformation whereMigrationAgentComment2($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessInformation whereNetAssets($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessInformation whereNominatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessInformation whereNumberOfEmployees($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessInformation wherePlanToApply($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessInformation wherePriceOfPurchaseBusiness($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessInformation whereStateEmployeeRequirement($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessInformation whereStateRequirementsLink($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessInformation whereStateStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessInformation whereTenant($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessInformation whereTermOfTheLease($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessInformation whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessInformation whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessInformation whereVisaId($value)
 * @mixin \Eloquent
 */
class BusinessInformation extends Model
{
    use HasFactory;
    protected $table = 'business_information';
    public $guarded = [];
    protected $fillable = [
        'apply_id',
        'user_id',
        'visa_id',
        'main_application_188',
        'invitation_date_188',
        'lodge_date_188',
        'first_arrival_to_state',
        'date_of_grant',
        'length_of_stay',
        'nominated_by',
        'state_requirements_link',
        'eoi_date',
        'state_status',
        'document_link',
        'business_type',
        'business_acquisition_date_of_commencement',
        'price_of_purchase_business',
        'goodwill',
        'equipment',
        'business_acquisition_primary_address_of_business',
        'business_acquisition_description',
        'tenant',
        'term_of_the_lease',
        'lease_agreement_date_of_commencement',
        'lease_expire_date',
        'lease_agreement_primary_address_of_business',
        'lease_agreement_description',
        'plan_to_apply',
        'employee_status',
        'net_assets',
        'number_of_employees',
        'state_employee_requirement',
        'employee_requirement_description',
        'additional_information',
        'migration_agent_comment_1',
        'migration_agent_comment_2',
        'is_visa_188_ext_visa_holder',
        'visa_188_ext_visa_grant_date',
        'visa_188_ext_visa_expiry_date',
    ];

    public static function columns(array $array = []) : array
    {
        $columns = [
            'apply_id',
            'user_id',
            'visa_id',
            'main_application_188',
            'invitation_date_188',
            'lodge_date_188',
            'first_arrival_to_state',
            'date_of_grant',
            'length_of_stay',
            'nominated_by',
            'state_requirements_link',
            'eoi_date',
            'state_status',
            'document_link',
            'business_type',
            'business_acquisition_date_of_commencement',
            'price_of_purchase_business',
            'goodwill',
            'equipment',
            'business_acquisition_primary_address_of_business',
            'business_acquisition_description',
            'tenant',
            'term_of_the_lease',
            'lease_agreement_date_of_commencement',
            'lease_expire_date',
            'lease_agreement_primary_address_of_business',
            'lease_agreement_description',
            'plan_to_apply',
            'employee_status',
            'net_assets',
            'number_of_employees',
            'state_employee_requirement',
            'employee_requirement_description',
            'additional_information',
            'migration_agent_comment_1',
            'migration_agent_comment_2',
            'is_visa_188_ext_visa_holder',
            'visa_188_ext_visa_grant_date',
            'visa_188_ext_visa_expiry_date',
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    protected $appends = [
      'show_lodge_date188',
      'show_invitation_date188',
      'show_first_arrival_to_state',
      'show_date_of_grant',
      'show_length_of_stay',
      'show_eoi_date',
      'show_business_acquisition_date_of_commencement',
      'show_lease_agreement_date_of_commencement',
      'show_lease_expire_date',
      'show_visa188_ext_visa_grant_date',
      'show_visa188_ext_visa_expiry_date',
    ];



    public function getShowVisa188ExtVisaGrantDateAttribute()
    {
        if(!empty($this->visa_188_ext_visa_grant_date))
            return changeDateFormat($this->visa_188_ext_visa_grant_date, UserCustomFormat(),'Y-m-d');
        return null;
    }
    public function getShowVisa188ExtVisaExpiryDateAttribute()
    {
        if(!empty($this->visa_188_ext_visa_expiry_date))
            return changeDateFormat($this->visa_188_ext_visa_expiry_date, UserCustomFormat(),'Y-m-d');
        return null;
    }

    public function getShowLodgeDate188Attribute()
    {
        if(!empty($this->lodge_date_188))
            return changeDateFormat($this->lodge_date_188, UserCustomFormat(),'Y-m-d');
        return null;
    }

    public function getShowInvitationDate188Attribute()
    {
        if(!empty($this->invitation_date_188))
            return changeDateFormat($this->invitation_date_188, UserCustomFormat(),'Y-m-d');
        return null;
    }
    public function getShowFirstArrivalToStateAttribute()
    {
        if(!empty($this->first_arrival_to_state))
            return changeDateFormat($this->first_arrival_to_state, UserCustomFormat(),'Y-m-d');
        return null;
    }
    public function getShowDateOfGrantAttribute()
    {
        if(!empty($this->date_of_grant))
            return changeDateFormat($this->date_of_grant, UserCustomFormat(),'Y-m-d');
        return null;
    }
    public function getShowLengthOfStayAttribute()
    {
        if(!empty($this->length_of_stay))
            return changeDateFormat($this->length_of_stay, UserCustomFormat(),'Y-m-d');
        return null;
    }
    public function getShowEoiDateAttribute()
    {
        if(!empty($this->eoi_date))
            return changeDateFormat($this->eoi_date, UserCustomFormat(),'Y-m-d');
        return null;
    }

    public function getShowBusinessAcquisitionDateOfCommencementAttribute()
    {
        if(!empty($this->business_acquisition_date_of_commencement))
            return changeDateFormat($this->business_acquisition_date_of_commencement, UserCustomFormat(),'Y-m-d');
        return null;
    }
    public function getShowLeaseAgreementDateOfCommencementAttribute()
    {
        if(!empty($this->lease_agreement_date_of_commencement))
            return changeDateFormat($this->lease_agreement_date_of_commencement, UserCustomFormat(),'Y-m-d');
        return null;
    }

    public function getShowLeaseExpireDateAttribute()
    {
        if(!empty($this->lease_expire_date))
            return changeDateFormat($this->lease_expire_date, UserCustomFormat(),'Y-m-d');
        return null;
    }

    public function apply()
    {
        return $this->belongsTo(Apply::class,'apply_id');
    }
    public function visa()
    {
        return $this->belongsTo(Visa::class,'visa_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class,'user_id');
    }

    public function companyInformation()
    {
        return $this->hasMany(CompanyInformation::class)->orderBy('id','ASC');
    }
    public function businessNameInformation()
    {
        return $this->hasMany(BusinessNameInformation::class)->orderBy('id','ASC');
    }
    public function businessStartOperating()
    {
        return $this->hasMany(BusinessStartOperating::class)->orderBy('id','ASC');
    }

    public function firstBusinessStartOperating()
    {
        return $this->hasOne(BusinessStartOperating::class)
            ->orderBy('id','ASC');
    }


    /**
     * Filter the application query based on request parameters.
     *
     * @param mixed $request
     * @param array $columns
     * @return Builder
     */
    public static function Filter($request)
    {
        $q = self::query();
        if (!empty($request->id)) {
            $q->where('id', $request->id);
        }
        if (!empty($request->user_id)) {
            $q->where('user_id', $request->user_id);
        }

        if (!empty($request->apply_id)) {
            $q->where('apply_id', $request->apply_id);
        }
        if (!empty($request->visa_id)) {
            $q->where('visa_id', $request->visa_id);
        }

        return $q;
    }

}
