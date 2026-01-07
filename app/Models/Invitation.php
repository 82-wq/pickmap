<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\Invitation
 *
 * @property int $id
 * @property int $user_id
 * @property int $apply_id
 * @property int $visa_id
 * @property int|null $invitation_operator_id کارشناس دعوتنامه
 * @property int $job_code_id کد شغلی
 * @property string|null $date_of_Registration_eoi تاریخ ثبت EOI
 * @property int|null $score_eoi امتیاز EOI
 * @property string|null $subclass
 * @property int|null $state_id
 * @property string|null $first_invitation_date تاریخ دریافت دعوت نامه اولیه
 * @property string|null $first_invitation_deadline ددلاین دعوت نامه اولیه
 * @property string|null $state_application_registration_date تاریخ ثبت اپلیکیشن ایالتی
 * @property string|null $final_invitation_result نتیجه دعوت نامه نهایی
 * @property string|null $receiving_final_invitation_date تاریخ دریافت دعوت نامه نهایی
 * @property string|null $lodge_status_of_case وضعیت لاج پرونده
 * @property string|null $lodge_date تاریخ لاج
 * @property int|null $apply_operator_id کارشناس ویزا
 * @property string|null $visa_result نتیجه ویزا
 * @property string|null $visa_result_date تاریخ دریافت نتیجه ویزا
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property-read \App\Models\Apply|null $apply
 * @property-read \App\Models\User|null $apply_operator
 * @property-read mixed $show_date_of_registration_eoi
 * @property-read mixed $show_first_invitation_date
 * @property-read mixed $show_first_invitation_deadline
 * @property-read mixed $show_lodge_date
 * @property-read mixed $show_receiving_final_invitation_date
 * @property-read mixed $show_state_application_registration_date
 * @property-read mixed $show_visa_result_date
 * @property-read \App\Models\User|null $invitation_operator
 * @property-read \App\Models\JobCode|null $job_code
 * @property-read \App\Models\State|null $state
 * @property-read \App\Models\User|null $user
 * @property-read \App\Models\Visa|null $visa
 * @method static Builder|Invitation newModelQuery()
 * @method static Builder|Invitation newQuery()
 * @method static Builder|Invitation query()
 * @method static Builder|Invitation whereApplyId($value)
 * @method static Builder|Invitation whereApplyOperatorId($value)
 * @method static Builder|Invitation whereCreatedAt($value)
 * @method static Builder|Invitation whereDateOfRegistrationEoi($value)
 * @method static Builder|Invitation whereFinalInvitationResult($value)
 * @method static Builder|Invitation whereFirstInvitationDate($value)
 * @method static Builder|Invitation whereFirstInvitationDeadline($value)
 * @method static Builder|Invitation whereId($value)
 * @method static Builder|Invitation whereInvitationOperatorId($value)
 * @method static Builder|Invitation whereJobCodeId($value)
 * @method static Builder|Invitation whereLodgeDate($value)
 * @method static Builder|Invitation whereLodgeStatusOfCase($value)
 * @method static Builder|Invitation whereReceivingFinalInvitationDate($value)
 * @method static Builder|Invitation whereScoreEoi($value)
 * @method static Builder|Invitation whereStateApplicationRegistrationDate($value)
 * @method static Builder|Invitation whereStateId($value)
 * @method static Builder|Invitation whereSubclass($value)
 * @method static Builder|Invitation whereUpdatedAt($value)
 * @method static Builder|Invitation whereUserId($value)
 * @method static Builder|Invitation whereVisaId($value)
 * @method static Builder|Invitation whereVisaResult($value)
 * @method static Builder|Invitation whereVisaResultDate($value)
 * @mixin \Eloquent
 */
class Invitation extends Model
{

    protected $table = 'invitations';

    public $timestamps = false;

    public $guarded = [];

