<?php

namespace App\Http\Controllers\Panel;

use App\Constants\ApplyConstant;
use App\Exports\ApplyContractExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\ApplyRequest;
use App\Http\Resources\Panel\V3\UserSummeryResource;
use App\Models\ActionPlan;
use App\Models\ActionPlanNotification;
use App\Models\Apply;
use App\Models\ApplyFamily;
use App\Models\ApplyLabelDuration;
use App\Models\ApplyLineup;
use App\Models\Call;
use App\Models\Contactus;
use App\Models\FileNote;
use App\Models\Installment;
use App\Models\InstallmentLog;
use App\Models\Item;
use App\Models\Label;
use App\Models\Media;
use App\Models\Note;
use App\Models\NoteBook;
use App\Models\OperatorHistory;
use App\Models\Reservation;
use App\Models\ReservationLog;
use App\Models\ReservationSession;
use App\Models\User;
use App\Models\UserItem;
use App\Models\UserStep;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class ApplyController extends Controller
{

    protected $feature = 'applies';

    /**
     * @param Request $request
     *
     * @return array|Factory|View
     */
    public function index(Request $request)
    {
        //        return $this->datatable($request);
        if ($request->ajax()) {
            return $this->datatable($request);
        } else {
            return view('panel.apply.index-fuature');
        }
    }


    /**
     * @return Factory|View
     */
    public function create()
    {
        return view('panel.apply.form');
    }
/**
     * @return Factory|\Illuminate\Foundation\Application|View | \Symfony\Component\HttpFoundation\BinaryFileResponse
 */
    public function applyContractReport(Request $request)
    {
        if($request->has('export') && $request->get('export') == 'excel'){
            $time = Carbon::now()->setTimezone("Asia/Tehran")->format('Y-m-d-H-i-s');
            $name = 'apply-contract-report__'.$time.'.xlsx';
            return Excel::download(new ApplyContractExport($request), $name);
        }
        return view('panel.apply.contractReport');
    }


    /**
     * @param ApplyRequest $request
     *
     * @return JsonResponse|RedirectResponse|Redirector
     */
    public function store(ApplyRequest $request)
    {
        //operator_id = 12136 == unknown user by role ExecutionAgent
        $request->merge(['case_status' => 'active', 'is_active' => 1, 'operator_id' => 12136]);
        $apply = Apply::create(MagicQuery(Apply::columns(), $request, collect(NULL)));
        $groupIDS = explode(',', $request->group_id);
        if (!empty($groupIDS)) {
            foreach ($groupIDS as $groupId) {
                DB::table('apply_group')->insert([
                                                     'apply_id' => $apply->id,
                                                     'group_id' => $groupId,
                                                     'status' => 'open']);
            }
        }
        return checkBack("store");
    }


    /**
     * Display the specified resource.
     *
     * @param int $id
     *
     * @param Request $request
     *
     * @return array|Factory|View
     */
    public function show($id, Request $request)
    {

        /*    //check user
            $roles = auth()->user()->roles()->pluck('name');
            if(!in_array('superAdmin', $roles->toArray())){
                $checking  = Apply::where(['id' => $id,'operator_id'=>auth()->user()->id])->first();
                if(!$checking) abort(403);
            }

    */
        $apply = Apply::where(['id' => $id])->with([
                                                       'label',
                                                       'user.partner',
                                                       'auditAgent',
                                                       'operator',
                                                       "applyLineup",
                                                       'lastUserReview',
                                                       'lastUserHealth',
                                                       'labelDurations',
                                                       'lastLabelDuration',
                                                       'eoi',
                                                   ])->withCount([
                                                                     'UserStructure' => function ($q) {
                                                                         $q->where('status', 'waiting');
                                                                     },
                                                                     'installments' => function ($q) {
                                                                         $q->where('status', 'Pending');
                                                                     },
                                                                     'medias' => function ($q) {
                                                                         $q->where('status', 'pendding');
                                                                         //pending
                                                                     },
                                                                     'introductions' => function ($q) {
                                                                         $q->where('status', 'processing');
                                                                     },
                                                                     'StoppedByFinance'
                                                                 ])->firstOrFail();

        $StartingDateOfBusiness = $apply->applyLineup()->where('lineup_id', '7')->first();
        $StartingDateOfSecondYearOfBusiness = $apply->applyLineup()->where('lineup_id', '9')->first();
        if ($request->get('json') && $request->get('json') == 1) {
            return [
                "apply" => $apply,
            ];
        }

        $return = [
            "apply" => $apply,
            "StartingDateOfBusiness" => $StartingDateOfBusiness,
            "StartingDateOfSecondYearOfBusiness" => $StartingDateOfSecondYearOfBusiness
        ];

        //        return $apply;
        return view('panel.apply.show', $return);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     *
     * @return Application|Factory|View|Response
     */
    public function edit($id) {}

    /**
     * Update the specified resource in storage.
     *
     * @param ApplyRequest $request
     * @param Apply $apply
     *
     * @return JsonResponse|RedirectResponse|Redirector
     */
    public function update(ApplyRequest $request, $id)
    {
        $apply = Apply::where(['id' => $id])->first();
        $oldOperator = $apply->operator_id;
        $updateIsDoing = false;


        $type = $request->type;
        if ($type == 'applyDocumentUpdate') {
            $apply->update(MagicQuery(Apply::columns(), $request, collect($apply)));
            $updateIsDoing = true;
        } elseif ($type == 'applyAuditAgentUpdate') {
            $apply->update(MagicQuery(['audit_agent_id', 'accountant_id'], $request, collect($apply)));
            $updateIsDoing = true;
        } elseif ($type == 'changeOperator') {
            $apply->update(MagicQuery(['operator_id'], $request, collect($apply)));
            $updateIsDoing = true;


        }


        // store Operator History when operator changed
        if ($updateIsDoing && $request->get('operator_id') != $oldOperator) {
            $operatorHistoryData = [
                'operator_id' => $request->get('operator_id'),
                'apply_id' => $id,
                'changed_by' => auth()->user()->id,
            ];
            OperatorHistory::query()->create($operatorHistoryData);
            $ActionPlanID = ActionPlan::query()->insertGetId([
                                                                 'apply_id' => $id,
                                                                 'client_id' => $apply->user_id,
                                                                 'description' => __("Dear expert, a new case has been assigned to you."),
                                                                 'priority' => 'medium',
                                                                 'completer_id' => $request->get('operator_id'),
                                                                 'deadline_date' => Carbon::now()->addDays(1),
                                                                 'creator_id' => auth()->user()->id,
                                                                 'type' => 'assign_new_file',
                                                             ]);
            $actionplane22 = ActionPlan::query()->where(['id' => $ActionPlanID])->first();
            ActionPlanNotification::query()->insert([
                                                        'action_plan_id' => $ActionPlanID,
                                                        'user_id' => $request->get('operator_id'),
                                                        'action_plan_user_id' => $actionplane22->client_id,
                                                        'operator_id' => auth()->user()->id,
                                                        'is_read' => 0,
                                                        'type' => 'assign_new_file'
                                                    ]);
        }

        return checkBack("update");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Apply $apply
     *
     * @return int
     */
    public function destroy(Apply $apply)
    {
        if (auth()->user()->hasRole('superAdmin')) {
            $apply = Apply::query()->where(['id' => $apply->id])->first();
            $apply_id = $apply->id;
            $visa_id = $apply->visa_id;
            $user_id = $apply->user_id;
            ApplyLineup::query()->where('apply_id', $apply_id)->delete();
            Call::query()->where(['user_id' => $user_id, 'visa_id' => $visa_id])->delete();
            Contactus::query()->where(['user_id' => $user_id, 'visa_id' => $visa_id])->delete();
            FileNote::query()->where(['user_id' => $user_id, 'visa_id' => $visa_id])->delete();

            //Start Installment
            $installmentIds = Installment::query()->where(['user_id' => $user_id, 'visa_id' => $visa_id])->pluck('id');
            InstallmentLog::query()->whereIn('installment_id', $installmentIds)->delete();
            Installment::query()->where(['user_id' => $user_id, 'visa_id' => $visa_id])->delete();
            //End Installment

            Media::query()->where(['user_id' => $user_id, 'visa_id' => $visa_id])->delete();
            NoteBook::query()->where(['user_id' => $user_id, 'visa_id' => $visa_id])->delete();
            Note::query()->where(['user_id' => $user_id, 'visa_id' => $visa_id])->delete();

            // Start Reservation
            $reservationIds = Reservation::query()->where(['user_id' => $user_id, 'visa_id' => $visa_id])->pluck('id');
            ReservationLog::query()->whereIn('reservation_id', $reservationIds)->delete();
            ReservationSession::query()->whereIn('reservation_id', $reservationIds)->delete();
            Reservation::query()->where(['user_id' => $user_id, 'visa_id' => $visa_id])->delete();
            //End Reservation

            //start UserItem
            $itemIds = Item::query()->where('itemable_id', $visa_id)->pluck('id');
            UserItem::query()->where('user_id', $user_id)->whereIn('item_id', $itemIds)->delete();
            // End UserItem
            UserStep::query()->where(['user_id' => $user_id, 'visa_id' => $visa_id])->delete();

            ApplyFamily::query()->where(['apply_id' => $apply_id])->delete();
            $apply->delete();
        }
        return checkBack("destroy");
    }


    public function listJson(Request $request)
    {
        return Apply::Filter($request)->get();
    }

    public function infoJson(Request $request)
    {
        return Apply::Filter($request)->with(['label', 'user'])->first();
    }

    public function filterDoseNotExists($request)
    {
        return (!$request->user_id && !$request->page && !$request->visa_id && !$request->label_id && !$request->user_name && !$request->id && !$request->country_id &&
                !$request->file_number && !$request->state && !$request->type && !$request->audit_agent_id && !$request->state_id &&
                !$request->status && !$request->accountant_id && !$request->operator_id && !$request->execution_id && !$request->lawyer_id &&
                !$request->contract_type && !$request->with_out);
    }

    public function dataTable($request)
    {
        $q = Apply::Filter($request);

        $roles = auth()->user()->roles()->get()->pluck('name')->toArray();

        $justSee = [];
        $executionMode = false;

        $roles_filter_by_visa = [
            'executionAgent888' => [1, 7],
            'executionAgent888Limit' => [1],
            'executionAgent188' => [3],
            'executionAgent188&888' => [3, 1, 7],
            'executionAgentSkill' => [6, 9, 11, 17],
            'operatorSkill' => [6, 9, 11, 17,22,23],
            'executionTourist' => [15],
            'executionAgentSkill&operator' => [6, 9, 11, 17],
            'executionAgentStudent' => [8, 12, 10],
            'executionAgentStudent&operator' => [8, 12, 10],
            'operatorStudent' => [8, 12, 10, 24],
            'executionAgentSkill&Student' => [6, 9, 11, 8, 12, 10, 17],
            'operatorSponsership' => [16, 18, 19],
            'executionSponsership' => [16, 18, 19],
            'executionAgentSkillSponsership' => [6, 9, 11, 16, 18, 19],
        ];

        foreach ($roles as $roleItem) {
            if (array_key_exists($roleItem, $roles_filter_by_visa)) {
                $justSee = $roles_filter_by_visa[$roleItem];
                $isExecution = stripos($roleItem, 'execution');
                if (is_integer($isExecution))
                    $executionMode = true;
            }
        }

        if (!in_array('superAdmin', $roles) && !in_array('executionAgent', $roles) && !in_array('execution', $roles) && $justSee) {
            if ($executionMode)
                $q->whereIn('visa_id', $justSee);
            else
                $q->whereIn('visa_id', $justSee)->where('operator_id', auth()->user()->id);
        }


        //         $a = collect(AjaxParam($request));
        if (!empty($request->search['value'])) {
            $q = Apply::WhereLike($request->search['value']);
        }
        $total = $q->count();
        $limit = $request->has('limit') ? $request->get('limit') : $request->get("length", 10);
        $start = $request->has('start') ? $request->get('start') : (($request->get("page", 1) - 1) * $limit);
        // $a['start'] $a['limit']
        $q->offset($start)->limit($limit)->with(['operator'])->withCount([
                                                                             'UserStructure' => function ($q) {
                                                                                 $q->where('status', 'waiting');
                                                                             },
                                                                             'installments' => function ($q) {
                                                                                 $q->where('status', 'Pending');
                                                                             },
                                                                             'apply_medias' => function ($q) {
                                                                                 $q->where('status', 'pending');
                                                                             },
                                                                             'introductions' => function ($q) {
                                                                                 $q->where('status', 'processing');
                                                                             }
                                                                         ]);
        if (!empty($request->user_structure_count)) {
            $q->orderBy("user_structure_count", 'DESC');
        } elseif (!empty($request->medias_count)) {
            $q->orderBy("apply_medias_count", 'DESC');
        } elseif (!empty($request->introductions_count)) {
            $q->orderBy("introductions_count", 'DESC');
        } elseif (!empty($request->installments_count)) {
            $q->orderBy("installments_count", 'DESC');
        } else {
            $q->orderBy("id", 'DESC');
        }

        //        if ($this->filterDoseNotExists($request) &&  Cache::has('apply')) {
        //            $all = Cache::get('apply');
        //        }
        //        elseif ($this->filterDoseNotExists($request) &&  ! Cache::has('apply')) {
        //            $all = $q->get();
        //            Cache::put('apply', $all,now()->addMicrosecond(4));
        //        }
        //        else {
        $all = $q->get();
        //        }

        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                $all_badge = $value->user_structure_count + $value->installments_count + $value->apply_medias_count + $value->introductions_count;
                $action = $this->showButton('applies', $value->id, '?section=filenote&visa_id=' . $value->visa_id . '&user_id=' . $value->user_id . '&apply_id=' . $value->id) . $this->makeButton($value->id, 'applies', ['destroy']);
                //. '<br>' . $value->user->full_partner_name
                $data[] = [
                    'id' => ($key + 1),
                    'package' => $value->package,
                    'apply_id' => $value->id,
                    'file_number' => $value->file_number,
                    'case_number' => $value->case_number,
                    'show_case_number' => $value->show_case_number,
                    'avatar' => !empty($value->user->avatar_url) ? $value->user->avatar_url : '',
                    'operator' => !empty($value->operator) ? new UserSummeryResource($value->operator) : '',
                    'user_id' => $this->applyButton($value, $value->user->full_name ?? '', 'filenote', 'show', $value->id),
                    'badge' => $this->makeBadge($all_badge, true, 'bg-warning-2'),
                    'user_structure_count' => $value->user_structure_count,
                    'installments_count' => $value->installments_count,
                    'medias_count' => $value->apply_medias_count,
                    'introductions_count' => $value->introductions_count,
                    'visa_id' => $value->visa->just_name,
                    'visa_type' => $value->visa->type,
                    'partner_name' => !empty($value->user->partner) ? $value->user->partner->full_name : "",
                    'label_id' => $this->makeFullLabelSpan($value->label),
                    'gift_wallet' => preDollar(number_format($value->gift_wallet)),
                    'residual_credit' => preDollar(number_format($value->gift_wallet - $value->use_gift_wallet)),
                    'state_id' => !empty($value->state) ? $value->state->name : "Not define yet",
                    'regional' => !empty($value->regional) && $value->regional == 'It is regional' ? '<hr style="margin: 0.5rem 0;">' . $value->regional : " ",
                    'contract_type' => __($value->contract_type),
                    'status' => $this->makeSpan($value->status),
                    'user' => !empty($value->user) ? [
                        'email' => $value->user->email,
                        'country_code' => $value->user->country_code,
                        'mobile' => $value->user->mobile,
                        'national_code' => $value->user->national_code,
                    ] : null,
                    'action' => $action
                ];
            }
        }
        $draw = $request->has("draw") && !empty($request->draw) ? $request->draw : 10;
        return ['draw' => $draw, 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
        //        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }

    // update Last Review Date
    public function updateLastReviewDate()
    {
        $user = auth()->user();
        if (!$user->hasPermissionTo("$this->feature.index")) {
            abort(403);
        }

        $apply = Apply::findOrFail(request()->id);
        $apply->last_review_date_user_id = $user->id;
        $apply->last_review_date = Carbon::now();
        $apply->save();

        return success_true([
                                'show_last_review_date' => $apply->show_last_review_date,
                                'avatar_url' => $user->avatar_url,
                                'fullname' => $user->fullname
                            ], [__("updated successfully")]);
    }

    // update Last Health Date
    public function updateLastHealthDate()
    {
        $user = auth()->user();
        if (!$user->hasPermissionTo("$this->feature.index")) {
            abort(403);
        }

        $apply = Apply::findOrFail(request()->id);
        $apply->last_health_date_user_id = $user->id;
        $apply->last_health_date = Carbon::now();
        $apply->save();

        return success_true([
                                'show_last_health_date' => $apply->show_last_health_date,
                                'show_between_last_health_date_and_today' => $apply->show_between_last_health_date_and_today,
                                'avatar_url' => $user->avatar_url,
                                'fullname' => $user->fullname
                            ], [__("updated successfully")]);
    }


    // update cast sttatus
    public function updateCaseStatus(Request $request)
    {
        $user = auth()->user();
        if (!$user->hasPermissionTo("$this->feature.index")) {
            abort(403);
        }

        $apply = Apply::findOrFail(request()->id);
        $apply->case_status = $request->case_status;
        $apply->save();

        return success_true([
                                'case_status' => $apply->case_status,
                                'case_status_translation' => __($apply->case_status),
                            ], [__("updated successfully")]);
    }

    public function updateApplyStatus(Request $request)
    {
        $user = auth()->user();
        if (!$user->hasPermissionTo("$this->feature.index")) {
            abort(403);
        }

        $apply = Apply::findOrFail(request()->id);
        $apply->status = $request->status;
        $apply->save();

        return success_true([
                                'status' => $apply->status,
                                'status_translation' => $apply->status,
                            ], [__("updated successfully")]);
    }

    public function updateApplyContractStatus(Request $request)
    {
        $user = auth()->user();
        if (!$user->hasPermissionTo("$this->feature.index")) {
            abort(403);
        }

        $apply = Apply::findOrFail(request()->id);
        $apply->contract_status = $request->contract_status;
        $apply->save();

        return success_true([
                                'contract_status' => $apply->contract_status,
                                'contract_status_translation' => __($apply->contract_status),
                            ], [__("updated successfully")]);
    }


}
