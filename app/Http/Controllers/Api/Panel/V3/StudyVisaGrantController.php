<?php

namespace App\Http\Controllers\Api\Panel\V3;

use App\Constants\TicketConstant;
use App\Http\Controllers\Controller;
use App\Http\Controllers\VisaPickWebPushNotification;
use App\Http\Resources\Panel\V3\StudyVisaGrantResource;
use App\Http\Resources\Panel\V3\TicketMessageResource;
use App\Http\Resources\Panel\V3\TicketResource;
use App\Http\Requests\Api\Panel\V3\Ticket\StoreRequest;
use App\Models\Admission;
use App\Models\Apply;
use App\Models\Ticket;
use App\Models\TicketAssign;
use App\Models\TicketMessage;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class StudyVisaGrantController extends Controller
{

    //permission to access
    protected $feature = 'study-visa-grant';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    /**
     * Table: Admission
     * Query: list of Admission  Where => offer_status='Visa granted'
     */
    public function index(Request $request)
    {
        $list = Admission::Filter($request);
        if($request->has('offer_status') && !empty($request->get('offer_status'))){
            $list = $list->where('offer_status', $request->get('offer_status'));
        }else{
            $list = $list->whereIn('offer_status',
                      [
                          'Visa granted', //ویزا دریافت شد
                          'offer_received', //آفر دریافت شد
                          'receive COE', //COE دریافت شد
                          'visa lodge', //ویزا لاج شد
                      ]
            );
        }

        if($request->has('with_ended') && $request->get('with_ended') == '1'){
            $list = $list->whereNotNull('end_date');
        }else if($request->has('with_ended') && $request->get('with_ended') == '0'){
            $list = $list->whereNull('end_date');
        }else{
            //$list = $list->whereNull('end_date');
        }
        if($request->has('has_reminder_date') && !empty($request->get('has_reminder_date'))){
            $list = $list->whereNotNull('reminder_date');
        }

        if($request->has('filter_date_by')
           && !empty($request->get('filter_date_by')
                     &&  !empty($request->get('start_date_at'))
                     &&  !empty($request->get('end_date_at'))
            )){
            $list = $list->whereBetween($request->get('filter_date_by'),[$request->get('start_date_at'),$request->get('end_date_at')]);

        }

        $list = $list->with(['user', 'apply', 'instituteData'])
            ->withCount(['admissionFollowUpCommission'])
            ->orderBy('date_of_visa_grant', 'DESC')
            ->orderBy('date_receipt_coe', 'DESC')
            ->paginate($request->get('limit',10));
//        return $list;
        return StudyVisaGrantResource::collection($list);
    }

    public function show($id, Request $request) {
        $data = Admission::query()->where('id', $id)
            ->with(['country', 'user', 'apply', 'visa', 'institute', 'campus:id,name','admissionFollowUpCommission'])
            ->first();
        $data->pure_institute = $data->getOriginal('institute');
        return success_true($data);
    }

    public function store(Request $request) {}

    public function update($id, Request $request)
    {
        if($request->get('type') == 'end_date'){
            Admission::query()->where(['id' => $id])->first()->update(['end_date' => Carbon::now()]);
            return success_true(true);
        }else{
            if (!(int)$request->campus_id)
                return Response()->json(['message' => 'مقدار دانشکده اجباری است'], 422);

            $oldActStuVisa = Admission::query()->where('id', $id)->first();
            $oldActStuVisa->update(MagicQuery(Admission::columns(), $request, collect($oldActStuVisa)));
            return checkBack("update");
        }
        return success_true(false);

    }

}
