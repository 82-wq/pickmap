<?php

namespace App\Models;

use App\Models\Model;
use App\Models\User;
use App\Models\Visa;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


/**
 * App\Models\Admission
 *
 * @property int $id
 * @property int|null $admission_for
 * @property \Illuminate\Support\Carbon|null $deletion_and_addition_date
 * @property string|null $deletion_and_deletion_session
 * @property int|null $user_id
 * @property int|null $apply_id
 * @property int|null $visa_id
 * @property int|null $country_id
 * @property int|null $campus_id
 * @property \Illuminate\Support\Carbon|null $date_receipt_coe
 * @property \Illuminate\Support\Carbon|null $date_sent_to_agent
 * @property string|null $start_term_year
 * @property string|null $start_term
 * @property \App\Models\Institute|null $institute
 * @property string|null $course
 * @property \Illuminate\Support\Carbon|null $application_registration_date
 * @property \Illuminate\Support\Carbon|null $date_of_receiving_the_result
 * @property string|null $description
 * @property string|null $offer_status
 * @property string|null $type
 * @property int|null $officer_id
 * @property string|null $sub_agent
 * @property string|null $agent
 * @property string|null $contact
 * @property \Illuminate\Support\Carbon|null $date_of_meeting_final_course
 * @property \Illuminate\Support\Carbon|null $date_of_visa_lodgement
 * @property \Illuminate\Support\Carbon|null $date_of_visa_grant
 * @property int|null $priority
 * @property \Illuminate\Support\Carbon|null $date_of_submission_of_gte_documents
 * @property string|null $follow_up_status check to del
 * @property string|null $commission_status
 * @property string|null $followup_status
 * @property string|null $end_date
 * @property string|null $description_receiving_commission
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activities
 * @property-read int|null $activities_count
 * @property-read User|null $admissionFor
 * @property-read \App\Models\Apply|null $apply
 * @property-read \App\Models\Campus|null $campus
 * @property-read \App\Models\Country|null $country
 * @property-read string|null $offer_status_translation
 * @property-read mixed $show_application_registration_date
 * @property-read string|null $show_created_at
 * @property-read mixed $show_date_of_meeting_final_course
 * @property-read string|null $show_date_of_receiving_the_result
 * @property-read string|null $show_date_of_submission_of_gte_documents
 * @property-read string|null $show_date_of_visa_grant
 * @property-read string|null $show_date_of_visa_lodgement
 * @property-read mixed $show_date_receipt_coe
 * @property-read string|null $show_date_sent_to_agent
 * @property-read string|null $show_deletion_and_addition_date
 * @property-read string|null $show_updated_at
 * @property-read \App\Models\Institute|null $instituteData
 * @property-read User|null $officer
 * @property-read User|null $user
 * @property-read Visa|null $visa
 * @method static \Database\Factories\AdmissionFactory factory(...$parameters)
 * @method static Builder|Admission newModelQuery()
 * @method static Builder|Admission newQuery()
 * @method static Builder|Admission query()
 * @method static Builder|Admission whereAdmissionFor($value)
 * @method static Builder|Admission whereAgent($value)
 * @method static Builder|Admission whereApplicationRegistrationDate($value)
 * @method static Builder|Admission whereApplyId($value)
 * @method static Builder|Admission whereCampusId($value)
 * @method static Builder|Admission whereCommissionStatus($value)
 * @method static Builder|Admission whereContact($value)
 * @method static Builder|Admission whereCountryId($value)
 * @method static Builder|Admission whereCourse($value)
 * @method static Builder|Admission whereCreatedAt($value)
 * @method static Builder|Admission whereDateOfMeetingFinalCourse($value)
 * @method static Builder|Admission whereDateOfReceivingTheResult($value)
 * @method static Builder|Admission whereDateOfSubmissionOfGteDocuments($value)
 * @method static Builder|Admission whereDateOfVisaGrant($value)
 * @method static Builder|Admission whereDateOfVisaLodgement($value)
 * @method static Builder|Admission whereDateReceiptCoe($value)
 * @method static Builder|Admission whereDateSentToAgent($value)
 * @method static Builder|Admission whereDeletionAndAdditionDate($value)
 * @method static Builder|Admission whereDeletionAndDeletionSession($value)
 * @method static Builder|Admission whereDescription($value)
 * @method static Builder|Admission whereDescriptionReceivingCommission($value)
 * @method static Builder|Admission whereEndDate($value)
 * @method static Builder|Admission whereFollowUpStatus($value)
 * @method static Builder|Admission whereId($value)
 * @method static Builder|Admission whereInstitute($value)
 * @method static Builder|Admission whereOfferStatus($value)
 * @method static Builder|Admission whereOfficerId($value)
 * @method static Builder|Admission wherePriority($value)
 * @method static Builder|Admission whereStartTerm($value)
 * @method static Builder|Admission whereStartTermYear($value)
 * @method static Builder|Admission whereSubAgent($value)
 * @method static Builder|Admission whereType($value)
 * @method static Builder|Admission whereUpdatedAt($value)
 * @method static Builder|Admission whereUserId($value)
 * @method static Builder|Admission whereVisaId($value)
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\AdmissionFollowUpCommission> $admissionFollowUpCommission
 * @property-read int|null $admission_follow_up_commission_count
 * @mixin \Eloquent
 */
