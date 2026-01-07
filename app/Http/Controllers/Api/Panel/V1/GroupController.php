<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Panel\V1\GroupCollection;
use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\Http\Response;


class GroupController extends Controller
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
        $q = Group::query();
        $visa_id = $request->visa_id;
        if (!empty($visa_id)){
            $q->whereHas('visas', function ($query) use ($visa_id){
                $query->where('visa_id', $visa_id);
            });
        }
        $group = $q->get();
        return (new GroupCollection($group))->LangInfo($request->lang);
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
        $group = Group::where('id',$id)->first();
        return success_true($group);
    }

}
