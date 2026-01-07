<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Constants\CategoryConstant;
use App\Constants\EducationConstant;
use App\Constants\UserConstant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V1\EducationDeleteRequest;
use App\Http\Requests\Api\Panel\V1\EducationStoreRequest;
use App\Http\Requests\Api\Panel\V1\EducationUpdateRequest;
use App\Http\Resources\Panel\V1\EducationResource;
use App\Models\Document;
use App\Models\Education;
use App\Models\User;
use App\Models\UserMedia;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class EducationController extends Controller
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
            'education_last_certificate' => $user->education_last_certificate,
            'education_status'           => $user->education_status,
            'is_education_force'         => HandleBooleanForResource($user->is_education_force),
            'certificates'               => EducationConstant::CERTIFICATES,
            'degrees'                    => EducationConstant::getDegreeList(),
            'status'                     => UserConstant::STATUS_OF_RESUME,
            'user'                       => $user,
            'educations'                 => EducationResource::collection($user->educations)
        ]);
    }

    public function store(EducationStoreRequest $educationStoreRequest)
    {
        $education = Education::create(MagicQuery(Education::columns(), $educationStoreRequest, collect()));
        $education->refresh();
        $this->assignDocument($education,$educationStoreRequest->get('type'));
        return success_true(new EducationResource($education), __('created successfully'));
    }

    public function update(EducationUpdateRequest $educationUpdateRequest)
    {
        $education = Education::findOrFail($educationUpdateRequest->id);
        $education->update(MagicQuery(Education::columns(), $educationUpdateRequest, collect($education)));
        $education->refresh();
        return success_true(new EducationResource($education), __('updated successfully'));
    }

    public function destroy(EducationDeleteRequest $educationDeleteRequest)
    {
        $education = Education::findOrFail($educationDeleteRequest->id);
        $education->deleted_at = Carbon::now();
        $education->save();
        return success_true(null, __('deleted successfully'));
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
