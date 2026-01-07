<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Constants\CertificateConstant;
use App\Http\Requests\Api\Application\V3\Certificate\DeleteRequest;
use App\Http\Requests\Api\Application\V3\Certificate\IndexRequest;
use App\Http\Requests\Api\Application\V3\Certificate\ShowRequest;
use App\Http\Requests\Api\Application\V3\CertificateMedia\StoreRequest;
use App\Http\Requests\Api\Application\V3\Certificate\UpdateRequest;
use App\Http\Requests\Api\Panel\V1\CertificateMediaStoreRequest;
use App\Http\Resources\Application\V3\CertificateResource;
use App\Http\Resources\Application\V3\WorkExperienceResource;
use App\Http\Resources\Panel\V1\CertificateMediaResource;
use App\Models\Certificate;
use App\Models\CertificateMedia;
use App\Models\User;
use App\Models\WorkExperience;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;

class CertificateMediaController extends BaseController
{

    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }


    public function store(StoreRequest $certificateMediaStoreRequest)
    {
        // check family
        $user = User::where('id', Auth::Id())->first();
        $user->getUserOrUserFamilyByRequest($certificateMediaStoreRequest);

        $certificateMedia = new CertificateMedia();
        $certificateMedia->certificate_id = $certificateMediaStoreRequest->certificate_id;
        $certificateMedia->title = $certificateMediaStoreRequest->title;
        $certificateMedia->file = $certificateMediaStoreRequest->file->store('uploads/' . date("Ym"), ['disk' => 'uploads']);
        $certificateMedia->status = CertificateConstant::status_pending;
        $certificateMedia->saveOrFail();
        return success_true(new CertificateMediaResource($certificateMedia), __('created successfully'));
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

        $del = CertificateMedia::query()->where(['id'=>$request])->delete();
        return success_true($del, __('created successfully'));
    }
}
