<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V1\GroupMission\UpdateRequest;
use App\Http\Resources\Panel\V1\GroupMoreInfoStructureResource;
use App\Http\Resources\Panel\V1\GroupStructureResource;
use App\Models\Structure;
use App\Models\UserStructure;
use Illuminate\Http\Request;
use Illuminate\Http\Response;


class GroupStructureController extends Controller
{

    protected $feature = 'groups';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    /**
     * Display a listing of the resource.
     *
     * @param         $group_id
     * @param         $mission_id
     * @param Request $request
     *
     * @return GroupStructureResource
     */
    public function index($group_id, $mission_id, Request $request)
    {
        $missions = Structure::where([
            'group_id'   => $group_id,
            'parent_id'  => 0,
            'mission_id' => $mission_id
        ])->whereNull('form_id')->with([
            'mission',
            'childrenClient' => function ($q) {
                $q->with(['mission', 'children.form', 'expert'])->orderBy('position', 'ASC');
            },
            'childrenAdmin'  => function ($q) {
                $q->with(['mission', 'children.form', 'expert'])->orderBy('position', 'ASC');
            }
        ])->withCount(['children', 'childrenClient', 'childrenAdmin'])->orderBy('position', 'ASC')->first();
//                return $missions;
        return (new GroupStructureResource($missions))->LangInfo($request->lang);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     *
     * @return void
     */
    public function store($group_id, $mission_id, Request $request)
    {
        $parent = Structure::where([
            'group_id'   => $group_id,
            'parent_id'  => 0,
            'mission_id' => $mission_id,
            'for'        => 'client',
            'form_id'    => NULL
        ])->first();
        $mission = Structure::where([
            'group_id'   => $group_id,
            'parent_id'  => $parent->id,
            'mission_id' => $request->structure_id,
            'for'        => $request->type,
            'form_id'    => NULL
        ])->first();
        if (empty($mission)) {
            Structure::create([
                'group_id'   => $group_id,
                'parent_id'  => $parent->id,
                'mission_id' => $request->structure_id,
                'for'        => $request->type,
                'position'   => 0,
                'form_id'    => NULL
            ]);
            return success_true(NULL, __("created successfully"));
        }
        else {
            return success_false(['mission_id' => [__("This mission has already been registered")]]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     *
     * @return Response
     */
    public function show($group_id, $mission_id, $structure_id, Request $request)
    {
        $parent = Structure::where(['group_id' => $group_id, 'parent_id' => 0, 'mission_id' => $mission_id])->first();
        $mission = Structure::where([
            'group_id'  => $group_id,
            'parent_id' => $parent->id,
            'id'        => $structure_id
        ])->with([
            'mission',
            'children' => function ($q) {
                $q->with('form');
            }
        ])->withCount('children')->first();
        $userList = UserStructure::whereIn('structure_id', $mission->children->pluck('id'))->with([
            'user',
            'apply'
        ])->get();
        return (new GroupMoreInfoStructureResource($mission))->LangInfo($request->lang)->UserList($userList);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int     $id
     *
     * @return void
     */
    public function update(UpdateRequest $request, $id)
    {
//        return $request->all();
        if ($request->has("automatic_confirmation")){
            $parent = Structure::query()->where(['group_id' => $request->group_id, 'parent_id' => 0, 'mission_id' => $request->mission_id])->first();
            $mission = Structure::where(['group_id'=>$request->group_id,'parent_id'=>$parent->id,'id'=> $request->structure_id])->first();
            if (empty($mission)){
                return success_false(['mission_id' => [__("No such mission found")]]);
            }
            elseif ($mission->for == 'admin'){
                return success_false(['mission_id' => [__("This mission is for the admin and is not automatically verified")]]);
            }
            else{
                Structure::where(['group_id'=>$request->group_id,'parent_id'=>$mission->id])->whereNotNull('form_id')->update(['automatic_confirmation'=>$request->automatic_confirmation]);
                $mission->update(['automatic_confirmation'=>$request->automatic_confirmation]);
            }
        }
        elseif (!empty($request->expert_id)){
            $parent = Structure::where(['group_id' => $request->group_id, 'parent_id' => 0, 'mission_id' => $request->mission_id])->first();
            $mission = Structure::where(['group_id'=>$request->group_id,'parent_id'=>$parent->id,'id'=> $request->structure_id])->first();
            if (empty($mission)){
                return success_false(['mission_id' => [__("No such mission found")]], [__("updated successfully")]);
            }
            elseif ($mission->for == 'client'){
                return success_false(['mission_id' => [__("Assigning personal approval can only be done on the admin steps")]], [__("updated successfully")]);
            }
            else{
                Structure::where(['group_id'=>$request->group_id,'parent_id'=>$mission->id])->whereNotNull('form_id')->update(['expert_id'=>$request->expert_id]);
                $mission->update(['expert_id'=>$request->expert_id]);
            }
        }
        elseif(!empty($request->rows[0])){
            foreach ($request->rows as $row) {
                $structure = Structure::where('id', $row["structure_id"])->first();
                if (!empty($structure)) {
                    $structure->update(['position' => $row["position"]]);
                }
            }
        }
        return success_true(Null, [__("updated successfully")]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     *
     * @return Response
     */
    public function destroy($group_id, $mission_id,$structure_id, Request $request)
    {
        $parent = Structure::where(['group_id' => $group_id, 'parent_id' => 0, 'mission_id' => $mission_id])->first();
        $mission = Structure::where(['group_id'=>$group_id,'parent_id'=>$parent->id,'id'=> $structure_id])->with('children')->first();
        if (!empty($mission) && !empty($mission->children->pluck('id'))){
            UserStructure::whereIn('structure_id', $mission->children->pluck('id'))->delete();
            Structure::where(['id'=>$mission->id])->orWhereIn('id',$mission->children->pluck('id'))->delete();
        }
        return success_true(Null, [__("deleted successfully")]);
    }

}
