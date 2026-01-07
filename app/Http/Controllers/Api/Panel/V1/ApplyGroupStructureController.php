<?php

namespace App\Http\Controllers\Api\Panel\V1;


use App\Http\Controllers\Controller;
use App\Http\Resources\Panel\V1\ApplyGroupMissionCollection;
use App\Http\Resources\Panel\V1\ApplyGroupStructureCollection;
use App\Models\Structure;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Http\Request;
use App\Models\Apply;

class ApplyGroupStructureController extends Controller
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
        $structure = Structure::where([
            'for'       => 'client',
            'group_id'  => $group_id,
            'parent_id' => $mission_id
        ])->with([
            'mission',
            'form',
            'amount' => function (HasOne $q4) use ($apply_id, $user_id) {
                $q4->where('apply_id', $apply_id)->where('user_id', $user_id);
            },
            'childrenClient' => function (HasMany $q3) use ($apply_id, $user_id) {
                $q3->with([
                    'mission',
                    'form',
                    'amount' => function (HasOne $q4) use ($apply_id, $user_id) {
                        $q4->where('apply_id', $apply_id)->where('user_id', $user_id);
                    },
                    'childrenClient' => function (HasMany $q3) use ($apply_id, $user_id) {
                        $q3->with([
                            'form',
                            'amount' => function (HasOne $q4) use ($apply_id, $user_id) {
                                $q4->where('apply_id', $apply_id)->where('user_id', $user_id);
                            }
                        ])->orderBy('position', 'ASC');
                    }
                ])->orderBy('position', 'ASC');
            }
        ])->orderBy('position', 'ASC')->get();
//        return $structure;
        return (new ApplyGroupStructureCollection($structure))->LangInfo($request->lang);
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
    public function update(Request $request, $apply_id,$group_id,$mission_id)
    {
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
