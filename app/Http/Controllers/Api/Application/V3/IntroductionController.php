<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Constants\IntroductionConstant;
use App\Http\Controllers\Api\Didar\DidarActivityController;
use App\Http\Controllers\Api\Didar\DidarContactController;
use App\Http\Controllers\Api\Didar\DidarController;
use App\Http\Controllers\Api\Didar\DidarDealController;
use App\Http\Requests\Api\Application\V3\Introduction\IndexRequest;
use App\Http\Requests\Api\Application\V3\Introduction\StoreRequest;
use App\Http\Requests\Api\Application\V3\Introduction\UpdateRequest;
use App\Http\Resources\Application\V3\IntroductionCollection;
use App\Models\Apply;
use App\Models\DiscountCode;
use App\Models\Introduction;
use App\Models\IntroductionReward;
use App\Models\User;
use App\Models\Visa;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;

class IntroductionController extends BaseController
{

    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    /**
     * @OA\Get(
     *     path="/api/v3/introduction",
     *     security={ {"sanctum": {} }},
     *     summary="get list of introdaction rewards",
     *     description="THIS METHOD WILL BE RETURN AN ARRAY OF 'Introductions' BY 'apply_id'",
     *     tags={"introduction","all"},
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
     *         description="get introdaction_reward list"
     *     )  ,
     * )
     * @param IndexRequest $request
     *
     * @return IntroductionCollection
     */
    public function index(IndexRequest $request)
    {
        $introductions = Introduction::with('introductionReward')
            ->where([
                'user_id' => Auth::id(),
                //            'apply_id' => $request->apply_id
                    ])->orderBy('id', 'desc')->get();
        return new IntroductionCollection($introductions);
    }

    /**
     * @OA\Post(
     *     path="/api/v3/introduction",
     *     security={ {"sanctum": {} }},
     *     summary="store referred for introdaction",
     *     tags={"introduction","all"},
     *     @OA\Parameter(
     *       name="apply_id",
     *       description="valid apply_id",
     *       example=2,
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *       name="full_name",
     *       example="مهندس علیرضا صالحی",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *       name="mobile",
     *       example="09190467144",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *       name="description",
     *       example="description",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *       name="referred_visa_name",
     *       description="name of person whant to take visa",
     *       example="مائده اسفندیاری",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Address is Stored",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="دسترسی ندارید",
     *         @OA\JsonContent()
     *     ) ,
     * )
     *
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'first_name'=>'required|string|min:3|max:255',
            'last_name'=>'required|string|min:3|max:255',
            'mobile'=>'required|string|min:10|max:11',
            'description'=>'required|string|min:3|max:255',
            ]);
        $request->merge(['full_name' => $request->get('first_name') . ' ' . $request->get('last_name')]);
        $user = User::query()->where(['id' => auth()->id()])->first();
//        return $user->type;
        if($user && $user->type != 'user'){
            $request->merge(['user_id' => auth()->id(), 'status' => IntroductionConstant::STATUS_ReferralToSpecializedUnit]);
            //check mobile
            $check = Introduction::query()->where(['mobile' => $request->get('mobile')])->first();
            if($check){
                return success_false(['error' =>[ __('صاحب این شماره موبایل قبلا به ویزاپیک معرفی شده است.')]] ,__('صاحب این شماره موبایل قبلا به ویزاپیک معرفی شده است.'));
            }
            $Introduction = Introduction::create(MagicQuery(Introduction::columns(), collect($request), collect()));
            $Introduction->refresh();

            // Contact
            $contact = new DidarContactController;
            $responseContact = $contact->store($request);
            if (!$responseContact['status'])
                return success_false(['error' => [$responseContact['error']]]);
            $didarContactId = $responseContact['didar_contact_id'];

            // Deal
            $deal = new DidarDealController;
            $responseDeal = $deal->store($didarContactId,$request->get('referred_visa_name'));
            if (!$responseDeal['status'])
                return success_false(['error' => [$responseDeal['error']]]);
            $didarDealId = $responseDeal['didar_deal_id'];

            // Title
            $title = $this->title($user,$request);
            // Activity
            $activity = new DidarActivityController;
            $activityResult = $activity->store($title, $didarDealId, $didarContactId);
            if (!$activityResult['status'])
                return success_false(['error' => [$activityResult['error']]]);

            return success_true($Introduction, __("Introduction Save Successfully"));
        }else{
            return success_false(['error' =>[ __('Access denied!')]]);
        }

        //        Introduction::create($request->merge(['user_id'=>auth()->id()])->except(['lang']));

        // didar api
        //        $didar = new DidarController;
        //        $store = $didar->store();
        //        if(!$store['status'])
        //            return ['status' => $store['status'], 'error' => $store['error']];


    }

    private function title ($user,$request) {
        $text = "معرفی‌شده از پیک‌مپ";
        $text .= '-' . $request->get('referred_visa_name');
        $text .= '<br/><hr/>';

        $text .= "<b>شخص معرفی شده</b>";
        $text .= '<br/>';
        $text .= '<br/>';

        $text .= 'نام : ';
        $text .=  "<b>". $request->first_name . ' ' . $request->last_name . "</b>";
        $text .= '<br/>';

        $text .= 'شماره موبایل : ';
        $text .= "<b>". $request->mobile . "</b>";
        $text .= '<br/>';

        $text .= 'توضیحات : ';
        $text .= "<b>". $request->description . "</b>";
        $text .= '<br/><hr/>';

        $fullname = $user->first_name . ' ' . $user->last_name;
        $text .= " معرفی شده از طرف: $fullname ";
        $text .= '<br/>';
        $text .= 'شماره موبایل : ';
        $text .= $user->mobile;
        $text .= '<br/>';

        $applies = Apply::query()->where(['user_id' => $user->id,'status' => 'in_progress'])->pluck('visa_id')->toArray();
        if($applies){
            $visas = Visa::query()->whereIn('id', $applies)->pluck('name')->toArray();
            $text .= 'ویزای فعال : ';
            $text .= !empty($visas) ? str_replace(',','، ',implode(',',$visas)) : '----';
            $text .= '<br/>';
        }

//        $text .= '<br/>';
//        $text .= ' #پیگیری  ';
        return $text;
    }
    /**
     * Display the specified resource.
     *
     * @param int $id
     *
     * @return Response
     */
    public function show($id)
    {
        //
    }

