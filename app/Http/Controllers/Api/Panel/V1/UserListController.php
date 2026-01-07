<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Constants\ActionPlanConstant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V1\ActionPlan\DestroyRequest;
use App\Http\Requests\Api\Panel\V1\ActionPlan\IndexRequest;
use App\Http\Requests\Api\Panel\V1\ActionPlan\StoreRequest;
use App\Http\Requests\Api\Panel\V1\ActionPlan\UpdateRequest;
use App\Http\Resources\Panel\V1\ActionPlanResource;
use App\Http\Resources\Panel\V1\UserListResource;
use App\Models\ActionPlan;
use App\Models\ActionPlanNotification;
use App\Models\Apply;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserListController extends Controller
{
    protected $feature = 'users';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function index(Request $request)
    {
        $user = User::query()->select(['id','first_name','last_name','en_first_name','en_last_name','avatar'])->get();
       return UserListResource::collection($user);
    }

}
