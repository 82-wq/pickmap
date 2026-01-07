<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Constants\UserConstant;
use App\Constants\WorkExperienceConstant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V1\CertificateDeleteRequest;
use App\Http\Requests\Api\Panel\V1\CertificateStoreRequest;
use App\Http\Requests\Api\Panel\V1\CertificateUpdateRequest;
use App\Http\Requests\Api\Panel\V1\WorkExperienceCopyForScenarioRequest;
use App\Http\Requests\Api\Panel\V1\WorkExperienceDeleteRequest;
use App\Http\Requests\Api\Panel\V1\WorkExperienceStoreRequest;
use App\Http\Requests\Api\Panel\V1\WorkExperienceUpdateRequest;
use App\Http\Resources\Panel\V1\CertificateResource;
use App\Http\Resources\Panel\V1\UserSimpleCollection;
use App\Http\Resources\Panel\V1\WorkExperienceResource;
use App\Models\Apply;
use App\Models\ApplyFamily;
use App\Models\Certificate;
use App\Models\CertificateVisa;
use App\Models\Document;
use App\Models\Education;
use App\Models\User;
use App\Models\UserMedia;
use App\Models\Visa;
use App\Models\WorkExperience;
use App\Models\WorkExperienceArchive;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CertificateController extends Controller
{

    protected $feature = 'certificate';

    public function __construct()
    {
        $this->middleware('auth:sanctum')->only(['index', 'store', 'update', 'destroy']);
        $this->middleware(["permission:$this->feature.index"])->only(['index']);
        $this->middleware(["permission:$this->feature.show"])->only(['show']);
        $this->middleware(["permission:$this->feature.create"])->only(['create', 'store']);
        $this->middleware(["permission:$this->feature.edit"])->only(['edit', 'update', 'destroy']);
        $this->middleware('ChangeAllFormat');
    }

    public function index(Request $request, User $user)
    {
        $certificates = $user->certificate;
        $userVisa = $this->UserVisas($user);
        return success_true(['status' => UserConstant::STATUS_OF_RESUME, 'user' => $user, 'userVisa' => $userVisa, 'certificates' => CertificateResource::collection($certificates)]);
    }

    private function UserVisas($user)
    {
        //check
        $checkApply = Apply::query()->where(['user_id' => $user->id])->first();
        if ($checkApply) {
            // user has file in apply DB
            $applies_ID = Apply::query()->where(['user_id' => $user->id])->pluck('visa_id');
            $visas = Visa::query()->whereIn('id', $applies_ID)->select(['name', 'id', 'en_name', 'short_name'])->get();
            return $visas;
        } else {
            // user don`t have file
            // check in family
            $checkFamily = ApplyFamily::query()->where(['user_id' => $user->id])->first();
            if ($checkFamily) {
                // user is in family of client
                $apply = Apply::query()->where(['id' => $checkFamily->apply_id])->first();
                $clientId = $apply->user_id;
                $applies_ID = Apply::query()->where(['user_id' => $clientId])->pluck('visa_id');
                $visas = Visa::query()->whereIn('id', $applies_ID)->select(['name', 'id', 'en_name', 'short_name'])->get();
                return $visas;
            } else {
                return [];
            }
        }


    }

    public function store(CertificateStoreRequest $certificateStoreRequest)
    {
        $request = (object)$certificateStoreRequest->validated();
        //find apply_id
        $apply_id = Apply::query()->where(['user_id' => $certificateStoreRequest->user_id, 'visa_id' => $certificateStoreRequest->visa_id])->orderByDesc('id')->first();
        $certificateStoreRequest->merge(['apply_id' => $apply_id->id]);

        $certificate = Certificate::create(MagicQuery(Certificate::columns(), collect($request), collect()));
        $certificate->refresh();
        $this->assignDocument($certificate);
        return success_true(new CertificateResource($certificate), __('created successfully'));
    }

    public function update(CertificateUpdateRequest $CertificateUpdateRequest)
    {
        //        if ($CertificateUpdateRequest->has('only_change') && $CertificateUpdateRequest->only_change == 'visa_id') {
        //            $del = CertificateVisa::query()->where(['certificate_id' => $CertificateUpdateRequest->id])->delete();
        //            $list = explode(',', $CertificateUpdateRequest->visa_id);
        //            if (!empty($list)) {
        //                foreach ($list as $visa_id) {
        //                    CertificateVisa::query()->insert(['certificate_id' => $CertificateUpdateRequest->id, 'visa_id' => $visa_id]);
        //                }
        //            }
        //            return success_true('', __('updated successfully'));
        //        }
        $request = (object)$CertificateUpdateRequest->validated();
        $apply_id = Apply::query()->where(['user_id' => $CertificateUpdateRequest->user_id, 'visa_id' => $CertificateUpdateRequest->visa_id])->orderByDesc('id')->first();
        if($apply_id)
            $CertificateUpdateRequest->merge(['apply_id' => $apply_id->id]);
        if (!empty($request->used_for)) {
            $usedFor = $this->convertUsedForToStore($request->used_for);
            $request->used_for = $usedFor;
        }
        if (!empty($request->visa_id)) {
            $visas = explode(',', $request->visa_id);
            if (!empty($visas)) {
                CertificateVisa::query()->where(['certificate_id' => $request->id])->delete();
                foreach ($visas as $vi) {
                    CertificateVisa::query()->insert(
                        [
                            'certificate_id'=> $request->id,
                            'visa_id' => $vi,
                        ]
                    );
                }
            }
        }
        $certificate = Certificate::findOrFail($CertificateUpdateRequest->id);
        $certificate->update(MagicQuery(Certificate::columns(), collect($request), collect($certificate)));
        $certificate->refresh();
        return success_true(new CertificateResource($certificate), __('updated successfully'));
    }

    public function destroy(CertificateDeleteRequest $certificateDeleteRequest)
    {
        $certificate = Certificate::findOrFail($certificateDeleteRequest->id);
        $certificate->deleted_at = Carbon::now();
        $certificate->save();
        return success_true(null, __('deleted successfully'));
    }

    private function convertUsedForToStore($usedForList)
    {
        if (empty($usedForList)) {
            return null;
        }
        return implode(',', $usedForList);
    }


    public function assignDocument($item)
    {

        $arr = [610, //اصل گواهی
        ];

        if (sizeof($arr) > 0) {
            foreach ($arr as $value) {
                $mediaable = app(Certificate::class)->where('id', $item->id)->first();
                $document = Document::query()->where('id', $value)->first();

                $user_media = new UserMedia();
                $user_media->document_id = $document->id;
                $mediaable->userMedias()->save($user_media);
            }
        }

        return true;

    }
}
