<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Application\V3\Dependent\StoreRequest;
use App\Http\Requests\Api\Application\V3\Dependent\UpdateRequest;
use App\Http\Resources\Application\V3\DependentResource;
use App\Http\Resources\Application\V3\EducationResource;
use App\Models\Dependent;
use App\Models\Education;

class DependentsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index()
    {
        return Dependent::query()
            ->select(['id','user_id','relative','first_name','last_name'])
            ->where('user_id',auth()->id())->get();
    }

    public function store(StoreRequest $request)
    {
//        $exists = Dependent::alreadyExists($req->user_id,$req->relative);
//        if ($exists)
//        {
//            return Response()->json(['status' => 'error', 'msg' => __('Already registered')]);
//        }

//        $data      = $req->except(['lang']);
//        $dependent = Dependent::query()->create($data);

        $dependent = Dependent::create(MagicQuery(Dependent::columns(), collect($request->validated()), collect()));
        $dependent->refresh();

        return success_true(new DependentResource($dependent), __('created successfully'));

    }

    public function show($dependentId)
    {
        $dependent = Dependent::query()
            ->where(['id'=>$dependentId,'user_id'=>auth()->id()])
            ->with([
                'countryOfBirth',
                'stateOfBirth',
                'cityOfBirth',
                'countryOfResidence',
                'stateOfResidence',
                'cityOfResidence',
            ])
            ->firstOrFail();

        return new DependentResource($dependent);
    }

    public function update($dependentId,UpdateRequest $req)
    {

        $data      = $req->except(['lang']);

        $dependent = Dependent::query()->where('id',$dependentId)->where('user_id',auth()->id())->firstOrFail();
        $dependent->update(MagicQuery(Dependent::columns(), collect($req->validated()), collect($dependent)));
        $dependent->refresh();
        return success_true(new DependentResource($dependent), __('created successfully'));


        $data      = $req->except(['lang']);
        $dependent = Dependent::query()->where('id',$dependentId)->where('user_id',auth()->id())->firstOrFail();

        $dependent->update($data);

        return ($dependent instanceof Dependent)
            ? Response()->json(['status' => 'success', 'data' => $dependent])
            : Response()->json(['status' => 'error', 'msg' => __('undone')]);
    }

    public function destroy($dependentId)
    {
        $delete = Dependent::query()
            ->where('id',$dependentId)
            ->where('user_id',auth()->id())
            ->delete();

        return $delete
            ? Response()->json(['status' => 'success', 'msg' => __('Successfully removed')])
            : Response()->json(['status' => 'error', 'msg' => __('deleted failed')]);
    }
}
