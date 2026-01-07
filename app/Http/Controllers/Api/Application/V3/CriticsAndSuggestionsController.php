<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Http\Controllers\Controller;
use App\Http\Controllers\MailSender;
use App\Http\Requests\Api\Application\V3\CriticsAndSuggestions\CriticStoreRequest;
use App\Http\Resources\Application\V3\CertificateResource;
use App\Models\Certificate;
use App\Models\CriticsAndSuggestions;
use App\Models\User;
use Illuminate\Http\Request;

class CriticsAndSuggestionsController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth:sanctum')->only('store');
    }

    function store(CriticStoreRequest $request)
    {
        $user = User::query()->where(['id' => auth()->id()])->first();
        if($user && $user->type != 'user'){
            $certificate = CriticsAndSuggestions::create(MagicQuery(CriticsAndSuggestions::columns(), collect($request->validated()), collect()));
            $certificate->refresh();
            //        $createContent = $this->makeContent($certificate->id);
            return success_true($certificate,__('created successfully'));
        }else{
            return success_false(['error' => [__('Access denied!')]]);
        }
    }

//    private function makeContent($id){
//        $data = CriticsAndSuggestions::query()->where(['id'=>$id])->with(['user'])->first();
//        $message = '';
//        $message .= '<p><b>' . __('Client') . '</b>: ' . $data->user->full_name .'</p>';
//        $message .= '<p><b>' . __('Text message') . '</b>:</p>';
//        $message .= '<p>' . $data->content . '</p>';
//        //send email
//        $MailSender = new MailSender();
//        $MailSender->sendEmail('visapick.it@gmail.com',$message);
//        return $MailSender;
//    }
}
