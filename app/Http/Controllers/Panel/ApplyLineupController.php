<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\ApplyLineupRequest;
use App\Models\ApplyLineup;
use App\Models\Lineup;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;


class ApplyLineupController extends Controller
{

    protected $feature = 'applylineups';

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     *
     * @return array|\Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->datatable($request);
        }
        else {
            return view('panel.applyLineup.index');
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
     * @param ApplyLineupRequest $request
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector|JsonResponse
     */
    public function store(ApplyLineupRequest $request)
    {
        $ApplyLineup = ApplyLineup::updateOrCreate([
            'apply_id'  => $request->apply_id,
            'lineup_id' => $request->lineup_id
        ], ['date' => $request->date]);

        if ($ApplyLineup && $request->description)
        {
            $ApplyLineup->createDescription($request->description,$request->user_id,$request->apply_id);
        }

        $data = ApplyLineup::where('id', $ApplyLineup->id)->with(['apply', 'lineup'])->first();

        $apply = $data->apply;
        $lineup = $data->lineup;

        if (!empty($lineup) && $lineup->is_send_alert == 1) {

            // Delete future Bell that are not yet displayed
            $data->bells()->where('show_date', '>', Carbon::now())->delete();

            $date = Carbon::createFromFormat('Y-m-d', $request->date);
            $NumberTimes = abs(round($lineup->max_month / $lineup->period_month));

            for ($i = 1; $i <= $NumberTimes; $i++) {
                $newDate = $date->addMonths($lineup->period_month)->format('Y-m-d');
                if ($newDate >= Carbon::now()->format('Y-m-d')) {

                    $data->bells()->create([
                        'apply_id'  => $apply->id,
                        'user_id'   => $apply->user_id,
                        'visa_id'   => $apply->visa_id,
                        'title'     => $lineup->title,
                        'text'      => str_replace('::number::', $i, $lineup->text),
                        'type'      => ($i == 1 ? 'danger' : 'normal'),
                        'expert_id' => Auth::id(),
                        'show_date' => $newDate,
                    ]);
                }
            }
        }
        return checkBack("store", '', 'Date was successfully registered');
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     *
     * @return Builder|Builder[]|Collection|\Illuminate\Database\Eloquent\Model|Response|object
     */
    public function show($id, Request $request)
    {
        if ($request->ajax()) {
            $data =  ApplyLineup::where('id', $id)->with(['apply', 'lineup', 'bells'])->first();
            $data->descriptions = $data->descriptions()->first();
            return $data;
        }
        else {
            return view('panel.applyLineup.index');
        }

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
     * @param int     $id
     *
     * @return JsonResponse
     */
    public function update(Request $request, $id)
    {
        //        return ["id"=>$id,"all"=>$request->all()];
        if ($request->has("update_done_date") && !empty($request->update_done_date)) {
            ApplyLineup::where('id', $id)->update(['done_date' => Carbon::now()]);
        }
        return checkBack("update");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     *
     * @return JsonResponse|\Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function destroy($id)
    {
        $ApplyLineup = ApplyLineup::findOrFail($id);
        $ApplyLineup->bells()->delete();
        $ApplyLineup->descriptions()->delete();
        $ApplyLineup->delete();

        return checkBack("destroy");
    }


    /**
     * @param $request
     *
     * @return array
     */
    public function dataTable($request)
    {
        $q = ApplyLineup::Filter($request);
        $a = collect(AjaxParam($request));
        if (!empty($request->search['value'])) {
            $q = ApplyLineup::WhereLike($request->search['value']);
        }
        $total = $q->count();
        $all = $q->offset($a['start'])->with([
            'apply',
            'lineup'
        ])->limit($a['limit'])->orderBy($a['order'], $a['dir'])->get();
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                $description = $value->descriptions()->latest()->first();

                $data[] = [
                    'id'          => ($key + 1),
                    'category_id' => !empty($value->lineup->category) ? $value->lineup->category->full_name : '',
                    'apply_id'    => $this->applyButton($value->apply, $value->apply->user->full_name, 'applyLineup'),
                    'lineup_id'   => $value->lineup->full_name,
                    'lineup'   => $value->lineup,
                    'date'        => $value->show_date,
                    'description' => $description ? $description->description : '',
                    'done_date'   => !empty($value->done_date) ? $value->show_done_date : "",
                    'action'      => $this->showModalButton($value->id, 'showApplyLineupModal', 'applylineups.show') . $this->makeButton($value->id, 'applylineups', ['destroy'])
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }
}