class Admission extends Model
{

    use HasFactory;

    /**
     * DB table
     * @var string
     */
    protected $table = 'admission';

    /**
     * create_at & updated_at used in table
     *
     * @var bool
     */
    public $timestamps = TRUE;

    /** @var array  */
    public $guarded = [];


    /**
     * fillable columns
     * @return string[]
     */
    public static function columns() : array
    {
        $columns = [
            'deletion_and_addition_date',//
            'deletion_and_deletion_session',//
            'admission_for',//
            'apply_id',//
            'date_sent_to_agent',
            'user_id',//
            'visa_id',//
            'country_id',//
            'start_term_year',//
            'start_term',
            'institute',//
            'course',//
            'description',
            'application_registration_date',
            'date_of_receiving_the_result',
            'offer_status',
            'type',//
            'officer_id',
            'sub_agent',
            'agent',
            'contact',
            'date_receipt_coe',
            'campus_id',
            'date_of_meeting_final_course',
            'date_of_visa_lodgement',
            'date_of_visa_grant',
            'date_of_submission_of_gte_documents',
            'priority',
            'follow_up_status',
            'commission_status',
            'followup_status',
            'end_date',
            'description_receiving_commission',
            'gs_writer_user_id',
            'gs_write_date',
            'sop_writer_user_id',
            'sop_write_date',
            'visa_form_writer_user_id',
            'visa_form_write_date',
            'university_gs_writer_user_id',
            'university_gs_writer_date',
            'date_of_receiving_the_first_result',
            'date_of_deffer',
            'reminder_date',
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }


    /**
     * @var string[]
     */
    public $appends = [
        'show_date_of_submission_of_gte_documents',
        'show_deletion_and_addition_date',
        'show_date_sent_to_agent',
        'show_date_receipt_coe',
        'show_application_registration_date',
        'show_date_of_receiving_the_result',
        'show_date_of_meeting_final_course',
        'show_date_of_visa_lodgement',
        'show_date_of_visa_grant',
        'show_created_at',
        'show_updated_at',
        'show_gs_write_date',
        'show_sop_write_date',
        'show_date_of_receiving_the_first_result',
        'show_date_of_deffer',
        'show_visa_form_write_date',
        'show_university_gs_writer_date',
        'show_reminder_date',
        'offer_status_translation'
    ];

    protected $casts = [
        'date_of_submission_of_gte_documents' => 'date:Y-m-d',
        'deletion_and_addition_date' => 'date:Y-m-d',
        'date_sent_to_agent' => 'date:Y-m-d',
        'application_registration_date' => 'date:Y-m-d',
        'date_of_receiving_the_result' => 'date:Y-m-d',
        'date_of_meeting_final_course' => 'date:Y-m-d',
        'date_of_visa_lodgement' => 'date:Y-m-d',
        'date_of_visa_grant' => 'date:Y-m-d',
        'date_receipt_coe' => 'date:Y-m-d',
        'gs_write_date' => 'date:Y-m-d',
        'sop_write_date' => 'date:Y-m-d',
        'created_at' => 'date:Y-m-d',
        'updated_at' => 'date:Y-m-d',
        'date_of_receiving_the_first_result' => 'date:Y-m-d',
        'date_of_deffer' => 'date:Y-m-d',
        'visa_form_write_date' => 'date:Y-m-d',
        'university_gs_writer_date' => 'date:Y-m-d',
        'reminder_date' => 'date:Y-m-d',
    ];


    /**
     * @return string|null
     */

    public function getShowReminderDateAttribute()
    {
        if(!empty($this->reminder_date))
            return Carbon::parse($this->reminder_date)->format('Y/m/d');
        return null;
    }

    public function getShowVisaFormWriteDateAttribute()
    {
        if(!empty($this->visa_form_write_date))
            return Carbon::parse($this->visa_form_write_date)->format('Y/m/d');
        return null;
    }

    public function getShowUniversityGsWriterDateAttribute()
    {
        if(!empty($this->university_gs_writer_date))
            return Carbon::parse($this->university_gs_writer_date)->format('Y/m/d');
        return null;
    }

    public function getShowDateOfDefferAttribute()
    {
        if(!empty($this->date_of_deffer))
            return Carbon::parse($this->date_of_deffer)->format('Y/m/d');
        return null;
    }

    /**
     * @return string|null
     */
    public function getShowGsWriteDateAttribute()
    {
        if(!empty($this->gs_write_date))
            return Carbon::parse($this->sop_write_date)->format('Y/m/d');
        return null;
    }

    /**
     * @return string|null
     */

    public function getShowDateOfReceivingTheFirstResultAttribute()
    {
        if(!empty($this->date_of_receiving_the_first_result))
            return Carbon::parse($this->date_of_receiving_the_first_result)->format('Y/m/d');
        return null;
    }

 /**
     * @return string|null
     */

    public function getShowSopWriteDateAttribute()
    {
        if(!empty($this->sop_write_date))
            return Carbon::parse($this->sop_write_date)->format('Y/m/d');
        return null;
    }

    /**
     * @return string|null
     */

    public function getShowDateOfSubmissionOfGteDocumentsAttribute()
    {
        if(!empty($this->date_of_submission_of_gte_documents))
            return changeDateFormat($this->date_of_submission_of_gte_documents, UserCustomFormat());
        return null;
    }

    /**
     * @return string|null
     */

    public function getShowDeletionAndAdditionDateAttribute()
    {
        if(!empty($this->deletion_and_addition_date))
            return changeDateFormat($this->deletion_and_addition_date, UserCustomFormat());
        return null;
    }

    /**
     * @return string|null
     */

    public function getOfferStatusTranslationAttribute()
    {
        return __($this->offer_status);
    }

    public function getShowDateOfMeetingFinalCourseAttribute()
    {
        if(!empty($this->date_of_meeting_final_course))
            return changeDateFormat($this->date_of_meeting_final_course, UserCustomFormat());
        return null;
    }

    public function getShowDateReceiptCoeAttribute()
    {
        if(!empty($this->date_receipt_coe))
            return changeDateFormat($this->date_receipt_coe, UserCustomFormat());
        return null;
    }

    /**
     * @return string|null
     */

    public function getShowDateOfVisaLodgementAttribute()
    {
        if(!empty($this->date_of_visa_lodgement))
            return changeDateFormat($this->date_of_visa_lodgement, UserCustomFormat());
        return null;
    }

    /**
     * @return string|null
     */

    public function getShowDateOfVisaGrantAttribute()
    {
        if(!empty($this->date_of_visa_grant))
            return changeDateFormat($this->date_of_visa_grant, UserCustomFormat());
        return null;
    }


    /**
     * @return string|null
     */

    public function getShowDateSentToAgentAttribute()
    {
        if(!empty($this->date_sent_to_agent))
            return changeDateFormat($this->date_sent_to_agent, UserCustomFormat());
        return null;
    }


    public function getShowApplicationRegistrationDateAttribute()
    {
        if(!empty($this->application_registration_date))
            return changeDateFormat($this->application_registration_date, UserCustomFormat());
        return null;
    }

    /**
     * @return string|null
     */
    public function getShowDateOfReceivingTheResultAttribute()
    {
        if(!empty($this->date_of_receiving_the_result))
            return changeDateFormat($this->date_of_receiving_the_result, UserCustomFormat());
        return null;
    }

    /**
     * @return string|null
     */
    public function getShowCreatedAtAttribute()
    {
        if(!empty($this->created_at))
            return changeDateFormat($this->created_at, UserCustomFormat());
        return null;
    }

    /**
     * @return string|null
     */
    public function getShowUpdatedAtAttribute()
    {
        if(!empty($this->updated_at))
            return changeDateFormat($this->updated_at, UserCustomFormat());
        return null;
    }


    /**
     * relation to campuses
     * foreignKey = campuses.campus_id
     * @return BelongsTo
     */
    public function campus()
    {
        return $this->belongsTo(Campus::class, 'campus_id');
    }


    /**
     * relation to users
     * foreignKey = users.officer_id
     * @return BelongsTo
     */
    public function officer()
    {
        return $this->belongsTo(User::class, 'officer_id');
    }

    /**
     * relation to users
     * foreignKey = users.id
     * @return BelongsTo
     */
    public function gsWriter()
    {
        return $this->belongsTo(User::class, 'gs_writer_user_id');
    }

    /**
     * relation to users
     * foreignKey = users.id
     * @return BelongsTo
     */
    public function sopWriter()
    {
        return $this->belongsTo(User::class, 'sop_writer_user_id');
    }

    /**
     * relation to visas
     * foreignKey = visas.visa_id
     * @return BelongsTo
     */
    public function visa()
    {
        return $this->belongsTo(Visa::class, 'visa_id');
    }

    /**
     * relation to applies
     * foreignKey = applies.apply_id
     * @return BelongsTo
     */
    public function apply()
    {
        return $this->belongsTo(Apply::class, 'apply_id');
    }

    /**
     * relation to users
     * foreignKey = users.user_id
     * @return BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }


    /**
     * relation to users
     * foreignKey = users.admission_for
     * @return BelongsTo
     */
    public function admissionFor()
    {
        return $this->belongsTo(User::class, 'admission_for');
    }

    /**
     * relation to country
     * foreignKey = countries.country_id
     * @return BelongsTo
     */
    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    /**
     * relation to institute
     * @return BelongsTo
     */
    public function institute()
    {
        return $this->belongsTo(Institute::class, 'institute');
    }

    /**
     * relation to institute
     * @return BelongsTo
     */
    public function instituteData()
    {
        return $this->belongsTo(Institute::class, 'institute');
    }


    /**
     * relation with admission_follow_up_commission table
     * foreignKey = admission_follow_up_commission.admission_id
     *
     * @return HasMany
     */
    public function admissionFollowUpCommission(): HasMany
    {
        return $this->hasMany(AdmissionFollowUpCommission::class,'admission_id');
    }

    /**
     * Scope a query to only include popular users.
     *
     * @param string $keyword
     * @param array $columns
     *
     * @return Builder
     */
    public static function WhereLike($keyword = '', $columns = ['course', 'description'])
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
        if (!empty($request->user_id)) {
            $q->where(['user_id' => $request->user_id]);
        }
        if (!empty($request->visa_id)) {
            $q->where(['visa_id' => $request->visa_id]);
        }
        if (!empty($request->apply_id)) {
            $q->where(['apply_id' => $request->apply_id]);
        }
        if (!empty($request->institute_id)) {
            $q->where(['institute' => $request->institute_id]);
        }
        if (!empty($request->country_id)) {
            $q->where(['country_id' => $request->country_id]);
        }
        if (!empty($request->agent)) {
            $q->where(['agent' => $request->agent]);
        }
        if (!empty($request->without_agent) && $request->without_agent == 1) {
            $q->whereNull('agent');
        }
        if (!empty($request->sub_agent)) {
            $q->where(['sub_agent' => $request->sub_agent]);
        }
        if (!empty($request->followup_status)) {
            $q->where(['followup_status' => $request->followup_status]);
        }
        if (!empty($request->start_term)) {
            $q->where(['start_term' => $request->start_term]);
        }
        if (!empty($request->start_term_year)) {
            $q->where(['start_term_year' => $request->start_term_year]);
        }
        if (!empty($request->offer_status)) {
            $q->where(['offer_status' => $request->offer_status]);
        }
        return $q;
    }
}
