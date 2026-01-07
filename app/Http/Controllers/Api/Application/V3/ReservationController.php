<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Models\Apply;
use App\Models\Reservation;
use Illuminate\Http\Request;
use App\Models\ReservationSession;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\Application\V3\ReservationResource;
use App\Http\Resources\Application\V3\ReservationCollection;
use Illuminate\Routing\Controller as BaseController;
use App\Http\Requests\Api\Application\V3\Reservation\IndexRequest;
use App\Http\Requests\Api\Application\V3\Reservation\StoreRequest;
use App\Http\Requests\Api\Application\V3\Reservation\ShowRequest;



class ReservationController extends BaseController
{

    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    /**
     * @OA\Get(
     *     path="/api/v3/reservation",
     *     security={ {"sanctum": {} }}, 
     *     summary="get list of reservation",
     *     description="get list of 'reservations' BY 'apply_id'",
     *     tags={"reservation-5x","all"},
     *     @OA\Parameter(
     *       name="apply_id",
     *       description="valid apply_id id",
     *       example=2,
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="get reservation list",
     *         @OA\JsonContent()
     *     )  ,
     *    @OA\Response(
     *         response=422,
     *         description="Unprocessable Content",
     *     )  ,
     * )
     *
     * @param IndexRequest $request
     *
     * @return array
     */
    public function index(IndexRequest $request)
    {
//        return $request->all();
        $apply = Apply::where('id',$request->apply_id)->first();
        $reservation = Reservation::query()->where('type','5X')->where(['user_id' => Auth::id(),'visa_id'=>$apply->visa_id])->orderBy('id', 'desc')->get();
        return (new ReservationCollection($reservation))->GiftWallet($apply->gift_wallet,$apply->balance_gift_wallet)->LangInfo($request->lang);
    }

    /**
     * @OA\Post(
     *     path="/api/v3/reservation",
     *     security={ {"sanctum": {} }}, 
     *     summary="store reservation",
     *     description="",
     *     tags={"reservation-5x","all"},
     * 
     *     @OA\Parameter(
     *       name="session_id",
     *       description="valid reservation_session id as session_id",
     *       example=682,
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     * 
     *     @OA\Parameter(
     *       name="participate",
     *       example=1,
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="update is successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Unprocessable Content",
     *         @OA\JsonContent()
     *     ) , 
     * )
     *
     * @param Request $request
     *
     * @return Response
     */
    public function store(StoreRequest $request)
    {
        $Session = ReservationSession::where(['id'=>$request->session_id])->with('reservation')->first();
        if (!empty($Session->reservation) && $Session->reservation->user_id == Auth::Id() && $Session->participate == 0){
            $Session->update(['participate'=>$request->participate]);
            $message = 'created successfully';
        }
        else{
            $message = 'Problem recording information';
        }
        return success_true(NULL, __($message));
    }

    /**
     * @OA\Get(
     *     path="/api/v3/reservation/{reservation_id}",
     *     security={ {"sanctum": {} }}, 
     *     summary="show details of reservation",
     *     description="show details of 'reservations' BY 'reservation_id'",
     *     tags={"reservation-5x","all"},
     *     @OA\Parameter(
     *       name="reservation_id",
     *       description="valid reservation_id id",
     *       example=6805,
     *       in="path",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="show reservation item",
     *         @OA\JsonContent()
     *     )  ,
     *    @OA\Response(
     *         response=422,
     *         description="Unprocessable Content",
     *     )  ,
     * )
     *
     * @param int $id
     *
     * @return ReservationResource
     */
    public function show(ShowRequest $request)
    {
        $reservation = Reservation::where(['type'=>'5X','id'=>$request->id])->with(['reservationSessions','fileNotes'])->first();
        return new ReservationResource($reservation);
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
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     *
     * @return Response
     */
    public function destroy($id)
    {
        //
    }
}
