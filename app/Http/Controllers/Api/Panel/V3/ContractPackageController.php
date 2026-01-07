<?php

namespace App\Http\Controllers\Api\Panel\V3;

use App\Http\Controllers\Controller;
use App\Http\Resources\Panel\V3\ContractPackageResource;
use App\Models\ContractPackage;
use Illuminate\Http\Request;

class ContractPackageController extends Controller
{
    protected $feature = 'contract_package';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function index(Request $request)
    {
        $data = ContractPackage::Filter($request);
        if (!empty($request->get('search')))
            $data = ContractPackage::WhereLike($request->get('search'));


        $data = $data->with('visa');

        if (!empty($request->get('list')) && $request->get('list') == 1){
            $data = $data->get();
        }else{
            $data = $data->paginate($request->get('limit',10));
        }
        return success_true(ContractPackageResource::collection($data));
    }
}
