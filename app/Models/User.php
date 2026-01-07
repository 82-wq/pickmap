<?php

namespace App\Models;

use App\Constants\ApplyConstant;
use App\Constants\CategoryConstant;
use App\Constants\DocumentConstant;
use App\Constants\RoleConstant;
use App\Constants\UserConstant;
use App\Http\Resources\Application\V3\UserMediaResource;
use App\Notifications\ResetPassword;
use App\Traits\CheckApiTokens;
use Eloquent;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Contracts\Routing\UrlGenerator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Notifications\DatabaseNotificationCollection;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Morilog\Jalali\CalendarUtils;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Models\Activity;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Permission\Traits\HasRoles;
use NotificationChannels\WebPush\HasPushSubscriptions;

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
 * @property string|null $mobile_verified_at
 * @property string|null $type
 * @method static Builder|User whereMobileVerifiedAt($value)
 * @method static Builder|User whereType($value)
 * @mixin Eloquent
 */
class User extends Authenticatable implements MustVerifyEmail
{
    use CheckApiTokens, HasRoles, LogsActivity, Notifiable, HasFactory;

    protected $table = 'users';

    protected $guarded = [];

    /**
     * Retrieve the database columns associated with the User model.
     *
     * @param array $array Any additional columns to be included.
     * @return array List of columns.
     */
    public static function columns(array $array = [])
    {
        $columns = [
            'first_name',
            'last_name',
            'en_first_name',
            'en_last_name',
            'country_id',
            'state_id',
            'city_id',
            'email',
            'email_two',
            'avatar',
            'national_code',
            'passport_number',
            'country_code',
            'mobile',
            'mobile_two',
            'relation_state',
            'partner_name',
            'en_partner_name',
            'children_number',
            'children_names',
            'password',
            'uph',
            'ticket_date',
            'status',
            'lang',
            'timezone',
            'format_date',
            'api_token',
            'can_change_theme',
            'theme',
            'can_change_theme_details',
            'theme_details',
            'birth_date',
            'is_death',
            'death_date',
            'gender',
            'passport_expired_at',
            'is_education_force',
            'education_last_certificate',
            'is_work_experience_force',
            'is_language_certificate_force',
            'auth_status',
            'client_note',
            'system_note',
            'married_at',
            'description',
            'address',
            'education_status',
            'work_experience_status',
            'language_certificate_status',
            'gap_status',
            'divorced_at',
            'old_passport_is_active',
            'old_passport_number',
            'old_passport_country_id',
            'old_passport_first_name',
            'old_passport_last_name',
            'old_passport_created_at',
            'old_passport_expired_at',
            'residence_status',
            'mobile_verified_at',
            'type',
            'register_from',
            'language_check_level_date',
            'language_check_level',
            //'fcm_token'
        ];

        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }

