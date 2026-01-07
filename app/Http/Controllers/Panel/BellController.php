<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\BellRequest;
use App\Models\Apply;
use App\Models\Bell;
use App\Models\User;
use App\Notifications\FirebaseNotification;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Notification;


class BellController extends Controller
{
    protected $feature = 'bells';

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     *
     * @return array
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->dataTable($request);
        }
        else {
            return view('panel.bell.index');
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return void
     */
    public function create()
    {
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     *
     * @return Application|JsonResponse|RedirectResponse|Response|Redirector
     */
    public function store(Request $request)
    {
        if($request->has('filter') && $request->get('filter') == 'allUsers') {
            $users = User::query()->select(['id','email'])->get();
            foreach ($users as $user) {
                $tokens = DB::table('personal_access_tokens')->where(['tokenable_type' => 'App\Models\User', 'tokenable_id' => $user->id])->whereNotNull('notification_token')->pluck('notification_token')->toArray();
                if(!empty($tokens)){
                    Notification::sendNow(null, new FirebaseNotification($tokens, $request->title, $request->text));
                }
            }
        }else{
            $applies = Apply::Filter($request)->
            whereIn('status',['in_progress','Status_Granted'])
                ->get();
            foreach ($applies as $apply) {
                Bell::create([
                                 'apply_id'  => $apply->id,
                                 'user_id'   => $apply->user_id,
                                 'visa_id'   => $apply->visa_id,
                                 'title'     => $request->title,
                                 'en_title'  => $request->en_title?:null,
                                 'text'      => $request->text,
                                 'en_text'   => $request->en_text?:null,
                                 'expert_id' => Auth::id(),
                                 'show_date' => Carbon::now()
                             ]);
                $tokens = DB::table('personal_access_tokens')->where(['tokenable_type' => 'App\Models\User', 'tokenable_id'   => $apply->user_id])->whereNotNull('notification_token')->pluck('notification_token')->toArray();
                if(!empty($tokens)){
                    Notification::sendNow(null, new FirebaseNotification($tokens, $request->title, $request->text));

                }
            }
        }

        return checkBack("store");
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     *
     * @return Bell|Bell[]|Builder|Builder[]|Collection|Model|null
     */
    public function show($id)
    {
        $bell = Bell::findOrFail($id);
        return success_true($bell);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     *
     * @return void
     */
    public function edit($id)
    {
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param Bell    $bell
     *
     * @return void
     */
    public function update(BellRequest $request, Bell $bell)
    {
        $bell->update(MagicQuery(Bell::columns(), $request, collect($bell)));
        return checkBack("update");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param $id
     *
     * @return bool
     */
    public function destroy($id)
    {
        Bell::where('id', $id)->delete();
        return checkBack("destroy");
    }


    /**
     * @param $request
     *
     * @return array
     */
    public function dataTable($request)
    {
        $q = Bell::Filter($request);
        $a = collect(AjaxParam($request));
        if (!empty($request->search['value'])) {
            $q = Bell::WhereLike($request->search['value']);
        }
        $total = $q->count();
        $all = $q->offset($a['start'])->with(['user'])->limit($a['limit'])->orderBy($a['order'], $a['dir'])->get();
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                $data[] = [
                    'id'        => ($key + 1),
                    'apply_id'  => $this->applyButton($value, $value->user->full_name, 'bell'),
                    'title'     => $value->full_title,
                    'type'      => $this->makeSpan($value->type),
                    'is_read'   => $this->makeSpan($value->show_is_read, 'bg-soft'),
                    'show_date' => $value->show_show_date,
                    'action'    => $this->showModalButton($value->id, 'showBellModal', 'bells.info'),
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }

}
