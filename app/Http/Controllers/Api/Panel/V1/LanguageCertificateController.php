<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Constants\LanguageCertificateConstant;
use App\Constants\UserConstant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V1\LanguageCertificateDeleteRequest;
use App\Http\Requests\Api\Panel\V1\LanguageCertificateStoreRequest;
use App\Http\Requests\Api\Panel\V1\LanguageCertificateUpdateRequest;
use App\Http\Resources\Panel\V1\LanguageCertificateResource;
use App\Models\LanguageCertificate;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class LanguageCertificateController extends Controller
{
    protected $feature = 'users';

    public function __construct()
    {
        $this->middleware('auth:sanctum')->only(['index', 'store', 'update', 'destroy']);
        $this->middleware(["permission:$this->feature.index"])->only(['index']);
        $this->middleware(["permission:$this->feature.show"])->only(['show']);
        $this->middleware(["permission:$this->feature.create"])->only(['create', 'store']);
        $this->middleware(["permission:$this->feature.edit"])->only(['edit', 'update', 'destroy']);
        $this->middleware('ChangeAllFormat');
    }

    public function index(User $user)
    {
        return success_true([
            'language_certificate_status'      => $user->language_certificate_status,
            'is_language_certificate_force'    => HandleBooleanForResource($user->is_language_certificate_force),
            'certificates'                     => LanguageCertificateConstant::CERTIFICATES,
            'status'                           => UserConstant::STATUS_OF_RESUME,
            'user'                           => $user,
            'language_certificates'            => LanguageCertificateResource::collection($user->languageCertificates)
        ]);
    }


    public function store(LanguageCertificateStoreRequest $request)
    {
        $languageCertificate = LanguageCertificate::create(MagicQuery(LanguageCertificate::columns(),collect($request->validated()),collect()));
        $languageCertificate->refresh();
        return success_true(new LanguageCertificateResource($languageCertificate),__('created successfully'));
    }

    public function update(LanguageCertificateUpdateRequest $request)
    {

        $languageCertificate = LanguageCertificate::findOrFail($request->id);
        $languageCertificate->update(MagicQuery(LanguageCertificate::columns(),collect($request->validated()),collect($languageCertificate)));
        $languageCertificate->refresh();
        return success_true(new LanguageCertificateResource($languageCertificate),__('updated successfully'));
    }

    public function destroy(LanguageCertificateDeleteRequest $request)
    {
        $languageCertificate = LanguageCertificate::findOrFail($request->id);
        $languageCertificate->deleted_at = Carbon::now();
        $languageCertificate->save();
        return success_true(null, __('deleted successfully'));
    }

}
