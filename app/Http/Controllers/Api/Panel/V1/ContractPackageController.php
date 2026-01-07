<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V1\ContractPackage\StoreRequest;
use App\Http\Resources\Panel\V1\ContractPackageResource;
use App\Http\Resources\Panel\V1\TemplateResource;
use App\Models\ContractPackage;
use App\Models\Template;
use Illuminate\Support\Facades\Storage;

class ContractPackageController extends Controller
{
    protected $feature = 'contract_package';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function index()
    {
        $visaId = request()->visa_id;
        $search = request()->search;

        $data = ContractPackage::latest('visa_id');
        if ($visaId) {
            $data->where('visa_id', $visaId);
        }
        if ($search) {
            $data->where('fa_name', 'LIKE', "%$search%")
            ->orWhere('en_name', 'LIKE', "%$search%");
        }

        $data->with('visa');
        $data2 = $data->paginate(request()->limit);

        return response()->json([
            'data' => ContractPackageResource::collection($data2),
            'pagination' => $this->pagination($data2),
            'message' => __('created successfully'),
            'status' => 'Success'
        ], 200);
    }

    public function store(StoreRequest $request)
    {
        $package = ContractPackage::create(MagicQuery(ContractPackage::columns(), $request, collect(null)));
        $package->refresh();
        return success_true(new ContractPackageResource($package),__('created successfully'));
    }

    public function show() {
        $package = ContractPackage::where('id', request()->id)->first();
        return success_true($package);
    }

    public function update(StoreRequest $request)
    {
        $package = ContractPackage::findOrFail($request->id);
        $package->update(MagicQuery(ContractPackage::columns(), $request, collect($package)));
        $package->refresh();
        return success_true(new ContractPackageResource($package), __('updated successfully'));
    }

    public function destroy($id)
    {
        $package = ContractPackage::findOrFail($id);
        //Storage::disk('uploads')->delete($package->packages_image);
        $package->delete();
        return success_true(null, __('deleted successfully'));
    }


    private function pagination($data)
    {
        return [
            'total' => $data->total(),
            'count' => $data->count(),
            'per_page' => $data->perPage(),
            'current_page' => $data->currentPage(),
            'total_pages' => $data->lastPage()
        ];
    }
}
