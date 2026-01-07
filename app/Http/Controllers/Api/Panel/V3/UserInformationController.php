<?php

namespace App\Http\Controllers\Api\Panel\V3;
use App\Http\Controllers\Controller;
use App\Http\Resources\Panel\V3\UserInformationResource;
use App\Http\Resources\Panel\V3\UserShowResource;
use App\Http\Resources\Panel\V3\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class UserInformationController extends Controller
{

    protected $feature = 'users';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function index(Request $request)
    {
        $user = User::where('id', Auth::Id())->firstOrFail();
        return new UserInformationResource($user);
    }
}
