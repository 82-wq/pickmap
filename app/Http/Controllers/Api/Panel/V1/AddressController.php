<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V1\Address\StoreRequest;
use App\Models\Address;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    protected $feature = 'addresses';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function index(Request $request): JsonResponse
    {
        $address = Address::Filter($request)->with(['country','state','city'])->get();
        return success_true($address);
    }


    /**
     * Display the specified resource.
     *
     * @param int|null $id
     *
     * @return Address|Model|object|null
     */
    public function show(int $id): JsonResponse
    {
        $address = Address::where('id', $id)->with(['user','country','state','city'])->first();
        return success_true($address);
    }


    public function store(StoreRequest $request)
    {
        if(!empty($request->is_until_now) && $request->is_until_now){
            $request->merge([
                'to_date' => Carbon::now()->format('Y-m-d')
            ]);
        }
        Address::create(MagicQuery(Address::columns(), $request, collect(null)))->save();
        return success_true('create Successfully');
    }

    public function update(int $id, StoreRequest $request): JsonResponse
    {
        if(!empty($request->is_until_now) && $request->is_until_now){
            $request->merge([
                'to_date' => Carbon::now()->format('Y-m-d')
            ]);
        }
        $address = Address::query()->where('id',$id)->first();
        $address->update(MagicQuery(Address::columns(),$request,$address));
        return success_true('Update Successfully');
    }

    public function destroy($id): JsonResponse
    {
        Address::query()->where('id',$id)->first()->delete();
        return success_true(__("Delete Successfully"));
    }


}
