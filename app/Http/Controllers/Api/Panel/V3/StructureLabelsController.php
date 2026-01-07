<?php

namespace App\Http\Controllers\Api\Panel\V3;

use App\Http\Controllers\Controller;
use App\Http\Resources\Panel\V3\structureLabelResource;
use App\Http\Resources\Panel\V3\UserResource;
use App\Models\Apply;
use App\Models\Invitation;
use App\Models\structureLabel;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;


class StructureLabelsController extends Controller
{

    protected $feature = 'structure-labels';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function index(Request $request)
    {
        $list = structureLabel::query()->get();
        if (isset($request->search) && !empty($request->get('search')))
            $list = structureLabel::WhereLike($request->get('search'))->get();
        return success_true(structureLabelResource::collection($list));
    }

}
