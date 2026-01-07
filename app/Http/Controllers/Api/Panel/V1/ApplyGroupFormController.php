<?php

namespace App\Http\Controllers\Api\Panel\V1;


use App\Http\Controllers\Controller;
use App\Http\Resources\Panel\V1\ApplyGroupFormCollection;
use App\Models\Structure;
use App\Models\UserStructure;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Http\Request;
use App\Models\Apply;

class ApplyGroupFormController extends Controller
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
     * @return ApplyGroupFormCollection
     */
    public function index($apply_id, $group_id, $mission_id, $structure_id, Request $request)
    {
        $apply = Apply::query()->where("id", $apply_id)->first();
        $user_id = $apply->user_id;
        $structure = Structure::where([
            'for'       => 'client',
            'group_id'  => $group_id,
            'parent_id' => $structure_id
        ])->with([
            'form.errors',
            'amount' => function (HasOne $q4) use ($apply_id, $user_id) {
                $q4->where('apply_id', $apply_id)->where('user_id', $user_id)->with('error');
            },
            'childrenClient'
        ])->orderBy('position', 'ASC')->get();
        return (new ApplyGroupFormCollection($structure))->LangInfo($request->lang);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int     $id
     *
     * @return JsonResponse
     */
    public function update(Request $request, $apply_id, $group_id, $mission_id, $structure_id, $form_id)
    {
        $apply = Apply::query()->where("id", $apply_id)->first();
        $user_id = $apply->user_id;
        $structure = Structure::where(['for' => 'client', 'group_id' => $group_id, 'id' => $form_id])->first();
        $userStructure = UserStructure::where(['apply_id'     => $apply_id,
                                               'user_id'      => $user_id,
                                               'structure_id' => $structure->id
        ])->first();
        if (!empty($userStructure)) {
            if ($request->status == 'notAccepted') {
                $userStructure->update(['status' => $request->status, 'error_id' => $request->error_id]);
                return success_true(Null, __("Status updated"));
            }
            elseif ($request->status == 'accepted') {
                $userStructure->update(['status' => $request->status, 'error_id' => NULL]);
                return success_true(Null, __("Status updated"));
            }
            else {
                return success_false(['status' => [__("Post status not defined")]]);
            }
        }
        else {
            return success_false(['user_structure' => [__("This item has not yet been sent by the user")]]);
        }
    }

}
