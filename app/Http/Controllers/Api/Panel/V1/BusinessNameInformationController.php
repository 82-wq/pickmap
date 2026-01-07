<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V1\Address\StoreRequest;
use App\Http\Requests\Api\Panel\V1\BusinessNameInformation\BusinessNameInformationStoreRequest;
use App\Http\Requests\Api\Panel\V1\BusinessNameInformation\BusinessNameInformationUpdateRequest;
use App\Http\Requests\Api\Panel\V1\CompanyInformation\MigrationAgentCommentStoreRequest;
use App\Http\Requests\Api\Panel\V1\CompanyInformation\MigrationAgentCommentUpdateRequest;
use App\Http\Resources\Panel\V1\BusinessInformationResource;
use App\Http\Resources\Panel\V1\BusinessNameInformationResource;
use App\Http\Resources\Panel\V1\CertificateResource;
use App\Http\Resources\Panel\V1\CompanyInformationResource;
use App\Http\Resources\Panel\V1\CompanyInformationShareHolderResource;
use App\Models\Address;
use App\Models\BusinessInformation;
use App\Models\BusinessNameInformation;
use App\Models\CompanyInformation;
use App\Models\CompanyInformationShareholder;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use phpseclib3\Math\PrimeField\Integer;
use function Clue\StreamFilter\fun;

class BusinessNameInformationController extends Controller
{
    protected $feature = 'business_name_information';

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
        $data = BusinessNameInformation::query()->where(['id'=>$id])->firstOrFail();
        return success_true(new BusinessNameInformationResource($data));
    }


    public function store(BusinessNameInformationStoreRequest $request)
    {
        $data = BusinessNameInformation::create(MagicQuery(BusinessNameInformation::columns(), collect($request->validated()), collect([])));
        $data->refresh();
        return success_true(new BusinessNameInformationResource($data),__('created successfully'));
    }

    public function update(int $id, BusinessNameInformationUpdateRequest $request)
    {
        $data = BusinessNameInformation::query()->where(['id'=>$id])->firstOrFail();
        $data->update(MagicQuery(BusinessNameInformation::columns(), collect($request->validated()), collect([$request])));
        $data->refresh();
        return success_true(new BusinessNameInformationResource($data));
    }

    public function destroy(int $id,Request $request)
    {
        $delete = BusinessNameInformation::query()->where(['id'=>$id])->first()->delete();
        return success_true($delete,__("Delete successfully"));
    }


}
