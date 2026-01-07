<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Constants\TicketConstant;
use App\Http\Controllers\Controller;
use App\Http\Resources\Application\V3\AdmissionResource;
use App\Http\Resources\Application\V3\EOIResource;
use App\Models\Admission;
use App\Models\ConsultRequest;
use App\Models\EOI;
use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Models\User;
use Illuminate\Http\Request;

class ConsultRequestController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index(Request $request) {}


    public function store(Request $request)
    {
        $request->validate(
            [
                'visa_name' => 'required|string',
                'description' => 'required|string|max:2000|min:10',
            ]
        );
        $userID = auth()->id();

        $store = ConsultRequest::query()->insertGetId(
            [
                'user_id' => $userID,
                'visa_name' => $request->get('visa_name'),
                'description' => $request->get('description'),
                'send_to_didar' => 0,
            ]
        );

        if($store){
            return success_true(true,'در خواست شما با موفقیت ارسال شد!');
        }
        return success_false(false,['error' => ['خطا در ثبت! لطفا بعدم امتحان کنید!']]);
    }

}
