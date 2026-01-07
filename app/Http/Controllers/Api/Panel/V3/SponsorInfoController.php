<?php

namespace App\Http\Controllers\Api\Panel\V3;

use App\Http\Controllers\Controller;
use App\Http\Resources\Panel\V3\SponsorInfoResource;
use App\Models\Service;
use App\Models\SponsorInfo;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;


class SponsorInfoController extends Controller
{
    //protected $feature = 'sponsor-info';


    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        $data = SponsorInfo::query()->where(['apply_id' => $request->get('apply_id')])->first();
        if(!$data){
            $data = SponsorInfo::create(
                [
                    'uuid' => uuid(),
                    'apply_id' => $request->get('apply_id'),
                ]
            );
        }
        $data->refresh();
        return success_true(SponsorInfoResource::make($data));
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        //check
//        $data = SponsorInfo::query()->where(['apply_id' => $request->get('apply_id')])->first();
//        $data->update(MagicQuery(SponsorInfo::columns(),$request,$data));
//        $data->refresh();
//        return success_true(SponsorInfoResource::make($data));
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id) {
        $data = SponsorInfo::query()->where(['id' => $id])->first();
        return success_true(SponsorInfoResource::make($data));

    }


    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param Service $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function update($id,Request $request)
    {
        $data = SponsorInfo::query()->where(['id' => $id])->first();
        $data->update(MagicQuery(SponsorInfo::columns(),$request,$data));
        $data->refresh();
        return success_true(SponsorInfoResource::make($data));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id, Request $request)
    {
        if (checkIsSuperAdmin()) {
            $data = SponsorInfo::query()->where(['id' => $id])->first();
            $data->delete();
            return success_true(__("Delete successfully"));
        }
        return success_false(['error' => ['access denied!']]);

    }


}
