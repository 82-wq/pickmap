<?php

namespace App\Http\Controllers\Api\Didar;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;

class DidarDealController extends Controller
{

    //معاملات
//    get all Pipeline & Stages
    //ستون کاریز
    public function pipeline () {
        $url = env('DIDAR_URL') . '/api/pipeline/list/0' . '?apikey=' . env('DIDAR_API_KEY');
        $response = Http::post($url);

        return $response->json();
    }


//    store deal
    public function store ($didarContactId,$visa_name = '') {
        $url = config('didar.DIDAR_URL') . '/api/deal/save' . '?apikey=' . config('didar.API_KEY');
        $deal = [
            'OwnerId' => "24d7a3a5-57e6-4130-9920-54984ec96207",
            'PipelineStageId' => "008e5ecf-df82-40ce-ad76-58a1b46fc03a", //ای دی پایپ لاین ستون و میزنیم خودش لیست و پیدا میکنه
//            'PipelineStageId' => "8ee27df4-8f4f-4725-a02f-6cd5782d7445",
            //'PipelineStageId' => "7b00679d-34fa-4d29-b05b-72fef8b2162f",
            'Title' => 'معرفی‌شده از پیک‌مپ'. '-' . $visa_name,
            'IsWon' => false,
            'Items' => [],
            'PersonId' => $didarContactId,
        ];

        $response = Http::post($url, [
            'Deal' => $deal
        ]);

        $dealResponse = $response->json();
        if($response->ok())
            return ['status' => $response->ok(), 'didar_deal_id' => $dealResponse['Response']['Id']];
        else
            return ['status' => $response->ok(), 'error' => $dealResponse];
    }

}
