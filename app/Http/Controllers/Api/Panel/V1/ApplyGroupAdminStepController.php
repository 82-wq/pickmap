<?php

namespace App\Http\Controllers\Api\Panel\V1;


use App\Http\Controllers\Controller;
use App\Http\Resources\Panel\V1\ApplyGroupAdminStepCollection;
use App\Models\Structure;
use App\Models\UserStructure;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\HasOne;

use Illuminate\Http\Request;
use App\Models\Apply;

class ApplyGroupAdminStepController extends Controller
{

    protected $feature = 'applies';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($apply_id,$group_id,$mission_id,Request $request)
    {
        $apply = Apply::query()->where("id",$apply_id)->first();
        $user_id = $apply->user_id;
        $structureIds = Structure::where(['for'=> 'client','group_id' =>$group_id,'id' => $mission_id])->first();
//        return $structureIds->childrenAdmin;
        $structure = Structure::where([
            'for'       => 'admin',
            'group_id'  => $group_id,
        ])->whereIn('parent_id',$structureIds->childrenAdmin->pluck('id'))->with([
            'form.errors',
            'mission',
            'expert',
            'amount' => function (HasOne $q4) use ($apply_id, $user_id) {
                $q4->where('apply_id', $apply_id)->where('user_id', $user_id)->with(['error','updatedUser']);
            },
            'childrenClient'
        ])->orderBy('position', 'ASC')->get();
//        return $structure;
        return (new ApplyGroupAdminStepCollection($structure))->LangInfo($request->lang);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store($apply_id,$group_id,$mission_id,Request $request)
    {
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($apply_id,$group_id,$mission_id,Request $request)
    {
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $apply_id,$group_id,$mission_id,$adminstep)
    {
        $apply = Apply::query()->where("id",$apply_id)->select(['id', 'user_id'])->first();
        $user_id = $apply->user_id;
        $structure = Structure::where(['for'=>'admin','group_id'=>$group_id,'id'=>$adminstep])->select(['id'])->first();
        if (!empty($structure)){
            $userStructure = UserStructure::where(['apply_id'=> $apply_id, 'user_id'=> $user_id,'structure_id'=>$structure->id])->first();
            if (empty($userStructure)){
                UserStructure::insert(['apply_id'=> $apply_id, 'user_id'=> $user_id,'structure_id'=>$structure->id,'value'=>1,'status'=>'accepted','updated_id'=>\Auth::id(),'created_at'=>Carbon::now(),'updated_at'=>Carbon::now()]);
            }else{
                $userStructure->delete();
            }
            return success_true(Null,__("Status change completed successfully"));
        }
        else{
            return success_false(['admin_structure'=>[__("This item has not yet been admin step")]]);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($apply_id,$group_id,$mission_id)
    {
    }
}
