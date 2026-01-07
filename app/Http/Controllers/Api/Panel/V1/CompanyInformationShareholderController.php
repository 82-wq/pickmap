<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V1\Address\StoreRequest;
use App\Http\Requests\Api\Panel\V1\CompanyInformationShareholder\CompanyInformationShareholderStoreRequest;
use App\Http\Requests\Api\Panel\V1\CompanyInformationShareholder\CompanyInformationShareholderUpdateRequest;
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

class CompanyInformationShareholderController extends Controller
{
    protected $feature = 'company_information_shareholders';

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
        //
    }


    public function store(CompanyInformationShareholderStoreRequest $request)
    {
//        dd($request);

        $data = CompanyInformationShareholder::create(MagicQuery(CompanyInformationShareholder::columns(), collect($request->validated()), collect([])));
        $data->refresh();
        return success_true(new CompanyInformationShareHolderResource($data),__('created successfully'));
    }

    public function update(int $id, CompanyInformationShareholderUpdateRequest $request)
    {
        $data = CompanyInformationShareholder::query()->where(['id'=>$id])->firstOrFail();
        $data->update(MagicQuery(CompanyInformationShareholder::columns(), collect($request->validated()), collect($data)));
        $data->refresh();
        return success_true(new CompanyInformationShareHolderResource($data));
    }

    public function destroy(int $id,Request $request)
    {
        $delete = CompanyInformationShareholder::query()->where(['id'=>$id])->first()->delete();
        return success_true($delete,__("Delete successfully"));
    }


}