        return $columns;
    }


    // Specific columns that can be updated by clients
    const clientUpdateColumns = [
        'first_name',
        'last_name',
        'en_first_name',
        'en_last_name',
        'country_id',
        'state_id',
        'city_id',
        'email',
        'avatar',
        'national_code',
        'passport_number',
        'country_code',
        'mobile',
        'relation_state',
        'children_number',
        'lang',
        'birth_date',
        'is_death',
        'death_date',
        'gender',
        'passport_expired_at',
        'education_last_certificate',
        'married_at',
        'divorced_at',
        'old_passport_is_active',
        'old_passport_number',
        'old_passport_country_id',
        'old_passport_first_name',
        'old_passport_last_name',
        'old_passport_created_at',
        'old_passport_expired_at',
        //'fcm_token',
    ];

    // Attributes that should be hidden for arrays
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Attributes that should be cast to native types
    protected $casts = [
        'email_verified_at' => 'datetime',
        'ticket_date'       => 'date:Y-m-d',
        'system_note'       => 'collection'
    ];

    public $appends = [
        'avatar_url',
        'full_name',
        'full_partner_name',
        'show_created_at',
        'show_updated_at',
        'show_passport_expired_at',
        'show_birth_date',
        'show_death_date',
        'show_age',
        'show_married_at',
        'show_divorced_at',
        'show_military_start_date',
        'show_military_end_date',
        'show_relation_state',
        'children_num',
        'date_format',
        'show_language_check_level_date',
    ];
    /**
     * Check if the user has the 'superAdmin' role.
     *
     * @return bool
     */
    public function getIsSuperAdminAttribute()
    {
        return in_array('superAdmin',$this->roles->pluck('name')->toArray());
    }
    /**
     * Check if the user has the 'superAdmin' role.
     *
     * @return bool
     */
    public function getShowLanguageCheckLevelDateAttribute()
    {
        return !empty($this->language_check_level_date) ? Carbon::parse($this->language_check_level_date)->format('Y/m/d') : null;
    }

    /**
     * Get the URL of the user's avatar.
     *
     * @return string
     */
    public function getAvatarUrlAttribute()
    {
        return !empty($this->avatar) ? url('/') . '/' . $this->avatar : url('/assets/images/avatar.png');
    }

    /**
     * Get the full name of the user based on language settings.
     *
     * @return string
     */
    public function getFullNameAttribute()
    {
        if (auth()->check() && auth()->user()->lang == 'fa' && (!empty($this->first_name) || !empty($this->last_name))) {
            $fullName = $this->first_name . ' ' . $this->last_name;
        }
        elseif (!empty($this->en_first_name) || !empty($this->en_last_name)) {
            $fullName = $this->en_first_name . ' ' . $this->en_last_name;
        }
        else {
            $fullName = "No Name";
        }
        return $fullName;
    }

    // Other accessor methods for formatted dates and attributes
    public function getFullPartnerNameAttribute()
    {
        return "expire";
        //        return !empty($this->partner) ? $this->partner->full_name : '';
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
    public function getShowCreatedAtJalaliAttribute()
    {
        $date = $this->created_at;
        return !empty($date) ? jdate($date)->format('Y-m-d') : null;
    }


    public function getShowRelationStateAttribute()
    {
        return UserConstant::getItem($this->relation_state, empty(UserConstant::RELATION_STATES[$this->relation_state]) ? null : UserConstant::RELATION_STATES[$this->relation_state]);
    }

    /**
     * @return string|null
     */
    public function getShowUpdatedAtAttribute()
    {
        return changeDateFormat($this->updated_at, UserCustomFormat() . " - H:i");
    }
    public function getShowUpdatedAtJalaliAttribute()
    {
        $date = $this->updated_at;
        return !empty($date) ? jdate($date)->format('Y-m-d') : null;
    }

    public function getShowPassportExpiredAtAttribute()
    {
        return changeDateFormat($this->passport_expired_at, UserCustomFormat());
    }

    public function getShowBirthDateAttribute()
    {
        return changeDateFormat($this->birth_date, UserCustomFormat());
    }

    public function getShowDeathDateAttribute()
    {
        return changeDateFormat($this->death_date, UserCustomFormat());
    }

    public function getShowAgeAttribute()
    {
        return age($this->birth_date);
    }

    public function getShowMarriedAtAttribute()
    {
        return changeDateFormat($this->married_at, UserCustomFormat());
    }


    public function getShowDivorcedAtAttribute()
    {
        return changeDateFormat($this->divorced_at, UserCustomFormat());
    }


    public function getShowMilitaryStartDateAttribute()
    {
        return changeDateFormat($this->military_start_date, UserCustomFormat());
    }


    public function getShowMilitaryEndDateAttribute()
    {
        return changeDateFormat($this->military_end_date, UserCustomFormat());
    }
    public function getDateFormatAttribute()
    {
        return UserCustomFormat(true);
    }

    /**
     * @param string $token
     */
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new ResetPassword($token));
    }


    /**
     * @return hasMany
     */
    public function dependents(): HasMany
    {
        return $this->hasMany(Dependent::class);
    }

    public function userNotifications(): HasMany
    {
        return $this->hasMany(UserNotifications::class,'user_id');
    }

    public function criticsAndSuggestions()
    {
        return $this->hasMany(CriticsAndSuggestions::class, 'user_id');
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class, 'user_id');
    }

    public function userDeviceToken()
    {
        return $this->hasMany(UserDeviceToken::class, 'user_id');
    }

    public function ticketTemplate()
    {
        return $this->hasMany(TicketTemplate::class, 'user_id');
    }

    public function contactus()
    {
        return $this->hasMany(Contactus::class, 'user_id');
    }
    public function businessInformation()
    {
        return $this->hasMany(BusinessInformation::class, 'user_id');
    }


    /**
     * @return hasMany
     */
    public function citizenship(): HasMany
    {
        return $this->hasMany(CitizenshipOrPr::class);
    }

    public function tripsHistory(): HasMany
    {
        return $this->hasMany(TripHistory::class);
    }


    public function tripHistory(): HasMany
    {
        return $this->hasMany(TripHistory::class);
    }

    /**
     * @return BelongsTo
     */
    public function country()
    {
        return $this->belongsTo(Country::class,'country_id');
    }

    /**
     * @return BelongsTo
     */
    public function oldPassportCountry()
    {
        return $this->belongsTo(Country::class,'old_passport_country_id');
    }

    /**
     * @return BelongsTo
     */
    public function state()
    {
        return $this->belongsTo(State::class);
    }

    /**
     * @return BelongsTo
     */
    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function militaryState()
    {
        return $this->belongsTo(State::class, 'military_state_id');
    }

    public function militaryCity()
    {
        return $this->belongsTo(City::class, 'military_city_id');
    }

    /**
     * @return HasMany
     */
    public function applies()
    {
        return $this->hasMany(Apply::class)->orderby('id', 'DESC');
    }

 /**
     * @return HasMany
     */
    public function applyByOperatorId()
    {
        return $this->hasOne(Apply::class,'operator_id');
    }

   /**
     * @return HasMany
     */
    public function applyOperator()
    {
        return $this->hasMany(Apply::class,'operator_id')->orderby('id', 'DESC');
    }

    /**
     * @return HasMany
     */
    public function applyOperatorInprogressFile()
    {
        return $this->hasMany(Apply::class,'operator_id')
            ->where(['status'=>ApplyConstant::Status_In_progress])
            ->orderby('id', 'DESC');
    }

    /**
     * @return HasMany
     */
    public function notes()
    {
        return $this->hasMany(Note::class)->where('for', 'self')->orderby('id', 'DESC');
    }

    /**
     * @return HasMany
     */
    public function advisors()
    {
        return $this->hasMany(Note::class)->where('for', 'advisor')->orderby('id', 'DESC');
    }

    /**
     * @return HasMany
     */
    public function medias()
    {
        return $this->hasMany(Media::class);
    }

    /**
     * @return HasMany
     */
    public function bells()
    {
        return $this->hasMany(Bell::class)->orderby('id', 'DESC');
    }

    /**
     * @return HasMany
     */
    public function chats()
    {
        return $this->hasMany(Chat::class);
    }

    /**
     * @return HasMany
     */
    public function addresses()
    {
        return $this->hasMany(Address::class);
    }

    /**
     * @return HasMany
     */
    public function installments()
    {
        return $this->hasMany(Installment::class)->orderby('id', 'DESC');
    }

    /**
     * @return HasMany
     */
    public function services()
    {
        return $this->hasMany(Reservation::class)->orderby('id', 'DESC');
    }

    public function admission()
    {
        return $this->hasMany(Admission::class, 'user_id');
    }

    /**
     * @return HasMany
     */
    public function services5X()
    {
        return $this->hasMany(Reservation::class)->where('type', '5X')->orderby('id', 'DESC');
    }

    /**
     * @return HasMany
     */
    public function servicesFileNote()
    {
        return $this->hasMany(Reservation::class)->where('type', 'FileNote')->orderby('id', 'DESC');
    }

    public function father()
    {
        return $this->belongsTo(User::class, 'father_id', 'id');
    }

    public function mother()
    {
        return $this->belongsTo(User::class, 'mother_id', 'id');
    }

    public function partner()
    {
        return $this->belongsTo(User::class, 'partner_id', 'id');
    }

    // Doesn't work with with()
    public function children()
    {
        if ($this->gender === UserConstant::FEMALE) {
            return $this->hasMany(User::class, 'mother_id', 'id');
        }
        else if ($this->gender === UserConstant::MALE) {
            return $this->hasMany(User::class, 'father_id', 'id');
        }
        // else must be deleted after update gender
        else {
            return $this->hasMany(User::class, 'father_id', 'id');
        }
    }

    /*
        Do not use this function, it is only for calculations
        This function return mother's children
    */
    public function motherChildren()
    {
        return $this->hasMany(User::class, 'mother_id', 'id');
    }

    /*
        Do not use this function, it is only for calculations
        This function return father's children
    */
    public function fatherChildren()
    {
        return $this->hasMany(User::class, 'father_id', 'id');
    }

    public function SMSValidationCode()
    {
        return $this->hasMany(VerificationCode::class, 'user_id');
    }

    public function getChildrenNumAttribute()
    {
        return $this->motherChildren()->count() + $this->fatherChildren()->count();
    }


    public function userMedias()
    {
        return $this->morphMany(UserMedia::class, 'mediaable');
    }


    public function userMediasArchive()
    {
        return $this->morphMany(UserMediaArchive::class, 'mediaable');
    }


    public function getUserRelatedUserIds(): \Illuminate\Support\Collection
    {
        $userRelations = collect([$this]);
        if (!empty($this->partner)) {
            $userRelations = $userRelations->merge([$this->partner]);
        }
        if (!empty($this->children)) {
            $userRelations = $userRelations->merge($this->children);
        }
        if (!empty($this->father)) {
            $userRelations = $userRelations->merge([$this->father]);
            if (!empty($this->father->children)) {
                $userRelations = $userRelations->merge($this->father->children);
            }
        }
        if (!empty($this->mother)) {
            $userRelations = $userRelations->merge([$this->mother]);
            if (!empty($this->mother->children)) {
                $userRelations = $userRelations->merge($this->mother->children);
            }
        }
        return $userRelations->unique('id')->values()->pluck('id')->filter();
    }

    /**
     * @throws ValidationException
     */
    public function getUserOrUserFamilyByRequest($userId): User
    {
        $userId = is_object($userId) ? $userId->user_id : $userId;
        if (! $userId) {
            return $this;
        }
        else {
            if (in_array($userId, $this->getUserRelatedUserIds()->toArray())) {
                return User::where('id', $userId)->first();
            }
            else {
                throw ValidationException::withMessages([
                    'user_id' => 'دسترسی ندارید'
                ]);
            }
        }
    }

    public function assignIdentityDocumentsToUser()
    {
        $documents = Document::query()->where('category_id', CategoryConstant::IDENTITY_CATEGORY_ID)->get();
        foreach ($documents as $document) {
            foreach ($this->userMedias as $user_media) {
                if ($document->id === $user_media->document_id) {
                    continue 2;
                }
            }
            $user_media = new UserMedia();
            $user_media->document_id = $document->id;
            $this->userMedias()->save($user_media);
        }
    }

    public function userIdentityMedias()
    {
        return $this->morphMany(UserMedia::class, 'mediaable')->whereNull('apply_id');
    }


    public function educations()
    {
        return $this->hasMany(Education::class)
            ->whereNull('deleted_at')
            ->orderBy('id', 'desc');
    }

    /**
     * @return HasMany
     * @test
     */
    public function education()
    {
        return $this->hasMany(Education::class);
    }

    public function educationsMedia()
    {
        return $this->hasManyThrough(UserMedia::class,Education::class,'user_id','mediaable_id','id')->where('mediaable_type',Education::class);
    }

    public function workExperiences()
    {
        return $this->hasMany(WorkExperience::class)
            ->whereNull('is_scenario')
            ->whereNull('deleted_at')
            ->orWhere('is_scenario', false)
            ->orderBy('to_date', 'desc')
            ->orderBy('id', 'desc');
    }


    public function certificate()
    {
        return $this->hasMany(Certificate::class)
            ->whereNull('deleted_at')
            ->with(['visas'])->orderBy('created_at', 'desc');
    }


    public function workExperiencesMedia()
    {
        return $this->hasManyThrough(UserMedia::class,WorkExperience::class,'user_id','mediaable_id','id')
        ->where('is_scenario', false)->where('mediaable_type',WorkExperience::class)
        ->orderBy('to_date', 'desc');
    }

    public function workExperiencesScenario()
    {
        return $this->hasMany(WorkExperience::class)
            ->where('is_scenario', true)
            ->whereNull('deleted_at')
            ->orderBy('from_date', 'asc')
            ->orderBy('to_date', 'DESC');
    }


    public function workExperiencesScenarioMedia()
    {
        return $this->hasManyThrough(UserMedia::class,WorkExperience::class,'user_id','mediaable_id','id')->where('is_scenario', true)
        ->where('mediaable_type',WorkExperience::class)->orderBy('to_date', 'desc');
    }

    public function languageCertificates()
    {
        return $this->hasMany(LanguageCertificate::class)
            ->whereNull('deleted_at')
            ->orderBy('id', 'desc');
    }

    public function languageCertificatesMedia()
    {
        return $this->hasManyThrough(UserMedia::class,LanguageCertificate::class,'user_id','mediaable_id','id')->where('mediaable_type',LanguageCertificate::class);
    }

    public function userChanges()
    {
        return $this->hasMany(UserChange::class)->orderBy('id', 'desc');
    }

    public function australianFamilies()
    {
        return $this->hasMany(AustralianFamily::class)->orderBy('id', 'desc');
    }

    public function visaHistories()
    {
        return $this->hasMany(UserVisaHistory::class)->orderBy('id', 'desc');
    }

    /** only for test */
    public function userVisaHistory()
    {
        return $this->hasMany(UserVisaHistory::class)->orderBy('id', 'desc');
    }

    public function assessments()
    {
        return $this->hasMany(UserAssessment::class)->orderBy('id', 'desc');
    }

    /** only for test */
    public function userAssessment()
    {
        return $this->hasMany(UserAssessment::class)->orderBy('id', 'desc');
    }
    /** only for test */
    public function userAssessmentMade()
    {
        return $this->hasMany(UserAssessmentMade::class);
    }

    public function gaps()
    {
        return $this->hasMany(Gap::class)->orderBy('id', 'desc');
    }

    public function scenario(): HasOne
    {
        return $this->hasOne(Scenario::class);
    }

    public function userMilitary(): HasOne
    {
        return $this->hasOne(UserMilitary::class);
    }

    /**
     * Scope a query to only include popular users.
     *
     * @param string $keyword
     * @param array  $columns
     *
     * @return Builder
     */
    public static function WhereLike($keyword = '', $columns = [
        'first_name',
        'last_name',
        'en_first_name',
        'en_last_name',
        'email',
        'mobile',
        'national_code',
        'passport_number'
    ])
    {
//        return self::where(function (Builder $q) use ($keyword, $columns) {
//            foreach ($columns as $column) {
//                $q->orWhere($column, 'LIKE', "%{$keyword}%");
//            }
//        });

        return self::Filter(request())->where(function (Builder $q) use ($keyword, $columns) {
            $q->orWhereRaw("concat(first_name, ' ', last_name) like '%$keyword%'")->orWhereRaw("concat(en_first_name, ' ', en_last_name) like '%$keyword%'");
            foreach ($columns as $column) {
                $q->orWhere($column, 'like', "%{$keyword}%");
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
        /** @var User $user */
        $user = Auth::User();
        $q = self::query()->select($columns);
        if (!empty($request->id)) {
            $q->where('id', $request->id);
        }
        if (!empty($request->user_id)) {
            $q->where('id', $request->user_id);
        }
        if (!empty($request->operator_id)) {
            $q->where('id', $request->operator_id);
        }
        if (!empty($request->status)) {
            $q->where('status', $request->status);
        }
        if (!empty($request->relation_state)) {
            $q->where('relation_state', $request->relation_state);
        }
        if ($request->is_chunk_apply) {
            $q->whereIn('id', $request->chunk_list_user_ids);
        }
        if (!empty($request->guard) && $request->guard == 'clients') {
            $q->notRole(RoleConstant::OPERATORS_ROLES);
        }
        if (!empty($request->guard) && $request->guard == 'operators') {
            $q->Role(RoleConstant::OPERATORS_ROLES);
        }
        if (!empty($request->role)) {
            $q->Role([$request->role]);
        }
        if (isset($user) && !empty($user->getRoleNames()) && in_array('client', $user->getRoleNames()->toArray())) {
            $q->where('id', '<', 0);
        }
        if (!empty($request->with_out)) {
            switch ($request->with_out) {
                case 'family':
                    $q->where('relation_state', 'married');
                    $q->whereHas('applies', function ($query) {
                        $query->whereIn('status', ['open']);
                    });
                    //                    $q->has('applies', '>', 0);
                    $q->has('father', '=', 0);
                    $q->has('mother', '=', 0);
                    $q->has('partner', '=', 0);
                    $q->has('motherChildren', '=', 0);
                    $q->has('fatherChildren', '=', 0);
                    break;
                case 'gender':
                    $q->whereNull('gender');
                    break;
                case 'birthdate':
                    $q->whereNull('birth_date');
                    break;
                default:
                    break;
            }
        }
        return $q;
    }

    /**
     * Scope the model query to certain roles only.
     *
     * @param \Illuminate\Database\Eloquent\Builder                                         $query
     * @param string|array|\Spatie\Permission\Contracts\Role|\Illuminate\Support\Collection $roles
     * @param string                                                                        $guard
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeRole2(Builder $query, $roles, $guard = null): Builder
    {
//        dd($query);
        if ($roles instanceof Collection) {
            $roles = $roles->all();
        }

        if (!is_array($roles)) {
            $roles = [$roles];
        }

        $roles = array_map(function ($role) use ($guard) {
            if ($role instanceof Role) {
                return $role;
            }

            $method = is_numeric($role) ? 'findById' : 'findByName';
            $guard = $guard ?: $this->getDefaultGuardName();
            $roleClass = $this->getRoleClass();
            if (method_exists($roleClass, $method)) {
                dd($roleClass);
                return $roleClass->{$method}( (string) $role, (string) $guard);
            }
////            return null;
//            return $this->getRoleClass()->{$method}($role, $guard);
            return $this->getRoleClass()->{$method}($role, $guard);
        }, $roles);

//        return $query->whereHas('roles', function ($query) use ($roles) {
//            $query->where(function ($query) use ($roles) {
//                foreach ($roles as $role) {
//                    if ($role) { // چک کردن اینکه آیا نقش معتبر است یا نه
//                        $query->orWhere(config('permission.table_names.roles') . '.id', $role->id);
//                    }
//                }
//            });
//        });
//
        return $query->whereHas('roles', function ($query) use ($roles) {
            $query->where(function ($query) use ($roles) {
                foreach ($roles as $role) {
                    $query->orWhere(config('permission.table_names.roles') . '.id', $role->id);
                }
            });
        });
    }


    public function scopeNotRole(Builder $query, $roles, $guard = null): Builder
    {
        if ($roles instanceof Collection) {
            $roles = $roles->all();
        }

        if (!is_array($roles)) {
            $roles = [$roles];
        }

        $roles = array_map(function ($role) use ($guard) {
            if ($role instanceof Role) {
                return $role;
            }

            $method = is_numeric($role) ? 'findById' : 'findByName';
            $guard = $guard ?: $this->getDefaultGuardName();

            return $this->getRoleClass()->{$method}($role, $guard);
        }, $roles);

        return $query->whereHas('roles', function ($query) use ($roles) {
            $query->where(function ($query) use ($roles) {
                foreach ($roles as $role) {
                    $query->where(config('permission.table_names.roles') . '.id', '!=', $role->id);
                }
            });
        });
    }

    public function tapActivity(Activity $activity, string $eventName)
    {
        $activity->properties = $this->getChanges();
    }

    public function actionPlans()
    {
        return $this->belongsToMany(ActionPlan::class, 'action_plan_user', 'user_id', 'action_plan_id')->withPivot('comment', 'type', 'created_at', 'updated_at');
    }

    public function notifications()
    {
        return $this->hasMany(ActionPlanNotification::class, 'user_id');
    }

    public function applyFamily()
    {
        return $this->hasMany(ApplyFamily::class, 'user_id');
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults();
        // TODO: Implement getActivitylogOptions() method.
    }
}
