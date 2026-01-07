<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Http\Requests\Api\Application\V3\Education\IndexRequest;
use App\Http\Requests\Api\Application\V3\Education\ShowRequest;
use App\Http\Requests\Api\Application\V3\Education\StoreRequest;
use App\Http\Requests\Api\Application\V3\Education\UpdateRequest;
use App\Http\Resources\Application\V3\EducationResource;
use App\Models\Document;
use App\Models\Education;
use App\Models\User;
use App\Models\UserMedia;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;

class EducationController extends BaseController
{

    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    /**
        * @OA\Get(
        *     path="/api/v3/educations",
        *     security={ {"sanctum": {} }},
        *     summary="list educations",
        *     tags={"educations","all"},
        *     @OA\Parameter(
        *       name="user_id",
        *       description="valid user_id ",
        *       example=2,
        *       in="query",
        *       @OA\Schema(type="string")
        *     ),
        *     @OA\Response(
        *         response=200,
        *         description="list educations",
        *         @OA\JsonContent()
        *     )  ,
        *     @OA\Response(
        *         response=422,
        *         description="دسترسی ندارید"
        *     )
        * )
    */
    public function index(IndexRequest $request)
    {
        // check family
        $user = User::where('id', Auth::Id())->first();
        $user = $user->getUserOrUserFamilyByRequest($request);

        return EducationResource::collection($user->educations);
    }

    /**
        * @OA\Post(
        *     path="/api/v3/educations",
        *     security={ {"sanctum": {} }},
        *     summary="list educations",
        *     tags={"educations","all"},
        *     @OA\Parameter(
        *       name="user_id",
        *       description="valid user_id ",
        *       example=2,
        *       in="query",
        *       @OA\Schema(type="string")
        *     ),


        *     @OA\Parameter(
        *       name="type",
        *       description="required|in:primary_school,first_high_school,diploma,pre-college,associate,bachelor,master,phd,other_certificates",
        *       example="other_certificates",
        *       in="query",
        *       @OA\Schema(type="string")
        *     ),


        *     @OA\Parameter(
        *       name="name",
        *       description="valid name ",
        *       example="شهید قدوسی",
        *       in="query",
        *       @OA\Schema(type="string")
        *     ),

        *     @OA\Parameter(
        *       name="country_id",
        *       description="valid country_id ",
        *       example=6,
        *       in="query",
        *       @OA\Schema(type="string")
        *     ),



        *     @OA\Parameter(
        *       name="state_id",
        *       description="valid state_id ",
        *       example=488,
        *       in="query",
        *       @OA\Schema(type="string")
        *     ),


        *     @OA\Parameter(
        *       name="city_id",
        *       description="valid city_id ",
        *       example=1,
        *       in="query",
        *       @OA\Schema(type="string")
        *     ),

        *     @OA\Parameter(
        *       name="from_date",
        *       description="valid from_date",
        *       example="2008-11-10",
        *       in="query",
        *       @OA\Schema(type="string")
        *     ),

        *     @OA\Parameter(
        *       name="to_date",
        *       description="valid to_date",
        *       example="2009-11-10",
        *       in="query",
        *       @OA\Schema(type="string")
        *     ),

        *     @OA\Parameter(
        *       name="address",
        *       description="valid address ",
        *       example="address...",
        *       in="query",
        *       @OA\Schema(type="string")
        *     ),


        *     @OA\Parameter(
        *       name="average",
        *       description="nullable|numeric|required_if:type,diploma,pre-college,associate,bachelor,master,phd|exclude_if:type,primary_school,first_high_school",
        *       example=12,
        *       in="query",
        *       @OA\Schema(type="string")
        *     ),

        *     @OA\Parameter(
        *       name="field",
        *       description="max:255|required_if:type,diploma,pre-college,associate,bachelor,master,phd|exclude_if:type,primary_school,first_high_school",
        *       example="ریاضی و فیزیک",
        *       in="query",
        *       @OA\Schema(type="string")
        *     ),

        *     @OA\Parameter(
        *       name="is_until_now",
        *       description="valid is_until_now ",
        *       example=1,
        *       in="query",
        *       @OA\Schema(type="string")
        *     ),

        *     @OA\Parameter(
        *       name="campus_name",
        *       description="required_if:type,master,phd|max:127",
        *       example="sample text...",
        *       in="query",
        *       @OA\Schema(type="string")
        *     ),

        *     @OA\Parameter(
        *       name="degree_type",
        *       description="required_if:type,associate,bachelor,master,phd,other_certificates|in:part_time,full_time",
        *       example="full_time",
        *       in="query",
        *       @OA\Schema(type="string")
        *     ),

        *     @OA\Response(
        *         response=200,
        *         description="list educations",
        *         @OA\JsonContent()
        *     )  ,
        *     @OA\Response(
        *         response=422,
        *         description="دسترسی ندارید"
        *     )
        * )
    */
    public function store(StoreRequest $request)
    {
//        return ['req'=>$request->all()];
        // check family
        $user = User::where('id', Auth::Id())->first();
        $user = $user->getUserOrUserFamilyByRequest($request);

        // store by $request->validated()
        $education = Education::create(MagicQuery(Education::columns(), collect($request->validated()), collect()));
        $education->refresh();

//        return $education;
        $this->assignDocument($education,$request->get('type'));
        return success_true(new EducationResource($education), __('created successfully'));
    }

