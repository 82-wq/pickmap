<?php

namespace App\Http\Controllers\Panel;

use App\Http\Requests\Panel\CallRequest;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use App\Models\FileNote;
use App\Models\Bell;
use App\Models\Call;
use Carbon\Carbon;


class CallController extends Controller
{

    protected $feature = 'calls';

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
            return $this->datatable($request);
        }
        else {
            return view('panel.call.index');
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
     * @param CallRequest $request
     *
     * @return Response
     */
    public function store(CallRequest $request)
    {
        if ($request->call_on_date) {
            Call::firstOrCreate([
                'apply_id'     => $request->apply_id,
                'user_id'      => $request->user_id,
                'visa_id'      => $request->visa_id,
                'date'         => date('Y-m-d H:i:s', strtotime($request->call_on_date)),
                'contact_with' => $request->contact_with
            ], [
                'contact_result' => NULL,
                'message'        => NULL,
                'expert_id'      => Auth::Id(),
                'is_call'        => 0,
                'created_at'     => Carbon::now(),
            ]);
        }
        else {
            $days = $this->makeDays($request);
            if (!empty($days[0])) {
                foreach ($days as $value) {
                    Call::firstOrCreate([
                        'apply_id'     => $request->apply_id,
                        'user_id'      => $request->user_id,
                        'visa_id'      => $request->visa_id,
                        'date'         => $value,
                        'contact_with' => $request->contact_with
                    ], [
                        'contact_result' => NULL,
                        'message'        => NULL,
                        'expert_id'      => Auth::Id(),
                        'is_call'        => 0,
                        'created_at'     => Carbon::now(),
                    ]);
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
     * @return void
     */
    public function show($id)
    {
        return Call::where(['id' => $id])->first();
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
     * @param CallRequest $request
     * @param int         $id
     *
     * @return Response
     */
    public function update(CallRequest $request, $id)
    {
        $call = Call::where(['id' => $id])->first();
        FileNote::NewItem($call,$request->contact_result,-1);
        Bell::NewItem($call,'تماس پیگیری ماهانه با شما انجام شد',$request->message);
        $call->update($request->only('contact_result','message','is_call'));
        return checkBack("update");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     *
     * @return void
     */
    public function destroy($id)
    {
    }

    /**
     * @param $request
     *
     * @return array
     */
    public function dataTable($request)
    {
        $q = Call::Filter($request);
        $a = collect(AjaxParam($request));
        if (!empty($request->search['value'])) {
            $q = Call::WhereLike($request->search['value']);
        }
        $total = $q->count();
        $all = $q->with(['user', 'visa'])->offset($a['start'])->limit($a['limit'])->orderBy('date', 'ASC')->get();
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                $data[] = [
                    'id'           => ($key + 1),
                    'user_id'      => !empty($value->user) ? $this->applyButton($value, $value->user->full_name,'call') : 'user not found',
                    'visa_id'      => $this->visaButton($value->visa->id, $value->visa->full_en_name),
                    'contact_with' => $value->show_contact_with,
                    'date'         => $value->ago_date,
                    'is_call'      => $value->is_calling,
                    'action'       => $this->showModalButton($value->id, 'showCallModal', 'calls.show', null, ($value->is_call == 1 ? 'ti-info-alt' : 'mdi mdi-phone-in-talk text-success')),
                ];

            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }

    /**
     * @param $request
     *
     * @return array
     */
    public function makeDays($request)
    {
        $period = $request->period;
        $year = date("Y", time());
        $month = date("m", time());
        $day = $request->day;
        $date = $year . '-' . $month . '-' . $day;
        $days = [];
        $today = Carbon::createFromFormat('Y-m-d', $date);
        if ($request->type == 'dataNumber') {
            for ($i = 1; $i <= $request->end_number_period; $i++) {
                $newDate = $today->addMonths($period)->format('Y-m-d');
                $days[] = $newDate;
            }
        }
        elseif ($request->type == 'dataPeriod') {
            $endDatePeriod = Carbon::createFromFormat('Y-m-d', $request->end_date_period);
            $diff = $endDatePeriod->diffInMonths($today);
            $number = round($diff / $period);
            for ($i = 1; $i <= $number; $i++) {
                $newDate = $today->addMonths($period)->format('Y-m-d');
                $days[] = $newDate;
            }
        }
        return $days;
    }

}
