<?php

namespace App\Http\Controllers\Api\Didar;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DidarController extends Controller
{

    public function check(Request $request)
    {
        DB::table('didar')->insert(
            ['para'=>json_encode($request->all())]
        );
    }

    // didar
    public function store() {
        $user = auth()->user();
        // Contact
        $contact = new DidarContactController;
        $responseContact = $contact->store();

        if (!$responseContact['status'])
            return ['status' => false, 'error' => $responseContact['error']];
        $didarContactId = $responseContact['didar_contact_id'];

        // Deal
        $deal = new DidarDealController;
        $responseDeal = $deal->store($didarContactId);
        if (!$responseDeal['status'])
            return ['status' => false, 'error' => $responseDeal['error']];
        $didarDealId = $responseDeal['didar_deal_id'];

        // Title
        $title = $this->title($user);

        // Activity
        $activity = new DidarActivityController;
        $activityResult = $activity->store($title, $didarDealId, $didarContactId);
        if (!$activityResult['status'])
            return ['status' => false, 'error' => $activityResult['error']];

        return ['status' => true];
    }

    private function title ($user) {
        $text = "معرفی‌شده از پیک‌مپ";
        $text .= '<br/><hr/>';

        $text .= "<b>شخص معرفی شده</b>";
        $text .= '<br/>';

        $text .= 'نام : ';
        $text .= request()->first_name . ' ' . request()->last_name;
        $text .= '<br/>';

        $text .= 'شماره موبایل : ';
        $text .= request()->mobile;
        $text .= '<br/>';

        $text .= 'توضیحات : ';
        $text .= request()->description;
        $text .= '<br/><hr/>';

        $fullname = $user->first_name . ' ' . $user->last_name;
        $text .= "معرفی شده از طرف: $fullname ";
        $text .= '<br/>';

        $text .= 'شماره موبایل : ';
        $text .= $user->mobile;
        $text .= '<br/>';


        return $text;
    }

}
