<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Apply;
use App\Models\Reservation;
use App\Models\Service;
use Illuminate\Http\Request;
use function PHPUnit\Framework\callback;

class GroupServicesAssignmentController extends Controller
{
    protected $feature = 'groupservicesassignment';

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('panel.groupServicesAssignment.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if ($request->filter !== 'byVisa')
            $request->merge(['visa_id' => null]);

        $service = Service::find($request->service_id);
        if(!$service)
            return checkBack('customMessage', '', "Empty List", 'danger');

        $price = ($request->original_price * $request->discount_percent) / 100;
        $applies = Apply::Filter($request)
            ->whereStatus("open")
            ->with('reservations')
            ->get();

        foreach ($applies as $apply) {

            // merge request
            $request->merge([
                'apply_id' => $apply->id,
                'user_id' => $apply->user_id,
                'visa_id' => $apply->visa_id,
                'unit' => $service->unit,
            ]);

            // check isset service
            $serviceIds = $apply->reservations->pluck('service_id')->toArray();
            if(in_array($service->id, $serviceIds))
                continue;

            // check wallet
            if ($apply->balance_gift_wallet < $price)
                continue;

            // store Reservation
            $Reservation = Reservation::create(MagicQuery(Reservation::columns(), $request, collect(null)));
            $Reservation->MakeReservationSession($request, $Reservation->id);
            $apply->increment('use_gift_wallet', $price);
            $Reservation->save();

        }

        return response()->json(['message' => __('created successfully'), 'status' => 'Success']);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
