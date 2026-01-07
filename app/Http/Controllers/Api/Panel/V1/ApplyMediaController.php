<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Constants\CategoryConstant;
use App\Http\Controllers\Controller;
use App\Http\Resources\Panel\V1\ApplyMediaResource;
use App\Models\Category;
use App\Models\User;
use App\Models\UserMedia;
use App\Models\Visa;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\Apply;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ApplyMediaController extends Controller
{

    /**
     * @var string
     */
    protected $feature = 'applies';


    public function __construct()
    {
        $this->middleware('auth:sanctum')->only(['index', "store", 'show']);
        parent::__construct();
    }


    /**
     * Display a listing of the resource.
     *
     * @return AnonymousResourceCollection
     */
    public function index($apply_id)
    {
        $apply = Apply::where('id', $apply_id)->with('family')->first();
        $user_ids_in_apply = $apply->family->pluck('id');
        $mediaable_type = User::class;
        $userMedia = UserMedia::query()->where('apply_id', $apply->id)->orWhere(function (Builder $q) use ($mediaable_type, $user_ids_in_apply) {
            $q->where('mediaable_type', $mediaable_type)->whereIn('mediaable_id', $user_ids_in_apply)->whereNull('apply_id');

        })->with(['document', 'mediaable'])->get();
        return ApplyMediaResource::collection($userMedia);
    }


    /**
     * Display a listing of the resource.
     *
     * @return ApplyMediaResource
     */
    public function show($apply_id, $media_id)
    {
        $userMedia = UserMedia::where('id', $media_id)->with(['document', 'mediaable'])->first();
        return new ApplyMediaResource($userMedia);
    }


    /**
     * Display a listing of the resource.
     *
     * @return JsonResponse
     */
    public function store($apply_id, Request $request)
    {
        if (!empty($request->new_apply_document[0])) {
            $apply = Apply::where('id', $apply_id)->with('family')->first();
            $document_ids_allow_in_apply = $this->getDocIdsFromVisa($apply->visa_id);
            $user_ids_allow_in_apply = $apply->family->pluck('id')->toArray();
            foreach ($request->new_apply_document as $newApplyDoc) {
                if (in_array($newApplyDoc['user_id'], $user_ids_allow_in_apply) && in_array($newApplyDoc['document_id'], $document_ids_allow_in_apply)) {
                    UserMedia::firstOrCreate([
                        'apply_id'       => $apply->id,
                        'mediaable_type' => User::class,
                        'mediaable_id'   => $newApplyDoc['user_id'],
                        'document_id'    => $newApplyDoc['document_id']
                    ]);
                }
            }
        }
        return success_true(null, __("Documents are successfully added"));
    }


    public function getDocIdsFromVisa($visa_id)
    {
        $visa = Visa::where('id', $visa_id)->with('category')->first();
        $document_ids = Category::where('model_name', CategoryConstant::DOCUMENTS['visa'])->whereIn('id', $visa->category->pluck('id'))->with('documents')->get()->pluck('documents')->collapse()->pluck('id')->toArray();
        return $document_ids;
    }

}
