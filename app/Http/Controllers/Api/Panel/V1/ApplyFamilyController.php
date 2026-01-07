<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Http\Controllers\Controller;

use App\Http\Resources\Panel\V1\ApplyFamilyResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\Apply;
use DB;

class ApplyFamilyController extends Controller
{

    /**
     * @var string
     */
    protected $feature = 'applies';


    public function __construct()
    {
        $this->middleware('auth:sanctum')->only(['index',"store"]);
        parent::__construct();
    }


    /**
     * Display a listing of the resource.
     *
     * @return ApplyFamilyResource
     */
    public function index($apply_id)
    {
        $apply = Apply::where('id',$apply_id)->with('family')->first();
        $FamilyId = DB::table('apply_family')->where('apply_id',$apply->id)->pluck('user_id')->toArray();
        $user = User::findOrFail($apply->user_id);
        return (new ApplyFamilyResource($user))->ActiveFamilyId($FamilyId);
    }

    /**
     * Display a listing of the resource.
     *
     * @return JsonResponse
     */
    public function store($apply_id,Request $request)
    {
        $apply = Apply::where('id',$apply_id)->first();
        $user = User::findOrFail($apply->user_id);
        if (!in_array($request->user_id,$user->getUserRelatedUserIds()->toArray())){
            return success_false([[__("The selected user is not the family of the main person of the apply")]]);
        }
        elseif (in_array($request->user_id,$apply->family->pluck('id')->toArray())){
            $apply->family()->detach(["user_id"=>$request->user_id]);
            return success_true(['is_in_apply'=>false],__("The selected user has been removed from the apply"));
        }else{
            $apply->family()->attach(["user_id"=>$request->user_id]);
            return success_true(['is_in_apply'=>true],__("The selected user is added to the apply"));
        }

    }

}
