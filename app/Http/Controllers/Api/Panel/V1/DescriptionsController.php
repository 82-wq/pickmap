<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Http\Controllers\Controller;
use App\Models\Description;
use Illuminate\Http\Request;

class DescriptionsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function store(Request $req)
    {
        $data = $req->only(['description','related_id','related_type','related_user_id']);
        $data['creator_id'] = auth()->id();
        $description = Description::query()->create($data);

        return Response()->json(['data' =>  $description]);
    }

    public function find()
    {
        $description = Description::query()
            ->where('related_id',request()->get('id'))
            ->where('related_type',request()->get('type'));

        if (request()->get('apply_id'))
            $description->where('apply_id',request()->get('apply_id'));

        $description = $description->first();
        return Response()->json(['data' => $description]);
    }

}
