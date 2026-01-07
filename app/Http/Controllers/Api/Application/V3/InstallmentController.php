<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Http\Controllers\VisaPickWebPushNotification;
use App\Http\Requests\Api\Application\V3\Installment\IndexRequest;
use App\Http\Requests\Api\Application\V3\Installment\ShowRequest;
use App\Http\Requests\Api\Application\V3\Installment\StoreRequest;
use App\Http\Resources\Application\V3\InstallmentCollection;
use App\Http\Resources\Application\V3\InstallmentResource;
use App\Models\Apply;
use App\Models\Installment;
use App\Models\InstallmentLog;
use App\Models\User;
use App\Models\UserNotifications;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;
use Notification;

class InstallmentController extends BaseController
{

    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    /**
     * @OA\Get(
     *     path="/api/v3/installment",
     *     security={ {"sanctum": {} }},
     *     summary="get list of installment",
     *     description="get list of 'installment' BY 'apply_id'",
     *     tags={"installment","all"},
     *     @OA\Parameter(
     *       name="apply_id",
     *       description="valid apply_id id",
     *       example=2,
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *       name="data_type",
     *       description="valid data_type id in ( installment,borrow,assessment,thirdparty )",
     *       example="installment",
     *       in="query",
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="get installment list",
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
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(IndexRequest $request)
    {
        if ($request->data_type)
        {
            return $this->getInstallmentByType($request);
        }

        return success_true([
            [
                'title' => __("Deposit to VisaPick"),
                'data' => "installment",
            ],
            [
                'title' => __("Depositing the legal fees of the Immigration Department"),
                'data' => "borrow",
            ],
            [
                'title' => __("Deposit to the appraiser organization"),
                'data' => "assessment",
            ],
            [
                'title' => __("Deposit to a third party"),
                'data' => "thirdparty",
            ],
        ]);

    }

    public function getInstallmentByType($request)
    {
        $installment = Installment::where(['user_id' => Auth::id(), 'apply_id' => $request->apply_id])->with('visa')
            ->orderBy('sort', 'ASC')
            ->orderBy('id', 'ASC')
            ->get()->groupBy('category_type');
        return $request->data_type
                ? new InstallmentCollection( !empty($installment[$request->data_type]) ? $installment[$request->data_type] : [] )
                : null;
    }

    /**
     * @OA\Post(
     *     path="/api/v3/installment",
     *     security={ {"sanctum": {} }},
     *     summary="store installment_log",
     *     description="",
     *     tags={"installment","all"},
     *
     *     @OA\Parameter(
     *       name="installment_id",
     *       description="valid installment_id",
     *       example=1041,
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *
     *      @OA\RequestBody(
     *          @OA\MediaType(
     *              mediaType="multipart/form-data",
     *              @OA\Schema(
     *                  @OA\Property(
     *                      property="image",
     *                      type="array",
     *                      @OA\Items(type="string", format="binary")
     *                  )
     *              )
     *          )
     *      ),
     *
     *     @OA\Parameter(
     *       name="description",
     *       example="description for admin",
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
     *         description="دسترسی ندارید",
     *         @OA\JsonContent()
     *     ) ,
     * )
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreRequest $request)
    {
        $fileRequest = $request->is_web ? $request->image : $request->file('image');
        $url = $fileRequest->store('uploads/'.date('Ym'), ['disk' => 'uploads']);
        InstallmentLog::query()->create([
            'installment_id' => $request->installment_id,
            'status' => 'Pending',
            'date' => Carbon::now(),
            'description' => $request->description,
            'link' => $url,
            'creator_id' => Auth::Id(),
        ]);
        Installment::where(['id' => $request->installment_id])
            ->update([
                'status' => 'Pending',
                'stopped_by_finance' => NULL,
                'received_on_whatsapp' => 0]);
        $installment = Installment::query()->where(['id'=>$request->installment_id])->first();
        if($installment){
            $apply = Apply::query()->where(['id'=>$installment->apply_id])->first();
            if($apply){
                $user_ids = [$apply->operator_id];
                if (!empty($user_ids)) {
                    $notif_title = 'آپلود فیش واریزی' .' '. (!empty($apply->user) ? $apply->user->full_name : '');
                    $notif_description =  __($installment->full_name);
                    $notif_url = url('/applies') . '/' . $apply->id .'?section=installment&visa_id='.$apply->visa_id.'&user_id='.$apply->user_id.'&apply_id='.$apply->id;

//                    VisaPickWebPushNotification::Push($notif_title, $notif_description, $notif_url, $user_ids);
                    foreach ($user_ids as $uid) {
                        UserNotifications::query()->insert(
                            [
                                'user_id' => $uid,
                                'title' => $notif_title,
                                'content' => $notif_description,
                                'link' => $notif_url,
                            ]
                        );
                    }

                }
            }
        }

        $message = __("File Upload Successfully");
        return success_true(null, $message);
    }

    /**
     * @OA\Get(
     *     path="/api/v3/installment/{installment_id}",
     *     security={ {"sanctum": {} }},
     *     summary="show list of installment and installment_log",
     *     description="get details of 'installment' and 'installment_log' BY 'installment_id'",
     *     tags={"installment","all"},
     *     @OA\Parameter(
     *       name="installment_id",
     *       description="valid installment_id id",
     *       example=2888,
     *       in="path",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="get installment and installment_log data",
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
     * @return InstallmentResource
     */
    public function show(ShowRequest $request)
    {
        $installment = Installment::where(['user_id' => Auth::id(), 'id' => $request->id])
            ->with('installmentLogs')->first();
        return (new InstallmentResource($installment))->LangInfo($request->lang);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int $id
     *
     * @return void
     */
    public function update(Request $request, $id)
    {
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     *
     * @return void
     */
    public function destroy($id)
    {
        //
    }


}