    /**
     * @OA\Patch(
     *     path="/api/v3/introduction/{introduction_id}",
     *     security={ {"sanctum": {} }},
     *     summary="update introdaction for reward",
     *     description="ثبت جایزه در صورتی که در ادمین تایید شده باشد
    <br />
    it's important in to the 'introductions' table 'status' be 'commission' and 'paid_status' be null
     *     ",
     *     tags={"introduction","all"},
     *     @OA\Parameter(
     *       name="introduction_id",
     *       description="valid introduction_id",
     *       example=599,
     *       in="path",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *       name="introduction_reward_id",
     *       example="آیدی جایزه",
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
     * @param int $id
     *
     * @return Response
     */
    public function update(UpdateRequest $updateRequest, $introduction_id)
    {
        $introduction = Introduction::query()->findOrFail($introduction_id);
        if ($introduction->status != IntroductionConstant::STATUS_COMMISSION || !empty($introduction->paid_status)) {
            return success_false(__('You can not set reward for this item'));
        }
        //        return  $updateRequest->get('introduction_reward_id');
        //&& $updateRequest->introduction_reward_id == 3
        //        if (empty($updateRequest->introduction_reward_id) && is_null($introduction->paid_status)) {
        //            $introductionReward = IntroductionReward::where('id',3)->firstOrFail();
        //            Apply::where(['id' => $introduction->apply_id])->increment('introduction_gift_wallet', $introductionReward->credit);
        //            $introduction->update([
        //                'paid_status' => IntroductionConstant::PAID_STATUS_PAID,
        //                'introduction_reward_id' => $updateRequest->introduction_reward_id
        //            ]);
        //        } else {
        if (!empty($updateRequest->get('introduction_reward_id')) && is_null($introduction->paid_status)) {
            //find discount code
            $introduction_reward = IntroductionReward::query()
                ->where(['id' => $updateRequest->get('introduction_reward_id')])
                ->whereNull('deleted_at')->first();
            if ($introduction_reward && $introduction_reward->credit > 0) {
                $introduction_reward_credit = $introduction_reward->credit;
//                $sepehr_price_dollar = 38000;
//                $final_price = $introduction_reward_credit * $sepehr_price_dollar;
                //                return $final_price;
                $discount = DiscountCode::query()->where(['price' => $introduction_reward_credit, 'is_used' => 0])->first();
                //dd(1);


                //credit discount code
                $pay_status = null;
                if($introduction_reward->wallet > 0){
                    $pay_status = IntroductionConstant::STATUS_ReferralToFinanceTeam;
                }else{
                    $pay_status = IntroductionConstant::PAID_STATUS_PAID;
                }
                if ($discount) {
                    $introduction->update(
                        [
                            'paid_status' => $pay_status,
                            'introduction_reward_id' => $updateRequest->get('introduction_reward_id'),
                            'discount_code_id' => $discount->id,
                        ]
                    );
                    $introduction->refresh();
                    $discount->update(['is_used' => 1]);
                }
            } else {
                $introduction->update([
                                          'paid_status' => IntroductionConstant::PAID_STATUS_PENDING,
                                          'introduction_reward_id' => $updateRequest->introduction_reward_id
                                      ]);
            }
            return success_true(__('created successfully'));
        }
        return success_false(__('You can not set reward for this item'));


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
