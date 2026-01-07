<?php


namespace App\Http\Controllers\Pkg;

use App\Http\Controllers\Controller;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;

class SmsKavenegarController extends Controller
{

    public static $API_KEY = '7A6638757974557739344841505439536E6C746932756450594A4D654B3946724972376138314E6D6A4C6B3D';

    public static function sendOtp($mobile, $token, $template)
    {
        $client = new Client;
        try {
            $client->request(
                'POST',
                "https://api.kavenegar.com/v1/" . self::$API_KEY . "/verify/lookup.json",
                [
                    'form_params' => [
                        'receptor' => $mobile,
                        'token' => $token,
                        'template' => $template,
                        'sender' => '0018018949161'
                    ],
                    'verify' => false,
                ]
            );
            $status = 200;
        } catch (ClientException $e) {
            $response = $e->getResponse();
            $error = $response->getBody()->getContents();
            $error = json_decode($error);
            $status = $error->return->status;
        }
        return $status;
        if ($status == 411)
            return ['status' => 411, 'error' => 'The mobile number is not correct.'];
        elseif ($status != 200) {
            return ['status' => $status, 'error' => 'Unfortunately, there was an error while sending the SMS. Call support'];
        } elseif ($status == 200)
            return ['status' => $status];
    }

}
