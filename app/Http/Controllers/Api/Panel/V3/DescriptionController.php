<?php

namespace App\Http\Controllers\Api\Panel\V3;
use App\Http\Controllers\Controller;
use App\Http\Resources\Panel\V3\DescriptionResource;
use App\Http\Resources\Panel\V3\UserResource;
use App\Models\Apply;
use App\Models\Description;
use App\Models\Invitation;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;


class DescriptionController extends Controller
{

    protected $feature = 'descriptions';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function index(Request $request)
    {
        $list = Description::Filter($request)
            ->with(['creator'])
            ->orderBy('id','DESC')
            ->get();
        return success_true(DescriptionResource::collection($list));
    }

}
