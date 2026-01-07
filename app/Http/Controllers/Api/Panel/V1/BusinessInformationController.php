<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Constants\BusinessInformationConstant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V1\Address\StoreRequest;
use App\Http\Requests\Api\Panel\V1\BusinessInformation\BusinessInformationStoreRequest;
use App\Http\Requests\Api\Panel\V1\BusinessInformation\BusinessInformationUpdateRequest;
use App\Http\Requests\Api\Panel\V1\BusinessInformation\CompanyInformationStoreRequest;
use App\Http\Requests\Api\Panel\V1\BusinessInformation\CompanyInformationUpdateRequest;
use App\Http\Resources\Panel\V1\BusinessInformationResource;
use App\Http\Resources\Panel\V1\CertificateResource;
use App\Models\Address;
use App\Models\BusinessInformation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use phpseclib3\Math\PrimeField\Integer;
use function Clue\StreamFilter\fun;

class BusinessInformationController extends Controller
{
    protected $feature = 'business_information';

    public function __construct()
    {
//        $this->middleware('auth:sanctum');
//        parent::__construct();
    }

    public function index(Request $request)
    {
        $business_information = BusinessInformation::query()->where(['apply_id'=>$request->apply_id])
            ->with([
                'companyInformation',
                'businessNameInformation',
                'businessStartOperating'
            ])
            ->first();
        if($business_information)
            return new BusinessInformationResource($business_information);
        return success_true(null);
    }


    /**
     * Display the specified resource.
     *
     * @param int|null $id
     *
     * @return Address|Model|object|null
     */
    public function show(int $id)
    {
        //
    }


    public function store(BusinessInformationStoreRequest $request)
    {
        $data = BusinessInformation::create(MagicQuery(BusinessInformation::columns(), collect($request->validated()), collect([])));
        $data->refresh();
        return success_true(new BusinessInformationResource($data),__('created successfully'));
    }

    public function update(int $Applyid, int $id, BusinessInformationUpdateRequest $request)
    {
        $data = BusinessInformation::query()->where(['id'=>$id])->firstOrFail();
        $data->update(MagicQuery(BusinessInformation::columns(), collect($request->validated()), collect([$request])));
        $data->refresh();
        return success_true(new BusinessInformationResource($data),__('update successfully'));
    }

    public function destroy()
    {
        //
    }


}
