<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Http\Resources\Panel\V1\AdminJobGroupCollection;
use App\Models\Apply;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;



class AdminJobController extends Controller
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
     * @return AdminJobGroupCollection
     *
     * Do you think the junior programmer has the ability to understand such code?😁
     */
    public function index(Request $request)
    {
        $apply = Apply::where('id', $request->apply_id)->first();
        $apply_id = $apply->id;
        $user_id = $apply->user_id;
        $result = Apply::where('id', $request->apply_id)->with([
            'groups' => function ($q) use ($apply_id, $user_id) {
                $q->with([
                    'structureClients' => function ($q) use ($apply_id, $user_id) {
                        $q->with([
                            'mission',
                            'childrenAdmin' => function ($q) use ($apply_id, $user_id) {
                                $q->with([
                                    'mission',
                                    'childrenAdmin' => function ($q) use ($apply_id, $user_id) {
                                        $q->with([
                                            'mission',
                                            'form',
                                            'amount' => function (HasOne $q4) use ($apply_id, $user_id) {
                                                $q4->where('apply_id', $apply_id)->where('user_id', $user_id);
                                            }
                                        ])->orderBy('position', 'ASC');
                                    }
                                ])->orderBy('position', 'ASC');
                            }
                        ])->orderBy('position', 'ASC');
                    }
                ]);
            }
        ])->first();
        return (new AdminJobGroupCollection($result->groups))->LangInfo($request->lang);
    }
}
