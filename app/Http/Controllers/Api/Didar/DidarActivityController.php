<?php

namespace App\Http\Controllers\Api\Didar;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;

class DidarActivityController extends Controller
{

    //  ["TagId" => "67250381-c36c-4c86-9e7e-b3b1511b8c30"] ریفرال پیک مپ
    public function store ($title, $didarDealId, $didarContactId) {
        $url =  config('didar.DIDAR_URL') . '/api/activity/save' . '?apikey=' . config('didar.API_KEY');
        $activity = [
            "IsDone" => true,
            "Note" => "",
            "Title" => "",
            "Tags" => [
               ["TagId" => "67250381-c36c-4c86-9e7e-b3b1511b8c30"]
            ],
            "ResultNote" => $title,
            "DealId" => $didarDealId,
            "ContactIds" => [$didarContactId]
        ];

        $response = Http::post($url, [
            'Activity' => $activity
        ]);

        $activityResponse = $response->json();
        if($response->ok())
            return ['status' => $response->ok(), 'activity_id' => $activityResponse['Response']['Id']];
        else
            return ['status' => $response->ok(), 'error' => $activityResponse];
    }

    public function edit ($title, $activityId) {
        $url = env('DIDAR_URL') . '/api/activity/save' . '?apikey=' . env('DIDAR_API_KEY');
        $activity = [
            "Id" => $activityId,
            "ResultNote" => $title,
        ];

        $response = Http::post($url, [
            'Activity' => $activity
        ]);

        return $response->ok();
    }

}