    public static function columns()
    {
        $columns = [
            'user_id',
            'apply_id',
            'visa_id',
            'invitation_operator_id',
            'job_code_id',
            'date_of_Registration_eoi',
            'score_eoi',
            'subclass',
            'state_id',
            'first_invitation_date',
            'first_invitation_deadline',
            'state_application_registration_date',
            'final_invitation_result',
            'receiving_final_invitation_date',
            'lodge_status_of_case',
            'lodge_date',
            'apply_operator_id',
            'visa_result',
            'visa_result_date',
            'appraiser_organization_has_comment',
            'appraiser_organization_comment_date',
            'appraiser_organization_comment_has_deadline_date',
            'appraiser_organization_comment_deadline_date',
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }


    protected $appends = [
        'show_date_of_Registration_eoi',
        'show_first_invitation_date',
        'show_first_invitation_deadline',
        'show_state_application_registration_date',
        'show_receiving_final_invitation_date',
        'show_lodge_date',
        'show_visa_result_date',
        'show_appraiser_organization_comment_date',
        'show_appraiser_organization_comment_deadline_date',
    ];
    public function getShowAppraiserOrganizationCommentDeadlineDateAttribute()
    {
        if(!empty($this->appraiser_organization_comment_deadline_date))
            return changeDateFormat($this->appraiser_organization_comment_deadline_date, UserCustomFormat(),'Y-m-d');
        return null;
    }

    public function getShowAppraiserOrganizationCommentDateAttribute()
    {
        if(!empty($this->appraiser_organization_comment_date))
            return changeDateFormat($this->appraiser_organization_comment_date, UserCustomFormat(),'Y-m-d');
        return null;
    }

    public function getShowVisaResultDateAttribute()
    {
        if(!empty($this->visa_result_date))
            return changeDateFormat($this->visa_result_date, UserCustomFormat(),'Y-m-d');
        return null;
    }
    public function getShowLodgeDateAttribute()
    {
        if(!empty($this->lodge_date))
            return changeDateFormat($this->lodge_date, UserCustomFormat(),'Y-m-d');
        return null;
    }
    public function getShowReceivingFinalInvitationDateAttribute()
    {
        if(!empty($this->receiving_final_invitation_date))
            return changeDateFormat($this->receiving_final_invitation_date, UserCustomFormat(),'Y-m-d');
        return null;
    }
    public function getShowStateApplicationRegistrationDateAttribute()
    {
        if(!empty($this->state_application_registration_date))
            return changeDateFormat($this->state_application_registration_date, UserCustomFormat(),'Y-m-d');
        return null;
    }
    public function getShowFirstInvitationDeadlineAttribute()
    {
        if(!empty($this->first_invitation_deadline))
            return changeDateFormat($this->first_invitation_deadline, UserCustomFormat(),'Y-m-d');
        return null;
    }
    public function getShowFirstInvitationDateAttribute()
    {
        if(!empty($this->first_invitation_date))
            return changeDateFormat($this->first_invitation_date, UserCustomFormat(),'Y-m-d');
        return null;
    }
    public function getShowDateOfRegistrationEoiAttribute()
    {
        if(!empty($this->date_of_Registration_eoi))
            return changeDateFormat($this->date_of_Registration_eoi, UserCustomFormat(),'Y-m-d');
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
    public function state()
    {
        return $this->belongsTo(State::class,'state_id');
    }

    public function apply_operator()
    {
        return $this->belongsTo(User::class,'apply_operator_id');
    }
    public function invitation_operator()
    {
        return $this->belongsTo(User::class,'invitation_operator_id');
    }
    public function job_code()
    {
        return $this->belongsTo(JobCode::class,'job_code_id');
    }


    public static function WhereLike($keyword = '', $columns = ['score_eoi'])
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
        if (!empty($request->apply_id)) {
            $q->where('apply_id', $request->apply_id);
        }
        if (!empty($request->visa_id)) {
            $q->where('visa_id', $request->visa_id);
        }
        if (!empty($request->state_id)) {
            $q->where('state_id', $request->state_id);
        }
        if (!empty($request->invitation_operator_id)) {
            $q->where('invitation_operator_id', $request->invitation_operator_id);
        }
        if (!empty($request->apply_operator_id)) {
            $q->where('apply_operator_id', $request->apply_operator_id);
        }
        if (!empty($request->job_code_id)) {
            $q->where('job_code_id', $request->job_code_id);
        }
        if (!empty($request->subclass)) {
            $q->where('subclass', $request->subclass);
        }
        if (!empty($request->final_invitation_result)) {
            $q->where('final_invitation_result', $request->final_invitation_result);
        }
        if (!empty($request->lodge_status_of_case)) {
            $q->where('lodge_status_of_case', $request->lodge_status_of_case);
        }
        if (!empty($request->visa_result)) {
            $q->where('visa_result', $request->visa_result);
        }
        if (!empty($request->first_invitation_date)) {
            $q->where('first_invitation_date', $request->first_invitation_date);
        }
        if (!empty($request->first_invitation_deadline)) {
            $q->where('first_invitation_deadline', $request->first_invitation_deadline);
        }
        return $q;
    }

}
