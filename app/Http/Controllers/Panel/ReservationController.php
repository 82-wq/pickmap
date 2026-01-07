<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\ReservationRequest;
use App\Models\Apply;
use App\Models\Reservation;
use App\Models\ReservationLog;
use App\Models\ReservationSession;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ReservationController extends Controller
{

    protected $feature = 'reservations';


    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     *
     * @return array
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->dataTable($request);
        }
        else {
            return view('panel.reservation.index');
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return void
     */
    public function create()
    {
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param ReservationRequest $request
     *
     * @return int
     */
    public function store(ReservationRequest $request)
    {
        //        return 1;
        if ($request->type == 'FileNote') {
            $Service = Service::firstOrCreate($request->only([
                'name',
                'type',
                'unit'
            ]), ['amount' => $request->max_amount]);
            $request->merge(['service_id' => $Service->id]);
            Reservation::firstOrCreate($request->only([
                'apply_id',
                'user_id',
                'visa_id',
                'service_id'
            ]), $request->only(['unit', 'max_amount', 'type']));
            return checkBack("store");
        }
        else {
            $check = Reservation::where($request->only(['apply_id', 'user_id', 'visa_id', 'service_id']))->first();
            if (empty($check)) {
                $price = ($request->original_price * $request->discount_percent) / 100;
                $apply = Apply::where($request->only(['user_id', 'visa_id']))->first();
                if ($price <= $apply->balance_gift_wallet) {
                    $Reservation = Reservation::create(MagicQuery(Reservation::columns(), $request, collect(null)));
                    $Reservation->MakeReservationSession($request, $Reservation->id);
                    $apply->increment('use_gift_wallet', $price);
                    $Reservation->save();
                    return checkBack("store");
                }
                else {
                    return checkBack('customMessage', '', "The amount of the user's wallet is less than the course price", 'danger');
                }
            }
            else {
                return checkBack('customMessage', '', "This course has already been created for the user", 'danger');
            }
        }
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     *
     * @return JsonResponse
     */
    public function show($id)
    {
        $reservation = Reservation::where(['id' => $id])->with([
            'user',
            'visa',
            'reservationSessions'
        ])->withSum('fileNotes', 'amount')->first();
        if (!empty($reservation)) {
            $info = $this->makeInfoReservation($reservation);
            return success_true($info);
        }
        else {
            return success_false(null, __("Nothing found"), 499);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     *
     * @return void
     */
    public function edit($id)
    {
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int     $id
     *
     * @return Response
     */
    public function update(Request $request, $id)
    {
        $check = Reservation::query()->where(['id' => $id])->with('reservationLogs')->first();
        $sumAmount = $check->reservationLogs->sum('amount') + $request->amount;
        if ($sumAmount <= $check->max_amount) {
            ReservationLog::query()->create([
                'reservation_id' => $id,
                'date_used'      => $request->date_used,
                'amount'         => $request->amount,
                'description'    => $request->description
            ]);
            return checkBack("customMessage", "", "Reservation updated successfully", 'success');
        }
        else {
            return checkBack("customMessage", "", "The amount is greater than the maximum", 'danger');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param $id
     *
     * @return Response
     */
    public function destroy($id)
    {
        $reservation = Reservation::where(['id' => $id])->with('fileNotes')->first();
        if (empty($reservation->fileNotes[0])){
            $decrement_price = $reservation->original_price - $reservation->price_paid;
            $apply = Apply::query()->where(['user_id' => $reservation->user_id, 'visa_id' => $reservation->visa_id])->first();
            if ($apply->use_gift_wallet >= $decrement_price) {
                $apply->decrement('use_gift_wallet', $decrement_price);
            }
            ReservationSession::query()->where(['reservation_id' => $reservation->id])->delete();
            $reservation->delete();
            return checkBack("destroy");
        }
        else {
            return checkBack("customMessage", "", 'This item can not be deleted because it is used in the Note file', 'danger');
        }
    }

    public function listJson(Request $request)
    {
        $result = Reservation::Filter($request)->orderBy('type','ASC')->get()->makeHidden(['apply_id', 'user_id', 'visa_id', 'service_id', 'service']);
        return success_true($result);
    }


    public function infoJson(Request $request)
    {
        $result = Reservation::Filter($request)->first();
        return success_true($result);
    }

    public function dataTable($request)
    {
        $q = Reservation::Filter($request);
        $a = collect(AjaxParam($request));
        if (!empty($request->search['value'])) {
            $q->whereIn('user_id', User::whereLike($request->search['value'])->pluck('id'));
        }
        $total = $q->count();
        $all = $q->offset($a['start'])->limit($a['limit'])->with([
            'user',
            'visa',
            'service'
        ])->withSum('fileNotes', 'amount')->orderBy($a['order'], $a['dir'])->get();
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {

                $max_amount = $value->unit == 'Session' ? $this->showModalButton($value->id, "showReservationSessionModal", "reservations.show", 'text-primary font-13', '', $value->max_amount . ' ' . __($value->unit)) : ($value->max_amount . ' ' . __($value->unit));

                $data[] = [
                    'id'               => ($key + 1),
                    'user_id'          => $this->applyButton($value, $value->user->full_name, 'reservation'),
                    'visa_id'          => $this->visaButton($value->visa->id, $value->visa->full_en_name),
                    'service_id'       => $this->showModalButton($value->id, "showReservationLogModal", "reservations.show", 'text-primary font-13', '',!empty($value->service) ? $value->service->name : ""),
                    'max_amount'       => $max_amount,
                    'use_amount'       => $this->makeAppendText($value->file_notes_sum_amount,__($value->unit)),
                    'original_price'   => $this->makeAppendText($value->original_price,__('Dollar')),
                    'discount_percent' => $this->makeAppendText($value->discount_percent,'%',false),
                    'credit_paid'       => $this->makeAppendText((($value->original_price * $value->discount_percent) / 100 ),__('Dollar')),
                    'price_paid'       => $this->makeAppendText($value->price_paid,__('Dollar')),
                    'action'           => $this->makeButton($value->id, 'reservations', ['destroy']),
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }


    public function makeInfoReservation($Reservation)
    {
        $usageAmount = !empty($Reservation->file_notes_sum_amount) ? $Reservation->file_notes_sum_amount : 0;
        $info = [
            'id'                   => $Reservation->id,
            'user_id'              => $Reservation->user_id,
            'visa_id'              => $Reservation->visa_id,
            'reservation_id'       => $Reservation->id,
            'user_name'            => $Reservation->user->full_name,
            'visa_name'            => strip_tags($Reservation->visa->full_name),
            'original_price'       => $Reservation->original_price,
            'discount_percent'     => $Reservation->discount_percent,
            'price_paid'           => $Reservation->price_paid,
            'service_name'         => $Reservation->service_name,
            'unit'                 => $Reservation->show_unit,
            'maxAmount'            => $Reservation->max_amount,
            'usageAmount'          => $usageAmount,
            'remainingAmount'      => ($Reservation->max_amount - $usageAmount),
            'show_created_at'      => $Reservation->show_created_at,
            'show_updated_at'      => $Reservation->show_updated_at,
            'reservation_sessions' => $Reservation->reservationSessions
        ];

        return $info;
    }

}
