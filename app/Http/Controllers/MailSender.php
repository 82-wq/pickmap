<?php

namespace App\Http\Controllers;

use App\Mail\CriticsAndSuggestionsEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Mail;
use MailerSend\Helpers\Builder\ActivityParams;
use MailerSend\LaravelDriver\MailerSendTrait;
use Illuminate\Mail\Mailable;
use MailerSend\Helpers\Builder\Variable;
use MailerSend\Helpers\Builder\Personalization;
use MailerSend\MailerSend;
use MailerSend\Helpers\Builder\Recipient;
use MailerSend\Helpers\Builder\EmailParams;
use Illuminate\Support\Facades\Request;


/**
 * we dont use mailsender
 * use info@visapick.com
 */
class MailSender extends Controller
{
    private $token = 'mlsn.948f21f6acbe593d5f7ca47152c010097740074b5b0885f3981bf6698677c777';
    private $setFrom = 'info@visapick.com';
    private $setFromName = 'Visapickmap';
    private $setSubject = "Critics and suggestions";

    public function sendEmail($to = 'visapick.it@gmail.com',$messageContent = '<p></p>',Request $request = null)
    {
        $mailersend = new MailerSend(['api_key' => $this->token]);

        $recipients = [
            new Recipient($to, $to),
        ];

        $emailParams = (new EmailParams())
            ->setText('')
            ->setTemplateId(null)
            ->setFrom($this->setFrom)
            ->setFromName($this->setFromName)
            ->setRecipients($recipients)
            ->setSubject(__($this->setSubject))
            ->setHtml($messageContent);

        try {
            $mailersend->email->send($emailParams);
        }catch (\Exception $exception){
            return abort(500,'Some thing wrong call MehrdadShirvan :)');
        }
        return true;
    }
}
