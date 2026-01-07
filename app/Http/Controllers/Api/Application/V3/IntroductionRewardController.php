<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Http\Requests\Api\Application\V3\Introduction\IntroductionRewardRequest;
use App\Models\IntroductionReward;
use App\Models\RewardedVisas;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Validator;


class IntroductionRewardController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth:sanctum');   
        $this->middleware('ApiLocalization');
    }

    /**
     * 
     * @OA\Get(
     *     path="/api/v3/introduction_reward",
     *     security={ {"sanctum": {} }}, 
     *     summary="get all list of introdaction rewards",
     *     description="get all introdaction rewards",
     *     tags={"introduction","all"},
     *     deprecated= true,
     *     @OA\Response(     
     *         response=200,
     *         description="get introdaction_reward list"
     *     )  ,
     * )
     */
    // ! Depricated
    public function index()
    {
        return success_true(IntroductionReward::all());
    }

    /**
     *
     * @OA\Get(
     *     path="/api/v3/introduction_reward/{rewarded_visa_id}",
     *     security={ {"sanctum": {} }}, 
     *     summary="get list of introdaction rewards",
     *     description="THIS METHOD WILL BE RETURN AN ARRAY OF 'introdaction_reward' BY 'rewarded_visas' ID",
     *     tags={"introduction","all"},
     *     @OA\Parameter(
     *       name="rewarded_visa_id",
     *       description="valid rewarded_visa_id id",
     *       example=3,
     *       in="path",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="get introdaction_reward list"
     *     )  ,
     * )
     * @param mixed $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $rewardedVisas = RewardedVisas::with('rewards')->findOrFail($id);

        $message = (! $rewardedVisas->hasAnyReward()) ? __('You can not set reward for this item') : null;

        return success_true($rewardedVisas->rewards,$message);
    }

}
