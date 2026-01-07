<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Http\Requests\Api\Application\V3\Certificate\DeleteRequest;
use App\Http\Requests\Api\Application\V3\Certificate\IndexRequest;
use App\Http\Requests\Api\Application\V3\Certificate\ShowRequest;
use App\Http\Requests\Api\Application\V3\Certificate\StoreRequest;
use App\Http\Requests\Api\Application\V3\Certificate\UpdateRequest;
use App\Http\Resources\Application\V3\CertificateResource;
use App\Http\Resources\Application\V3\WorkExperienceResource;
use App\Models\Certificate;
use App\Models\Document;
use App\Models\User;
use App\Models\UserMedia;
use App\Models\WorkExperience;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;

class CertificateController extends BaseController
{

    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index(IndexRequest $request)
    {
        $user = User::where('id', Auth::Id())->first();
        $user = $user->getUserOrUserFamilyByRequest($request);

        $certificates = Certificate::query()
            ->whereNull('deleted_at')
            ->where(['user_id'=>$user->id])
            ->with(['userMedias','visas'])
            ->orderBy('id','DESC')->get();
        return CertificateResource::collection($certificates);
    }

    public function store(StoreRequest $request)
    {
        // check family
        $user = User::where('id', Auth::Id())->first();
        $user->getUserOrUserFamilyByRequest($request);

        // store by $request->validated()
        $certificate = Certificate::create(MagicQuery(Certificate::columns(), collect($request->validated()), collect()));
        $certificate->refresh();
        $this->assignDocument($certificate);
        return success_true(new CertificateResource($certificate),__('created successfully'));
    }

    public function update(UpdateRequest $request)
    {
        // check family
        $user = User::where('id', Auth::Id())->first();
        $user->getUserOrUserFamilyByRequest($request);

        // update by $request->validated()
        $certificate = Certificate::findOrFail($request->id);
        $certificate->update(MagicQuery(Certificate::columns(), collect($request->validated()), collect($certificate)));
        $certificate->refresh();
        return success_true(new CertificateResource($certificate),__('updated successfully'));
    }

    public function show (ShowRequest $request) {
        // check family
        $user = User::where('id', Auth::Id())->first();
        $user->getUserOrUserFamilyByRequest($request);

        $certificate = Certificate::with(['userMedias','visas'])->findOrFail($request->id);
//        return  $certificate;
        return success_true(new CertificateResource($certificate),__('updated successfully'));
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param DeleteRequest $request
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(DeleteRequest $request)
    {
        // check family
        $user = User::where('id', Auth::Id())->first();
        $user->getUserOrUserFamilyByRequest($request);

        // update by $request->validated()
        $certificate = Certificate::query()->where(['id'=>$request->id])->delete();
        $certificate->refresh();
        return success_true(true,__('delete successfully'));
    }

    public function assignDocument($item)
    {

        $arr = [
            610, //اصل گواهی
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
