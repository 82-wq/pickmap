<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Constants\CertificateConstant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V1\CertificateMediaStoreRequest;
use App\Http\Requests\Api\Panel\V1\CertificateMediaUpdateRequest;
use App\Http\Resources\Panel\V1\CertificateMediaResource;
use App\Models\CertificateMedia;
use  Illuminate\Http\Request;

class CertificateMediaController extends Controller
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

    public function store(CertificateMediaStoreRequest $certificateMediaStoreRequest)
    {
        //return $certificateMediaStoreRequest;
//        $request = (object)$certificateMediaStoreRequest->validated();
        $certificateMedia = new CertificateMedia();
        $certificateMedia->certificate_id = $certificateMediaStoreRequest->certificate_id;
        $certificateMedia->title = $certificateMediaStoreRequest->title;
        $certificateMedia->file = $certificateMediaStoreRequest->file->store('uploads/' . 'file', ['disk' => 'uploads']);
        $certificateMedia->status = CertificateConstant::status_pending;
        $certificateMedia->saveOrFail();
        return success_true(new CertificateMediaResource($certificateMedia), __('created successfully'));
    }


    public function update(CertificateMediaUpdateRequest $certificateMediaUpdateRequest)
    {
        //return $certificateMediaUpdateRequest;
        $certificateMedia = CertificateMedia::query()->where(['id'=>$certificateMediaUpdateRequest->id])->firstOrFail();
        $certificateMedia->status = $certificateMediaUpdateRequest->status;
        $certificateMedia->reject_note = $certificateMediaUpdateRequest->reject_note;
        $certificateMedia->updateOrFail();

        return success_true(new CertificateMediaResource($certificateMedia), __('created successfully'));
    }

    public function destroy($userId,$certificateMedia,Request $request)
    {
        $del = CertificateMedia::query()->where(['id'=>$certificateMedia])->first()->delete();
        return success_true($del, __('created successfully'));

    }

}
