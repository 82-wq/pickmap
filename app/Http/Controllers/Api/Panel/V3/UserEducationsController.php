<?php

namespace App\Http\Controllers\Api\Panel\V3;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V3\Education\StoreRequest;
use App\Http\Requests\Api\Panel\V3\Education\UpdateRequest;
use App\Http\Resources\Panel\V3\LanguageCertificateResource;
use App\Http\Resources\Panel\V3\UserEducationResource;
use App\Models\Document;
use App\Models\Education;
use App\Models\LanguageCertificate;
use App\Models\UserMedia;
use Illuminate\Http\Request;


class UserEducationsController extends Controller
{

    protected $feature = 'education';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function index($user_id,Request $request)
    {
        $list = Education::query()->where(['user_id'=>$user_id])->get();
        return success_true(UserEducationResource::collection($list));
    }


    public function show($user_id,$id,Request $request)
    {
        $item = Education::query()->where(['user_id'=>$user_id,'id'=>$id])->firstOrFail();
        return success_true(new UserEducationResource($item));
    }

    public function store($user_id,StoreRequest $request)
    {
        $save = Education::create(MagicQuery(Education::columns(), collect($request->validated()), collect([])));
        $save->refresh();
        return success_true(new UserEducationResource($save),__("Save Successfully"));
    }


    public function update($user_id,$id,UpdateRequest $request)
    {
        $save = Education::query()->where(['user_id'=>$user_id,'id'=>$id])->firstOrFail();
        $save->update(MagicQuery(Education::columns(), collect($request->validated()), collect([])));
        $save->refresh();
        $this->assignDocument($save,$request->get('type'));
        return success_true(new UserEducationResource($save),__("Update Successfully"));
    }

    public function destroy($user_id,$id,Request $request)
    {
        Education::query()->where(['user_id'=>$user_id,'id'=>$id])->first()->delete();
        return success_true(true,__("Delete Successfully"));
    }


    public function assignDocument($education,$educationType)
    {
        $arr = [];
        if ($educationType == 'bachelor'){
            //کارشناسی
            $arr = [
                183,//Bachelor qualification
                184 //Bachelor transcript
            ];
        }elseif ($educationType == 'master'){
            //کارشناسی ارشد
            $arr = [
                181,//Master qualification
                182 //Master transcript
            ];
        }elseif ($educationType == 'phd'){
            //دکترا
            $arr = [
                185,//PHD qualification
                186 //PHD transcript
            ];
        }elseif ($educationType == 'associate'){
            //کاردانی
            $arr = [
                187,//Associate qualification
                188 //Associate transcript
            ];
        }elseif ($educationType == 'diploma'){
            //دیپلم
            $arr = [
                192, //Diploma qualification
                537 //Diploma transcript
            ];
        }elseif ($educationType == 'pre-college'){
            //پیش‌دانشگاهی
            $arr = [
                538, //Diploma qualification
                539 //Diploma transcript
            ];
        }

        if(sizeof($arr) > 0){
            foreach ($arr as $value){
                $mediaable = app(Education::class)->where('id', $education->id)->first();
                $document = Document::query()->where('id', $value)->first();

                $user_media = new UserMedia();
                $user_media->document_id = $document->id;
                $mediaable->userMedias()->save($user_media);
            }
        }

        return true;

    }
}
