<?php

namespace App\Http\Controllers;

use App\Mail\UserApplyAssessmentNotificationEmail;
use App\Mail\UserApplyInvatationStateNotificationEmail;
use App\Mail\UserAuthForgetPasswordNotificationEmail;
use App\Mail\UserAuthLoginNotificationEmail;
use App\Mail\UserAuthLoginNotificationEmailV2;
use App\Mail\UserDocumentAssignNotificationEmail;
use App\Mail\UserTicketNotificationEmail;
use App\Models\User;
//use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Mail;

class VisaPickMailSender extends Controller
{
    protected $userName = 'info@visapick.com';
//    protected $userName = 'visapickmap@gmail.com';
//    protected $userName = '7c31dc001@smtp-brevo.com';
    protected $password = 'ACbZG58D$pk0uo:1';
//    protected $password = 'cfvhfwbunyhraruo';
//    protected $password = 'cfvhfwbunyhraruo';
//    protected $password = 'RDA3GdSKxszgwfW1';
//    protected $serverAddress = 'smtp.gmail.com';
    protected $serverAddress = 'mail.visapick.com';
//    protected $serverAddress = 'smtp-relay.brevo.com';

    /**
     * userIds array of user id []
     * pattern in [ticket_number,document_assign,auth_login]
     * parameter if have parameter like number or .... user this ass array. example: [ticket_number=>123456]
     *
     * this function is only for Visapick users
     * @param $userIds
     * @param $pattern
     * @param $parameter
     * @return bool
     */
    public function Send($userIds, $pattern, $parameter = null)
    {
        //find user Email address
        if (!empty($userIds)) {
            foreach ($userIds as $userId) {
                $userEmail = User::where(['id' => $userId])->value('email');
                if (!empty($userEmail) && !empty($pattern)) {
                    if ($pattern == 'ticket') {
                        Mail::to($userEmail)->send(new UserTicketNotificationEmail($parameter['ticket_number']));
                    } elseif ($pattern == 'document_assign') {
                        Mail::to($userEmail)->send(new UserDocumentAssignNotificationEmail());
                    } elseif ($pattern == 'auth_login') {
                        Mail::to($userEmail)->send(new UserAuthLoginNotificationEmail($parameter['code']));
                    } elseif ($pattern == 'auth_forget_password') {
                        Mail::to($userEmail)->send(new UserAuthForgetPasswordNotificationEmail($parameter['code']));
                    }elseif ($pattern == 'apply_assessment') {
                        Mail::to($userEmail)->send(new UserApplyAssessmentNotificationEmail($parameter['full_name'],$parameter['assessment_deadline'],$parameter['link']));
                    }elseif ($pattern == 'apply_invitation_state') {
                        Mail::to($userEmail)->send(new UserApplyInvatationStateNotificationEmail($parameter['full_name'],$parameter['state_comment_deadline'],$parameter['link']));
                    }

                }
            }
        }
        return true;
    }

    /**
     *
     * this function get list of emails as array = ['example@gmial.com','example2@gmail.com']
     * & parent name in = [ticket_number,document_assign,auth_login]
     *
     * You can call every where and send Email
     *
     * EXA:
     * $email = new VisaPickMailSender;
     * $email->SendByEmailAddresses([$user->email],'ticket',['ticket_number'=>$ticket->ticket_number]);
     *
     * @param $emails
     * @param $pattern
     * @param $parameter
     * @return array|bool
     */
    public function SendByEmailAddresses($emails, $pattern, $parameter = null)
    {
        if (!empty($emails)) {
            foreach ($emails as $email) {
                try {
                    if ($pattern == 'ticket') {
                        Mail::to($email)->send(new UserTicketNotificationEmail($parameter['ticket_number']));
                    } elseif ($pattern == 'document_assign') {
                        Mail::to($email)->send(new UserDocumentAssignNotificationEmail());
                    } elseif ($pattern == 'auth_login') {
                        Mail::to($email)->send(new UserAuthLoginNotificationEmail($parameter['code']));
                    } elseif ($pattern == 'auth_forget_password') {
                        Mail::to($email)->send(new UserAuthForgetPasswordNotificationEmail($parameter['code']));
                    } elseif ($pattern == 'apply_assessment') {
                        Mail::to($email)->send(new UserApplyAssessmentNotificationEmail($parameter['full_name'],$parameter['assessment_deadline'],$parameter['link']));
                    } elseif ($pattern == 'apply_invitation_state') {
                        Mail::to($email)->send(new UserApplyInvatationStateNotificationEmail($parameter['full_name'],$parameter['state_comment_deadline'],$parameter['link']));
                    }

                } catch (\Exception $e) {

                    if ($pattern == 'ticket') {
                        Mail::driver('smtp2')->to($email)->send(new UserTicketNotificationEmail($parameter['ticket_number']));
                    } elseif ($pattern == 'document_assign') {
                        Mail::driver('smtp2')->to($email)->send(new UserDocumentAssignNotificationEmail());
                    } elseif ($pattern == 'auth_login') {
                        Mail::driver('smtp2')->to($email)->send(new UserAuthLoginNotificationEmail($parameter['code']));
                    } elseif ($pattern == 'auth_forget_password') {
                        Mail::driver('smtp2')->to($email)->send(new UserAuthForgetPasswordNotificationEmail($parameter['code']));
                    } elseif ($pattern == 'apply_assessment') {
                        Mail::driver('smtp2')->to($email)->send(new UserApplyAssessmentNotificationEmail($parameter['full_name'],$parameter['assessment_deadline'],$parameter['link']));
                    } elseif ($pattern == 'apply_invitation_state') {
                        Mail::driver('smtp2')->to($email)->send(new UserApplyInvatationStateNotificationEmail($parameter['full_name'],$parameter['state_comment_deadline'],$parameter['link']));
                    }
                    //return true;//['status' => 500, 'message' => $e->getMessage()];
                }
//                finally {
//                    return ['status' => 500, 'message' => __("Server Error")];
//                }
            }
        }
        return true;
    }
}
