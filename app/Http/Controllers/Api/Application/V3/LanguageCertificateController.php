<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Constants\LanguageCertificateConstant;
use App\Http\Requests\Api\Application\V3\LanguageCertificate\IndexRequest;
use App\Http\Requests\Api\Application\V3\LanguageCertificate\ShowRequest;
use App\Http\Requests\Api\Application\V3\LanguageCertificate\StoreRequest;
use App\Http\Requests\Api\Application\V3\LanguageCertificate\UpdateRequest;
use App\Http\Resources\Application\V3\LanguageCertificateResource;
use App\Models\Document;
use App\Models\LanguageCertificate;
use App\Models\User;
use App\Models\UserMedia;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;

class LanguageCertificateController extends BaseController
{

    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index(IndexRequest $request){
        // check family
        $user = User::where('id', Auth::Id())->first();
        $user = $user->getUserOrUserFamilyByRequest($request);

        return LanguageCertificateResource::collection($user->languageCertificates);
    }

    public function store(StoreRequest $request)
    {
        // check family
        $user = User::where('id', Auth::Id())->first();
        $user->getUserOrUserFamilyByRequest($request);

        // store by $request->validated()
        $languageCertificate = LanguageCertificate::create(MagicQuery(LanguageCertificate::columns(), collect($request->validated()), collect()));
        $languageCertificate->refresh();
        $this->assignDocument($languageCertificate,$request->get('type'));
        return success_true(new LanguageCertificateResource($languageCertificate),__('created successfully'));
    }

    public function update(UpdateRequest $request)
    {
        // check family
        $user = User::where('id', Auth::Id())->first();
        $user->getUserOrUserFamilyByRequest($request);

        // update by $request->validated()
        $languageCertificate = LanguageCertificate::findOrFail($request->id);
        $languageCertificate->update(MagicQuery(LanguageCertificate::columns(), collect($request->validated()), collect($languageCertificate)));
        $languageCertificate->refresh();
        return success_true(new LanguageCertificateResource($languageCertificate),__('updated successfully'));
    }

    public function show (ShowRequest $request) {
        // check family
        $user = User::where('id', Auth::Id())->first();
        $user->getUserOrUserFamilyByRequest($request);

        $languageCertificate = LanguageCertificate::with('userMedias')->findOrFail($request->id);
        return success_true(new LanguageCertificateResource($languageCertificate));
    }


    public function assignDocument($model,$Type)
    {
        $arr = [];
        if ($Type == LanguageCertificateConstant::IELTS){
            $arr = [
                141,
            ];
        }elseif ($Type == LanguageCertificateConstant::IELTS_ACADEMIC){
            $arr = [
                577,
            ];
        }elseif ($Type == LanguageCertificateConstant::IELTS_GENERAL){
            $arr = [
                576,
            ];
        }elseif ($Type == LanguageCertificateConstant::NAATI){
            $arr = [
                690,
            ];
        }elseif ($Type == LanguageCertificateConstant::PTE){
            $arr = [
                143,
            ];
        }elseif ($Type == LanguageCertificateConstant::PTE_ACADEMIC){
            $arr = [
                580,
            ];
        }elseif ($Type == LanguageCertificateConstant::TOEFL){
            $arr = [
                142,
            ];
        }elseif ($Type == LanguageCertificateConstant::TOEFL_HOME){
            $arr = [
                579,
            ];
        }elseif ($Type == LanguageCertificateConstant::TOEFL_IBT){
            $arr = [
                578,
            ];
        }elseif ($Type == LanguageCertificateConstant::CAMBRIDGE){
            $arr = [];
        }

        if(sizeof($arr) > 0){
            foreach ($arr as $value){
                $mediaable = app(LanguageCertificate::class)->where('id', $model->id)->first();
                $document = Document::query()->where('id', $value)->first();

                $user_media = new UserMedia();
                $user_media->document_id = $document->id;
                $mediaable->userMedias()->save($user_media);
            }
        }

        return true;

    }

}
