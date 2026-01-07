<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V1\BusinessStartOperating\BusinessStartOperatingStoreRequest;
use App\Http\Requests\Api\Panel\V1\BusinessStartOperating\BusinessStartOperatingUpdateRequest;
use App\Http\Resources\Panel\V1\BusinessStartOperatingResource;
use App\Models\Address;
use App\Models\BusinessStartOperating;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class BusinessStartOperatingController extends Controller
{
    protected $feature = 'business_start_operating';

    public function __construct()
    {
//        $this->middleware('auth:sanctum');
//        parent::__construct();
    }



    /**
     * Display the specified resource.
     *
     * @param int|null $id
     *
     * @return Address|Model|object|null
     */
    public function show(int $id,Request $request)
    {
        $data = BusinessStartOperating::query()->where(['id'=>$id])->firstOrFail();
        return success_true(new BusinessStartOperatingResource($data));
    }


    public function store(BusinessStartOperatingStoreRequest $request)
    {
        $data = BusinessStartOperating::create(MagicQuery(BusinessStartOperating::columns(), collect($request->validated()), collect([])));
        $data->refresh();
        return success_true(new BusinessStartOperatingResource($data),__('created successfully'));
    }

    public function update(int $id, BusinessStartOperatingUpdateRequest $request)
    {
        $data = BusinessStartOperating::query()->where(['id'=>$id])->firstOrFail();
        $data->update(MagicQuery(BusinessStartOperating::columns(), collect($request->validated()), collect([$request])));
        $data->refresh();
        return success_true(new BusinessStartOperatingResource($data));
    }

    public function destroy(int $id,Request $request)
    {
        $delete = BusinessStartOperating::query()->where(['id'=>$id])->first()->delete();
        return success_true($delete,__("Delete successfully"));
    }


}
