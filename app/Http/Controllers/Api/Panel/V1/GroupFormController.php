<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V1\GroupForm\UpdateRequest;
use App\Http\Resources\Panel\V1\GroupFormResource;
use App\Http\Resources\Panel\V1\GroupMoreInfoFormResource;
use App\Http\Resources\Panel\V1\GroupStructureResource;
use App\Models\Form;
use App\Models\Structure;
use App\Models\UserStructure;
use Illuminate\Http\Request;
use Illuminate\Http\Response;


class GroupFormController extends Controller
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
    public function index($group_id, $mission_id, $structur_id, Request $request)
    {
        $parent = Structure::where([
            'group_id'   => $group_id,
            'parent_id'  => 0,
            'mission_id' => $mission_id
        ])->first();
        $forms = Structure::where([
            'group_id'  => $group_id,
            'parent_id' => $parent->id,
            'id'        => $structur_id
        ])->whereNull('form_id')->with([
            'mission',
            'children' => function ($q) {
                $q->with(['form'])->orderBy('position', 'ASC');
            },
        ])->withCount('children')->orderBy('position', 'ASC')->first();
        return (new GroupFormResource($forms))->LangInfo($request->lang);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     *
     * @return void
     */
    public function store($group_id, $mission_id,$structur_id, Request $request)
    {
        $form = Form::where('id',$request->form_id)->first();
        $parent = Structure::where(['group_id'=>$group_id,'parent_id'=>0,'mission_id'=>$mission_id,'for'=>'client','form_id'=>NULL])->with('mission')->first();
        $mission = Structure::where(['group_id'=>$group_id,'parent_id'=>$parent->id,'id'=>$structur_id])->with(['mission','children.form'])->first();
        if (!empty($mission->children) && $this->collectionFormIsDone($mission->children)){
            return success_false(['form_id' => [__("Your form type is a confirmation type and no new item can be added to it")]]);
        }
        else{
            $formCheck = Structure::where(['group_id'=>$group_id,'parent_id'=>$mission->id,'mission_id'=>$mission->mission_id,'form_id'=>$request->form_id,'for'=>$request->get('type','client')])->first();
            if (!empty($formCheck)){
                return success_false(['form_id' => [__("This form has already been registered")]]);
            }
            else{
                Structure::insert(['group_id'=>$group_id,'parent_id'=>$mission->id,'mission_id'=>$mission->mission_id,'form_id'=>$request->form_id,'for'=>$request->get('type','client'),'position'=>0]);
                return success_true(NULL, __("created successfully"));
            }
        }
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     *
     * @return Response
     */
    public function show($group_id, $mission_id, $structur_id,$form_id, Request $request)
    {
        $parent = Structure::where(['group_id' => $group_id, 'parent_id' => 0, 'mission_id' => $mission_id,'for'=>'client','form_id'=>NULL])->first();
        $mission = Structure::where(['group_id'=>$group_id,'parent_id' => $parent->id,'id'=> $structur_id])->first();
        $form = Structure::where(['group_id'=>$group_id,'parent_id' => $mission->id,'id'=> $form_id])->with('form')->first();
        $userList = UserStructure::where('structure_id', $form->id)->with(['user', 'apply'])->get();
        return (new GroupMoreInfoFormResource($form))->LangInfo($request->lang)->UserList($userList);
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
        if(!empty($request->rows[0])){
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
    public function destroy($group_id, $mission_id, $structure_id,$form_id, Request $request)
    {
        $parent = Structure::where(['group_id' => $group_id, 'parent_id' => 0, 'mission_id' => $mission_id,'for'=>'client','form_id'=>NULL])->first();
        $mission = Structure::where(['group_id'=>$group_id,'parent_id' => $parent->id,'id'=> $structure_id])->first();
        if (!empty($mission)){
            $form = Structure::where(['group_id'=>$group_id,'parent_id' => $mission->id,'id'=> $form_id])->first();
            UserStructure::where('structure_id', $form->id)->delete();
            $form->delete();
        }
        return success_true(Null, [__("deleted successfully")]);
    }


    public function collectionFormIsDone($forms = []){
        $collection = collect($forms)->pluck('form');
        $form_is_done = $collection->where('type','done')->count();
        return $form_is_done;
    }
}
