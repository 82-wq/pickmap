<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Panel\V1\ApplyGroupCollection;
use App\Http\Resources\Panel\V1\ApplyGroupResource;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Http\Request;
use App\Models\Apply;

class ApplyGroupController extends Controller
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
    public function index($apply_id,Request $request)
    {
        $apply = Apply::where('id',$apply_id)->first();
        $user_id = $apply->user_id;
        $apply = Apply::where('id',$apply_id)->with(['groups'=>function($q) use($user_id){
            $q->with(['structures'=>function($q) use ($user_id){
                $q->where('parent_id',0)->with(['mission','childrenClient'=>function($q) use($user_id){
                    $q->with('mission')->with(['childrenClient'=>function($q) use($user_id){
                        $q->with(['form',
                            'amount' => function (HasOne $q4) use ($user_id) {
                            $q4->where('user_id', $user_id);
                        }]);
                    }]);
                }]);
            }]);
        }])->first();

//        return $apply;
        return (new ApplyGroupCollection($apply->groups))->LangInfo($request->lang);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store($apply_id,Request $request)
    {
        $apply = Apply::query()->where('id',$apply_id)->with('groups')->first();
        if (!in_array($request->get('group_id'),$apply->groups->pluck('id')->toArray())){
            $apply->groups()->attach(['group_id'=>$request->group_id]);
            return success_true(Null,__("This group add to apply"));
        }
        else{
            return success_false(['group_id'=>["This group is already registered"]]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($apply_id,$group_id,Request $request)
    {
        $apply = Apply::where('id',$apply_id)->with(['groups'=>function($q) use ($group_id){
            $q->where('group_id',$group_id);
        }])->first();
        return (new ApplyGroupResource($apply->groups->first()))->LangInfo($request->lang);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $apply_id,$group_id)
    {
        $apply = Apply::where('id',$apply_id)->with(['groups'=>function($q) use ($group_id){
            $q->where('group_id',$group_id);
        }])->first();
        \DB::table('apply_group')->where(['group_id'=>$group_id,'apply_id'=>$apply->id])->update(['status'=>$request->status,'reject_note'=>$request->reject_note]);
        return success_true(null,__("update success"));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($apply_id,$group_id)
    {
        $apply = Apply::where('id',$apply_id)->with(['groups'=>function($q) use ($group_id,$apply_id){
            $q->where('group_id',$group_id)->with(['structures'=>function($q) use($apply_id){
                $q->whereHas('amount',function($q) use ($apply_id){
                    $q->where('apply_id',$apply_id);
                })->with(['mission','amount'=>function($q) use ($apply_id){
                    $q->where('apply_id',$apply_id);
                }]);
            }]);
        }])->first();
        $group = $apply->groups->first();
        if ($group->structures->count() > 0){
            return success_false(['group_id'=>[__("The following items in this group have data and cannot be deleted")]]);
        }
        else{
            $apply->groups()->detach($group->id);
            return success_true(null,__("The group in this file has been deleted"));
        }
    }
}
