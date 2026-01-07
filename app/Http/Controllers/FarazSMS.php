<?php

namespace App\Http\Controllers;

class FarazSMS extends Controller
{
    //token & sender details
    private $token = '';
    private $numberLogin = '09199312019';
    private $passLogin = 'justdoitSEPEHR123$%^';
//    private $senderNumber = '98100058493000';
    private $senderNumber = '983000505';
    //main server url
    private $url = 'https://ippanel.com/services.jspd';
    // array receivers [912...., 922...., ]
    private $numbers = [];


    protected function SendNormal($numbers, $message)
    {
        if (empty($numbers))
            return success_false('شماره وارد نشده');
        if (empty($message))
            return success_false('پیامی وارد نشده');
        $rcpt_nm = $this->numbers;
        $param = [
            'uname' => $this->numberLogin,
            'pass' => $this->passLogin,
            'from' => $this->senderNumber,
            'message' => $message,
            'importance' => 'quick',
            'sms_notification' => 'yes',
            'to' => json_encode($rcpt_nm),
            'op' => 'send',
        ];

        try {
            $handler = curl_init($this->url);
            curl_setopt($handler, CURLOPT_CUSTOMREQUEST, "POST");
            curl_setopt($handler, CURLOPT_POSTFIELDS, $param);
            curl_setopt($handler, CURLOPT_RETURNTRANSFER, true);
            $response2 = curl_exec($handler);
        } catch (\Exception $e) {
            $response2 = null;
        }
        return true;
    }

    public function SendByPattern($numbers, $patternName, $patternData = [])
    {
        //9810002030004050
        $response = null;
        if (!empty($numbers)) {
            foreach ($numbers as $number) {
                $rcpt_nm = json_encode([$number]);
                $pattern_code = self::findPattern($patternName);
                $input_data = $patternData;
                $url = "https://ippanel.com/patterns/pattern?username=$this->numberLogin&password=" . urlencode($this->passLogin) . "&from=983000505&to=" . $rcpt_nm . "&input_data=" . urlencode(json_encode($input_data)) . "&pattern_code=$pattern_code";

                try {
                    $handler = curl_init($url);
                    curl_setopt($handler, CURLOPT_CUSTOMREQUEST, "POST");
                    curl_setopt($handler, CURLOPT_POSTFIELDS, $input_data);
                    curl_setopt($handler, CURLOPT_RETURNTRANSFER, true);
                    $response = curl_exec($handler);
                } catch (\Exception $e) {
                    $response = null;
                }

            }
        }
        return $response;
    }

    private function findPattern($patternName)
    {
        if ($patternName == 'CreateTicket') {
            return 'h28uxwfsm3dwc4v';
        } elseif ($patternName == 'CreateTicketMessage') {
            return '9pfqbvtx33t7l6l';
        } elseif ($patternName == 'SurveyVisaPick') {
            return 'yo5u6340q9rxp1w';
        }elseif ($patternName == 'SurveyOperator') {
            return 'payh0mqotsj2c8e';
        }elseif ($patternName == 'LoginSendVerificationCode') {
            return '05x111esjegdqh2';
        }elseif ($patternName == 'ApplyContractAlert') {
            return 'g12xemk9wav9u7g';
        }
        return '';
    }
}
