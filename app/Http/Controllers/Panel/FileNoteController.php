<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\FileNoteRequest;
use App\Models\FileNote;
use App\Models\Reservation;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Redirector;


class FileNoteController extends Controller
{

    protected $feature = 'filenotes';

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
        } else {
            return view('panel.filenote.index');
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return void
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     *
     * @param FileNoteRequest $request
     *
     * @return Application|JsonResponse|RedirectResponse|Response|Redirector
     */
    public function store(FileNoteRequest $request)
    {
        //در این قسمت قبلا کدی بود که مقدار زمان انجام شده را چک میکرد از باقی مانده بیشتر نشده باشد
        FileNote::create(MagicQuery(FileNote::columns(), $request, collect(null)));
//        $save = new FileNote();
//        $save->apply_id = $request->get('apply_id');
//        $save->user_id = $request->get('user_id');
//        $save->visa_id = $request->get('visa_id');
//        $save->amount = $request->get('amount');
//        $save->unit = $request->get('unit');
//        $save->date_used = $request->get('date_used');
        return checkBack("store");
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function show($id, Request $request)
    {
        $fileNote = FileNote::where(['id' => $id])->with(['user', 'visa', 'creator', 'reservation'])->first();
        //        dd($fileNote);
//        if (empty($fileNote)) {
//            $fileNote = FileNote::where(['user_id' => $request->user_id, 'visa_id' => $request->visa_id, 'reservation_id' => $request->reservation_id])->with(['user', 'visa', 'creator', 'reservation'])->first();
//        }
        if (!empty($fileNote)) {
            $info = $this->makeInfoFileNote($fileNote);
            return success_true($info);
        } else {
            return success_false(null, __("Nothing found"), 499);
        }

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     *
     * @return void
     */
    public function edit($id) {}

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param         $id
     *
     * @return Application|JsonResponse|RedirectResponse|Response|Redirector
     */
    public function update(Request $request, $id)
    {
        $data = FileNote::where('id', $id)->first();
        $data->update($request->only(['description', 'creator_id', 'amount', 'date_used','department','level_of_important']));
        return checkBack("update");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param $id
     *
     * @return bool|Application|JsonResponse|RedirectResponse|Redirector
     */
    public function destroy($id)
    {
        FileNote::where(['id' => $id])->first()->delete();
        return checkBack("destroy");
    }


    /**
     * @param $request
     *
     * @return array
     */
    public function dataTable($request)
    {

        $a = collect(AjaxParam($request));
        if (!empty($request->search['value'])) {
            $q = FileNote::WhereLike($request->search['value']);
        } else {
            $q = FileNote::Filter($request);
        }
        $total = $q->count();
        $all = $q->offset($a['start'])->limit($a['limit'])->orderBy('date_used', 'DESC')->get();
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                $data[] = [
                    'id' => ($key + 1),
                    'reservation_id' => $value->reservation_link,
                    'subject' => $this->makeTooltip($value->description, 140),
                    'date_used' => $value->show_date_used,
                    'amount' => $value->show_amount,
                    'department' => __($value->department),
                    'creator_id' => $value->creator_name . '<hr class="m-1">' . $value->show_date_used,
                    'created_at' => $value->show_created_at,
                    'level_of_important' => $value->level_of_important,
                    'level_of_important_badge' => $this->makeSpan($value->level_of_important),
                    'action' => $this->showModalButton($value->id, 'showFileNoteModal', 'filenotes.show') . $this->showModalButton($value->id, 'editFileNoteModal', 'filenotes.edit', null, 'ti-write ') . $this->makeButton($value->id, 'filenotes', ['destroy']),
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }


    public function makeInfoFileNote($fileNote)
    {
        $info = [
            'id' => $fileNote->id,
            'user_id' => $fileNote->user_id,
            'visa_id' => $fileNote->visa_id,
            'creator_id' => $fileNote->creator_id,
            'reservation_id' => $fileNote->reservation_id,
            'user_name' => $fileNote->user->full_name,
            'visa_name' => strip_tags($fileNote->visa->full_name),
            'date_used' => $fileNote->show_date_used,
            'show_amount' => $fileNote->show_amount,
            'amount' => $fileNote->amount,
            'service_name' => $fileNote->reservation_name,
            'description' => $fileNote->description,
            'department' => $fileNote->department,
            'type' => 'Unlimited',
            'show_type' => __('Unlimited'),
            'level_of_important' => $fileNote->level_of_important,
            'level_of_important_translate' => __($fileNote->level_of_important),
            'unit' => '',
            'maxAmount' => '',
            'usageAmount' => '',
            'remainingAmount' => '',
            'creator_name' => $fileNote->creator->full_name,
            'show_created_at' => $fileNote->show_created_at,
            'show_updated_at' => $fileNote->show_updated_at,
        ];
        if (!empty($fileNote->reservation)) {
            $list = FileNote::where(['user_id' => $fileNote->user_id, 'visa_id' => $fileNote->visa_id, 'reservation_id' => $fileNote->reservation_id])->get();
            $info['type'] = 'Limited';
            $info['show_type'] = __('Limited');
            $info['unit'] = $fileNote->reservation->unit;
            $maxAmount = $fileNote->reservation->max_amount;
            $usageAmount = $list->sum('amount');
            $remainingAmount = $maxAmount - $usageAmount;
            $info['maxAmount'] = $maxAmount;
            $info['usageAmount'] = $usageAmount;
            $info['remainingAmount'] = $remainingAmount;
        }
        return $info;
    }
}
