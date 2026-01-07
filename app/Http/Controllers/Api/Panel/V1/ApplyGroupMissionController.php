<?php

namespace App\Http\Controllers\Api\Panel\V1;


use App\Http\Controllers\Controller;
use App\Http\Resources\Panel\V1\AdminGroupMissionResource;
use App\Http\Resources\Panel\V1\ApplyGroupMissionCollection;
use App\Models\Apply;
use App\Models\Structure;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Http\Request;

class ApplyGroupMissionController extends Controller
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
    public function index($apply_id, $group_id, Request $request)
    {
        $apply = Apply::query()->where("id", $apply_id)->first();
        $user_id = $apply->user_id;
        $structure = Structure::where([
            'for'       => 'client',
            'group_id'  => $group_id,
            'parent_id' => 0
        ])->with([
            'mission',
            'form',
            'childrenClient' => function (HasMany $q) use ($apply_id, $user_id) {
                $q->with([
                    'form',
                    'amount'         => function (HasOne $q) use ($apply_id, $user_id) {
                        $q->where('apply_id', $apply_id)->where('user_id', $user_id);
                    },
                    'childrenClient' => function (HasMany $q) use ($apply_id, $user_id) {
                        $q->with([
                            'form',
                            'amount' => function (HasOne $q) use ($apply_id, $user_id) {
                                $q->where('apply_id', $apply_id)->where('user_id', $user_id);
                            }
                        ])->orderBy('position', 'ASC');
                    }
                ])->orderBy('position', 'ASC');
            }
        ])->orderBy('position', 'ASC')->get();
        return (new ApplyGroupMissionCollection($structure))->LangInfo($request->lang);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\Response
     */
    public function store($apply_id, $group_id, Request $request)
    {
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     *
     * @return \Illuminate\Http\Response
     */
    public function show($apply_id, $group_id, $mission_id, Request $request)
    {
        $structure = Structure::where([
            'for'      => 'client',
            'group_id' => $group_id,
            'id'       => $mission_id
        ])->with(['mission'])->first();
        return (new AdminGroupMissionResource($structure))->LangInfo($request->lang);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int                      $id
     *
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $apply_id, $group_id)
    {
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     *
     * @return \Illuminate\Http\Response
     */
    public function destroy($apply_id, $group_id)
    {
    }
}
