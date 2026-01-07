<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V1\IntroductionRewardStoreRequest;

use App\Models\IntroductionReward;


class IntroductionRewardController extends Controller
{
    protected $feature = 'users';

    public function __construct()
    {
        $this->middleware('auth:sanctum')->only(['index']);
        parent::__construct();
    }

    public function index()
    {
        return IntroductionReward::all();
    }


}
