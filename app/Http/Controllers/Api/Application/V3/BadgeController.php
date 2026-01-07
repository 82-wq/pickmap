<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Constants\AddressConstant;
use App\Constants\CertificateConstant;
use App\Constants\EducationConstant;
use App\Constants\LanguageCertificateConstant;
use App\Constants\TicketConstant;
use App\Constants\UserConstant;
use App\Constants\UserMediaConstant;
use App\Constants\WorkExperienceConstant;
use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Apply;
use App\Models\Certificate;
use App\Models\Education;
use App\Models\LanguageCertificate;
use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Models\User;
use App\Models\UserMedia;
use App\Models\WorkExperience;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BadgeController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }


    public function index(Request $request)
    {
        $userID = Auth::id();
        $applyID = $request->get('apply_id');

        // رمانی که استاتوس پروفایل پندینگ باشه یا تو لیست فایلا یکیشون پندینگ یا رجکت بود true بشه
        $user_status_identity_profile = $this->userStatusIdentityProfile($userID);

        //تو وضعیت سربازی لیست فایلا یکیشون پندینگ یا رجکت بود true بشه
        $user_status_identity_military = $this->userStatusIdentityMilitary($userID);

        //آدرس های ریجکتی یا در انظار داشته باشه
        $user_status_identity_address = $this->userStatusIdentityAddress($userID);


        // تو وضعیت زبان انگلیسی اگه یکی از موارد پندینگ یا رجکت باشن true بشه
        $user_status_section_language = $this->userStatusSectionLanguage($userID);

        // تو وضعیت تحصیلی اگه یکی از موارد پندینگ یا رجکت باشن true بشه
        $user_status_section_education = $this->userStatusSectionEducation($userID);

        // تو سوابق شغلی اولیه اگه یکی از موارد پندینگ یا رجکت باشن true بشه
        $user_status_section_final_work_experiences = $this->userStatusSectionFinalWorkExperiences($userID);

        // تو گواهی و سرتیفیکیت ها اگه یکی از موارد پندینگ یا رجکت باشن true بشه
        $user_status_section_certificate = $this->userStatusSectionCertificate($userID);

        //, // تو قسمت user-medias اگه قابلی پندینگ یا ریجکت بود  true بشه
        $user_status_apply_status_user_medias = $this->userStatusApplyStatusUserMedias($applyID);
        $user_status_apply_status_group_status = $this->userStatusApplyStatusGroupStatus($applyID);

        if(!$applyID){
            $apply_status = null;
            $user_status = [
                "identity" => [
                    'profile' => $user_status_identity_profile,
                    'military' => $user_status_identity_military,
                    'address' => $user_status_identity_address,
                    'result' => ($user_status_identity_profile
                        || $user_status_identity_military
                        || $user_status_identity_address),
                ],
                "section" => [
                    'languages_status' => $user_status_section_language,
                    'education_status' => $user_status_section_education,
                    'final_work_experiences_status' => $user_status_section_final_work_experiences,
                    'certificates_status' => $user_status_section_certificate,
                    'result' => ($user_status_section_language
                        || $user_status_section_education
                        || $user_status_section_final_work_experiences
                        || $user_status_section_certificate),
                ],
                'result' => ($user_status_identity_profile
                    || $user_status_identity_military
                    || $user_status_identity_address
                    || $user_status_section_language
                    || $user_status_section_education
                    || $user_status_section_final_work_experiences
                    || $user_status_section_certificate),
            ];
        }else{
            $user_status = null;
            $apply_status = [
                'user_medias' => $user_status_apply_status_user_medias,
                'implementation' => $user_status_apply_status_group_status,
            ];
        }



        $return = [
            'user_status' => $user_status,
            'apply_status' => $apply_status,
            'ticket' => $this->unreadTicketMessage($userID),
        ];
        return success_true($return);
    }


    private function unreadTicketMessage($userID)
    {
        $ticket = Ticket::query()
            ->whereNull('deleted_at')
            ->where(['user_id'=>$userID,'status'=>TicketConstant::Status_Answered])
            ->pluck('id')->toArray();

        if(!$ticket)
            return 0;

        $count =  TicketMessage::query()
            ->whereNull('deleted_at')
            ->whereIn('ticket_id',$ticket)
            ->where(['is_read' => 0,'role'=>'support'])
            ->pluck('ticket_id')->toArray();

        return count(array_unique($count));
    }

    private function userStatusIdentityProfile($userID)
    {
        $user = User::query()->where('id',$userID)
            ->with(['userMedias'])
            ->first();
        $auth_status = in_array(
            $user->auth_status,
            [
                UserConstant::STATUS_AUTH_REJECTED,
                UserConstant::STATUS_AUTH_PENDING
            ]
        );

        $user_media = $user->userMedias()
            ->whereIn('status',[UserMediaConstant::STATUS_PENDING,UserMediaConstant::STATUS_REJECTED])
            ->exists();
        return $user_media || $auth_status;
    }

    private function userStatusIdentityMilitary($userID)
    {
        $user = User::query()->where('id',$userID)
            ->with(['userMilitary'=>function ($q) {
                $q->with('userMedias');
            }])
            ->first();

        $military = $user->userMilitary->userMedias()
            ->whereIn('status',[UserMediaConstant::STATUS_PENDING,UserMediaConstant::STATUS_REJECTED])
            ->exists();
        return $military;
    }


    private function userStatusIdentityAddress($userID)
    {
        $address = Address::query()
            ->where(['user_id'=>$userID])
            ->whereIn('status',[AddressConstant::Status_Waiting,AddressConstant::Status_Not_Accepted])->exists();
        return $address;
    }

    private function userStatusSectionLanguage($userID)
    {
        $language = LanguageCertificate::query()
            ->where(['user_id'=>$userID])
            ->whereIn('status',[LanguageCertificateConstant::STATUS_Pending,LanguageCertificateConstant::STATUS_Rejected])->exists();

        return $language;
    }
    private function userStatusSectionEducation($userID)
    {
        $education = Education::query()
            ->where(['user_id'=>$userID])
            ->whereIn('status',[EducationConstant::STATUS_PENDING,EducationConstant::STATUS_REJECTED])->exists();

        return $education;
    }
    private function userStatusSectionFinalWorkExperiences($userID)
    {
        $workExperiences = WorkExperience::query()
            ->where(['user_id'=>$userID,'is_scenario'=>1])
            ->whereIn('status',[WorkExperienceConstant::STATUS_PENDING,EducationConstant::STATUS_REJECTED])->exists();

        return $workExperiences;
    }
    private function userStatusSectionCertificate($userID)
    {
        $Certificate = Certificate::query()
            ->where(['user_id'=>$userID])
            ->whereIn('status',[CertificateConstant::status_pending,CertificateConstant::status_rejected])->exists();

        return $Certificate;
    }

    private function userStatusApplyStatusUserMedias($applyID)
    {
        if(!$applyID) return false;

        $data = UserMedia::query()
            ->where(['apply_id'=>$applyID])
            ->whereIn('status',[UserMediaConstant::STATUS_PENDING,UserMediaConstant::STATUS_REJECTED])->exists();

        return  $data;

    }
    private function userStatusApplyStatusGroupStatus($applyID)
    {
        if(!$applyID) return false;

        $data = Apply::query()
            ->where(['id'=>$applyID])
            ->with(
                [
                    'groups' => function ($q) {
                        $q->where('status','open');
                    }
                ]
            )->first();

        $status = false;
        if($data && $data->groups){
            foreach ($data->groups as $group) {
                if($group->structure_count && ($group->structure_count->all_form_not_accepted > 0 || $group->structure_count->all_form_waiting > 0)){
                    $status = true;
                    break;
                }
            }
        }
        return  $status;

    }
}
