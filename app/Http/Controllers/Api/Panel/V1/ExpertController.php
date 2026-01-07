<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Constants\RoleConstant;
use App\Http\Controllers\Controller;
use App\Http\Resources\Panel\V1\ExpertCollection;
use App\Models\User;
use Illuminate\Http\Request;



class ExpertController extends Controller
{

    protected $feature = 'groups';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     *
     * @return void
     */
    public function index(Request $request)
    {
        $experts = User::query()->Role(RoleConstant::OPERATORS_ROLES)->get();
        return (new ExpertCollection($experts))->LangInfo($request->lang);
    }


}