    /**
        * @OA\Put(
        *     path="/api/v3/educations/{education_id}",
        *     security={ {"sanctum": {} }},
        *     summary="list educations",
        *     tags={"educations","all"},
        *     @OA\Parameter(
        *       name="user_id",
        *       description="valid user_id ",
        *       example=2,
        *       in="query",
        *       @OA\Schema(type="string")
        *     ),

        *     @OA\Parameter(
        *       name="education_id",
        *       description="valid education_id ",
        *       example=844,
        *       in="path",
        *       @OA\Schema(type="string")
        *     ),


        *     @OA\Parameter(
        *       name="type",
        *       description="required|in:primary_school,first_high_school,diploma,pre-college,associate,bachelor,master,phd,other_certificates",
        *       example="diploma",
        *       in="query",
        *       @OA\Schema(type="string")
        *     ),


        *     @OA\Parameter(
        *       name="name",
        *       description="valid name ",
        *       example="شهید قدوسی",
        *       in="query",
        *       @OA\Schema(type="string")
        *     ),

        *     @OA\Parameter(
        *       name="country_id",
        *       description="valid country_id ",
        *       example=6,
        *       in="query",
        *       @OA\Schema(type="string")
        *     ),



        *     @OA\Parameter(
        *       name="state_id",
        *       description="valid state_id ",
        *       example=488,
        *       in="query",
        *       @OA\Schema(type="string")
        *     ),


        *     @OA\Parameter(
        *       name="city_id",
        *       description="valid city_id ",
        *       example=1,
        *       in="query",
        *       @OA\Schema(type="string")
        *     ),

        *     @OA\Parameter(
        *       name="from_date",
        *       description="valid from_date",
        *       example="2008-11-10",
        *       in="query",
        *       @OA\Schema(type="string")
        *     ),

        *     @OA\Parameter(
        *       name="to_date",
        *       description="valid to_date",
        *       example="2009-11-10",
        *       in="query",
        *       @OA\Schema(type="string")
        *     ),

        *     @OA\Parameter(
        *       name="address",
        *       description="valid address ",
        *       example="address...",
        *       in="query",
        *       @OA\Schema(type="string")
        *     ),


        *     @OA\Parameter(
        *       name="average",
        *       description="nullable|numeric|required_if:type,diploma,pre-college,associate,bachelor,master,phd|exclude_if:type,primary_school,first_high_school",
        *       example=12,
        *       in="query",
        *       @OA\Schema(type="string")
        *     ),

        *     @OA\Parameter(
        *       name="field",
        *       description="max:255|required_if:type,diploma,pre-college,associate,bachelor,master,phd|exclude_if:type,primary_school,first_high_school",
        *       example="ریاضی و فیزیک",
        *       in="query",
        *       @OA\Schema(type="string")
        *     ),

        *     @OA\Parameter(
        *       name="is_until_now",
        *       description="valid is_until_now ",
        *       example=1,
        *       in="query",
        *       @OA\Schema(type="string")
        *     ),

        *     @OA\Parameter(
        *       name="campus_name",
        *       description="required_if:type,master,phd|max:127",
        *       example="sample text...",
        *       in="query",
        *       @OA\Schema(type="string")
        *     ),

        *     @OA\Parameter(
        *       name="degree_type",
        *       description="required_if:type,associate,bachelor,master,phd,other_certificates|in:part_time,full_time",
        *       example="full_time",
        *       in="query",
        *       @OA\Schema(type="string")
        *     ),

        *     @OA\Response(
        *         response=200,
        *         description="list educations",
        *         @OA\JsonContent()
        *     )  ,
        *     @OA\Response(
        *         response=422,
        *         description="دسترسی ندارید"
        *     )
        * )
    */
    public function update(UpdateRequest $request)
    {
//        return 0;
        // check family
        $user = User::where('id', Auth::Id())->first();
        $user = $user->getUserOrUserFamilyByRequest($request);

        // update by $request->validated()
        $education = Education::findOrFail($request->id);
        $education->update(MagicQuery(Education::columns(), collect($request->validated()), collect($education)));
        $education->refresh();
        return success_true(new EducationResource($education), __('updated successfully'));
    }

    /**
        * @OA\Get(
        *     path="/api/v3/educations/{education_id}",
        *     security={ {"sanctum": {} }},
        *     summary="show education",
        *     tags={"educations","all"},
        *     @OA\Parameter(
        *       name="education_id",
        *       description="valid education_id ",
        *       example=194,
        *       in="path",
        *       @OA\Schema(type="string")
        *     ),
        *     @OA\Response(
        *         response=200,
        *         description="show education",
        *         @OA\JsonContent()
        *     )  ,
        *     @OA\Response(
        *         response=422,
        *         description="دسترسی ندارید"
        *     )
        * )
    */
    public function show(ShowRequest $request)
    {
        // check family
        $user = User::where('id', Auth::Id())->first();
        $user = $user->getUserOrUserFamilyByRequest($request);

        $education = Education::with('userMedias')->findOrFail($request->id);
        return success_true(new EducationResource($education), __('updated successfully'));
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
