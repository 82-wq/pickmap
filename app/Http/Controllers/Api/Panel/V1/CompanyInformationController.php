<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V1\Address\StoreRequest;
use App\Http\Requests\Api\Panel\V1\CompanyInformation\CompanyInformationStoreRequest;
use App\Http\Requests\Api\Panel\V1\CompanyInformation\CompanyInformationUpdateRequest;
use App\Http\Requests\Api\Panel\V1\CompanyInformation\MigrationAgentCommentStoreRequest;
use App\Http\Requests\Api\Panel\V1\CompanyInformation\MigrationAgentCommentUpdateRequest;
use App\Http\Resources\Panel\V1\BusinessInformationResource;
use App\Http\Resources\Panel\V1\CertificateResource;
use App\Http\Resources\Panel\V1\CompanyInformationResource;
use App\Http\Resources\Panel\V1\CompanyInformationShareHolderResource;
use App\Models\Address;
use App\Models\BusinessInformation;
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

class CompanyInformationController extends Controller
{
    protected $feature = 'company_information';

    public function __construct()
    {
//        $this->middleware('auth:sanctum');
//        parent::__construct();
    }

    public function index(Request $request)
    {
        //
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
        $data = CompanyInformation::query()->where(['id'=>$request->company_information_id])->with(['companyInformationShareholders'])->firstOrFail();

        return success_true(new CompanyInformationResource($data));
    }


    public function store(CompanyInformationStoreRequest $request)
    {
        $data = CompanyInformation::create(MagicQuery(CompanyInformation::columns(), collect($request->validated()), collect([])));
        $data->refresh();
        return success_true(new CompanyInformationResource($data),__('created successfully'));
    }

    public function update(int $Applyid, int $businessInformation, int $id, CompanyInformationUpdateRequest $request)
    {
        $data = CompanyInformation::query()->where(['id'=>$id])->firstOrFail();
        $data->update(MagicQuery(CompanyInformation::columns(), collect($request->validated()), collect([$request])));
        $data->refresh();
        return success_true(new CompanyInformationResource($data));
    }

    public function destroy(int $Applyid,int $businessInformation, int $id,Request $request)
    {
        $delete = CompanyInformation::query()->where(['id'=>$id])->first()->delete();
        $delete = CompanyInformationShareholder::query()->where(['company_information_id'=>$id])->delete();
        return success_true($delete,__("Delete successfully"));
    }


}
