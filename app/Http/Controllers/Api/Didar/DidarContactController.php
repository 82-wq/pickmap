<?php

namespace App\Http\Controllers\Api\Didar;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class DidarContactController extends Controller
{

    /**
     * first_name = string
     * last_name = string
     * mobile = string
     *
     *
     * @param Request $request
     * @return array
     */
    public function store (Request $request) {
        $url =  config('didar.DIDAR_URL') . '/api/contact/save?apikey=' . config('didar.API_KEY');
        $contact = [
            'FirstName' => $request->first_name,
            'LastName' => $request->last_name,
            'MobilePhone' => $request->mobile,
            'Fields' => [
                'visa' => $request->referred_visa_name
            ],
        ];

        $response = Http::post($url, [
            'Contact' => $contact
        ]);

        $userResponse = $response->json();
        if($response->ok())
            return ['status' => $response->ok(), 'didar_contact_id' => $userResponse['Response']['Id']];
        else
            return ['status' => $response->ok(), 'error' => $userResponse];
    }

}
