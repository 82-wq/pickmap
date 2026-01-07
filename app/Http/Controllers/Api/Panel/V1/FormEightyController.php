<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V1\FormEightyRequest;
use App\Http\Resources\Panel\V1\FormEightyIndexResource;
use App\Models\User;


class FormEightyController extends Controller
{

    protected $feature = 'users';

    public function __construct()
    {
        $this->middleware('auth:sanctum')->only(['show', 'store', 'index', 'update']);
        parent::__construct();
    }

    public function index(FormEightyRequest $request)
    {
        $user  = User::query()
            ->where(['id'=>$request->user_id])
            ->with(['citizenship','workExperiencesScenario','userChanges','addresses','dependents'])
            ->first();

        $user->getUserOrUserFamilyByRequest($request);

        return new FormEightyIndexResource($user);
    }


}
