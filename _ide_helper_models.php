<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * App\Models\ActionPlan
 *
 * @property int $id
 * @property array|null $tags
 * @property int|null $apply_id
 * @property int|null $client_id
 * @property string|null $description
 * @property string|null $priority
 * @property string|null $deadline_date
 * @property string|null $completed_at
 * @property int|null $completer_id
 * @property int|null $creator_id
 * @property string|null $type
 * @property string|null $file
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $rejected_at
 * @property int|null $rejected_id
 * @property-read \App\Models\Apply|null $apply
 * @property-read \App\Models\User|null $client
 * @property-read \App\Models\User|null $completer
 * @property-read \App\Models\User|null $creator
 * @property-read string $action_plan_status
 * @property-read string|null $file_url
 * @property-read string $show_completed_at
 * @property-read string $show_created_at
 * @property-read string $show_deadline_date
 * @property-read string $show_rejected_at
 * @property-read string $show_updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ActionPlanNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \App\Models\User|null $rejecter
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $users
 * @property-read int|null $users_count
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlan byUser($userID)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlan newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlan newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlan query()
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlan whereApplyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlan whereClientId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlan whereCompletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlan whereCompleterId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlan whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlan whereCreatorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlan whereDeadlineDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlan whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlan whereFile($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlan whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlan wherePriority($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlan whereRejectedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlan whereRejectedId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlan whereTags($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlan whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlan whereUpdatedAt($value)
 * @mixin \Eloquent
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ActionPlanUser> $actionPlanUser
 * @property-read int|null $action_plan_user_count
 */
	class ActionPlan extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\ActionPlanNotification
 *
 * @property int $id
 * @property int|null $action_plan_id
 * @property int|null $user_id
 * @property int|null $action_plan_user_id
 * @property int|null $operator_id
 * @property int|null $is_read
 * @property string|null $type
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\ActionPlan|null $actionPlan
 * @property-read \App\Models\User|null $actionPlanUser
 * @property-read string $show_created_at
 * @property-read string $show_created_at_date_ago
 * @property-read \App\Models\User|null $operator
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanNotification newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanNotification newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanNotification query()
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanNotification whereActionPlanId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanNotification whereActionPlanUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanNotification whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanNotification whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanNotification whereIsRead($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanNotification whereOperatorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanNotification whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanNotification whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanNotification whereUserId($value)
 * @mixin \Eloquent
 */
	class ActionPlanNotification extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\ActionPlanNotification
 *
 * @property int $id
 * @property int|null $action_plan_id
 * @property int|null $user_id
 * @property int|null $action_plan_user_id
 * @property int|null $operator_id
 * @property string|null $type
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\ActionPlan|null $actionPlan
 * @property-read \App\Models\User|null $actionPlanUser
 * @property-read string $show_created_at
 * @property-read string $show_created_at_date_ago
 * @property-read \App\Models\User|null $operator
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanNotification newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanNotification newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanNotification query()
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanNotification whereActionPlanId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanNotification whereActionPlanUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanNotification whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanNotification whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanNotification whereIsRead($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanNotification whereOperatorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanNotification whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanNotification whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanNotification whereUserId($value)
 * @mixin \Eloquent
 * @property string|null $comment
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder|ActionPlanUser whereComment($value)
 */
	class ActionPlanUser extends \Eloquent {}
}

namespace App\Models{
/**
 * Class ActivityLog
 * This is the model class for table "activity_log"
 *
 * @property int                 $id
 * @property string|null         $log_name
 * @property string              $description
 * @property string|null         $subject_type
 * @property int|null            $subject_id
 * @property string|null         $causer_type
 * @property int|null            $causer_id
 * @property Collection|null     $properties
 * @property Carbon|null         $created_at
 * @property Carbon|null         $updated_at
 * @property-read Model|Eloquent $causer
 * @property-read Collection     $changes
 * @property-read Model|Eloquent $subject
 * @method static Builder|Activity causedBy(Model $causer)
 * @method static Builder|Activity forSubject(Model $subject)
 * @method static Builder|Activity inLog($logNames)
 * @method static Builder|ActivityLog newModelQuery()
 * @method static Builder|ActivityLog newQuery()
 * @method static Builder|ActivityLog query()
 * @method static Builder|ActivityLog whereCauserId($value)
 * @method static Builder|ActivityLog whereCauserType($value)
 * @method static Builder|ActivityLog whereCreatedAt($value)
 * @method static Builder|ActivityLog whereDescription($value)
 * @method static Builder|ActivityLog whereId($value)
 * @method static Builder|ActivityLog whereLogName($value)
 * @method static Builder|ActivityLog whereProperties($value)
 * @method static Builder|ActivityLog whereSubjectId($value)
 * @method static Builder|ActivityLog whereSubjectType($value)
 * @method static Builder|ActivityLog whereUpdatedAt($value)
 * @mixin Eloquent
 */
	class ActivityLog extends \Eloquent {}
}

namespace App\Models{
/**
 * Class Address
 * This is the model class for table "addresses"
 *
 * @property int                        $id
 * @property int|null                   $user_id
 * @property mixed|null                 $from_date
 * @property mixed|null                 $to_date
 * @property string|null                $address
 * @property string                     $status
 * @property string|null                $note
 * @property mixed|null                 $created_at
 * @property mixed|null                 $updated_at
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @property-read string|null           $show_created_at
 * @property-read string|null           $show_from_date
 * @property-read string|null           $show_to_date
 * @property-read string|null           $show_updated_at
 * @property-read User|null             $user
 * @method static Builder|Address newModelQuery()
 * @method static Builder|Address newQuery()
 * @method static Builder|Address query()
 * @method static Builder|Address whereAddress($value)
 * @method static Builder|Address whereCreatedAt($value)
 * @method static Builder|Address whereFromDate($value)
 * @method static Builder|Address whereId($value)
 * @method static Builder|Address whereNote($value)
 * @method static Builder|Address whereStatus($value)
 * @method static Builder|Address whereToDate($value)
 * @method static Builder|Address whereUpdatedAt($value)
 * @method static Builder|Address whereUserId($value)
 * @property int|null $country_id
 * @property int|null $state_id
 * @property int|null $city_id
 * @property string|null $zip_code
 * @property int|null $is_until_now
 * @property-read \App\Models\City|null $city
 * @property-read \App\Models\Country|null $country
 * @property-read string|null $show_from_date_jalali
 * @property-read string|null $show_to_date_jalali
 * @property-read \App\Models\State|null $state
 * @method static \Database\Factories\AddressFactory factory(...$parameters)
 * @method static Builder|Address whereCityId($value)
 * @method static Builder|Address whereCountryId($value)
 * @method static Builder|Address whereIsUntilNow($value)
 * @method static Builder|Address whereStateId($value)
 * @method static Builder|Address whereZipCode($value)
 * @mixin Eloquent
 */
	class Address extends \Eloquent {}
}

namespace App\Models{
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
 * @mixin \Eloquent
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\AdmissionFollowUpCommission> $admissionFollowUpCommission
 * @property-read int|null $admission_follow_up_commission_count
 */
	class Admission extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\AdmissionFollowUpCommission
 *
 * @property int $id
 * @property int $admission_id
 * @property string|null $commission_number شماره کمیسیون
 * @property string|null $send_receipt_by ارسال رسید توسط
 * @property int|null $price مبلغ
 * @property string|null $date تاریخ
 * @property string|null $transaction_number شماره تراکنش
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|AdmissionFollowUpCommission newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AdmissionFollowUpCommission newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AdmissionFollowUpCommission query()
 * @method static \Illuminate\Database\Eloquent\Builder|AdmissionFollowUpCommission whereAdmissionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AdmissionFollowUpCommission whereCommissionNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AdmissionFollowUpCommission whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AdmissionFollowUpCommission whereDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AdmissionFollowUpCommission whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AdmissionFollowUpCommission wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AdmissionFollowUpCommission whereSendReceiptBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AdmissionFollowUpCommission whereTransactionNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AdmissionFollowUpCommission whereUpdatedAt($value)
 * @mixin \Eloquent
 * @property-read \App\Models\Admission|null $admission
 * @property-read mixed $show_date
 */
	class AdmissionFollowUpCommission extends \Eloquent {}
}

namespace App\Models{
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
	class Apply extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\ApplyAssessment
 *
 * @property int $id
 * @property int $user_id
 * @property int $apply_id
 * @property int $visa_id
 * @property int|null $apply_assessment_operator_id کارشناس پرونده اسسمنت
 * @property int $job_code_id کد شغلی
 * @property int|null $submit_assessment_operator_id کارشناس ثبت اسسمنت
 * @property int $appraiser_organization_id سازمان ارزیاب
 * @property string|null $assessment_submit_date تاریخ ثبت اسسمنت
 * @property string|null $reference_number کد مرجع
 * @property int|null $appraiser_organization_has_comment سازمان ارزیاب کامنت دارد؟
 * @property string|null $appraiser_organization_comment_date تاریخ کامنت سازمان ارزیاب
 * @property string|null $assessment_result نتیجه اسسمنت
 * @property string|null $assessment_result_date تاریخ دریافت نتیجه اسسمنت
 * @property string|null $assessment_score امتیاز تحصیلی اسسمنت
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property-read \App\Models\Apply|null $apply
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ApplyAssessmentWorkExperienceScore> $applyAssessmentWorkExperienceScore
 * @property-read int|null $apply_assessment_work_experience_score_count
 * @property-read \App\Models\User|null $apply_assessment_operator
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ApplyAssessmentWorkExperienceScore> $apply_assessment_work_experience_score
 * @property-read \App\Models\AppraiserOrganization|null $appraiser_organization
 * @property-read mixed $show_appraiser_organization_comment_date
 * @property-read mixed $show_assessment_result_date
 * @property-read mixed $show_assessment_submit_date
 * @property-read \App\Models\JobCode|null $job_code
 * @property-read \App\Models\User|null $submit_assessment_operator
 * @property-read \App\Models\User|null $user
 * @property-read \App\Models\Visa|null $visa
 * @method static \Database\Factories\ApplyAssessmentFactory factory(...$parameters)
 * @method static Builder|ApplyAssessment newModelQuery()
 * @method static Builder|ApplyAssessment newQuery()
 * @method static Builder|ApplyAssessment query()
 * @method static Builder|ApplyAssessment whereApplyAssessmentOperatorId($value)
 * @method static Builder|ApplyAssessment whereApplyId($value)
 * @method static Builder|ApplyAssessment whereAppraiserOrganizationCommentDate($value)
 * @method static Builder|ApplyAssessment whereAppraiserOrganizationHasComment($value)
 * @method static Builder|ApplyAssessment whereAppraiserOrganizationId($value)
 * @method static Builder|ApplyAssessment whereAssessmentResult($value)
 * @method static Builder|ApplyAssessment whereAssessmentResultDate($value)
 * @method static Builder|ApplyAssessment whereAssessmentScore($value)
 * @method static Builder|ApplyAssessment whereAssessmentSubmitDate($value)
 * @method static Builder|ApplyAssessment whereCreatedAt($value)
 * @method static Builder|ApplyAssessment whereId($value)
 * @method static Builder|ApplyAssessment whereJobCodeId($value)
 * @method static Builder|ApplyAssessment whereReferenceNumber($value)
 * @method static Builder|ApplyAssessment whereSubmitAssessmentOperatorId($value)
 * @method static Builder|ApplyAssessment whereUpdatedAt($value)
 * @method static Builder|ApplyAssessment whereUserId($value)
 * @method static Builder|ApplyAssessment whereVisaId($value)
 * @mixin \Eloquent
 */
	class ApplyAssessment extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\ApplyAssessmentWorkExperienceScore
 *
 * @property int $id
 * @property int $apply_assessment_id
 * @property string|null $job_line
 * @property string|null $start_work_experience_date
 * @property string|null $end_work_experience_date
 * @property string|null $country
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property-read \App\Models\ApplyAssessment|null $applyAssessment
 * @property-read \App\Models\ApplyAssessment|null $apply_assessment
 * @property-read mixed $show_end_work_experience_date
 * @property-read mixed $show_start_work_experience_date
 * @method static \Database\Factories\ApplyAssessmentWorkExperienceScoreFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyAssessmentWorkExperienceScore newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyAssessmentWorkExperienceScore newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyAssessmentWorkExperienceScore query()
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyAssessmentWorkExperienceScore whereApplyAssessmentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyAssessmentWorkExperienceScore whereCountry($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyAssessmentWorkExperienceScore whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyAssessmentWorkExperienceScore whereEndWorkExperienceDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyAssessmentWorkExperienceScore whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyAssessmentWorkExperienceScore whereJobLine($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyAssessmentWorkExperienceScore whereStartWorkExperienceDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyAssessmentWorkExperienceScore whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class ApplyAssessmentWorkExperienceScore extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\ApplyFamily
 *
 * @property int $id
 * @property int $apply_id
 * @property int $user_id
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Apply|null $apply
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyFamily newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyFamily newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyFamily query()
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyFamily whereApplyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyFamily whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyFamily whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyFamily whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyFamily whereUserId($value)
 * @mixin \Eloquent
 */
	class ApplyFamily extends \Eloquent {}
}

namespace App\Models{
/**
 * Class ApplyLineup
 * This is the model class for table "apply_lineup"
 *
 * @property int                        $id
 * @property int                        $apply_id
 * @property int                        $lineup_id
 * @property mixed|null                 $date
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @property-read Apply                 $apply
 * @property-read Collection|Bell[]     $bells
 * @property-read int|null              $bells_count
 * @property-read string|null           $show_date
 * @property-read Lineup                $lineup
 * @method static Builder|ApplyLineup newModelQuery()
 * @method static Builder|ApplyLineup newQuery()
 * @method static Builder|ApplyLineup query()
 * @method static Builder|ApplyLineup whereApplyId($value)
 * @method static Builder|ApplyLineup whereDate($value)
 * @method static Builder|ApplyLineup whereId($value)
 * @method static Builder|ApplyLineup whereLineupId($value)
 * @property int $group_id
 * @property string $status
 * @property string|null $reject_note
 * @property-read \App\Models\Group|null $group
 * @method static \Database\Factories\ApplyGroupFactory factory(...$parameters)
 * @method static Builder|ApplyGroup whereGroupId($value)
 * @method static Builder|ApplyGroup whereRejectNote($value)
 * @method static Builder|ApplyGroup whereStatus($value)
 * @mixin Eloquent
 */
	class ApplyGroup extends \Eloquent {}
}

namespace App\Models{
/**
 * Class Address
 * This is the model class for table "addresses"
 *
 * @property int                        $id
 * @property int|null                   $user_id
 * @property mixed|null                 $from_date
 * @property mixed|null                 $to_date
 * @property string|null                $address
 * @property string                     $status
 * @property string|null                $note
 * @property mixed|null                 $created_at
 * @property mixed|null                 $updated_at
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @property-read string|null           $show_created_at
 * @property-read string|null           $show_from_date
 * @property-read string|null           $show_to_date
 * @property-read string|null           $show_updated_at
 * @property-read User|null             $user
 * @method static Builder|Address newModelQuery()
 * @method static Builder|Address newQuery()
 * @method static Builder|Address query()
 * @method static Builder|Address whereAddress($value)
 * @method static Builder|Address whereCreatedAt($value)
 * @method static Builder|Address whereFromDate($value)
 * @method static Builder|Address whereId($value)
 * @method static Builder|Address whereNote($value)
 * @method static Builder|Address whereStatus($value)
 * @method static Builder|Address whereToDate($value)
 * @method static Builder|Address whereUpdatedAt($value)
 * @method static Builder|Address whereUserId($value)
 * @property int $operator_id
 * @property int $apply_id
 * @property int $visa_id
 * @property int $label_id
 * @property-read \App\Models\Apply|null $apply
 * @property-read mixed $show_created_at_jalali
 * @property-read mixed $show_updated_at_jalali
 * @property-read \App\Models\Label|null $label
 * @property-read \App\Models\User|null $operator
 * @property-read \App\Models\Visa|null $visa
 * @method static Builder|ApplyLabelChanges whereApplyId($value)
 * @method static Builder|ApplyLabelChanges whereLabelId($value)
 * @method static Builder|ApplyLabelChanges whereOperatorId($value)
 * @method static Builder|ApplyLabelChanges whereVisaId($value)
 * @mixin Eloquent
 */
	class ApplyLabelChanges extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\ApplyLabelDuration
 *
 * @property int $id
 * @property int $operator_id
 * @property int $label_id
 * @property int $apply_id
 * @property int|null $step_duration_by_apply
 * @property string|null $end_date
 * @property int|null $extends_date
 * @property string|null $final_end_date
 * @property string|null $who_request_extra_date
 * @property string|null $reason
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $exit_date
 * @property int|null $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Apply|null $apply
 * @property-read mixed $days_in_step
 * @property-read mixed $number_of_past_days
 * @property-read mixed $remaining_days
 * @property-read mixed $show_created_at
 * @property-read mixed $show_created_at_jalali
 * @property-read mixed $show_exit_date
 * @property-read mixed $show_final_end_date_jalali
 * @property-read mixed $show_updated_at
 * @property-read mixed $show_updated_at_jalali
 * @property-read \App\Models\Label|null $label
 * @property-read \App\Models\User|null $operator
 * @property-read \App\Models\User|null $user
 * @method static \Database\Factories\ApplyLabelDurationFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyLabelDuration newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyLabelDuration newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyLabelDuration query()
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyLabelDuration whereApplyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyLabelDuration whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyLabelDuration whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyLabelDuration whereEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyLabelDuration whereExitDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyLabelDuration whereExtendsDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyLabelDuration whereFinalEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyLabelDuration whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyLabelDuration whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyLabelDuration whereLabelId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyLabelDuration whereOperatorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyLabelDuration whereReason($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyLabelDuration whereStepDurationByApply($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyLabelDuration whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyLabelDuration whereWhoRequestExtraDate($value)
 * @mixin \Eloquent
 */
	class ApplyLabelDuration extends \Eloquent {}
}

namespace App\Models{
/**
 * Class ApplyLineup
 * This is the model class for table "apply_lineup"
 *
 * @property int                        $id
 * @property int                        $apply_id
 * @property int                        $lineup_id
 * @property mixed|null                 $date
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @property-read Apply                 $apply
 * @property-read Collection|Bell[]     $bells
 * @property-read int|null              $bells_count
 * @property-read string|null           $show_date
 * @property-read Lineup                $lineup
 * @method static Builder|ApplyLineup newModelQuery()
 * @method static Builder|ApplyLineup newQuery()
 * @method static Builder|ApplyLineup query()
 * @method static Builder|ApplyLineup whereApplyId($value)
 * @method static Builder|ApplyLineup whereDate($value)
 * @method static Builder|ApplyLineup whereId($value)
 * @method static Builder|ApplyLineup whereLineupId($value)
 * @property int|null $user_id
 * @property string|null $done_date
 * @property string|null $cronjob
 * @property-read Collection<int, \App\Models\Description> $descriptions
 * @property-read int|null $descriptions_count
 * @property-read string|null $show_add_month_to_date
 * @property-read string|null $show_done_date
 * @property-read \App\Models\User|null $user
 * @method static \Database\Factories\ApplyLineupFactory factory(...$parameters)
 * @method static Builder|ApplyLineup whereCronjob($value)
 * @method static Builder|ApplyLineup whereDoneDate($value)
 * @method static Builder|ApplyLineup whereUserId($value)
 * @mixin Eloquent
 */
	class ApplyLineup extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\ApplySurvey
 *
 * @property int $id
 * @property int $user_id
 * @property int $apply_id
 * @property int $visa_id
 * @property int $survey_id
 * @property int $label_id
 * @property int $operator_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Apply|null $apply
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ApplySurveyResult> $applySurveyResult
 * @property-read int|null $apply_survey_result_count
 * @property-read mixed $show_created_at
 * @property-read mixed $show_updated_at
 * @property-read \App\Models\Label|null $label
 * @property-read \App\Models\User|null $operator
 * @property-read \App\Models\Survey|null $survey
 * @property-read \App\Models\User|null $user
 * @property-read \App\Models\Visa|null $visa
 * @method static \Database\Factories\ApplySurveyFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplySurvey newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ApplySurvey newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ApplySurvey query()
 * @method static \Illuminate\Database\Eloquent\Builder|ApplySurvey whereApplyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplySurvey whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplySurvey whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplySurvey whereLabelId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplySurvey whereOperatorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplySurvey whereSurveyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplySurvey whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplySurvey whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplySurvey whereVisaId($value)
 * @mixin \Eloquent
 */
	class ApplySurvey extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\ApplySurveyResult
 *
 * @property int $id
 * @property int $apply_survey_id
 * @property int $survey_question_id
 * @property int|null $survey_question_item_id
 * @property string|null $question_value
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\ApplySurvey|null $applySurvey
 * @property-read \App\Models\SurveyQuestion|null $surveyQuestion
 * @property-read \App\Models\SurveyQuestionItems|null $surveyQuestionItem
 * @method static \Database\Factories\ApplySurveyResultFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplySurveyResult newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ApplySurveyResult newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ApplySurveyResult query()
 * @method static \Illuminate\Database\Eloquent\Builder|ApplySurveyResult whereApplySurveyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplySurveyResult whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplySurveyResult whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplySurveyResult whereQuestionValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplySurveyResult whereSurveyQuestionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplySurveyResult whereSurveyQuestionItemId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplySurveyResult whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class ApplySurveyResult extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\AppraiserOrganization
 *
 * @property int $id
 * @property string $code
 * @property string $name
 * @property string|null $website
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Database\Factories\AppraiserOrganizationFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|AppraiserOrganization newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AppraiserOrganization newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AppraiserOrganization query()
 * @method static \Illuminate\Database\Eloquent\Builder|AppraiserOrganization whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AppraiserOrganization whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AppraiserOrganization whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AppraiserOrganization whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AppraiserOrganization whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AppraiserOrganization whereWebsite($value)
 * @mixin \Eloquent
 */
	class AppraiserOrganization extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\AustralianFamily
 *
 * @property int $id
 * @property int $user_id
 * @property string $relation
 * @property string|null $first_name
 * @property string|null $last_name
 * @property string|null $birth_date
 * @property int|null $birth_country_id
 * @property int|null $birth_state_id
 * @property int|null $birth_city_id
 * @property int|null $state_id
 * @property int|null $city_id
 * @property string|null $address
 * @property string|null $phone
 * @property string|null $email
 * @property string|null $postal_code
 * @property string|null $employed
 * @property string|null $job_address
 * @property string|null $job_title
 * @property int|null $job_state_id
 * @property int|null $job_city_id
 * @property string|null $job_postal_code
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\City|null $birthCity
 * @property-read \App\Models\Country|null $birthCountry
 * @property-read \App\Models\State|null $birthState
 * @property-read \App\Models\City|null $city
 * @property-read mixed $show_birth_date
 * @property-read \App\Models\City|null $jobCity
 * @property-read \App\Models\State|null $jobState
 * @property-read \App\Models\State|null $state
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily query()
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily whereAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily whereBirthCityId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily whereBirthCountryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily whereBirthDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily whereBirthStateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily whereCityId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily whereEmployed($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily whereFirstName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily whereJobAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily whereJobCityId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily whereJobPostalCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily whereJobStateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily whereJobTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily whereLastName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily wherePostalCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily whereRelation($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily whereStateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AustralianFamily whereUserId($value)
 * @mixin \Eloquent
 */
	class AustralianFamily extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\BanIp
 *
 * @property int $id
 * @property string $ip
 * @property string $expired_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @method static \Database\Factories\BanIpFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|BanIp newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BanIp newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BanIp query()
 * @method static \Illuminate\Database\Eloquent\Builder|BanIp whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BanIp whereExpiredAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BanIp whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BanIp whereIp($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BanIp whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class BanIp extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\BankAccount
 *
 * @property int $id
 * @property string|null $name
 * @property string|null $account_owner
 * @property string|null $account_number
 * @property string|null $sheba_number
 * @property string|null $cart_number
 * @property int|null $is_active
 * @property int|null $sort
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\InstallmentDepositToBank> $installmentDepositToBank
 * @property-read int|null $installment_deposit_to_bank_count
 * @method static \Database\Factories\BankAccountFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount query()
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount whereAccountNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount whereAccountOwner($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount whereCartNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount whereShebaNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount whereSort($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class BankAccount extends \Eloquent {}
}

namespace App\Models{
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
	class Bell extends \Eloquent {}
}

namespace App\Models{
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
	class BusinessInformation extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\BusinessNameInformation
 *
 * @property int $id
 * @property int $business_information_id
 * @property string|null $name
 * @property int|null $have_registration_name
 * @property string|null $registration_date
 * @property string|null $company_name
 * @property string|null $principal_place_of_business
 * @property string|null $business_activity
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\BusinessInformation|null $businessInformation
 * @property-read mixed $show_registration_date
 * @method static \Database\Factories\BusinessNameInformationFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessNameInformation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessNameInformation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessNameInformation query()
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessNameInformation whereBusinessActivity($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessNameInformation whereBusinessInformationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessNameInformation whereCompanyName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessNameInformation whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessNameInformation whereHaveRegistrationName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessNameInformation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessNameInformation whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessNameInformation wherePrincipalPlaceOfBusiness($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessNameInformation whereRegistrationDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessNameInformation whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class BusinessNameInformation extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\BusinessStartOperating
 *
 * @property int $id
 * @property int $business_information_id
 * @property string|null $business_start_operating
 * @property string|null $first_sale_date
 * @property string|null $proposed_starting_date_of_the_first_year
 * @property string|null $company_name
 * @property string|null $business_activity
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\BusinessInformation|null $businessInformation
 * @property-read mixed $show_business_start_operating
 * @property-read mixed $show_first_sale_date
 * @property-read mixed $show_proposed_starting_date_of_the_first_year
 * @method static \Database\Factories\BusinessStartOperatingFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessStartOperating newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessStartOperating newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessStartOperating query()
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessStartOperating whereBusinessActivity($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessStartOperating whereBusinessInformationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessStartOperating whereBusinessStartOperating($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessStartOperating whereCompanyName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessStartOperating whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessStartOperating whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessStartOperating whereFirstSaleDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessStartOperating whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessStartOperating whereProposedStartingDateOfTheFirstYear($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessStartOperating whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class BusinessStartOperating extends \Eloquent {}
}

namespace App\Models{
/**
 * Class Call
 * This is the model class for table "calls"
 *
 * @property int                        $id
 * @property int|null                   $apply_id
 * @property int                        $user_id
 * @property int                        $visa_id
 * @property mixed|null                 $date
 * @property string                     $contact_with
 * @property string|null                $contact_result
 * @property string|null                $message
 * @property int                        $expert_id
 * @property int                        $is_call
 * @property mixed|null                 $created_at
 * @property mixed|null                 $updated_at
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @property-read User                  $expert
 * @property-read string                $ago_date
 * @property-read string                $is_calling
 * @property-read array|string|null     $show_contact_with
 * @property-read string|null           $show_created_at
 * @property-read string|null           $show_date
 * @property-read string|null           $show_updated_at
 * @property-read User                  $user
 * @property-read Visa                  $visa
 * @method static Builder|Call newModelQuery()
 * @method static Builder|Call newQuery()
 * @method static Builder|Call query()
 * @method static Builder|Call whereApplyId($value)
 * @method static Builder|Call whereContactResult($value)
 * @method static Builder|Call whereContactWith($value)
 * @method static Builder|Call whereCreatedAt($value)
 * @method static Builder|Call whereDate($value)
 * @method static Builder|Call whereExpertId($value)
 * @method static Builder|Call whereId($value)
 * @method static Builder|Call whereIsCall($value)
 * @method static Builder|Call whereMessage($value)
 * @method static Builder|Call whereUpdatedAt($value)
 * @method static Builder|Call whereUserId($value)
 * @method static Builder|Call whereVisaId($value)
 * @property-read \App\Models\Apply|null $apply
 * @method static \Database\Factories\CallFactory factory(...$parameters)
 * @mixin Eloquent
 */
	class Call extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Campus
 *
 * @property int $id
 * @property int|null $institute_id
 * @property string|null $name
 * @property string|null $min_cost_dorm
 * @property string|null $max_cost_dorm
 * @property string|null $number_of_weeks
 * @property string|null $slug
 * @property string|null $other_details
 * @property string|null $create_user_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property string|null $uuid
 * @property-read \App\Models\Institute|null $institute
 * @method static \Illuminate\Database\Eloquent\Builder|Campus newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Campus newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Campus query()
 * @method static \Illuminate\Database\Eloquent\Builder|Campus whereCreateUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campus whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campus whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campus whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campus whereInstituteId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campus whereMaxCostDorm($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campus whereMinCostDorm($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campus whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campus whereNumberOfWeeks($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campus whereOtherDetails($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campus whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campus whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campus whereUuid($value)
 * @mixin \Eloquent
 */
	class Campus extends \Eloquent {}
}

namespace App\Models{
/**
 * Class Chat
 * This is the model class for table "chats"
 *
 * @property int                        $id
 * @property string|null                $model_name
 * @property string|null                $symbol
 * @property string|null                $name
 * @property string|null                $en_name
 * @property mixed|null                 $created_at
 * @property mixed|null                 $updated_at
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @method static Builder|Chat newModelQuery()
 * @method static Builder|Chat newQuery()
 * @method static Builder|Chat query()
 * @method static Builder|Chat whereId($value)
 * @method static Builder|Chat whereCreatedAt($value)
 * @method static Builder|Chat whereUpdatedAt($value)
 * @property \Illuminate\Support\Collection|null $other
 * @property int|null $sort
 * @property-read Collection<int, \App\Models\Document> $documents
 * @property-read int|null $documents_count
 * @property-read string $full_name
 * @property-read Collection<int, \App\Models\Lineup> $lineup
 * @property-read int|null $lineup_count
 * @property-read Collection<int, \App\Models\Template> $template
 * @property-read int|null $template_count
 * @property-read Collection<int, \App\Models\Visa> $visas
 * @property-read int|null $visas_count
 * @method static \Database\Factories\CategoryFactory factory(...$parameters)
 * @method static Builder|Category whereEnName($value)
 * @method static Builder|Category whereModelName($value)
 * @method static Builder|Category whereName($value)
 * @method static Builder|Category whereOther($value)
 * @method static Builder|Category whereSort($value)
 * @method static Builder|Category whereSymbol($value)
 * @mixin Eloquent
 */
	class Category extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Certificate
 *
 * @property int $id
 * @property int|null $user_id
 * @property int|null $visa_id
 * @property int|null $apply_id
 * @property string|null $title
 * @property string|null $start_date
 * @property string|null $end_date
 * @property string|null $company_name
 * @property string|null $link
 * @property string|null $description
 * @property string|null $communication
 * @property string|null $status
 * @property string|null $reject_note
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property-read \App\Models\Apply|null $apply
 * @property-read mixed $show_end_date
 * @property-read mixed $show_start_date
 * @property-read \App\Models\User|null $user
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserMedia> $userMedias
 * @property-read int|null $user_medias_count
 * @property-read \App\Models\Visa|null $visa
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\CertificateVisa> $visas
 * @property-read int|null $visas_count
 * @method static \Illuminate\Database\Eloquent\Builder|Certificate newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Certificate newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Certificate query()
 * @method static \Illuminate\Database\Eloquent\Builder|Certificate whereApplyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Certificate whereCommunication($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Certificate whereCompanyName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Certificate whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Certificate whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Certificate whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Certificate whereEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Certificate whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Certificate whereLink($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Certificate whereRejectNote($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Certificate whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Certificate whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Certificate whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Certificate whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Certificate whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Certificate whereVisaId($value)
 * @mixin \Eloquent
 */
	class Certificate extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\CertificateMedia
 *
 * @property-read \App\Models\Certificate|null $certificate
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Description> $descriptions
 * @property-read int|null $descriptions_count
 * @property-read mixed $file_url
 * @method static \Illuminate\Database\Eloquent\Builder|CertificateMedia newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CertificateMedia newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CertificateMedia query()
 * @mixin \Eloquent
 */
	class CertificateMedia extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\CertificateVisa
 *
 * @property int $id
 * @property int $certificate_id
 * @property int $visa_id
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property-read \App\Models\Certificate|null $certificate
 * @property-read \App\Models\Visa|null $visa
 * @method static \Illuminate\Database\Eloquent\Builder|CertificateVisa newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CertificateVisa newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CertificateVisa query()
 * @method static \Illuminate\Database\Eloquent\Builder|CertificateVisa whereCertificateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CertificateVisa whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CertificateVisa whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CertificateVisa whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CertificateVisa whereVisaId($value)
 * @mixin \Eloquent
 */
	class CertificateVisa extends \Eloquent {}
}

namespace App\Models{
/**
 * Class Chat
 * This is the model class for table "chats"
 *
 * @property int                        $id
 * @property int                        $user_id
 * @property string|null                $type
 * @property string|null                $content
 * @property int                        $is_support
 * @property int                        $is_read
 * @property int|null                   $creator_id
 * @property mixed|null                 $created_at
 * @property mixed|null                 $updated_at
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @property-read User|null             $creator
 * @property-read User                  $user
 * @method static Builder|Chat newModelQuery()
 * @method static Builder|Chat newQuery()
 * @method static Builder|Chat query()
 * @method static Builder|Chat whereContent($value)
 * @method static Builder|Chat whereCreatedAt($value)
 * @method static Builder|Chat whereCreatorId($value)
 * @method static Builder|Chat whereId($value)
 * @method static Builder|Chat whereIsRead($value)
 * @method static Builder|Chat whereIsSupport($value)
 * @method static Builder|Chat whereType($value)
 * @method static Builder|Chat whereUpdatedAt($value)
 * @method static Builder|Chat whereUserId($value)
 * @property-read string $date
 * @property-read string $full_content
 * @property-read string $full_date
 * @property-read string $short_content
 * @property-read string|null $show_created_at
 * @property-read string|null $show_updated_at
 * @property-read string $time
 * @mixin Eloquent
 */
	class Chat extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\CitizenshipOrPr
 *
 * @property int $id
 * @property int|null $country_id
 * @property string|null $start_date
 * @property string|null $end_date
 * @property int|null $user_id
 * @property string|null $type
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Country|null $country
 * @property-read mixed $show_created_at
 * @property-read mixed $show_end_date
 * @property-read mixed $show_start_date
 * @property-read mixed $show_updated_at
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder|CitizenshipOrPr newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CitizenshipOrPr newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CitizenshipOrPr query()
 * @method static \Illuminate\Database\Eloquent\Builder|CitizenshipOrPr whereCountryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CitizenshipOrPr whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CitizenshipOrPr whereEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CitizenshipOrPr whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CitizenshipOrPr whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CitizenshipOrPr whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CitizenshipOrPr whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CitizenshipOrPr whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CitizenshipOrPr whereUserId($value)
 * @mixin \Eloquent
 */
	class CitizenshipOrPr extends \Eloquent {}
}

namespace App\Models{
/**
 * Class City
 *
 * @package App\Models
 * @property int    id
 * @property int    state_id
 * @property string name
 * @property string description
 * @property string slug
 * @property int $id
 * @property string|null $welsh_name
 * @property string|null $name
 * @property int $state_id
 * @property string|null $state_code
 * @property int $country_id
 * @property string|null $country_code
 * @property string|null $latitude
 * @property string|null $longitude
 * @property int $flag
 * @property string|null $wikiDataId Rapid API GeoDB Cities
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activities
 * @property-read int|null $activities_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Address> $address
 * @property-read int|null $address_count
 * @property-read \App\Models\Country|null $country
 * @property-read \App\Models\State|null $state
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TripHistory> $tripHistory
 * @property-read int|null $trip_history_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserVisaHistory> $userVisaHistory
 * @property-read int|null $user_visa_history_count
 * @method static \Database\Factories\CityFactory factory(...$parameters)
 * @method static Builder|City newModelQuery()
 * @method static Builder|City newQuery()
 * @method static Builder|City query()
 * @method static Builder|City whereCountryCode($value)
 * @method static Builder|City whereCountryId($value)
 * @method static Builder|City whereFlag($value)
 * @method static Builder|City whereId($value)
 * @method static Builder|City whereLatitude($value)
 * @method static Builder|City whereLongitude($value)
 * @method static Builder|City whereName($value)
 * @method static Builder|City whereStateCode($value)
 * @method static Builder|City whereStateId($value)
 * @method static Builder|City whereWelshName($value)
 * @method static Builder|City whereWikiDataId($value)
 * @mixin \Eloquent
 */
	class City extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\CompanyInformation
 *
 * @property int $id
 * @property int $business_information_id
 * @property string|null $name
 * @property string|null $abn
 * @property string|null $registration_date
 * @property int|null $number_of_shares
 * @property string|null $business_activity
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\BusinessInformation|null $businessInformation
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\CompanyInformationShareholder> $companyInformationShareholders
 * @property-read int|null $company_information_shareholders_count
 * @property-read mixed $show_registration_date
 * @method static \Database\Factories\CompanyInformationFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformation query()
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformation whereAbn($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformation whereBusinessActivity($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformation whereBusinessInformationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformation whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformation whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformation whereNumberOfShares($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformation whereRegistrationDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformation whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class CompanyInformation extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\CompanyInformationShareholder
 *
 * @property int $id
 * @property int $company_information_id
 * @property string|null $name
 * @property int|null $director
 * @property int|null $spouse
 * @property int|null $third_party
 * @property int|null $number_of_share
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\CompanyInformation|null $companyInformation
 * @method static \Database\Factories\CompanyInformationShareholderFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformationShareholder newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformationShareholder newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformationShareholder query()
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformationShareholder whereCompanyInformationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformationShareholder whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformationShareholder whereDirector($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformationShareholder whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformationShareholder whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformationShareholder whereNumberOfShare($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformationShareholder whereSpouse($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformationShareholder whereThirdParty($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformationShareholder whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class CompanyInformationShareholder extends \Eloquent {}
}

namespace App\Models{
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
	class Contactus extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\ContractPackage
 *
 * @property int $id
 * @property int|null $visa_id
 * @property string|null $fa_name
 * @property string|null $en_name
 * @property string|null $description
 * @property int|null $fivex_credit_amount
 * @property string|null $packages_image
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Apply> $apply
 * @property-read int|null $apply_count
 * @property-read mixed $packages_image_url
 * @property-read \App\Models\Visa|null $visa
 * @method static \Database\Factories\ContractPackageFactory factory(...$parameters)
 * @method static Builder|ContractPackage newModelQuery()
 * @method static Builder|ContractPackage newQuery()
 * @method static Builder|ContractPackage query()
 * @method static Builder|ContractPackage whereCreatedAt($value)
 * @method static Builder|ContractPackage whereDescription($value)
 * @method static Builder|ContractPackage whereEnName($value)
 * @method static Builder|ContractPackage whereFaName($value)
 * @method static Builder|ContractPackage whereFivexCreditAmount($value)
 * @method static Builder|ContractPackage whereId($value)
 * @method static Builder|ContractPackage wherePackagesImage($value)
 * @method static Builder|ContractPackage whereUpdatedAt($value)
 * @method static Builder|ContractPackage whereVisaId($value)
 * @mixin \Eloquent
 */
	class ContractPackage extends \Eloquent {}
}

namespace App\Models{
/**
 * Class Country
 * This is the model class for table "countries"
 *
 * @property int                        $id
 * @property string                     $name
 * @property string                     $name_fa
 * @property string                     $abbreviation
 * @property string                     $currency
 * @property int                        $is_visible
 * @property string|null                $slug
 * @property Carbon|null                $created_at
 * @property Carbon|null                $updated_at
 * @property string|null                $deleted_at
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @property-read string|null           $show_created_at
 * @property-read mixed                 $show_is_visible
 * @property-read string|null           $show_updated_at
 * @property-read Collection|State[]    $states
 * @property-read int|null              $states_count
 * @method static Builder|Country newModelQuery()
 * @method static Builder|Country newQuery()
 * @method static Builder|Country query()
 * @method static Builder|Country whereAbbreviation($value)
 * @method static Builder|Country whereCreatedAt($value)
 * @method static Builder|Country whereCurrency($value)
 * @method static Builder|Country whereDeletedAt($value)
 * @method static Builder|Country whereId($value)
 * @method static Builder|Country whereIsVisible($value)
 * @method static Builder|Country whereName($value)
 * @method static Builder|Country whereNameFa($value)
 * @method static Builder|Country whereSlug($value)
 * @method static Builder|Country whereUpdatedAt($value)
 * @property string|null $iso3
 * @property string|null $numeric_code
 * @property string|null $iso2
 * @property string|null $phonecode
 * @property string|null $phone
 * @property string|null $capital
 * @property string|null $currency_name
 * @property string|null $currency_symbol
 * @property string|null $tld
 * @property string|null $native
 * @property string|null $region
 * @property string|null $subregion
 * @property string|null $timezones
 * @property string|null $translations
 * @property string|null $latitude
 * @property string|null $longitude
 * @property string|null $emoji
 * @property string|null $emojiU
 * @property int $flag
 * @property string|null $wikiDataId Rapid API GeoDB Cities
 * @property-read Collection<int, \App\Models\Address> $address
 * @property-read int|null $address_count
 * @property-read Collection<int, \App\Models\Admission> $admission
 * @property-read int|null $admission_count
 * @property-read Collection<int, \App\Models\City> $city
 * @property-read int|null $city_count
 * @property-read mixed $show_is_flag
 * @property-read Collection<int, \App\Models\TripHistory> $tripHistory
 * @property-read int|null $trip_history_count
 * @property-read Collection<int, \App\Models\UserVisaHistory> $userVisaHistory
 * @property-read int|null $user_visa_history_count
 * @method static \Database\Factories\CountryFactory factory(...$parameters)
 * @method static Builder|Country whereCapital($value)
 * @method static Builder|Country whereCurrencyName($value)
 * @method static Builder|Country whereCurrencySymbol($value)
 * @method static Builder|Country whereEmoji($value)
 * @method static Builder|Country whereEmojiU($value)
 * @method static Builder|Country whereFlag($value)
 * @method static Builder|Country whereIso2($value)
 * @method static Builder|Country whereIso3($value)
 * @method static Builder|Country whereLatitude($value)
 * @method static Builder|Country whereLongitude($value)
 * @method static Builder|Country whereNative($value)
 * @method static Builder|Country whereNumericCode($value)
 * @method static Builder|Country wherePhone($value)
 * @method static Builder|Country wherePhonecode($value)
 * @method static Builder|Country whereRegion($value)
 * @method static Builder|Country whereSubregion($value)
 * @method static Builder|Country whereTimezones($value)
 * @method static Builder|Country whereTld($value)
 * @method static Builder|Country whereTranslations($value)
 * @method static Builder|Country whereWikiDataId($value)
 * @mixin Eloquent
 */
	class Country extends \Eloquent {}
}

namespace App\Models{
/**
 * Class Address
 * This is the model class for table "addresses"
 *
 * @property int $id
 * @property int $user_id
 * @property string|null $content
 * @property int $status
 * @property int|null $apply_id
 * @property int|null $operator_id
 * @property string|null $type
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property-read Collection<int, Activity> $activities
 * @property-read int|null $activities_count
 * @property-read \App\Models\Apply|null $apply
 * @property-read string|null $show_created_at
 * @property-read string|null $show_created_at_time
 * @property-read string|null $show_updated_at
 * @property-read \App\Models\User|null $operator
 * @property-read \App\Models\User|null $user
 * @method static \Database\Factories\CriticsAndSuggestionsFactory factory(...$parameters)
 * @method static Builder|CriticsAndSuggestions newModelQuery()
 * @method static Builder|CriticsAndSuggestions newQuery()
 * @method static Builder|CriticsAndSuggestions query()
 * @method static Builder|CriticsAndSuggestions whereApplyId($value)
 * @method static Builder|CriticsAndSuggestions whereContent($value)
 * @method static Builder|CriticsAndSuggestions whereCreatedAt($value)
 * @method static Builder|CriticsAndSuggestions whereId($value)
 * @method static Builder|CriticsAndSuggestions whereOperatorId($value)
 * @method static Builder|CriticsAndSuggestions whereStatus($value)
 * @method static Builder|CriticsAndSuggestions whereType($value)
 * @method static Builder|CriticsAndSuggestions whereUpdatedAt($value)
 * @method static Builder|CriticsAndSuggestions whereUserId($value)
 * @mixin Eloquent
 */
	class CriticsAndSuggestions extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Dependent
 *
 * @property int $id
 * @property int $user_id
 * @property string $relative
 * @property string $first_name
 * @property string $last_name
 * @property string|null $passport_number
 * @property int $is_alive
 * @property \Illuminate\Support\Carbon|null $date_of_birth
 * @property string|null $date_of_death
 * @property int|null $country_of_birth
 * @property int|null $state_of_birth
 * @property int|null $city_of_birth
 * @property int|null $country_of_residence
 * @property int|null $state_of_residence
 * @property int|null $city_of_residence
 * @property string|null $residence_address
 * @property string|null $phone_number
 * @property string|null $email
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\DependentCertificateChange> $certificateChanges
 * @property-read int|null $certificate_changes_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\DependentCitizenship> $citizenship
 * @property-read int|null $citizenship_count
 * @property-read \App\Models\City|null $city
 * @property-read \App\Models\City|null $cityOfBirth
 * @property-read \App\Models\City|null $cityOfResidence
 * @property-read \App\Models\Country|null $country
 * @property-read \App\Models\Country|null $countryOfBirth
 * @property-read \App\Models\Country|null $countryOfResidence
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\DependentCertificateChange> $dependentCertificateChange
 * @property-read int|null $dependent_certificate_change_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\DependentCitizenship> $dependentCitizenship
 * @property-read int|null $dependent_citizenship_count
 * @property-read string|null $show_date_of_birth
 * @property-read \App\Models\State|null $state
 * @property-read \App\Models\State|null $stateOfBirth
 * @property-read \App\Models\State|null $stateOfResidence
 * @property-read \App\Models\User|null $user
 * @method static \Database\Factories\DependentFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|Dependent newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Dependent newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Dependent query()
 * @method static \Illuminate\Database\Eloquent\Builder|Dependent whereCityOfBirth($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dependent whereCityOfResidence($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dependent whereCountryOfBirth($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dependent whereCountryOfResidence($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dependent whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dependent whereDateOfBirth($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dependent whereDateOfDeath($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dependent whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dependent whereFirstName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dependent whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dependent whereIsAlive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dependent whereLastName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dependent wherePassportNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dependent wherePhoneNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dependent whereRelative($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dependent whereResidenceAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dependent whereStateOfBirth($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dependent whereStateOfResidence($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dependent whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dependent whereUserId($value)
 * @mixin \Eloquent
 */
	class Dependent extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\DependentCertificateChange
 *
 * @property int $id
 * @property int $user_id
 * @property int $dependent_id
 * @property string $type
 * @property string|null $change_at
 * @property string|null $old
 * @property string|null $new
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Dependent|null $dependent
 * @property-read string|null $show_change_at
 * @property-read \App\Models\User|null $user
 * @method static \Database\Factories\DependentCertificateChangeFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCertificateChange newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCertificateChange newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCertificateChange query()
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCertificateChange whereChangeAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCertificateChange whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCertificateChange whereDependentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCertificateChange whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCertificateChange whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCertificateChange whereNew($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCertificateChange whereOld($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCertificateChange whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCertificateChange whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCertificateChange whereUserId($value)
 * @mixin \Eloquent
 */
	class DependentCertificateChange extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\DependentCitizenship
 *
 * @property int $id
 * @property int $dependent_id
 * @property int|null $country_id
 * @property string|null $start_date
 * @property string|null $end_date
 * @property int|null $user_id
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Country|null $country
 * @property-read \App\Models\Dependent|null $dependent
 * @property-read string|null $show_end_date
 * @property-read string|null $show_start_date
 * @property-read \App\Models\User|null $user
 * @method static \Database\Factories\DependentCitizenshipFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCitizenship newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCitizenship newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCitizenship query()
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCitizenship whereCountryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCitizenship whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCitizenship whereDependentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCitizenship whereEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCitizenship whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCitizenship whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCitizenship whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCitizenship whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCitizenship whereUserId($value)
 * @mixin \Eloquent
 */
	class DependentCitizenship extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Description
 *
 * @property int $id
 * @property string $description
 * @property int $related_id
 * @property string $related_type
 * @property int $creator_id
 * @property int $related_user_id
 * @property int|null $apply_id
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activities
 * @property-read int|null $activities_count
 * @property-read \App\Models\User|null $creator
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent $descriptionable
 * @property-read \App\Models\Lineup|null $importantDates
 * @method static Builder|Description newModelQuery()
 * @method static Builder|Description newQuery()
 * @method static Builder|Description query()
 * @method static Builder|Description whereApplyId($value)
 * @method static Builder|Description whereCreatedAt($value)
 * @method static Builder|Description whereCreatorId($value)
 * @method static Builder|Description whereDescription($value)
 * @method static Builder|Description whereId($value)
 * @method static Builder|Description whereRelatedId($value)
 * @method static Builder|Description whereRelatedType($value)
 * @method static Builder|Description whereRelatedUserId($value)
 * @method static Builder|Description whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class Description extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\DiscountCode
 *
 * @property int $id
 * @property string $code
 * @property string $price
 * @property int|null $is_used
 * @method static \Database\Factories\DiscountCodeFactory factory(...$parameters)
 * @method static Builder|DiscountCode newModelQuery()
 * @method static Builder|DiscountCode newQuery()
 * @method static Builder|DiscountCode query()
 * @method static Builder|DiscountCode whereCode($value)
 * @method static Builder|DiscountCode whereId($value)
 * @method static Builder|DiscountCode whereIsUsed($value)
 * @method static Builder|DiscountCode wherePrice($value)
 * @mixin \Eloquent
 */
	class DiscountCode extends \Eloquent {}
}

namespace App\Models{
/**
 * Class Document
 * This is the model class for table "documents"
 *
 * @property int                        $id
 * @property string|null                $name
 * @property string|null                $en_name
 * @property string                     $type
 * @property string|null                $mimes
 * @property int|null                   $max_size
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @property-read Media|null            $media
 * @property-read Collection|Media[]    $medias
 * @property-read int|null              $medias_count
 * @property-read string|null           $full_name
 * @method static Builder|Document newModelQuery()
 * @method static Builder|Document newQuery()
 * @method static Builder|Document query()
 * @method static Builder|Document whereEnName($value)
 * @method static Builder|Document whereId($value)
 * @method static Builder|Document whereMaxSize($value)
 * @method static Builder|Document whereMimes($value)
 * @method static Builder|Document whereName($value)
 * @method static Builder|Document whereType($value)
 * @property int|null $category_id
 * @property int|null $need_confirm_by_user
 * @property int|null $is_for_user
 * @property int|null $new_document_id
 * @property string|null $description
 * @property-read \App\Models\Category|null $category
 * @property-read string $doc_full_name
 * @property-read Collection<int, \App\Models\UserMedia> $user_medias
 * @property-read int|null $user_medias_count
 * @property-read Collection<int, \App\Models\Visa> $visaDocument
 * @property-read int|null $visa_document_count
 * @property-read Collection<int, \App\Models\Visa> $visas
 * @property-read int|null $visas_count
 * @method static \Database\Factories\DocumentFactory factory(...$parameters)
 * @method static Builder|Document whereCategoryId($value)
 * @method static Builder|Document whereDescription($value)
 * @method static Builder|Document whereIsForUser($value)
 * @method static Builder|Document whereNeedConfirmByUser($value)
 * @method static Builder|Document whereNewDocumentId($value)
 * @mixin Eloquent
 */
	class Document extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\EOI
 *
 * @property int $id
 * @property int $user_id
 * @property int $apply_id
 * @property string $eoi_update_date
 * @property string|null $description
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder|EOI newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|EOI newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|EOI query()
 * @method static \Illuminate\Database\Eloquent\Builder|EOI whereApplyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI whereEoiUpdateDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI whereUserId($value)
 * @mixin \Eloquent
 */
	class EOI extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\EOI_Invitation
 *
 * @property int $id
 * @property int $user_id
 * @property int|null $operator_id
 * @property int $apply_id
 * @property string|null $eoi_update_date
 * @property string|null $description_eoi
 * @property string|null $description_invitation
 * @property string|null $date_initial_invitation
 * @property string|null $eoi_file
 * @property string|null $eoi_point_file
 * @property string|null $date_received
 * @property string|null $course_code
 * @property int|null $state_id
 * @property int|null $pure_score
 * @property string|null $subclass
 * @property string $status
 * @property int|null $parent_id
 * @property string|null $username
 * @property string|null $password
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, EOI_Invitation> $eoiUpdateHistory
 * @property-read int|null $eoi_update_history_count
 * @property-read \App\Models\State|null $state
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation query()
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation whereApplyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation whereCourseCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation whereDateInitialInvitation($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation whereDateReceived($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation whereDescriptionEoi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation whereDescriptionInvitation($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation whereEoiFile($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation whereEoiPointFile($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation whereEoiUpdateDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation whereOperatorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation whereParentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation wherePureScore($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation whereStateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation whereSubclass($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation whereUsername($value)
 * @mixin \Eloquent
 */
	class EOI_Invitation extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Education
 *
 * @property int $id
 * @property int $user_id
 * @property string $type
 * @property string|null $name
 * @property int|null $university_section
 * @property int|null $country_id
 * @property int|null $state_id
 * @property int|null $city_id
 * @property string|null $from_date
 * @property string|null $to_date
 * @property int|null $is_until_now
 * @property string|null $address
 * @property float|null $average
 * @property string|null $field
 * @property string|null $campus_name
 * @property string|null $degree_type
 * @property string $status
 * @property string|null $reject_note
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property-read \App\Models\City|null $city
 * @property-read \App\Models\Country|null $country
 * @property-read mixed $show_from_date
 * @property-read mixed $show_to_date
 * @property-read \App\Models\State|null $state
 * @property-read \App\Models\User|null $user
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserMedia> $userMedias
 * @property-read int|null $user_medias_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserMediaArchive> $userMediasArchive
 * @property-read int|null $user_medias_archive_count
 * @method static \Database\Factories\EducationFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|Education newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Education newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Education query()
 * @method static \Illuminate\Database\Eloquent\Builder|Education whereAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Education whereAverage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Education whereCampusName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Education whereCityId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Education whereCountryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Education whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Education whereDegreeType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Education whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Education whereField($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Education whereFromDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Education whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Education whereIsUntilNow($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Education whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Education whereRejectNote($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Education whereStateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Education whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Education whereToDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Education whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Education whereUniversitySection($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Education whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Education whereUserId($value)
 * @mixin \Eloquent
 */
	class Education extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Error
 *
 * @property int $id
 * @property string|null $name
 * @property string|null $en_name
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activities
 * @property-read int|null $activities_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Form> $forms
 * @property-read int|null $forms_count
 * @property-read string $full_name
 * @method static \Database\Factories\ErrorFactory factory(...$parameters)
 * @method static Builder|Error newModelQuery()
 * @method static Builder|Error newQuery()
 * @method static Builder|Error query()
 * @method static Builder|Error whereEnName($value)
 * @method static Builder|Error whereId($value)
 * @method static Builder|Error whereName($value)
 * @mixin \Eloquent
 */
	class Error extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\EvaluatorFee
 *
 * @property int                           $id
 * @property int                           $apply_id
 * @property int                           $user_id
 * @property int                           $visa_id
 * @property string                        $payment_type
 * @property string                        $payer_type
 * @property string                        $unit
 * @property int                           $price
 * @property string                        $description
 * @property string                        $payment_step
 * @property string                        $status
 * @property mixed|null                    $paid_and_receipt_date
 * @property string|null                   $paid_and_receipt_path
 * @property mixed|null                    $invoice_and_receipt_date
 * @property string|null                   $invoice_and_receipt_path
 * @property Carbon|null                   $created_at
 * @property Carbon|null                   $updated_at
 * @property-read Collection|Activity[]    $activities
 * @property-read int|null                 $activities_count
 * @property-read Apply                    $apply
 * @property-read UrlGenerator|string|null $invoice_and_receipt_url
 * @property-read UrlGenerator|string|null $paid_and_receipt_url
 * @property-read string|null              $show_created_at
 * @property-read string|null              $show_invoice_and_receipt_date
 * @property-read string|null              $show_paid_and_receipt_date
 * @property-read string                   $show_price
 * @property-read array|string|null        $show_unit
 * @property-read string|null              $show_updated_at
 * @property-read array|string|null        $status_fa
 * @property-read User                     $user
 * @property-read Visa                     $visa
 * @method static Builder|EvaluatorFee newModelQuery()
 * @method static Builder|EvaluatorFee newQuery()
 * @method static Builder|EvaluatorFee query()
 * @method static Builder|EvaluatorFee whereApplyId($value)
 * @method static Builder|EvaluatorFee whereCreatedAt($value)
 * @method static Builder|EvaluatorFee whereDescription($value)
 * @method static Builder|EvaluatorFee whereId($value)
 * @method static Builder|EvaluatorFee whereInvoiceAndReceiptDate($value)
 * @method static Builder|EvaluatorFee whereInvoiceAndReceiptPath($value)
 * @method static Builder|EvaluatorFee wherePaidAndReceiptDate($value)
 * @method static Builder|EvaluatorFee wherePaidAndReceiptPath($value)
 * @method static Builder|EvaluatorFee wherePayerType($value)
 * @method static Builder|EvaluatorFee wherePaymentStep($value)
 * @method static Builder|EvaluatorFee wherePaymentType($value)
 * @method static Builder|EvaluatorFee wherePrice($value)
 * @method static Builder|EvaluatorFee whereStatus($value)
 * @method static Builder|EvaluatorFee whereUnit($value)
 * @method static Builder|EvaluatorFee whereUpdatedAt($value)
 * @method static Builder|EvaluatorFee whereUserId($value)
 * @method static Builder|EvaluatorFee whereVisaId($value)
 * @property int $audit_agent_id
 * @property int $hourly_price
 * @property int|null $work_time_minutes
 * @property-read \App\Models\User|null $auditAgent
 * @property-read array|string|null $status_list
 * @method static Builder|EvaluatorFee whereAuditAgentId($value)
 * @method static Builder|EvaluatorFee whereHourlyPrice($value)
 * @method static Builder|EvaluatorFee whereWorkTimeMinutes($value)
 * @mixin Eloquent
 */
	class EvaluatorFee extends \Eloquent {}
}

namespace App\Models{
/**
 * Class EvaluatorFeeLog
 * This is the model class for table "evaluator_fee_log"
 *
 * @property int                           $id
 * @property int                           $evaluator_fee_id
 * @property string                        $status
 * @property mixed|null                    $date
 * @property string|null                   $description
 * @property string|null                   $link
 * @property int|null                      $creator_id
 * @property Carbon|null                   $created_at
 * @property Carbon|null                   $updated_at
 * @property-read Collection|Activity[]    $activities
 * @property-read int|null                 $activities_count
 * @property-read User|null                $creator
 * @property-read string|null              $show_created_at
 * @property-read string|null              $show_date
 * @property-read string|null              $show_updated_at
 * @property-read array|string|null        $status_fa
 * @property-read UrlGenerator|string|null $url
 * @property-read EvaluatorFee              $evaluatorFee
 * @method static Builder|EvaluatorFeeLog newModelQuery()
 * @method static Builder|EvaluatorFeeLog newQuery()
 * @method static Builder|EvaluatorFeeLog query()
 * @method static Builder|EvaluatorFeeLog whereCreatedAt($value)
 * @method static Builder|EvaluatorFeeLog whereCreatorId($value)
 * @method static Builder|EvaluatorFeeLog whereDate($value)
 * @method static Builder|EvaluatorFeeLog whereDescription($value)
 * @method static Builder|EvaluatorFeeLog whereId($value)
 * @method static Builder|EvaluatorFeeLog whereInstallmentId($value)
 * @method static Builder|EvaluatorFeeLog whereLink($value)
 * @method static Builder|EvaluatorFeeLog whereStatus($value)
 * @method static Builder|EvaluatorFeeLog whereUpdatedAt($value)
 * @method static Builder|EvaluatorFeeLog whereEvaluatorFeeId($value)
 * @mixin Eloquent
 */
	class EvaluatorFeeLog extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Event
 *
 * @property int $id
 * @property int|null $user_id_created users.id created
 * @property int|null $visa_id visa id
 * @property int|null $label_id label id
 * @property int $is_for_visa if only for visa == 1 else == 0
 * @property int $is_active check event is active or not
 * @property string|null $name the name of event
 * @property string|null $description details of event | description
 * @property string|null $start_date start date event
 * @property string|null $start_date_jalali start date event jalali
 * @property string|null $end_date end date event
 * @property string|null $end_date_jalali end date event jalali
 * @property string|null $day days comment like monday to friday ...
 * @property string|null $start_time_ir IR start time
 * @property string|null $end_time_ir IR End time
 * @property string|null $start_time_aud AUD start time
 * @property string|null $end_time_aud AUD End time
 * @property string|null $link event link or meet link or ...
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activities
 * @property-read int|null $activities_count
 * @property-read string|null $show_created_at
 * @property-read string|null $show_updated_at
 * @method static \Database\Factories\EventFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|Event newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Event newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Event query()
 * @method static \Illuminate\Database\Eloquent\Builder|Event whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Event whereDay($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Event whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Event whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Event whereEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Event whereEndDateJalali($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Event whereEndTimeAud($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Event whereEndTimeIr($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Event whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Event whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Event whereIsForVisa($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Event whereLabelId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Event whereLink($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Event whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Event whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Event whereStartDateJalali($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Event whereStartTimeAud($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Event whereStartTimeIr($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Event whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Event whereUserIdCreated($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Event whereVisaId($value)
 */
	class Event extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\FamilyJoinRequest
 *
 * @property int $id
 * @property int $user_id
 * @property string $type
 * @property int|null $related_user_id
 * @property string $relation_type
 * @property string|null $national_code
 * @property string|null $first_name
 * @property string|null $last_name
 * @property string|null $gender
 * @property string $status
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $relatedUser
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder|FamilyJoinRequest newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|FamilyJoinRequest newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|FamilyJoinRequest query()
 * @method static \Illuminate\Database\Eloquent\Builder|FamilyJoinRequest whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FamilyJoinRequest whereFirstName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FamilyJoinRequest whereGender($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FamilyJoinRequest whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FamilyJoinRequest whereLastName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FamilyJoinRequest whereNationalCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FamilyJoinRequest whereRelatedUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FamilyJoinRequest whereRelationType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FamilyJoinRequest whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FamilyJoinRequest whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FamilyJoinRequest whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FamilyJoinRequest whereUserId($value)
 * @mixin \Eloquent
 */
	class FamilyJoinRequest extends \Eloquent {}
}

namespace App\Models{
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
	class FileNote extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Form
 *
 * @property int $id
 * @property string|null $type
 * @property string|null $label
 * @property string|null $en_label
 * @property string|null $content
 * @property string|null $en_content
 * @property string|null $en_text_md5
 * @property string|null $en_hash_md5
 * @property mixed|null $options
 * @property mixed|null $form_field
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activities
 * @property-read int|null $activities_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Error> $errors
 * @property-read int|null $errors_count
 * @property-read mixed $form_field_json
 * @property-read mixed $full_content
 * @property-read mixed $full_label
 * @property-read mixed $options_json
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Structure> $structureAdmin
 * @property-read int|null $structure_admin_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Structure> $structureClients
 * @property-read int|null $structure_clients_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Structure> $structures
 * @property-read int|null $structures_count
 * @method static Builder|Form newModelQuery()
 * @method static Builder|Form newQuery()
 * @method static Builder|Form query()
 * @method static Builder|Form whereContent($value)
 * @method static Builder|Form whereEnContent($value)
 * @method static Builder|Form whereEnHashMd5($value)
 * @method static Builder|Form whereEnLabel($value)
 * @method static Builder|Form whereEnTextMd5($value)
 * @method static Builder|Form whereFormField($value)
 * @method static Builder|Form whereId($value)
 * @method static Builder|Form whereLabel($value)
 * @method static Builder|Form whereOptions($value)
 * @method static Builder|Form whereType($value)
 * @mixin \Eloquent
 */
	class Form extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Gap
 *
 * @property int $id
 * @property int $user_id
 * @property string|null $title
 * @property string|null $from_date
 * @property string|null $to_date
 * @property int|null $is_until_now
 * @property string|null $description
 * @property string|null $status
 * @property string|null $reject_note
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $show_from_date
 * @property-read mixed $show_to_date
 * @property-read \App\Models\User|null $user
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserMedia> $userMedias
 * @property-read int|null $user_medias_count
 * @method static \Database\Factories\GapFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|Gap newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Gap newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Gap query()
 * @method static \Illuminate\Database\Eloquent\Builder|Gap whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Gap whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Gap whereFromDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Gap whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Gap whereIsUntilNow($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Gap whereRejectNote($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Gap whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Gap whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Gap whereToDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Gap whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Gap whereUserId($value)
 * @mixin \Eloquent
 */
	class Gap extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Group
 *
 * @property int $id
 * @property string|null $image
 * @property string|null $name
 * @property string|null $en_name
 * @property string|null $abbreviation
 * @property-read Collection<int, Activity> $activities
 * @property-read int|null $activities_count
 * @property-read Collection<int, \App\Models\Apply> $apply
 * @property-read int|null $apply_count
 * @property-read \Illuminate\Contracts\Routing\UrlGenerator|string $image_url
 * @property-read Collection<int, \App\Models\Structure> $structureAdmins
 * @property-read int|null $structure_admins_count
 * @property-read Collection<int, \App\Models\Structure> $structureClients
 * @property-read int|null $structure_clients_count
 * @property-read Collection<int, \App\Models\Structure> $structures
 * @property-read int|null $structures_count
 * @property-read Collection<int, \App\Models\Visa> $visas
 * @property-read int|null $visas_count
 * @method static \Database\Factories\GroupFactory factory(...$parameters)
 * @method static Builder|Group newModelQuery()
 * @method static Builder|Group newQuery()
 * @method static Builder|Group query()
 * @method static Builder|Group whereAbbreviation($value)
 * @method static Builder|Group whereEnName($value)
 * @method static Builder|Group whereId($value)
 * @method static Builder|Group whereImage($value)
 * @method static Builder|Group whereName($value)
 * @mixin Eloquent
 */
	class Group extends \Eloquent {}
}

namespace App\Models{
/**
 * Class Installment
 * This is the model class for table "installments"
 *
 * @property int                              $id
 * @property int|null                         $apply_id
 * @property int                              $user_id
 * @property int|null                         $visa_id
 * @property string|null                      $title
 * @property string                           $unit
 * @property int                              $price
 * @property string|null                      $description
 * @property int                              $gst_percentage
 * @property string|null                      $payment_step
 * @property string|null                      $invoice_step
 * @property string                           $status
 * @property string|null                      $reminder_date
 * @property Carbon|null                      $created_at
 * @property Carbon|null                      $updated_at
 * @property-read Collection|Activity[]       $activities
 * @property-read int|null                    $activities_count
 * @property-read string|null                 $reminder_date_show
 * @property-read string|null                 $show_created_at
 * @property-read string                      $show_price
 * @property-read string|null                 $show_updated_at
 * @property-read array|string|null           $status_fa
 * @property-read array|string|null           $unit_fa
 * @property-read Collection|InstallmentLog[] $installmentLogs
 * @property-read int|null                    $installment_logs_count
 * @property-read User                        $user
 * @property-read Visa|null                   $visa
 * @method static Builder|Installment newModelQuery()
 * @method static Builder|Installment newQuery()
 * @method static Builder|Installment query()
 * @method static Builder|Installment whereApplyId($value)
 * @method static Builder|Installment whereCreatedAt($value)
 * @method static Builder|Installment whereDescription($value)
 * @method static Builder|Installment whereGstPercentage($value)
 * @method static Builder|Installment whereId($value)
 * @method static Builder|Installment whereInvoiceStep($value)
 * @method static Builder|Installment wherePaymentStep($value)
 * @method static Builder|Installment wherePrice($value)
 * @method static Builder|Installment whereReminderDate($value)
 * @method static Builder|Installment whereStatus($value)
 * @method static Builder|Installment whereTitle($value)
 * @method static Builder|Installment whereUnit($value)
 * @method static Builder|Installment whereUpdatedAt($value)
 * @method static Builder|Installment whereUserId($value)
 * @method static Builder|Installment whereVisaId($value)
 * @property int|null $category_id
 * @property string|null $label
 * @property int|null $sort
 * @property string|null $stopped_by_finance
 * @property int|null $received_on_whatsapp
 * @property-read \App\Models\Apply|null $apply
 * @property-read \App\Models\Category|null $category
 * @property-read string|null $category_type
 * @property-read string|null $full_name
 * @property-read string|null $show_price_with_percent
 * @property-read array|string|null $show_status
 * @property-read array|string|null $show_unit
 * @property-read array|string|null $status_list
 * @property-read Collection<int, \App\Models\InstallmentBankCheque> $installmentBankCheque
 * @property-read int|null $installment_bank_cheque_count
 * @property-read Collection<int, \App\Models\InstallmentCash> $installmentCash
 * @property-read int|null $installment_cash_count
 * @property-read Collection<int, \App\Models\InstallmentDepositToBank> $installmentDepositToBank
 * @property-read int|null $installment_deposit_to_bank_count
 * @method static Builder|Installment whereCategoryId($value)
 * @method static Builder|Installment whereLabel($value)
 * @method static Builder|Installment whereReceivedOnWhatsapp($value)
 * @method static Builder|Installment whereSort($value)
 * @method static Builder|Installment whereStoppedByFinance($value)
 * @mixin Eloquent
 */
	class Installment extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\InstallmentBankCheque
 *
 * @property int $id
 * @property int $installment_id
 * @property int $bank_account_id
 * @property int|null $issued_user_id صادره در وجه
 * @property string|null $cheque_number
 * @property string|null $due_date تاریخ سررسید چک
 * @property string|null $receive_date تاریخ دریافت چک
 * @property string|null $receipt_date تاریخ وصول چک
 * @property int|null $amount مبلغ چک
 * @property string|null $description توضیحات
 * @property string|null $status check_passed: وصول شد ,
 * check_received: دریافت شد ,
 * check_returned: عودت داده شد ,
 * check_bounced: برگشت خورد ,
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\BankAccount|null $bankAccount
 * @property-read string|null $show_created_at
 * @property-read string|null $show_created_at_jalali
 * @property-read string|null $show_updated_at
 * @property-read \App\Models\Installment|null $installment
 * @property-read \App\Models\User|null $issuedUser
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentBankCheque newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentBankCheque newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentBankCheque query()
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentBankCheque whereAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentBankCheque whereBankAccountId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentBankCheque whereChequeNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentBankCheque whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentBankCheque whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentBankCheque whereDueDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentBankCheque whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentBankCheque whereInstallmentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentBankCheque whereIssuedUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentBankCheque whereReceiptDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentBankCheque whereReceiveDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentBankCheque whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentBankCheque whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class InstallmentBankCheque extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\InstallmentCash
 *
 * @property int $id
 * @property int $installment_id
 * @property int $recipient_user_id
 * @property string|null $receive_jalali_date تاریخ دریافت شمسی
 * @property string|null $receive_miladi_date تاریخ دریافت میلادی
 * @property string|null $amount_unit_receive نوع پول دریافتی
 * @property int|null $amount_dollar مبلغ دلاری دریافت شده
 * @property int|null $amount_dollar_aud مبلغ معادل دلار استرالیا
 * @property int|null $amount_rial مبلغ ریالی دریافت شده
 * @property string|null $description توضیحات
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $show_receive_miladi_date
 * @property-read \App\Models\Installment|null $installment
 * @property-read \App\Models\User|null $recipientUser
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentCash newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentCash newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentCash query()
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentCash whereAmountDollar($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentCash whereAmountDollarAud($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentCash whereAmountRial($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentCash whereAmountUnitReceive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentCash whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentCash whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentCash whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentCash whereInstallmentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentCash whereReceiveJalaliDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentCash whereReceiveMiladiDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentCash whereRecipientUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentCash whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class InstallmentCash extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\InstallmentDepositToBank
 *
 * @property int $id
 * @property int $installment_id
 * @property int $bank_account_id
 * @property string|null $date_of_deposit_jalali تاریخ واریز شمسی
 * @property string|null $date_of_deposit تاریخ واریز میلادی
 * @property int|null $amount مبلغ واریز شده
 * @property int|null $amount_dollar مبلغ واریز شده (دلاری)
 * @property string|null $unit
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\BankAccount|null $bankAccount
 * @property-read mixed $date_of_deposit_jalali_numeric
 * @property-read mixed $show_date_of_deposit
 * @property-read \App\Models\Installment|null $installment
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentDepositToBank newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentDepositToBank newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentDepositToBank query()
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentDepositToBank whereAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentDepositToBank whereAmountDollar($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentDepositToBank whereBankAccountId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentDepositToBank whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentDepositToBank whereDateOfDeposit($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentDepositToBank whereDateOfDepositJalali($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentDepositToBank whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentDepositToBank whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentDepositToBank whereInstallmentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentDepositToBank whereUnit($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentDepositToBank whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class InstallmentDepositToBank extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\InstallmentLabels
 *
 * @property int $id
 * @property string|null $title
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentLabels newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentLabels newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentLabels query()
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentLabels whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentLabels whereTitle($value)
 * @mixin \Eloquent
 */
	class InstallmentLabels extends \Eloquent {}
}

namespace App\Models{
/**
 * Class InstallmentLog
 * This is the model class for table "installment_log"
 *
 * @property int                           $id
 * @property int                           $installment_id
 * @property string                        $status
 * @property mixed|null                    $date
 * @property string|null                   $description
 * @property string|null                   $link
 * @property int|null                      $creator_id
 * @property Carbon|null                   $created_at
 * @property Carbon|null                   $updated_at
 * @property-read Collection|Activity[]    $activities
 * @property-read int|null                 $activities_count
 * @property-read User|null                $creator
 * @property-read string|null              $show_created_at
 * @property-read string|null              $show_date
 * @property-read string|null              $show_updated_at
 * @property-read array|string|null        $status_fa
 * @property-read UrlGenerator|string|null $url
 * @property-read Installment              $installment
 * @method static Builder|InstallmentLog newModelQuery()
 * @method static Builder|InstallmentLog newQuery()
 * @method static Builder|InstallmentLog query()
 * @method static Builder|InstallmentLog whereCreatedAt($value)
 * @method static Builder|InstallmentLog whereCreatorId($value)
 * @method static Builder|InstallmentLog whereDate($value)
 * @method static Builder|InstallmentLog whereDescription($value)
 * @method static Builder|InstallmentLog whereId($value)
 * @method static Builder|InstallmentLog whereInstallmentId($value)
 * @method static Builder|InstallmentLog whereLink($value)
 * @method static Builder|InstallmentLog whereStatus($value)
 * @method static Builder|InstallmentLog whereUpdatedAt($value)
 * @property string|null $date_jalali
 * @property string|null $done_date
 * @method static Builder|InstallmentLog whereDateJalali($value)
 * @method static Builder|InstallmentLog whereDoneDate($value)
 * @mixin Eloquent
 */
	class InstallmentLog extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Institute
 *
 * @property int $id
 * @property int|null $country_id
 * @property int|null $state_id
 * @property int|null $city_id
 * @property string|null $contact_person_firstname
 * @property string|null $contact_person_lastname
 * @property string|null $contact_person_email
 * @property string|null $contact_person_phone
 * @property string|null $name
 * @property string|null $code
 * @property float|null $latitude
 * @property string|null $longitude
 * @property string|null $type
 * @property string|null $site_address
 * @property string|null $world_rank
 * @property string|null $country_rank
 * @property string|null $iran_rank
 * @property string|null $rank_link
 * @property string|null $campuses
 * @property string|null $facility
 * @property string|null $bachelor_average_tuition_description
 * @property string|null $master_average_tuition
 * @property string|null $master_average_tuition_description
 * @property string|null $number_of_students
 * @property string|null $number_of_int_students
 * @property string|null $founded
 * @property string|null $description
 * @property int|null $create_user_id
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property string|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activities
 * @property-read int|null $activities_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Admission> $admission
 * @property-read int|null $admission_count
 * @property-read \App\Models\City|null $city
 * @property-read \App\Models\Country|null $country
 * @property-read \App\Models\State|null $state
 * @method static \Database\Factories\InstituteFactory factory(...$parameters)
 * @method static Builder|Institute newModelQuery()
 * @method static Builder|Institute newQuery()
 * @method static Builder|Institute query()
 * @method static Builder|Institute whereBachelorAverageTuitionDescription($value)
 * @method static Builder|Institute whereCampuses($value)
 * @method static Builder|Institute whereCityId($value)
 * @method static Builder|Institute whereCode($value)
 * @method static Builder|Institute whereContactPersonEmail($value)
 * @method static Builder|Institute whereContactPersonFirstname($value)
 * @method static Builder|Institute whereContactPersonLastname($value)
 * @method static Builder|Institute whereContactPersonPhone($value)
 * @method static Builder|Institute whereCountryId($value)
 * @method static Builder|Institute whereCountryRank($value)
 * @method static Builder|Institute whereCreateUserId($value)
 * @method static Builder|Institute whereCreatedAt($value)
 * @method static Builder|Institute whereDeletedAt($value)
 * @method static Builder|Institute whereDescription($value)
 * @method static Builder|Institute whereFacility($value)
 * @method static Builder|Institute whereFounded($value)
 * @method static Builder|Institute whereId($value)
 * @method static Builder|Institute whereIranRank($value)
 * @method static Builder|Institute whereLatitude($value)
 * @method static Builder|Institute whereLongitude($value)
 * @method static Builder|Institute whereMasterAverageTuition($value)
 * @method static Builder|Institute whereMasterAverageTuitionDescription($value)
 * @method static Builder|Institute whereName($value)
 * @method static Builder|Institute whereNumberOfIntStudents($value)
 * @method static Builder|Institute whereNumberOfStudents($value)
 * @method static Builder|Institute whereRankLink($value)
 * @method static Builder|Institute whereSiteAddress($value)
 * @method static Builder|Institute whereStateId($value)
 * @method static Builder|Institute whereType($value)
 * @method static Builder|Institute whereUpdatedAt($value)
 * @method static Builder|Institute whereWorldRank($value)
 * @mixin \Eloquent
 */
	class Institute extends \Eloquent {}
}

namespace App\Models{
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
	class Introduction extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\IntroductionReward
 *
 * @property int $id
 * @property int|null $wallet نقد
 * @property string|null $wallet_unit
 * @property int|null $credit اعتبار / کد تخفیف
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activities
 * @property-read int|null $activities_count
 * @property-read mixed $title
 * @method static \Illuminate\Database\Eloquent\Builder|IntroductionReward newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|IntroductionReward newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|IntroductionReward onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|IntroductionReward query()
 * @method static \Illuminate\Database\Eloquent\Builder|IntroductionReward whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|IntroductionReward whereCredit($value)
 * @method static \Illuminate\Database\Eloquent\Builder|IntroductionReward whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|IntroductionReward whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|IntroductionReward whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|IntroductionReward whereWallet($value)
 * @method static \Illuminate\Database\Eloquent\Builder|IntroductionReward whereWalletUnit($value)
 * @method static \Illuminate\Database\Eloquent\Builder|IntroductionReward withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|IntroductionReward withoutTrashed()
 * @mixin \Eloquent
 */
	class IntroductionReward extends \Eloquent {}
}

namespace App\Models{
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
	class Invitation extends \Eloquent {}
}

namespace App\Models{
/**
 * Class Item
 * This is the model class for table "items"
 *
 * @property string|null                                       $itemable_type
 * @property int|null                                          $itemable_id
 * @property int|null                                          $parent_id
 * @property string                                            $name
 * @property string                                            $type
 * @property array|null                                        $enum
 * @property string|null                                       $description
 * @property string|null                                       $link
 * @property int                                               $more_info
 * @property int                                               $position
 * @property string                                            $for
 * @property Carbon|null                                       $created_at
 * @property Carbon|null                                       $updated_at
 * @property-read Collection|Activity[]                        $activities
 * @property-read int|null                                     $activities_count
 * @property-read Collection|Item[]                            $children
 * @property-read int|null                                     $children_count
 * @property-read array|string|null                            $for_name
 * @property-read \Illuminate\Database\Eloquent\Model|Eloquent $itemable
 * @property-read Item|null                                    $parent
 * @property-read UserItem|null                                $userItem
 * @method static Builder|Item newModelQuery()
 * @method static Builder|Item newQuery()
 * @method static Builder|Item query()
 * @method static Builder|Item whereCreatedAt($value)
 * @method static Builder|Item whereDescription($value)
 * @method static Builder|Item whereEnum($value)
 * @method static Builder|Item whereFor($value)
 * @method static Builder|Item whereId($value)
 * @method static Builder|Item whereItemableId($value)
 * @method static Builder|Item whereItemableType($value)
 * @method static Builder|Item whereLink($value)
 * @method static Builder|Item whereMoreInfo($value)
 * @method static Builder|Item whereName($value)
 * @method static Builder|Item whereParentId($value)
 * @method static Builder|Item wherePosition($value)
 * @method static Builder|Item whereType($value)
 * @method static Builder|Item whereUpdatedAt($value)
 * @property int $id
 * @property string|null $en_name
 * @property-read string $full_name
 * @property-read \App\Models\Visa|null $visa
 * @method static Builder|Item whereEnName($value)
 * @mixin Eloquent
 */
	class Item extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\JobCode
 *
 * @property int $id
 * @property string $code
 * @property string $name
 * @method static \Database\Factories\JobCodeFactory factory(...$parameters)
 * @method static Builder|JobCode newModelQuery()
 * @method static Builder|JobCode newQuery()
 * @method static Builder|JobCode query()
 * @method static Builder|JobCode whereCode($value)
 * @method static Builder|JobCode whereId($value)
 * @method static Builder|JobCode whereName($value)
 * @mixin \Eloquent
 */
	class JobCode extends \Eloquent {}
}

namespace App\Models{
/**
 * Class Label
 * This is the model class for table "labels"
 *
 * @property int                        $id
 * @property int                        $visa_id
 * @property string                     $name
 * @property string                     $bg_color
 * @property int                        $position
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @property-read mixed                 $full_name
 * @property-read mixed                 $text_color
 * @property-read Visa                  $visa
 * @method static Builder|Label newModelQuery()
 * @method static Builder|Label newQuery()
 * @method static Builder|Label query()
 * @method static Builder|Label whereBgColor($value)
 * @method static Builder|Label whereId($value)
 * @method static Builder|Label whereName($value)
 * @method static Builder|Label wherePosition($value)
 * @method static Builder|Label whereVisaId($value)
 * @property string|null $en_name
 * @property int|null $parent_id
 * @property int|null $step_duration
 * @property int|null $show_for_client
 * @property-read Collection<int, \App\Models\Apply> $apply
 * @property-read int|null $apply_count
 * @property-read Collection<int, \App\Models\ApplyLabelDuration> $applyLabelDuration
 * @property-read int|null $apply_label_duration_count
 * @property-read mixed $auto_text_color
 * @method static \Database\Factories\LabelFactory factory(...$parameters)
 * @method static Builder|Label whereEnName($value)
 * @method static Builder|Label whereParentId($value)
 * @method static Builder|Label whereShowForClient($value)
 * @method static Builder|Label whereStepDuration($value)
 * @method static Builder|Label whereTextColor($value)
 * @mixin Eloquent
 */
	class Label extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\LanguageCertificate
 *
 * @property int $id
 * @property int $user_id
 * @property string $type
 * @property string|null $exam_reference_number
 * @property float|null $overall
 * @property float|null $reading
 * @property float|null $writing
 * @property float|null $listening
 * @property float|null $speaking
 * @property string $status
 * @property string|null $reject_note
 * @property string|null $get_certificate_at
 * @property string|null $certificate_expired_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property-read mixed $show_certificate_expired_at
 * @property-read mixed $show_get_certificate_at
 * @property-read \App\Models\User|null $user
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserMedia> $userMedias
 * @property-read int|null $user_medias_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserMediaArchive> $userMediasArchive
 * @property-read int|null $user_medias_archive_count
 * @method static \Database\Factories\LanguageCertificateFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|LanguageCertificate newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|LanguageCertificate newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|LanguageCertificate query()
 * @method static \Illuminate\Database\Eloquent\Builder|LanguageCertificate whereCertificateExpiredAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LanguageCertificate whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LanguageCertificate whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LanguageCertificate whereExamReferenceNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LanguageCertificate whereGetCertificateAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LanguageCertificate whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LanguageCertificate whereListening($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LanguageCertificate whereOverall($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LanguageCertificate whereReading($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LanguageCertificate whereRejectNote($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LanguageCertificate whereSpeaking($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LanguageCertificate whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LanguageCertificate whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LanguageCertificate whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LanguageCertificate whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LanguageCertificate whereWriting($value)
 * @mixin \Eloquent
 */
	class LanguageCertificate extends \Eloquent {}
}

namespace App\Models{
/**
 * Class Lineup
 * This is the model class for table "lineups"
 *
 * @property int                        $id
 * @property string                     $name
 * @property string|null                $en_name
 * @property int                        $is_send_alert
 * @property int|null                   $max_month
 * @property int|null                   $period_month
 * @property string|null                $title
 * @property string|null                $text
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @property-read ApplyLineup|null      $apply
 * @property-read string                $full_name
 * @method static Builder|Lineup newModelQuery()
 * @method static Builder|Lineup newQuery()
 * @method static Builder|Lineup query()
 * @method static Builder|Lineup whereEnName($value)
 * @method static Builder|Lineup whereId($value)
 * @method static Builder|Lineup whereIsSendAlert($value)
 * @method static Builder|Lineup whereMaxMonth($value)
 * @method static Builder|Lineup whereName($value)
 * @method static Builder|Lineup wherePeriodMonth($value)
 * @method static Builder|Lineup whereText($value)
 * @method static Builder|Lineup whereTitle($value)
 * @property int|null $category_id
 * @property-read Collection<int, \App\Models\Apply> $applyLineup
 * @property-read int|null $apply_lineup_count
 * @property-read \App\Models\Category|null $category
 * @property-read Collection<int, \App\Models\Visa> $visas
 * @property-read int|null $visas_count
 * @method static \Database\Factories\LineupFactory factory(...$parameters)
 * @method static Builder|Lineup whereCategoryId($value)
 * @mixin Eloquent
 */
	class Lineup extends \Eloquent {}
}

namespace App\Models{
/**
 * Class Media
 * This is the model class for table "medias"
 *
 * @property int                        $id
 * @property int|null                   $apply_id
 * @property int                        $user_id
 * @property int|null                   $visa_id
 * @property int|null                   $document_id
 * @property string|null                $path
 * @property string                     $status
 * @property string|null                $note
 * @property mixed|null                 $created_at
 * @property mixed|null                 $updated_at
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @property-read Document|null         $document
 * @property-read string                $document_name
 * @property-read string|null           $show_created_at
 * @property-read string|null           $show_updated_at
 * @property-read string|null           $url
 * @property-read User                  $user
 * @property-read Visa|null             $visa
 * @method static Builder|Media newModelQuery()
 * @method static Builder|Media newQuery()
 * @method static Builder|Media query()
 * @method static Builder|Media whereApplyId($value)
 * @method static Builder|Media whereCreatedAt($value)
 * @method static Builder|Media whereDocumentId($value)
 * @method static Builder|Media whereId($value)
 * @method static Builder|Media whereNote($value)
 * @method static Builder|Media wherePath($value)
 * @method static Builder|Media whereStatus($value)
 * @method static Builder|Media whereUpdatedAt($value)
 * @method static Builder|Media whereUserId($value)
 * @method static Builder|Media whereVisaId($value)
 * @property string|null $status_submit
 * @property string|null $admin_note
 * @property int|null $new_doc_id
 * @property int|null $new_user_id
 * @property int|null $is_for_user
 * @property string|null $relationship
 * @property int|null $expert_id
 * @property int|null $is_okey
 * @property int $is_convert
 * @property-read \App\Models\Document|null $new_document
 * @property-read \App\Models\User|null $new_user
 * @method static Builder|Media whereAdminNote($value)
 * @method static Builder|Media whereExpertId($value)
 * @method static Builder|Media whereIsConvert($value)
 * @method static Builder|Media whereIsForUser($value)
 * @method static Builder|Media whereIsOkey($value)
 * @method static Builder|Media whereNewDocId($value)
 * @method static Builder|Media whereNewUserId($value)
 * @method static Builder|Media whereRelationship($value)
 * @method static Builder|Media whereStatusSubmit($value)
 * @mixin Eloquent
 */
	class Media extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Mission
 *
 * @property int $id
 * @property string|null $name
 * @property string|null $en_name
 * @property string|null $text_md5
 * @property string|null $hash_md5
 * @property string|null $en_text_md5
 * @property string|null $en_hash_md5
 * @property string|null $description
 * @property string|null $en_description
 * @property string|null $link
 * @property int|null $old_id
 * @property int $is_head
 * @property-read Collection<int, Activity> $activities
 * @property-read int|null $activities_count
 * @property-read string $full_name
 * @property-read Collection<int, \App\Models\Structure> $structureAdmin
 * @property-read int|null $structure_admin_count
 * @property-read Collection<int, \App\Models\Structure> $structureClients
 * @property-read int|null $structure_clients_count
 * @property-read Collection<int, \App\Models\Structure> $structures
 * @property-read int|null $structures_count
 * @method static Builder|Mission newModelQuery()
 * @method static Builder|Mission newQuery()
 * @method static Builder|Mission query()
 * @method static Builder|Mission whereDescription($value)
 * @method static Builder|Mission whereEnDescription($value)
 * @method static Builder|Mission whereEnHashMd5($value)
 * @method static Builder|Mission whereEnName($value)
 * @method static Builder|Mission whereEnTextMd5($value)
 * @method static Builder|Mission whereHashMd5($value)
 * @method static Builder|Mission whereId($value)
 * @method static Builder|Mission whereIsHead($value)
 * @method static Builder|Mission whereLink($value)
 * @method static Builder|Mission whereName($value)
 * @method static Builder|Mission whereOldId($value)
 * @method static Builder|Mission whereTextMd5($value)
 * @mixin Eloquent
 */
	class Mission extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Model
 *
 * @mixin Builder
 * @mixin \Illuminate\Database\Eloquent\Builder
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @method static \Illuminate\Database\Eloquent\Builder|Model newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Model newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Model query()
 * @mixin \Eloquent
 */
	class Model extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\ModelHasRole
 *
 * @property int $role_id
 * @property string $model_type
 * @property int $model_id
 * @method static \Database\Factories\ModelHasRoleFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|ModelHasRole newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ModelHasRole newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ModelHasRole query()
 * @method static \Illuminate\Database\Eloquent\Builder|ModelHasRole whereModelId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ModelHasRole whereModelType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ModelHasRole whereRoleId($value)
 * @mixin \Eloquent
 */
	class ModelHasRole extends \Eloquent {}
}

namespace App\Models{
/**
 * Class Motivational
 * This is the model class for table "motivational"
 *
 * @property int                        $id
 * @property string                     $sentence
 * @property mixed|null                 $created_at
 * @property mixed|null                 $updated_at
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @method static Builder|Motivational newModelQuery()
 * @method static Builder|Motivational newQuery()
 * @method static Builder|Motivational query()
 * @method static Builder|Motivational whereCreatedAt($value)
 * @method static Builder|Motivational whereId($value)
 * @method static Builder|Motivational whereSentence($value)
 * @method static Builder|Motivational whereUpdatedAt($value)
 * @property string|null $en_sentence
 * @method static Builder|Motivational whereEnSentence($value)
 * @mixin Eloquent
 */
	class Motivational extends \Eloquent {}
}

namespace App\Models{
/**
 * Class Note
 * This is the model class for table "notes"
 *
 * @property int                        $id
 * @property int|null                   $apply_id
 * @property int                        $user_id
 * @property int                        $visa_id
 * @property string|null                $title
 * @property string|null                $text
 * @property mixed|null                 $date_written
 * @property string                     $for
 * @property int|null                   $expert_id
 * @property mixed|null                 $created_at
 * @property mixed|null                 $updated_at
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @property-read User|null             $expert
 * @property-read string|null           $show_created_at
 * @property-read string|null           $show_date_written
 * @property-read array|string|null     $show_for
 * @property-read string|null           $show_updated_at
 * @property-read User                  $user
 * @property-read Visa                  $visa
 * @method static Builder|Note newModelQuery()
 * @method static Builder|Note newQuery()
 * @method static Builder|Note query()
 * @method static Builder|Note whereApplyId($value)
 * @method static Builder|Note whereCreatedAt($value)
 * @method static Builder|Note whereDateWritten($value)
 * @method static Builder|Note whereExpertId($value)
 * @method static Builder|Note whereFor($value)
 * @method static Builder|Note whereId($value)
 * @method static Builder|Note whereText($value)
 * @method static Builder|Note whereTitle($value)
 * @method static Builder|Note whereUpdatedAt($value)
 * @method static Builder|Note whereUserId($value)
 * @method static Builder|Note whereVisaId($value)
 * @property int $is_seen
 * @property-read mixed $show_is_read
 * @method static Builder|Note whereIsSeen($value)
 * @mixin Eloquent
 */
	class Note extends \Eloquent {}
}

namespace App\Models{
/**
 * Class NoteBook
 * This is the model class for table "notebooks"
 *
 * @property int                        $id
 * @property int|null                   $apply_id
 * @property int                        $user_id
 * @property int                        $visa_id
 * @property string|null                $text
 * @property int|null                   $expert_id
 * @property mixed|null                 $created_at
 * @property mixed|null                 $updated_at
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @property-read User|null             $expert
 * @property-read User                  $user
 * @property-read Visa                  $visa
 * @method static Builder|NoteBook newModelQuery()
 * @method static Builder|NoteBook newQuery()
 * @method static Builder|NoteBook query()
 * @method static Builder|NoteBook whereApplyId($value)
 * @method static Builder|NoteBook whereCreatedAt($value)
 * @method static Builder|NoteBook whereExpertId($value)
 * @method static Builder|NoteBook whereId($value)
 * @method static Builder|NoteBook whereText($value)
 * @method static Builder|NoteBook whereUpdatedAt($value)
 * @method static Builder|NoteBook whereUserId($value)
 * @method static Builder|NoteBook whereVisaId($value)
 * @mixin Eloquent
 */
	class NoteBook extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\OperatorHistory
 *
 * @property int $id
 * @property int|null $operator_id
 * @property int $apply_id
 * @property int $changed_by
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|OperatorHistory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|OperatorHistory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|OperatorHistory query()
 * @method static \Illuminate\Database\Eloquent\Builder|OperatorHistory whereApplyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OperatorHistory whereChangedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OperatorHistory whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OperatorHistory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OperatorHistory whereOperatorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OperatorHistory whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class OperatorHistory extends \Eloquent {}
}

namespace App\Models{
/**
 * Class Permission
 *
 * @property int                                                    $id
 * @property string                                                 $name
 * @property string                                                 $guard_name
 * @property Carbon|null                                            $created_at
 * @property Carbon|null                                            $updated_at
 * @property-read Collection|\Spatie\Permission\Models\Permission[] $permissions
 * @property-read int|null                                          $permissions_count
 * @property-read Collection|\Spatie\Permission\Models\Role[]       $roles
 * @property-read int|null                                          $roles_count
 * @property-read Collection|User[]                                 $users
 * @property-read int|null                                          $users_count
 * @method static Builder|Permission newModelQuery()
 * @method static Builder|Permission newQuery()
 * @method static Builder|Permission permission($permissions)
 * @method static Builder|Permission query()
 * @method static Builder|Permission whereCreatedAt($value)
 * @method static Builder|Permission whereGuardName($value)
 * @method static Builder|Permission whereId($value)
 * @method static Builder|Permission whereName($value)
 * @method static Builder|Permission whereUpdatedAt($value)
 * @property string|null $description
 * @method static \Database\Factories\PermissionFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|Permission role($roles, $guard = null)
 * @method static Builder|Permission whereDescription($value)
 * @mixin Eloquent
 */
	class Permission extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\PersonalAccessToken
 *
 * @property-read \Illuminate\Database\Eloquent\Model|Eloquent $tokenable
 * @method static Builder|PersonalAccessToken newModelQuery()
 * @method static Builder|PersonalAccessToken newQuery()
 * @method static Builder|PersonalAccessToken query()
 * @property int $id
 * @property string $tokenable_type
 * @property int $tokenable_id
 * @property string $name
 * @property string $token
 * @property string|null $notification_token
 * @property array|null $abilities
 * @property string|null $last_used_ip
 * @property \Illuminate\Support\Carbon|null $last_used_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static Builder|PersonalAccessToken whereAbilities($value)
 * @method static Builder|PersonalAccessToken whereCreatedAt($value)
 * @method static Builder|PersonalAccessToken whereId($value)
 * @method static Builder|PersonalAccessToken whereLastUsedAt($value)
 * @method static Builder|PersonalAccessToken whereLastUsedIp($value)
 * @method static Builder|PersonalAccessToken whereName($value)
 * @method static Builder|PersonalAccessToken whereNotificationToken($value)
 * @method static Builder|PersonalAccessToken whereToken($value)
 * @method static Builder|PersonalAccessToken whereTokenableId($value)
 * @method static Builder|PersonalAccessToken whereTokenableType($value)
 * @method static Builder|PersonalAccessToken whereUpdatedAt($value)
 * @mixin Eloquent
 */
	class PersonalAccessToken extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Push
 *
 * @property int $id
 * @property string|null $pushdata
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|Push newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Push newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Push query()
 * @method static \Illuminate\Database\Eloquent\Builder|Push whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Push whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Push wherePushdata($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Push whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class Push extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\RepeatUserAlert
 *
 * @property int $id
 * @property int|null $user_alert_id
 * @property int|null $number
 * @property string|null $date_type
 * @property string|null $action_type
 * @property string|null $title
 * @property string|null $text
 * @property string|null $en_title
 * @property string|null $en_text
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|RepeatUserAlert newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|RepeatUserAlert newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|RepeatUserAlert query()
 * @method static \Illuminate\Database\Eloquent\Builder|RepeatUserAlert whereActionType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RepeatUserAlert whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RepeatUserAlert whereDateType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RepeatUserAlert whereEnText($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RepeatUserAlert whereEnTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RepeatUserAlert whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RepeatUserAlert whereNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RepeatUserAlert whereText($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RepeatUserAlert whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RepeatUserAlert whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RepeatUserAlert whereUserAlertId($value)
 * @mixin \Eloquent
 */
	class RepeatUserAlert extends \Eloquent {}
}

namespace App\Models{
/**
 * Class Reservation
 * This is the model class for table "reservations"
 *
 * @property int                                  $id
 * @property int|null                             $apply_id
 * @property int                                  $user_id
 * @property int                                  $visa_id
 * @property int                                  $service_id
 * @property string                               $unit
 * @property int                                  $max_amount
 * @property int|null                             $original_price
 * @property int|null                             $discount_percent
 * @property int|null                             $price_paid
 * @property string|null                          $maximum_usage_time
 * @property string                               $type
 * @property \Illuminate\Support\Carbon|null      $created_at
 * @property \Illuminate\Support\Carbon|null      $updated_at
 * @property-read Collection|Activity[]           $activities
 * @property-read int|null                        $activities_count
 * @property-read int                             $days_left
 * @property-read string|null                     $show_created_at
 * @property-read string|null                     $show_updated_at
 * @property-read array|string|null               $unit_fa
 * @property-read Collection|ReservationLog[]     $reservationLogs
 * @property-read int|null                        $reservation_logs_count
 * @property-read Collection|ReservationSession[] $reservationSessions
 * @property-read int|null                        $reservation_sessions_count
 * @property-read Service                         $service
 * @property-read User                            $user
 * @property-read Visa                            $visa
 * @method static Builder|Reservation newModelQuery()
 * @method static Builder|Reservation newQuery()
 * @method static Builder|Reservation query()
 * @method static Builder|Reservation whereApplyId($value)
 * @method static Builder|Reservation whereCreatedAt($value)
 * @method static Builder|Reservation whereDiscountPercent($value)
 * @method static Builder|Reservation whereId($value)
 * @method static Builder|Reservation whereMaxAmount($value)
 * @method static Builder|Reservation whereMaximumUsageTime($value)
 * @method static Builder|Reservation whereOriginalPrice($value)
 * @method static Builder|Reservation wherePricePaid($value)
 * @method static Builder|Reservation whereServiceId($value)
 * @method static Builder|Reservation whereType($value)
 * @method static Builder|Reservation whereUnit($value)
 * @method static Builder|Reservation whereUpdatedAt($value)
 * @method static Builder|Reservation whereUserId($value)
 * @method static Builder|Reservation whereVisaId($value)
 * @property string|null $description
 * @property-read Collection<int, \App\Models\FileNote> $fileNotes
 * @property-read int|null $file_notes_count
 * @property-read array|string|null $service_name
 * @property-read array|string|null $show_unit
 * @property-read array|string|null $show_unit_price
 * @method static Builder|Reservation whereDescription($value)
 * @mixin Eloquent
 */
	class Reservation extends \Eloquent {}
}

namespace App\Models{
/**
 * Class ReservationLog
 * This is the model class for table "reservation_log"
 *
 * @property int                        $id
 * @property int                        $reservation_id
 * @property string                     $date_used
 * @property int|null                   $amount
 * @property string|null                $description
 * @property Carbon|null                $created_at
 * @property Carbon|null                $updated_at
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @property-read Reservation           $reservation
 * @method static Builder|ReservationLog newModelQuery()
 * @method static Builder|ReservationLog newQuery()
 * @method static Builder|ReservationLog query()
 * @method static Builder|ReservationLog whereAmount($value)
 * @method static Builder|ReservationLog whereCreatedAt($value)
 * @method static Builder|ReservationLog whereDateUsed($value)
 * @method static Builder|ReservationLog whereDescription($value)
 * @method static Builder|ReservationLog whereId($value)
 * @method static Builder|ReservationLog whereReservationId($value)
 * @method static Builder|ReservationLog whereUpdatedAt($value)
 * @property-read string|null $show_created_at
 * @property-read string|null $show_date_used
 * @property-read string|null $show_updated_at
 * @mixin Eloquent
 */
	class ReservationLog extends \Eloquent {}
}

namespace App\Models{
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
	class ReservationSession extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\RewardedVisas
 *
 * @property int $id
 * @property string $name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, IntroductionReward> $rewards
 * @property-read int|null $rewards_count
 * @method static \Database\Factories\RewardedVisasFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|RewardedVisas newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|RewardedVisas newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|RewardedVisas plucked()
 * @method static \Illuminate\Database\Eloquent\Builder|RewardedVisas query()
 * @method static \Illuminate\Database\Eloquent\Builder|RewardedVisas whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RewardedVisas whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RewardedVisas whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RewardedVisas whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class RewardedVisas extends \Eloquent {}
}

namespace App\Models{
/**
 * Class Role
 *
 * @property int                                                    $id
 * @property string                                                 $name
 * @property string                                                 $guard_name
 * @property Carbon|null                                            $created_at
 * @property Carbon|null                                            $updated_at
 * @property-read Collection|\Spatie\Permission\Models\Permission[] $permissions
 * @property-read int|null                                          $permissions_count
 * @property-read Collection|User[]                                 $users
 * @property-read int|null                                          $users_count
 * @method static Builder|Role newModelQuery()
 * @method static Builder|Role newQuery()
 * @method static Builder|Role permission($permissions)
 * @method static Builder|Role query()
 * @method static Builder|Role whereCreatedAt($value)
 * @method static Builder|Role whereGuardName($value)
 * @method static Builder|Role whereId($value)
 * @method static Builder|Role whereName($value)
 * @method static Builder|Role whereUpdatedAt($value)
 * @method static \Database\Factories\RoleFactory factory(...$parameters)
 * @mixin Eloquent
 */
	class Role extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\SMSVerificationCode
 *
 * @property int $id
 * @property int $user_id
 * @property int $code
 * @property string $expired_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $user
 * @method static \Database\Factories\SMSVerificationCodeFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|VerificationCode newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|VerificationCode newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|VerificationCode query()
 * @method static \Illuminate\Database\Eloquent\Builder|VerificationCode whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|VerificationCode whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|VerificationCode whereExpiredAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|VerificationCode whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|VerificationCode whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|VerificationCode whereUserId($value)
 * @mixin \Eloquent
 */
	class SMSVerificationCode extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Scenario
 *
 * @property int $id
 * @property int|null $user_id
 * @property int|null $age
 * @property int|null $single
 * @property int|null $education
 * @property int|null $language_certificate
 * @property int|null $work_experience
 * @property int|null $naati
 * @property int|null $partner
 * @property string|null $final_work_experience_code
 * @property string|null $appraiser_organization
 * @property string|null $course_title
 * @property string|null $description
 * @property int|null $is_partner_has_assessment
 * @property string|null $reference_number
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $user
 * @method static \Database\Factories\ScenarioFactory factory(...$parameters)
 * @method static Builder|Scenario newModelQuery()
 * @method static Builder|Scenario newQuery()
 * @method static Builder|Scenario query()
 * @method static Builder|Scenario whereAge($value)
 * @method static Builder|Scenario whereAppraiserOrganization($value)
 * @method static Builder|Scenario whereCourseTitle($value)
 * @method static Builder|Scenario whereCreatedAt($value)
 * @method static Builder|Scenario whereDescription($value)
 * @method static Builder|Scenario whereEducation($value)
 * @method static Builder|Scenario whereFinalWorkExperienceCode($value)
 * @method static Builder|Scenario whereId($value)
 * @method static Builder|Scenario whereIsPartnerHasAssessment($value)
 * @method static Builder|Scenario whereLanguageCertificate($value)
 * @method static Builder|Scenario whereNaati($value)
 * @method static Builder|Scenario wherePartner($value)
 * @method static Builder|Scenario whereReferenceNumber($value)
 * @method static Builder|Scenario whereSingle($value)
 * @method static Builder|Scenario whereUpdatedAt($value)
 * @method static Builder|Scenario whereUserId($value)
 * @method static Builder|Scenario whereWorkExperience($value)
 * @mixin \Eloquent
 */
	class Scenario extends \Eloquent {}
}

namespace App\Models{
/**
 * Class Service
 * This is the model class for table "services"
 *
 * @property int                        $id
 * @property string                     $name
 * @property int|null                   $price
 * @property string|null                $unit
 * @property int|null                   $amount
 * @property int|null                   $discount_percent
 * @property string                     $type
 * @property Carbon|null                $created_at
 * @property Carbon|null                $updated_at
 * @property string|null                $deleted_at
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @property-read mixed                 $unit_fa
 * @method static Builder|Service newModelQuery()
 * @method static Builder|Service newQuery()
 * @method static Builder|Service query()
 * @method static Builder|Service whereAmount($value)
 * @method static Builder|Service whereCreatedAt($value)
 * @method static Builder|Service whereDeletedAt($value)
 * @method static Builder|Service whereDiscountPercent($value)
 * @method static Builder|Service whereId($value)
 * @method static Builder|Service whereName($value)
 * @method static Builder|Service wherePrice($value)
 * @method static Builder|Service whereType($value)
 * @method static Builder|Service whereUnit($value)
 * @method static Builder|Service whereUpdatedAt($value)
 * @property string|null $link
 * @property string|null $description
 * @method static \Database\Factories\ServiceFactory factory(...$parameters)
 * @method static Builder|Service whereDescription($value)
 * @method static Builder|Service whereLink($value)
 * @mixin Eloquent
 */
	class Service extends \Eloquent {}
}

namespace App\Models{
/**
 * Class State
 * This is the model class for table "states"
 *
 * @property int                        $id
 * @property int                        $country_id
 * @property string                     $name
 * @property string|null                $description
 * @property string|null                $slug
 * @property Carbon|null                $created_at
 * @property Carbon|null                $updated_at
 * @property string|null                $deleted_at
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @property-read Country               $country
 * @method static Builder|State newModelQuery()
 * @method static Builder|State newQuery()
 * @method static Builder|State query()
 * @method static Builder|State whereCountryId($value)
 * @method static Builder|State whereCreatedAt($value)
 * @method static Builder|State whereDeletedAt($value)
 * @method static Builder|State whereDescription($value)
 * @method static Builder|State whereId($value)
 * @method static Builder|State whereName($value)
 * @method static Builder|State whereSlug($value)
 * @method static Builder|State whereUpdatedAt($value)
 * @property string|null $country_code
 * @property string|null $fips_code
 * @property string|null $iso2
 * @property string|null $type
 * @property string|null $latitude
 * @property string|null $longitude
 * @property int $flag
 * @property string|null $wikiDataId Rapid API GeoDB Cities
 * @property-read Collection<int, \App\Models\Address> $address
 * @property-read int|null $address_count
 * @property-read Collection<int, \App\Models\City> $cities
 * @property-read int|null $cities_count
 * @property-read Collection<int, \App\Models\TripHistory> $tripHistory
 * @property-read int|null $trip_history_count
 * @property-read Collection<int, \App\Models\UserVisaHistory> $userVisaHistory
 * @property-read int|null $user_visa_history_count
 * @method static \Database\Factories\StateFactory factory(...$parameters)
 * @method static Builder|State whereCountryCode($value)
 * @method static Builder|State whereFipsCode($value)
 * @method static Builder|State whereFlag($value)
 * @method static Builder|State whereIso2($value)
 * @method static Builder|State whereLatitude($value)
 * @method static Builder|State whereLongitude($value)
 * @method static Builder|State whereType($value)
 * @method static Builder|State whereWikiDataId($value)
 * @mixin Eloquent
 */
	class State extends \Eloquent {}
}

namespace App\Models{
/**
 * Class Step
 * This is the model class for table "steps"
 *
 * @property int                        $id
 * @property int                        $visa_id
 * @property string                     $name
 * @property int                        $parent_id
 * @property int|null                   $position
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @property-read Collection|Step[]     $children
 * @property-read int|null              $children_count
 * @property-read Step                  $parent
 * @property-read UserStep|null         $userStep
 * @property-read Visa                  $visa
 * @method static Builder|Step newModelQuery()
 * @method static Builder|Step newQuery()
 * @method static Builder|Step query()
 * @method static Builder|Step whereId($value)
 * @method static Builder|Step whereName($value)
 * @method static Builder|Step whereParentId($value)
 * @method static Builder|Step wherePosition($value)
 * @method static Builder|Step whereVisaId($value)
 * @property string|null $en_name
 * @property-read string $full_name
 * @property-read string|null $show_created_at
 * @property-read string|null $show_updated_at
 * @method static Builder|Step whereEnName($value)
 * @mixin Eloquent
 */
	class Step extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Structure
 *
 * @property int $id
 * @property int $group_id
 * @property int $parent_id
 * @property int $mission_id
 * @property int|null $form_id
 * @property int|null $position
 * @property string $for
 * @property int|null $expert_id
 * @property int $automatic_confirmation
 * @property int|null $structure_label_id
 * @property-read Collection<int, Activity> $activities
 * @property-read int|null $activities_count
 * @property-read \App\Models\UserStructure|null $amount
 * @property-read Collection<int, Structure> $children
 * @property-read int|null $children_count
 * @property-read Collection<int, Structure> $childrenAdmin
 * @property-read int|null $children_admin_count
 * @property-read Collection<int, Structure> $childrenClient
 * @property-read int|null $children_client_count
 * @property-read \App\Models\User|null $expert
 * @property-read \App\Models\Form|null $form
 * @property-read \App\Models\Group|null $group
 * @property-read \App\Models\Mission|null $mission
 * @property-read Structure|null $parent
 * @property-read \App\Models\structureLabel|null $structure_label
 * @method static Builder|Structure newModelQuery()
 * @method static Builder|Structure newQuery()
 * @method static Builder|Structure query()
 * @method static Builder|Structure whereAutomaticConfirmation($value)
 * @method static Builder|Structure whereExpertId($value)
 * @method static Builder|Structure whereFor($value)
 * @method static Builder|Structure whereFormId($value)
 * @method static Builder|Structure whereGroupId($value)
 * @method static Builder|Structure whereId($value)
 * @method static Builder|Structure whereMissionId($value)
 * @method static Builder|Structure whereParentId($value)
 * @method static Builder|Structure wherePosition($value)
 * @method static Builder|Structure whereStructureLabelId($value)
 * @mixin Eloquent
 */
	class Structure extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Survey
 *
 * @property int $id
 * @property int $visa_id
 * @property int|null $label_id
 * @property string|null $title
 * @property int|null $is_for_visa
 * @property int|null $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property-read \App\Models\Label|null $label
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\SurveyQuestion> $surveyQuestion
 * @property-read int|null $survey_question_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\SurveyQuestion> $surveyQuestions
 * @property-read int|null $survey_questions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\SurveyQuestion> $surveyQuestionsCount
 * @property-read int|null $survey_questions_count_count
 * @property-read \App\Models\Visa|null $visa
 * @method static \Database\Factories\SurveyFactory factory(...$parameters)
 * @method static Builder|Survey newModelQuery()
 * @method static Builder|Survey newQuery()
 * @method static Builder|Survey query()
 * @method static Builder|Survey whereCreatedAt($value)
 * @method static Builder|Survey whereDeletedAt($value)
 * @method static Builder|Survey whereId($value)
 * @method static Builder|Survey whereIsActive($value)
 * @method static Builder|Survey whereIsForVisa($value)
 * @method static Builder|Survey whereLabelId($value)
 * @method static Builder|Survey whereTitle($value)
 * @method static Builder|Survey whereUpdatedAt($value)
 * @method static Builder|Survey whereVisaId($value)
 * @mixin \Eloquent
 */
	class Survey extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\SurveyQuestion
 *
 * @property int $id
 * @property int $survey_id
 * @property string|null $type
 * @property string $title
 * @property int $is_required
 * @property int|null $position
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ApplySurveyResult> $ApplySurveyResult
 * @property-read int|null $apply_survey_result_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\SurveyQuestionItems> $questionItems
 * @property-read int|null $question_items_count
 * @property-read \App\Models\Survey|null $survey
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\SurveyQuestionItems> $surveyQuestionItem
 * @property-read int|null $survey_question_item_count
 * @method static \Database\Factories\SurveyQuestionFactory factory(...$parameters)
 * @method static Builder|SurveyQuestion newModelQuery()
 * @method static Builder|SurveyQuestion newQuery()
 * @method static Builder|SurveyQuestion query()
 * @method static Builder|SurveyQuestion whereCreatedAt($value)
 * @method static Builder|SurveyQuestion whereDeletedAt($value)
 * @method static Builder|SurveyQuestion whereId($value)
 * @method static Builder|SurveyQuestion whereIsRequired($value)
 * @method static Builder|SurveyQuestion wherePosition($value)
 * @method static Builder|SurveyQuestion whereSurveyId($value)
 * @method static Builder|SurveyQuestion whereTitle($value)
 * @method static Builder|SurveyQuestion whereType($value)
 * @method static Builder|SurveyQuestion whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class SurveyQuestion extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\SurveyQuestionItems
 *
 * @property int $id
 * @property int $survey_question_id
 * @property string|null $item_label
 * @property string|null $item_value
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property-read \App\Models\SurveyQuestion|null $surveyQuestion
 * @method static \Database\Factories\SurveyQuestionItemsFactory factory(...$parameters)
 * @method static Builder|SurveyQuestionItems newModelQuery()
 * @method static Builder|SurveyQuestionItems newQuery()
 * @method static Builder|SurveyQuestionItems query()
 * @method static Builder|SurveyQuestionItems whereCreatedAt($value)
 * @method static Builder|SurveyQuestionItems whereDeletedAt($value)
 * @method static Builder|SurveyQuestionItems whereId($value)
 * @method static Builder|SurveyQuestionItems whereItemLabel($value)
 * @method static Builder|SurveyQuestionItems whereItemValue($value)
 * @method static Builder|SurveyQuestionItems whereSurveyQuestionId($value)
 * @method static Builder|SurveyQuestionItems whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class SurveyQuestionItems extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Template
 *
 * @property int $id
 * @property int|null $category_id
 * @property string|null $title
 * @property string|null $template_file
 * @property array|null $tags
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Category|null $category
 * @property-read mixed $template_file_url
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\WorkExperience> $workExperiences
 * @property-read int|null $work_experiences_count
 * @method static \Database\Factories\TemplateFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|Template newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Template newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Template query()
 * @method static \Illuminate\Database\Eloquent\Builder|Template whereCategoryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Template whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Template whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Template whereTags($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Template whereTemplateFile($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Template whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Template whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class Template extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\TemplateCategory
 *
 * @property int $id
 * @property string|null $title
 * @property int|null $visa_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Template> $templates
 * @property-read int|null $templates_count
 * @property-read \App\Models\Visa|null $visa
 * @method static \Database\Factories\TemplateCategoryFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|TemplateCategory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TemplateCategory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TemplateCategory query()
 * @method static \Illuminate\Database\Eloquent\Builder|TemplateCategory whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TemplateCategory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TemplateCategory whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TemplateCategory whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TemplateCategory whereVisaId($value)
 * @mixin \Eloquent
 */
	class TemplateCategory extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\TemplateCategoryVisa
 *
 * @property-read \App\Models\TemplateCategory|null $templateCategories
 * @property-read \App\Models\Visa|null $visa
 * @method static \Illuminate\Database\Eloquent\Builder|TemplateCategoryVisa newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TemplateCategoryVisa newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TemplateCategoryVisa query()
 * @mixin \Eloquent
 */
	class TemplateCategoryVisa extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Ticket
 *
 * @property int $id
 * @property int $user_id
 * @property int|null $apply_id
 * @property string|null $subject
 * @property string|null $department
 * @property string|null $priority
 * @property string|null $ticket_number
 * @property string $status
 * @property int|null $client_can_send_file
 * @property int|null $apply_time_label_id_start_ticket
 * @property int|null $apply_time_label_id_end_ticket
 * @property int|null $apply_time_operator_id_start_ticket
 * @property int|null $apply_time_operator_id_end_ticket
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property-read \App\Models\TicketMessage|null $LastMessage
 * @property-read \App\Models\Apply|null $apply
 * @property-read \App\Models\Label|null $applyTimeLabelEndTicket
 * @property-read \App\Models\Label|null $applyTimeLabelStartTicket
 * @property-read \App\Models\User|null $applyTimeOperatorEndTicker
 * @property-read \App\Models\User|null $applyTimeOperatorStartTicker
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TicketAssign> $assign
 * @property-read int|null $assign_count
 * @property-read mixed $show_created_at
 * @property-read mixed $show_updated_at
 * @property-read mixed $url
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TicketMessage> $messages
 * @property-read int|null $messages_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TicketMessage> $messagesUnReadForClient
 * @property-read int|null $messages_un_read_for_client_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TicketMessage> $messagesUnReadForSupport
 * @property-read int|null $messages_un_read_for_support_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TicketAdminNote> $ticketAdminNote
 * @property-read int|null $ticket_admin_note_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TicketAssign> $ticketAssign
 * @property-read int|null $ticket_assign_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TicketMessage> $ticketMessage
 * @property-read int|null $ticket_message_count
 * @property-read \App\Models\User|null $user
 * @method static \Database\Factories\TicketFactory factory(...$parameters)
 * @method static Builder|Ticket newModelQuery()
 * @method static Builder|Ticket newQuery()
 * @method static Builder|Ticket query()
 * @method static Builder|Ticket whereApplyId($value)
 * @method static Builder|Ticket whereApplyTimeLabelIdEndTicket($value)
 * @method static Builder|Ticket whereApplyTimeLabelIdStartTicket($value)
 * @method static Builder|Ticket whereApplyTimeOperatorIdEndTicket($value)
 * @method static Builder|Ticket whereApplyTimeOperatorIdStartTicket($value)
 * @method static Builder|Ticket whereClientCanSendFile($value)
 * @method static Builder|Ticket whereCreatedAt($value)
 * @method static Builder|Ticket whereDeletedAt($value)
 * @method static Builder|Ticket whereDepartment($value)
 * @method static Builder|Ticket whereId($value)
 * @method static Builder|Ticket wherePriority($value)
 * @method static Builder|Ticket whereStatus($value)
 * @method static Builder|Ticket whereSubject($value)
 * @method static Builder|Ticket whereTicketNumber($value)
 * @method static Builder|Ticket whereUpdatedAt($value)
 * @method static Builder|Ticket whereUserId($value)
 * @mixin \Eloquent
 */
	class Ticket extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\TicketAdminNote
 *
 * @property int $id
 * @property int $ticket_id
 * @property int $user_id
 * @property string|null $content
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $show_created_at
 * @property-read mixed $show_updated_at
 * @property-read \App\Models\Ticket|null $ticket
 * @property-read \App\Models\User|null $user
 * @method static \Database\Factories\TicketAdminNoteFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketAdminNote newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TicketAdminNote newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TicketAdminNote query()
 * @method static \Illuminate\Database\Eloquent\Builder|TicketAdminNote whereContent($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketAdminNote whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketAdminNote whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketAdminNote whereTicketId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketAdminNote whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketAdminNote whereUserId($value)
 * @mixin \Eloquent
 */
	class TicketAdminNote extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\TicketAssign
 *
 * @property int $id
 * @property int $from_user_id
 * @property int $to_user_id
 * @property int $ticket_id
 * @property int|null $is_archive
 * @property int|null $is_notif_avalible
 * @property int|null $is_pin
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $from_user
 * @property-read mixed $show_created_at
 * @property-read mixed $show_updated_at
 * @property-read \App\Models\Ticket|null $ticket
 * @property-read \App\Models\User|null $to_user
 * @property-read \App\Models\User|null $user
 * @method static \Database\Factories\TicketAssignFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketAssign newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TicketAssign newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TicketAssign query()
 * @method static \Illuminate\Database\Eloquent\Builder|TicketAssign whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketAssign whereFromUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketAssign whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketAssign whereIsArchive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketAssign whereIsNotifAvalible($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketAssign whereIsPin($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketAssign whereTicketId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketAssign whereToUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketAssign whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class TicketAssign extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\TicketMessage
 *
 * @property int $id
 * @property int $ticket_id
 * @property int $user_id
 * @property string|null $role
 * @property string|null $content
 * @property int|null $is_read
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TicketMessageFile> $files
 * @property-read int|null $files_count
 * @property-read mixed $show_created_at
 * @property-read mixed $show_updated_at
 * @property-read \App\Models\Ticket|null $ticket
 * @property-read \App\Models\User|null $user
 * @method static \Database\Factories\TicketMessageFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketMessage newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TicketMessage newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TicketMessage query()
 * @method static \Illuminate\Database\Eloquent\Builder|TicketMessage whereContent($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketMessage whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketMessage whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketMessage whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketMessage whereIsRead($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketMessage whereRole($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketMessage whereTicketId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketMessage whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketMessage whereUserId($value)
 * @mixin \Eloquent
 */
	class TicketMessage extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\TicketMessageFile
 *
 * @property int $id
 * @property int $ticket_message_id
 * @property string|null $name
 * @property string|null $url
 * @property string|null $size
 * @property string|null $type
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $show_created_at
 * @property-read mixed $show_updated_at
 * @property-read mixed $show_url
 * @property-read \App\Models\TicketMessage|null $ticketMessage
 * @method static \Database\Factories\TicketMessageFileFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketMessageFile newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TicketMessageFile newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TicketMessageFile query()
 * @method static \Illuminate\Database\Eloquent\Builder|TicketMessageFile whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketMessageFile whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketMessageFile whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketMessageFile whereSize($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketMessageFile whereTicketMessageId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketMessageFile whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketMessageFile whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketMessageFile whereUrl($value)
 * @mixin \Eloquent
 */
	class TicketMessageFile extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\TicketSubject
 *
 * @property int $id
 * @property string|null $name
 * @property string|null $group
 * @method static \Database\Factories\TicketSubjectFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketSubject newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TicketSubject newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TicketSubject query()
 * @method static \Illuminate\Database\Eloquent\Builder|TicketSubject whereGroup($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketSubject whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TicketSubject whereName($value)
 * @mixin \Eloquent
 */
	class TicketSubject extends \Eloquent {}
}

namespace App\Models{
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
	class TicketTemplate extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\TripHistory
 *
 * @property int $id
 * @property int|null $is_visa_needed
 * @property int|null $country_id
 * @property int|null $state_id
 * @property int|null $city_id
 * @property string|null $enter_country_at
 * @property string|null $exit_country_at
 * @property string|null $families
 * @property string|null $travel_reason
 * @property int $user_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\City|null $city
 * @property-read \App\Models\Country|null $country
 * @property-read mixed $show_created_at
 * @property-read mixed $show_enter_country_at
 * @property-read mixed $show_enter_country_at_jalali
 * @property-read mixed $show_exit_country_at
 * @property-read mixed $show_exit_country_at_jalali
 * @property-read mixed $show_updated_at
 * @property-read \App\Models\State|null $state
 * @property-read \App\Models\User|null $user
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserMedia> $userMedias
 * @property-read int|null $user_medias_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserMediaArchive> $userMediasArchive
 * @property-read int|null $user_medias_archive_count
 * @method static \Database\Factories\TripHistoryFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|TripHistory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TripHistory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TripHistory query()
 * @method static \Illuminate\Database\Eloquent\Builder|TripHistory whereCityId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TripHistory whereCountryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TripHistory whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TripHistory whereEnterCountryAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TripHistory whereExitCountryAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TripHistory whereFamilies($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TripHistory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TripHistory whereIsVisaNeeded($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TripHistory whereStateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TripHistory whereTravelReason($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TripHistory whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TripHistory whereUserId($value)
 * @mixin \Eloquent
 */
	class TripHistory extends \Eloquent {}
}

namespace App\Models{
/**
 * Class User
 * This is the model class for table "users"
 *
 * @property int                                                        $id
 * @property int|null                                                   $country_id
 * @property string|null                                                $first_name
 * @property string|null                                                $last_name
 * @property string|null                                                $en_first_name
 * @property string|null                                                $en_last_name
 * @property string|null                                                $avatar
 * @property string|null                                                $national_code
 * @property string|null                                                $passport_number
 * @property string|null                                                $country_code
 * @property string|null                                                $mobile
 * @property string                                                     $email
 * @property string|null                                                $api_token
 * @property Carbon|null                                                $email_verified_at
 * @property string                                                     $password
 * @property string                                                     $timezone
 * @property string                                                     $format_date
 * @property string|null                                                $is_married
 * @property string|null                                                $partner_name
 * @property string|null                                                $en_partner_name
 * @property string|null                                                $children_number
 * @property string|null                                                $children_names
 * @property string|null                                                $address
 * @property string                                                     $status
 * @property string                                                     $lang
 * @property mixed|null                                                 $ticket_date
 * @property string|null                                                $remember_token
 * @property int                                                        $can_change_theme
 * @property string                                                     $theme
 * @property int                                                        $can_change_theme_details
 * @property mixed|null                                                 $theme_details
 * @property string|null                                                $social_id
 * @property string|null                                                $social_type
 * @property Carbon|null                                                $created_at
 * @property Carbon|null                                                $updated_at
 * @property-read Collection|Address[]                                  $addresses
 * @property-read int|null                                              $addresses_count
 * @property-read Collection|Note[]                                     $advisors
 * @property-read int|null                                              $advisors_count
 * @property-read Collection|Apply[]                                    $applies
 * @property-read int|null                                              $applies_count
 * @property-read Collection|Bell[]                                     $bells
 * @property-read int|null                                              $bells_count
 * @property-read Collection|Chat[]                                     $chats
 * @property-read int|null                                              $chats_count
 * @property-read Country|null                                          $country
 * @property-read UrlGenerator|string                                   $avatar_url
 * @property-read string                                                $full_name
 * @property-read string                                                $full_partner_name
 * @property-read string|null                                           $show_created_at
 * @property-read string|null                                           $show_updated_at
 * @property-read Collection|Installment[]                              $installments
 * @property-read int|null                                              $installments_count
 * @property-read Collection|Media[]                                    $medias
 * @property-read int|null                                              $medias_count
 * @property-read Collection|Note[]                                     $notes
 * @property-read int|null                                              $notes_count
 * @property-read DatabaseNotificationCollection|DatabaseNotification[] $notifications
 * @property-read int|null                                              $notifications_count
 * @property-read Collection|\Spatie\Permission\Models\Permission[]     $permissions
 * @property-read int|null                                              $permissions_count
 * @property-read Collection|\Spatie\Permission\Models\Role[]           $roles
 * @property-read int|null                                              $roles_count
 * @property-read Collection|Reservation[]                              $services
 * @property-read int|null                                              $services_count
 * @property-read Collection|Reservation[]                              $services5X
 * @property-read int|null                                              $services5_x_count
 * @property-read Collection|Reservation[]                              $servicesFileNote
 * @property-read int|null                                              $services_file_note_count
 * @property-read Collection|PersonalAccessToken[]                      $tokens
 * @property-read int|null                                              $tokens_count
 * @method static Builder|User newModelQuery()
 * @method static Builder|User newQuery()
 * @method static Builder|User permission($permissions)
 * @method static Builder|User query()
 * @method static Builder|User role($roles, $guard = null)
 * @method static Builder|User whereAddress($value)
 * @method static Builder|User whereApiToken($value)
 * @method static Builder|User whereAvatar($value)
 * @method static Builder|User whereCanChangeTheme($value)
 * @method static Builder|User whereCanChangeThemeDetails($value)
 * @method static Builder|User whereChildrenNames($value)
 * @method static Builder|User whereChildrenNumber($value)
 * @method static Builder|User whereCountryCode($value)
 * @method static Builder|User whereCountryId($value)
 * @method static Builder|User whereCreatedAt($value)
 * @method static Builder|User whereEmail($value)
 * @method static Builder|User whereEmailVerifiedAt($value)
 * @method static Builder|User whereEnFirstName($value)
 * @method static Builder|User whereEnLastName($value)
 * @method static Builder|User whereEnPartnerName($value)
 * @method static Builder|User whereFirstName($value)
 * @method static Builder|User whereId($value)
 * @method static Builder|User whereIsMarried($value)
 * @method static Builder|User whereLang($value)
 * @method static Builder|User whereLastName($value)
 * @method static Builder|User whereMobile($value)
 * @method static Builder|User whereNationalCode($value)
 * @method static Builder|User wherePartnerName($value)
 * @method static Builder|User wherePassportNumber($value)
 * @method static Builder|User wherePassword($value)
 * @method static Builder|User whereRememberToken($value)
 * @method static Builder|User whereSocialId($value)
 * @method static Builder|User whereSocialType($value)
 * @method static Builder|User whereStatus($value)
 * @method static Builder|User whereTheme($value)
 * @method static Builder|User whereThemeDetails($value)
 * @method static Builder|User whereTicketDate($value)
 * @method static Builder|User whereUpdatedAt($value)
 * @method static notRole(array $array)
 * @property int|null $father_id
 * @property int|null $mother_id
 * @property int|null $partner_id
 * @property int|null $state_id
 * @property int|null $city_id
 * @property string|null $gender
 * @property string|null $birth_date
 * @property int|null $is_death
 * @property string|null $death_date
 * @property string|null $passport_expired_at
 * @property int|null $old_passport_is_active
 * @property string|null $old_passport_number
 * @property int|null $old_passport_country_id
 * @property string|null $old_passport_first_name
 * @property string|null $old_passport_last_name
 * @property string|null $old_passport_created_at
 * @property string|null $old_passport_expired_at
 * @property string|null $mobile_two
 * @property string|null $email_two
 * @property string|null $uph
 * @property string|null $relation_state
 * @property string|null $married_at
 * @property string|null $divorced_at
 * @property int|null $is_education_force
 * @property string|null $education_last_certificate
 * @property string|null $education_status
 * @property int|null $is_work_experience_force
 * @property string|null $work_experience_status
 * @property int|null $is_language_certificate_force
 * @property string|null $language_certificate_status
 * @property string|null $gap_status
 * @property string|null $auth_status
 * @property string|null $client_note
 * @property \Illuminate\Support\Collection|null $system_note
 * @property string|null $description
 * @property string|null $residence_status
 * @property-read Collection<int, \App\Models\VerificationCode> $SMSValidationCode
 * @property-read int|null $s_m_s_validation_code_count
 * @property-read Collection<int, \App\Models\ActionPlan> $actionPlans
 * @property-read int|null $action_plans_count
 * @property-read Collection<int, Activity> $activities
 * @property-read int|null $activities_count
 * @property-read Collection<int, \App\Models\Admission> $admission
 * @property-read int|null $admission_count
 * @property-read \App\Models\Apply|null $applyByOperatorId
 * @property-read Collection<int, \App\Models\ApplyFamily> $applyFamily
 * @property-read int|null $apply_family_count
 * @property-read Collection<int, \App\Models\Apply> $applyOperator
 * @property-read int|null $apply_operator_count
 * @property-read Collection<int, \App\Models\UserAssessment> $assessments
 * @property-read int|null $assessments_count
 * @property-read Collection<int, \App\Models\AustralianFamily> $australianFamilies
 * @property-read int|null $australian_families_count
 * @property-read Collection<int, \App\Models\BusinessInformation> $businessInformation
 * @property-read int|null $business_information_count
 * @property-read Collection<int, \App\Models\Certificate> $certificate
 * @property-read int|null $certificate_count
 * @property-read Collection<int, User> $children
 * @property-read int|null $children_count
 * @property-read Collection<int, \App\Models\CitizenshipOrPr> $citizenship
 * @property-read int|null $citizenship_count
 * @property-read \App\Models\City|null $city
 * @property-read Collection<int, \App\Models\Contactus> $contactus
 * @property-read int|null $contactus_count
 * @property-read Collection<int, \App\Models\CriticsAndSuggestions> $criticsAndSuggestions
 * @property-read int|null $critics_and_suggestions_count
 * @property-read Collection<int, \App\Models\Dependent> $dependents
 * @property-read int|null $dependents_count
 * @property-read Collection<int, \App\Models\Education> $education
 * @property-read int|null $education_count
 * @property-read Collection<int, \App\Models\Education> $educations
 * @property-read int|null $educations_count
 * @property-read Collection<int, \App\Models\UserMedia> $educationsMedia
 * @property-read int|null $educations_media_count
 * @property-read User|null $father
 * @property-read Collection<int, User> $fatherChildren
 * @property-read int|null $father_children_count
 * @property-read Collection<int, \App\Models\Gap> $gaps
 * @property-read int|null $gaps_count
 * @property-read mixed $children_num
 * @property-read mixed $date_format
 * @property-read bool $is_super_admin
 * @property-read mixed $show_age
 * @property-read mixed $show_birth_date
 * @property-read string|null $show_created_at_jalali
 * @property-read mixed $show_death_date
 * @property-read mixed $show_divorced_at
 * @property-read mixed $show_married_at
 * @property-read mixed $show_military_end_date
 * @property-read mixed $show_military_start_date
 * @property-read mixed $show_passport_expired_at
 * @property-read mixed $show_relation_state
 * @property-read mixed $show_updated_at_jalali
 * @property-read Collection<int, \App\Models\LanguageCertificate> $languageCertificates
 * @property-read int|null $language_certificates_count
 * @property-read Collection<int, \App\Models\UserMedia> $languageCertificatesMedia
 * @property-read int|null $language_certificates_media_count
 * @property-read \App\Models\City|null $militaryCity
 * @property-read \App\Models\State|null $militaryState
 * @property-read User|null $mother
 * @property-read Collection<int, User> $motherChildren
 * @property-read int|null $mother_children_count
 * @property-read \App\Models\Country|null $oldPassportCountry
 * @property-read User|null $partner
 * @property-read \App\Models\Scenario|null $scenario
 * @property-read \App\Models\State|null $state
 * @property-read Collection<int, \App\Models\TicketTemplate> $ticketTemplate
 * @property-read int|null $ticket_template_count
 * @property-read Collection<int, \App\Models\Ticket> $tickets
 * @property-read int|null $tickets_count
 * @property-read Collection<int, \App\Models\TripHistory> $tripHistory
 * @property-read int|null $trip_history_count
 * @property-read Collection<int, \App\Models\TripHistory> $tripsHistory
 * @property-read int|null $trips_history_count
 * @property-read Collection<int, \App\Models\UserAssessment> $userAssessment
 * @property-read int|null $user_assessment_count
 * @property-read Collection<int, \App\Models\UserAssessmentMade> $userAssessmentMade
 * @property-read int|null $user_assessment_made_count
 * @property-read Collection<int, \App\Models\UserChange> $userChanges
 * @property-read int|null $user_changes_count
 * @property-read Collection<int, \App\Models\UserDeviceToken> $userDeviceToken
 * @property-read int|null $user_device_token_count
 * @property-read Collection<int, \App\Models\UserMedia> $userIdentityMedias
 * @property-read int|null $user_identity_medias_count
 * @property-read Collection<int, \App\Models\UserMedia> $userMedias
 * @property-read int|null $user_medias_count
 * @property-read Collection<int, \App\Models\UserMediaArchive> $userMediasArchive
 * @property-read int|null $user_medias_archive_count
 * @property-read \App\Models\UserMilitary|null $userMilitary
 * @property-read Collection<int, \App\Models\UserNotifications> $userNotifications
 * @property-read int|null $user_notifications_count
 * @property-read Collection<int, \App\Models\UserVisaHistory> $userVisaHistory
 * @property-read int|null $user_visa_history_count
 * @property-read Collection<int, \App\Models\UserVisaHistory> $visaHistories
 * @property-read int|null $visa_histories_count
 * @property-read Collection<int, \App\Models\WorkExperience> $workExperiences
 * @property-read int|null $work_experiences_count
 * @property-read Collection<int, \App\Models\UserMedia> $workExperiencesMedia
 * @property-read int|null $work_experiences_media_count
 * @property-read Collection<int, \App\Models\WorkExperience> $workExperiencesScenario
 * @property-read int|null $work_experiences_scenario_count
 * @property-read Collection<int, \App\Models\UserMedia> $workExperiencesScenarioMedia
 * @property-read int|null $work_experiences_scenario_media_count
 * @method static \Database\Factories\UserFactory factory(...$parameters)
 * @method static Builder|User whereAuthStatus($value)
 * @method static Builder|User whereBirthDate($value)
 * @method static Builder|User whereCityId($value)
 * @method static Builder|User whereClientNote($value)
 * @method static Builder|User whereDeathDate($value)
 * @method static Builder|User whereDescription($value)
 * @method static Builder|User whereDivorcedAt($value)
 * @method static Builder|User whereEducationLastCertificate($value)
 * @method static Builder|User whereEducationStatus($value)
 * @method static Builder|User whereEmailTwo($value)
 * @method static Builder|User whereFatherId($value)
 * @method static Builder|User whereFormatDate($value)
 * @method static Builder|User whereGapStatus($value)
 * @method static Builder|User whereGender($value)
 * @method static Builder|User whereIsDeath($value)
 * @method static Builder|User whereIsEducationForce($value)
 * @method static Builder|User whereIsLanguageCertificateForce($value)
 * @method static Builder|User whereIsWorkExperienceForce($value)
 * @method static Builder|User whereLanguageCertificateStatus($value)
 * @method static Builder|User whereMarriedAt($value)
 * @method static Builder|User whereMobileTwo($value)
 * @method static Builder|User whereMotherId($value)
 * @method static Builder|User whereOldPassportCountryId($value)
 * @method static Builder|User whereOldPassportCreatedAt($value)
 * @method static Builder|User whereOldPassportExpiredAt($value)
 * @method static Builder|User whereOldPassportFirstName($value)
 * @method static Builder|User whereOldPassportIsActive($value)
 * @method static Builder|User whereOldPassportLastName($value)
 * @method static Builder|User whereOldPassportNumber($value)
 * @method static Builder|User wherePartnerId($value)
 * @method static Builder|User wherePassportExpiredAt($value)
 * @method static Builder|User whereRelationState($value)
 * @method static Builder|User whereResidenceStatus($value)
 * @method static Builder|User whereStateId($value)
 * @method static Builder|User whereSystemNote($value)
 * @method static Builder|User whereTimezone($value)
 * @method static Builder|User whereUph($value)
 * @method static Builder|User whereWorkExperienceStatus($value)
 * @mixin Eloquent
 * @property string|null $mobile_verified_at
 * @property string|null $type
 * @method static \Illuminate\Database\Eloquent\Builder|User whereMobileVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereType($value)
 */
	class User extends \Eloquent implements \Illuminate\Contracts\Auth\MustVerifyEmail {}
}

namespace App\Models{
/**
 * App\Models\UserAlert
 *
 * @property int $id
 * @property string|null $en_name
 * @property string|null $fa_name
 * @property string|null $en_slug
 * @property int|null $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\RepeatUserAlert> $repeat
 * @property-read int|null $repeat_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Visa> $visas
 * @property-read int|null $visas_count
 * @method static \Database\Factories\UserAlertFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAlert newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserAlert newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserAlert query()
 * @method static \Illuminate\Database\Eloquent\Builder|UserAlert whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAlert whereEnName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAlert whereEnSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAlert whereFaName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAlert whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAlert whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAlert whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class UserAlert extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\UserAssessment
 *
 * @property int $id
 * @property int|null $user_id
 * @property string|null $course_code
 * @property string|null $assessment_organization
 * @property string|null $assessment_date
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read mixed $show_assessment_date
 * @property-read \App\Models\User|null $user
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserMedia> $userMedias
 * @property-read int|null $user_medias_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserMediaArchive> $userMediasArchive
 * @property-read int|null $user_medias_archive_count
 * @method static \Database\Factories\UserAssessmentFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAssessment newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserAssessment newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserAssessment query()
 * @method static \Illuminate\Database\Eloquent\Builder|UserAssessment whereAssessmentDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAssessment whereAssessmentOrganization($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAssessment whereCourseCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAssessment whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAssessment whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAssessment whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAssessment whereUserId($value)
 * @mixin \Eloquent
 */
	class UserAssessment extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\UserAssessmentMade
 *
 * @property int $id
 * @property int $user_id
 * @property string|null $assessment_result
 * @property string|null $final_course_code
 * @property \Illuminate\Support\Carbon|null $date_received
 * @property string|null $description
 * @property string|null $reference_number
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read string|null $show_created_at
 * @property-read string|null $show_date_received
 * @property-read string|null $show_updated_at
 * @property-read \App\Models\User|null $user
 * @method static \Database\Factories\UserAssessmentMadeFactory factory(...$parameters)
 * @method static Builder|UserAssessmentMade newModelQuery()
 * @method static Builder|UserAssessmentMade newQuery()
 * @method static Builder|UserAssessmentMade query()
 * @method static Builder|UserAssessmentMade whereAssessmentResult($value)
 * @method static Builder|UserAssessmentMade whereCreatedAt($value)
 * @method static Builder|UserAssessmentMade whereDateReceived($value)
 * @method static Builder|UserAssessmentMade whereDescription($value)
 * @method static Builder|UserAssessmentMade whereFinalCourseCode($value)
 * @method static Builder|UserAssessmentMade whereId($value)
 * @method static Builder|UserAssessmentMade whereReferenceNumber($value)
 * @method static Builder|UserAssessmentMade whereUpdatedAt($value)
 * @method static Builder|UserAssessmentMade whereUserId($value)
 * @mixin \Eloquent
 */
	class UserAssessmentMade extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\UserChange
 *
 * @property int $id
 * @property int $user_id
 * @property string $type
 * @property string|null $old
 * @property string|null $new
 * @property string|null $description
 * @property string|null $change_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $show_change_at
 * @property-read mixed $show_new
 * @property-read mixed $show_old
 * @property-read \App\Models\User|null $user
 * @method static \Database\Factories\UserChangeFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|UserChange newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserChange newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserChange query()
 * @method static \Illuminate\Database\Eloquent\Builder|UserChange whereChangeAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserChange whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserChange whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserChange whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserChange whereNew($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserChange whereOld($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserChange whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserChange whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserChange whereUserId($value)
 * @mixin \Eloquent
 */
	class UserChange extends \Eloquent {}
}

namespace App\Models{
/**
 * Class UserDeviceToken
 * Only for firebase token - only for panel users;
 *
 * @package App\Models
 * @property int    id
 * @property int    user_id
 * @property string token
 * @property int $id
 * @property int $user_id
 * @property string $token
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activities
 * @property-read int|null $activities_count
 * @property-read \App\Models\User|null $user
 * @method static \Database\Factories\UserDeviceTokenFactory factory(...$parameters)
 * @method static Builder|UserDeviceToken newModelQuery()
 * @method static Builder|UserDeviceToken newQuery()
 * @method static Builder|UserDeviceToken query()
 * @method static Builder|UserDeviceToken whereId($value)
 * @method static Builder|UserDeviceToken whereToken($value)
 * @method static Builder|UserDeviceToken whereUserId($value)
 * @mixin \Eloquent
 */
	class UserDeviceToken extends \Eloquent {}
}

namespace App\Models{
/**
 * Class UserItem
 * This is the model class for table "user_item"
 *
 * @property int                        $id
 * @property int                        $user_id
 * @property int                        $item_id
 * @property string|null                $value
 * @property string                     $status
 * @property string|null                $note
 * @property Carbon|null                $created_at
 * @property Carbon|null                $updated_at
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @property-read string|null           $show_created_at
 * @property-read string|null           $show_updated_at
 * @property-read mixed                 $status_fa
 * @property-read Item                  $item
 * @property-read User                  $user
 * @method static Builder|UserItem newModelQuery()
 * @method static Builder|UserItem newQuery()
 * @method static Builder|UserItem query()
 * @method static Builder|UserItem whereCreatedAt($value)
 * @method static Builder|UserItem whereId($value)
 * @method static Builder|UserItem whereItemId($value)
 * @method static Builder|UserItem whereNote($value)
 * @method static Builder|UserItem whereStatus($value)
 * @method static Builder|UserItem whereUpdatedAt($value)
 * @method static Builder|UserItem whereUserId($value)
 * @method static Builder|UserItem whereValue($value)
 * @property int|null $apply_id
 * @property int|null $visa_id
 * @property string $for
 * @property-read \App\Models\Apply|null $apply
 * @property-read mixed $show_value
 * @property-read \App\Models\Visa|null $visa
 * @method static Builder|UserItem whereApplyId($value)
 * @method static Builder|UserItem whereFor($value)
 * @method static Builder|UserItem whereVisaId($value)
 * @mixin Eloquent
 */
	class UserItem extends \Eloquent {}
}

namespace App\Models{
/**
 * Class Address
 * This is the model class for table "addresses"
 *
 * @property int                        $id
 * @property int|null                   $user_id
 * @property string                     $token
 * @property string|null                $note
 * @property mixed|null                 $created_at
 * @property mixed|null                 $updated_at
 * @property mixed|null                 $expired_at
 * @property-read User|null             $user
 * @method static Builder|UserLoginToken newModelQuery()
 * @method static Builder|UserLoginToken newQuery()
 * @method static Builder|UserLoginToken query()
 * @method static Builder|UserLoginToken whereCreatedAt($value)
 * @method static Builder|UserLoginToken whereId($value)
 * @method static Builder|UserLoginToken whereUpdatedAt($value)
 * @method static Builder|UserLoginToken whereUserId($value)
 * @mixin Eloquent
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activities
 * @property-read int|null $activities_count
 * @method static \Illuminate\Database\Eloquent\Builder|UserLoginToken whereExpiredAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserLoginToken whereToken($value)
 */
	class UserLoginToken extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\UserMedia
 *
 * @property int $id
 * @property int $document_id
 * @property string $mediaable_type
 * @property int $mediaable_id
 * @property int|null $apply_id
 * @property string|null $note_history
 * @property string|null $file
 * @property string|null $status
 * @property string|null $reject_note
 * @property string|null $admin_note
 * @property string|null $user_note
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Apply|null $apply
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Description> $descriptions
 * @property-read int|null $descriptions_count
 * @property-read \App\Models\Document|null $document
 * @property-read mixed $file_url
 * @property-read Model|\Eloquent $mediaable
 * @method static \Illuminate\Database\Eloquent\Builder|UserMedia newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserMedia newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserMedia query()
 * @method static \Illuminate\Database\Eloquent\Builder|UserMedia whereAdminNote($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMedia whereApplyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMedia whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMedia whereDocumentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMedia whereFile($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMedia whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMedia whereMediaableId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMedia whereMediaableType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMedia whereNoteHistory($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMedia whereRejectNote($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMedia whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMedia whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMedia whereUserNote($value)
 * @mixin \Eloquent
 */
	class UserMedia extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\UserMediaArchive
 *
 * @property int $id
 * @property int $document_id
 * @property string $mediaable_type
 * @property int $mediaable_id
 * @property int|null $apply_id
 * @property string $file
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property-read \App\Models\Apply|null $apply
 * @property-read \App\Models\Document|null $document
 * @property-read mixed $file_url
 * @property-read Model|\Eloquent $mediaable
 * @method static \Illuminate\Database\Eloquent\Builder|UserMediaArchive newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserMediaArchive newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserMediaArchive query()
 * @method static \Illuminate\Database\Eloquent\Builder|UserMediaArchive whereApplyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMediaArchive whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMediaArchive whereDocumentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMediaArchive whereFile($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMediaArchive whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMediaArchive whereMediaableId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMediaArchive whereMediaableType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMediaArchive whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class UserMediaArchive extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\UserMilitary
 *
 * @property int $id
 * @property int|null $user_id
 * @property string|null $status
 * @property int|null $country_id
 * @property int|null $state_id
 * @property int|null $city_id
 * @property string|null $from_date
 * @property string|null $to_date
 * @property string|null $description
 * @property string|null $military_body
 * @property string|null $service_body
 * @property int|null $training_country_id
 * @property int|null $training_state_id
 * @property int|null $training_city_id
 * @property string|null $training_from_date
 * @property string|null $training_to_date
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read \App\Models\City|null $city
 * @property-read \App\Models\Country|null $country
 * @property-read mixed $show_from_date
 * @property-read mixed $show_from_date_jalali
 * @property-read mixed $show_to_date
 * @property-read mixed $show_to_date_jalali
 * @property-read mixed $show_training_from_date
 * @property-read mixed $show_training_from_date_jalali
 * @property-read mixed $show_training_to_date
 * @property-read mixed $show_training_to_date_jalali
 * @property-read \App\Models\State|null $state
 * @property-read \App\Models\City|null $trainingCity
 * @property-read \App\Models\Country|null $trainingCountry
 * @property-read \App\Models\State|null $trainingState
 * @property-read \App\Models\User|null $user
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserMedia> $userMedias
 * @property-read int|null $user_medias_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserMediaArchive> $userMediasArchive
 * @property-read int|null $user_medias_archive_count
 * @method static \Illuminate\Database\Eloquent\Builder|UserMilitary newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserMilitary newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserMilitary query()
 * @method static \Illuminate\Database\Eloquent\Builder|UserMilitary whereCityId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMilitary whereCountryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMilitary whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMilitary whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMilitary whereFromDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMilitary whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMilitary whereMilitaryBody($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMilitary whereServiceBody($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMilitary whereStateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMilitary whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMilitary whereToDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMilitary whereTrainingCityId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMilitary whereTrainingCountryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMilitary whereTrainingFromDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMilitary whereTrainingStateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMilitary whereTrainingToDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMilitary whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMilitary whereUserId($value)
 * @mixin \Eloquent
 */
	class UserMilitary extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\UserNotifications
 *
 * @property int $id
 * @property int $user_id
 * @property string|null $title
 * @property string|null $content
 * @property string|null $link
 * @property int|null $is_read
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $short_content
 * @property-read mixed $short_title
 * @property-read mixed $show_created_at
 * @property-read mixed $show_updated_at
 * @property-read \App\Models\User|null $user
 * @method static \Database\Factories\UserNotificationsFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|UserNotifications newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserNotifications newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserNotifications query()
 * @method static \Illuminate\Database\Eloquent\Builder|UserNotifications whereContent($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserNotifications whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserNotifications whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserNotifications whereIsRead($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserNotifications whereLink($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserNotifications whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserNotifications whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserNotifications whereUserId($value)
 * @mixin \Eloquent
 */
	class UserNotifications extends \Eloquent {}
}

namespace App\Models{
/**
 * Class UserStep
 * This is the model class for table "user_step"
 *
 * @property int                        $id
 * @property int|null                   $apply_id
 * @property int                        $user_id
 * @property int                        $visa_id
 * @property int                        $step_id
 * @property int|null                   $expert_id
 * @property Carbon|null                $created_at
 * @property Carbon|null                $updated_at
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @property-read User|null             $expert
 * @property-read string|null           $show_created_at
 * @property-read string|null           $show_updated_at
 * @property-read Step                  $step
 * @property-read User                  $user
 * @property-read Visa                  $visa
 * @method static Builder|UserStep newModelQuery()
 * @method static Builder|UserStep newQuery()
 * @method static Builder|UserStep query()
 * @method static Builder|UserStep whereApplyId($value)
 * @method static Builder|UserStep whereCreatedAt($value)
 * @method static Builder|UserStep whereExpertId($value)
 * @method static Builder|UserStep whereId($value)
 * @method static Builder|UserStep whereStepId($value)
 * @method static Builder|UserStep whereUpdatedAt($value)
 * @method static Builder|UserStep whereUserId($value)
 * @method static Builder|UserStep whereVisaId($value)
 * @property-read \App\Models\Apply|null $apply
 * @mixin Eloquent
 */
	class UserStep extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\UserStructure
 *
 * @property int $id
 * @property int|null $apply_id
 * @property int $user_id
 * @property int $structure_id
 * @property string $value
 * @property string $status
 * @property int|null $error_id
 * @property string|null $note
 * @property int|null $created_id
 * @property int|null $updated_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Collection<int, Activity> $activities
 * @property-read int|null $activities_count
 * @property-read \App\Models\Apply|null $apply
 * @property-read \App\Models\User|null $createdUser
 * @property-read \App\Models\Error|null $error
 * @property-read \App\Models\Structure|null $structure
 * @property-read \App\Models\User|null $updatedUser
 * @property-read \App\Models\User|null $user
 * @property-read \App\Models\Visa|null $visa
 * @method static Builder|UserStructure newModelQuery()
 * @method static Builder|UserStructure newQuery()
 * @method static Builder|UserStructure query()
 * @method static Builder|UserStructure whereApplyId($value)
 * @method static Builder|UserStructure whereCreatedAt($value)
 * @method static Builder|UserStructure whereCreatedId($value)
 * @method static Builder|UserStructure whereErrorId($value)
 * @method static Builder|UserStructure whereId($value)
 * @method static Builder|UserStructure whereNote($value)
 * @method static Builder|UserStructure whereStatus($value)
 * @method static Builder|UserStructure whereStructureId($value)
 * @method static Builder|UserStructure whereUpdatedAt($value)
 * @method static Builder|UserStructure whereUpdatedId($value)
 * @method static Builder|UserStructure whereUserId($value)
 * @method static Builder|UserStructure whereValue($value)
 * @mixin Eloquent
 */
	class UserStructure extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\UserVisaHistory
 *
 * @property int $id
 * @property int $user_id
 * @property int $is_rejected
 * @property int|null $country_id
 * @property int|null $state_id
 * @property int|null $city_id
 * @property string|null $visa_type
 * @property string|null $get_at
 * @property string|null $expired_at
 * @property string|null $enter_country_at
 * @property string|null $exit_country_at
 * @property string|null $families
 * @property string|null $travel_reason
 * @property string|null $rejected_at
 * @property string|null $reject_reason
 * @property int|null $has_assessment
 * @property Carbon $created_at
 * @property Carbon|null $updated_at
 * @property-read \App\Models\City|null $city
 * @property-read \App\Models\Country|null $country
 * @property-read mixed $show_enter_country_at
 * @property-read mixed $show_enter_country_at_jalali
 * @property-read mixed $show_exit_country_at
 * @property-read mixed $show_exit_country_at_jalali
 * @property-read mixed $show_expired_at
 * @property-read mixed $show_expired_at_jalali
 * @property-read mixed $show_get_at
 * @property-read mixed $show_get_at_jalali
 * @property-read mixed $show_rejected_at
 * @property-read mixed $show_rejected_at_jalali
 * @property-read \App\Models\State|null $state
 * @property-read \App\Models\User|null $user
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserMedia> $userMedias
 * @property-read int|null $user_medias_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserMediaArchive> $userMediasArchive
 * @property-read int|null $user_medias_archive_count
 * @method static \Database\Factories\UserVisaHistoryFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|UserVisaHistory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserVisaHistory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserVisaHistory query()
 * @method static \Illuminate\Database\Eloquent\Builder|UserVisaHistory whereCityId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserVisaHistory whereCountryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserVisaHistory whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserVisaHistory whereEnterCountryAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserVisaHistory whereExitCountryAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserVisaHistory whereExpiredAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserVisaHistory whereFamilies($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserVisaHistory whereGetAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserVisaHistory whereHasAssessment($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserVisaHistory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserVisaHistory whereIsRejected($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserVisaHistory whereRejectReason($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserVisaHistory whereRejectedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserVisaHistory whereStateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserVisaHistory whereTravelReason($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserVisaHistory whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserVisaHistory whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserVisaHistory whereVisaType($value)
 * @mixin \Eloquent
 */
	class UserVisaHistory extends \Eloquent {}
}

namespace App\Models{
/**
 * Class Visa
 * This is the model class for table "visas"
 *
 * @property int                        $id
 * @property string|null                $type
 * @property string|null                $short_name
 * @property string                     $name
 * @property string                     $image
 * @property string|null                $description
 * @property string                     $status
 * @property int                        $is_show_text
 * @property Carbon|null                $created_at
 * @property Carbon|null                $updated_at
 * @property string|null                $deleted_at
 * @property-read Collection|Item[]     $accountingSteps
 * @property-read int|null              $accounting_steps_count
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @property-read Collection|Item[]     $executiveSteps
 * @property-read int|null              $executive_steps_count
 * @property-read string                $full_en_name
 * @property-read string                $full_name
 * @property-read string                $just_name
 * @property-read string|null        $image_path
 * @property-read string|null        $image_url
 * @property-read string|null        $show_created_at
 * @property-read string|null        $show_updated_at
 * @property-read Collection|Item[]  $items
 * @property-read int|null           $items_count
 * @property-read Collection|Label[] $labels
 * @property-read int|null           $labels_count
 * @property-read Collection|Step[]  $officerStep
 * @property-read int|null           $officer_step_count
 * @property mixed                   en_name
 * @method static Builder|Visa newModelQuery()
 * @method static Builder|Visa newQuery()
 * @method static Builder|Visa query()
 * @method static Builder|Visa whereCreatedAt($value)
 * @method static Builder|Visa whereDeletedAt($value)
 * @method static Builder|Visa whereDescription($value)
 * @method static Builder|Visa whereId($value)
 * @method static Builder|Visa whereImage($value)
 * @method static Builder|Visa whereIsShowText($value)
 * @method static Builder|Visa whereName($value)
 * @method static Builder|Visa whereShortName($value)
 * @method static Builder|Visa whereStatus($value)
 * @method static Builder|Visa whereType($value)
 * @method static Builder|Visa whereUpdatedAt($value)
 * @property string $en_name
 * @property-read Collection<int, \App\Models\Apply> $applies
 * @property-read int|null $applies_count
 * @property-read Collection<int, \App\Models\BusinessInformation> $businessInformation
 * @property-read int|null $business_information_count
 * @property-read Collection<int, \App\Models\Category> $categories
 * @property-read int|null $categories_count
 * @property-read Collection<int, \App\Models\Category> $category
 * @property-read int|null $category_count
 * @property-read Collection<int, \App\Models\ContractPackage> $contractPackage
 * @property-read int|null $contract_package_count
 * @property-read Collection<int, \App\Models\Document> $documents
 * @property-read int|null $documents_count
 * @property-read Collection<int, \App\Models\Group> $group
 * @property-read int|null $group_count
 * @property-read Collection<int, \App\Models\Lineup> $lineups
 * @property-read int|null $lineups_count
 * @property-read Collection<int, \App\Models\TemplateCategory> $templateCategories
 * @property-read int|null $template_categories_count
 * @method static \Database\Factories\VisaFactory factory(...$parameters)
 * @method static Builder|Visa whereEnName($value)
 * @mixin Eloquent
 */
	class Visa extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\VisaDocument
 *
 * @property int $id
 * @property int $visa_id
 * @property string $document_id
 * @property-read \App\Models\Visa|null $visa
 * @method static \Illuminate\Database\Eloquent\Builder|VisaDocument newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|VisaDocument newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|VisaDocument query()
 * @method static \Illuminate\Database\Eloquent\Builder|VisaDocument whereDocumentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|VisaDocument whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|VisaDocument whereVisaId($value)
 * @mixin \Eloquent
 */
	class VisaDocument extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\WorkExperience
 *
 * @property int $id
 * @property int $user_id
 * @property int|null $visa_id
 * @property int|null $apply_id
 * @property string|null $title
 * @property string|null $code
 * @property string|null $code_description
 * @property string|null $used_for
 * @property string|null $company
 * @property int|null $has_insurance
 * @property int|null $country_id
 * @property int|null $state_id
 * @property int|null $city_id
 * @property string|null $address
 * @property string|null $from_date
 * @property string|null $to_date
 * @property int|null $is_until_now
 * @property string|null $description
 * @property string|null $type
 * @property int|null $hours
 * @property string|null $user_draft
 * @property string|null $user_draft_status
 * @property string|null $user_draft_reject_note
 * @property string $status
 * @property string|null $reject_note
 * @property int|null $is_scenario
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activities
 * @property-read int|null $activities_count
 * @property-read \App\Models\Apply|null $apply
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\WorkExperienceArchive> $archive
 * @property-read int|null $archive_count
 * @property-read \App\Models\City|null $city
 * @property-read \App\Models\Country|null $country
 * @property-read mixed $show_from_date
 * @property-read mixed $show_to_date
 * @property-read \App\Models\State|null $state
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Template> $template
 * @property-read int|null $template_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Template> $templates
 * @property-read int|null $templates_count
 * @property-read \App\Models\User|null $user
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserMedia> $userMedias
 * @property-read int|null $user_medias_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserMediaArchive> $userMediasArchive
 * @property-read int|null $user_medias_archive_count
 * @property-read \App\Models\Visa|null $visa
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\WorkExperienceArchive> $workExperienceArchive
 * @property-read int|null $work_experience_archive_count
 * @method static \Database\Factories\WorkExperienceFactory factory(...$parameters)
 * @method static Builder|WorkExperience newModelQuery()
 * @method static Builder|WorkExperience newQuery()
 * @method static Builder|WorkExperience query()
 * @method static Builder|WorkExperience whereAddress($value)
 * @method static Builder|WorkExperience whereApplyId($value)
 * @method static Builder|WorkExperience whereCityId($value)
 * @method static Builder|WorkExperience whereCode($value)
 * @method static Builder|WorkExperience whereCodeDescription($value)
 * @method static Builder|WorkExperience whereCompany($value)
 * @method static Builder|WorkExperience whereCountryId($value)
 * @method static Builder|WorkExperience whereCreatedAt($value)
 * @method static Builder|WorkExperience whereDeletedAt($value)
 * @method static Builder|WorkExperience whereDescription($value)
 * @method static Builder|WorkExperience whereFromDate($value)
 * @method static Builder|WorkExperience whereHasInsurance($value)
 * @method static Builder|WorkExperience whereHours($value)
 * @method static Builder|WorkExperience whereId($value)
 * @method static Builder|WorkExperience whereIsScenario($value)
 * @method static Builder|WorkExperience whereIsUntilNow($value)
 * @method static Builder|WorkExperience whereRejectNote($value)
 * @method static Builder|WorkExperience whereStateId($value)
 * @method static Builder|WorkExperience whereStatus($value)
 * @method static Builder|WorkExperience whereTitle($value)
 * @method static Builder|WorkExperience whereToDate($value)
 * @method static Builder|WorkExperience whereType($value)
 * @method static Builder|WorkExperience whereUpdatedAt($value)
 * @method static Builder|WorkExperience whereUsedFor($value)
 * @method static Builder|WorkExperience whereUserDraft($value)
 * @method static Builder|WorkExperience whereUserDraftRejectNote($value)
 * @method static Builder|WorkExperience whereUserDraftStatus($value)
 * @method static Builder|WorkExperience whereUserId($value)
 * @method static Builder|WorkExperience whereVisaId($value)
 * @mixin \Eloquent
 */
	class WorkExperience extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\WorkExperienceArchive
 *
 * @property int $id
 * @property int $user_id
 * @property int|null $work_experiences_id
 * @property string|null $archive_name
 * @property string|null $title
 * @property string|null $code
 * @property string|null $code_description
 * @property string|null $used_for
 * @property string|null $company
 * @property int|null $has_insurance
 * @property int|null $country_id
 * @property int|null $state_id
 * @property int|null $city_id
 * @property string|null $address
 * @property string|null $from_date
 * @property string|null $to_date
 * @property int|null $is_until_now
 * @property string|null $description
 * @property string|null $type
 * @property int|null $hours
 * @property string|null $user_draft
 * @property string|null $user_draft_status
 * @property string|null $user_draft_reject_note
 * @property string $status
 * @property string|null $reject_note
 * @property int|null $is_scenario
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Activity> $activities
 * @property-read int|null $activities_count
 * @property-read \App\Models\City|null $city
 * @property-read \App\Models\Country|null $country
 * @property-read mixed $show_from_date
 * @property-read mixed $show_to_date
 * @property-read \App\Models\State|null $state
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Template> $templates
 * @property-read int|null $templates_count
 * @property-read \App\Models\User|null $user
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserMedia> $userMedias
 * @property-read int|null $user_medias_count
 * @property-read \App\Models\WorkExperience|null $workExperience
 * @method static \Database\Factories\WorkExperienceArchiveFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive query()
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereArchiveName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereCityId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereCodeDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereCompany($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereCountryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereFromDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereHasInsurance($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereHours($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereIsScenario($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereIsUntilNow($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereRejectNote($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereStateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereToDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereUsedFor($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereUserDraft($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereUserDraftRejectNote($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereUserDraftStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkExperienceArchive whereWorkExperiencesId($value)
 * @mixin \Eloquent
 */
	class WorkExperienceArchive extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\structureLabel
 *
 * @property int $id
 * @property string|null $title
 * @property string|null $en_title
 * @property-read mixed $full_name
 * @method static \Database\Factories\structureLabelFactory factory(...$parameters)
 * @method static Builder|structureLabel newModelQuery()
 * @method static Builder|structureLabel newQuery()
 * @method static Builder|structureLabel query()
 * @method static Builder|structureLabel whereEnTitle($value)
 * @method static Builder|structureLabel whereId($value)
 * @method static Builder|structureLabel whereTitle($value)
 * @mixin \Eloquent
 */
	class structureLabel extends \Eloquent {}
}

