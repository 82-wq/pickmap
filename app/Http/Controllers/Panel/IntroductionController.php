<?php

namespace App\Http\Controllers\Panel;

use App\Constants\ActionPlanConstant;
use App\Constants\IntroductionConstant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\IntroductionUpdateRequest;
use App\Models\ActionPlan;
use App\Models\ActionPlanNotification;
use App\Models\Apply;
use App\Models\Introduction;
use App\Models\IntroductionReward;
use App\Models\RewardedVisas;
use Carbon\Carbon;
use Facades\App\Services\Didar\Didar;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class IntroductionController extends Controller
{

    protected $feature = 'introductions';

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
            return $this->dataTable($request);
        }
        else {
            return view('panel.introduction.index');
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return void
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     *
     * @return void
     */
    public function store(Request $request)
    {
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $introduction = Introduction::where('id', $id)->with('user', 'introductionReward', 'visa')->first();
        return success_true($introduction);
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
     * @return RedirectResponse
     */
    public function update(IntroductionUpdateRequest $introductionUpdateRequest)
    {
        $introduction = Introduction::with('introductionReward')->findOrFail($introductionUpdateRequest->introduction_id);
        $old_paid_status = $introduction->paid_status;

        $update_array = [
            'note' => $introductionUpdateRequest->note
        ];

        if ($introduction->status != IntroductionConstant::STATUS_COMMISSION) {
            $update_array = array_merge([
                'status' => $introductionUpdateRequest->status
            ], $update_array);
        }

        if (!empty($introductionUpdateRequest->paid_status) && !in_array($introduction->paid_status, [
                IntroductionConstant::PAID_STATUS_PAID,
                IntroductionConstant::PAID_STATUS_CANCELLED
            ])) {


            if (empty($introduction->introductionReward)) {
                return success_false([[__("Reward not selected")]]);
            }

            $update_array = array_merge([
                'paid_status' => $introductionUpdateRequest->paid_status
            ], $update_array);


            if ($introductionUpdateRequest->paid_status == IntroductionConstant::PAID_STATUS_PAID && in_array(IntroductionConstant::STATUS_COMMISSION, [
                    $introductionUpdateRequest->status,
                    $introduction->status
                ])) {
                Apply::where(['id' => $introduction->apply_id])->increment('introduction_gift_wallet', $introduction->introductionReward->credit);
            }
        }

        // IF Introduction STATUS IS 'commission' AND IT'S READY TO PAY
        // SET FINAL SELECTED VISA ID IN 'rewarded_visas_id' COLUMN.
        if($introductionUpdateRequest->status ==  IntroductionConstant::STATUS_COMMISSION)
        {
            // 12 => 50$  || 13 => 100$ || 14 => 150$;
            $RewID = 13;
            if($introductionUpdateRequest->rewarded_visas_id == 3){
                //دانشجویی
                $RewID = 13;
            }else if($introductionUpdateRequest->rewarded_visas_id == 2){
                //توریستی
                $RewID = 12;
            }else if($introductionUpdateRequest->rewarded_visas_id == 1){
                //سایر ویزاها
                $RewID = 13;
            }else if($introductionUpdateRequest->rewarded_visas_id == 4){
                //اسکیل ورکر
                $RewID = 14;
            }else if($introductionUpdateRequest->rewarded_visas_id == 5){
                //بیزینسی
                $RewID = 13;
            }else if($introductionUpdateRequest->rewarded_visas_id == 6){
                //آفر دانشجویی
                $RewID = 13;
            }
            $update_array = array_merge([
                'rewarded_visas_id' => (int) $introductionUpdateRequest->rewarded_visas_id,
                'introduction_reward_id' => $RewID,
                'paid_status' => IntroductionConstant::STATUS_ReferralToFinanceTeam,
            ], $update_array);
        }

        $introduction->update($update_array);
        if($introductionUpdateRequest->status ==  IntroductionConstant::STATUS_COMMISSION)
        {
            $this->generateActionPlan($introduction);
        }

        // check status
//        if($introductionUpdateRequest->paid_status === IntroductionConstant::STATUS_ReferralToFinanceTeam && $old_paid_status != $introductionUpdateRequest->paid_status) {
//            // generate Action Plan
//            $this->generateActionPlan($introduction);
//        }

        return checkBack("update");
    }

    private function generateActionPlan($introduction) {
        $user = auth()->user();

        $reward = IntroductionReward::query()->where(['id' => $introduction->introduction_reward_id])->first();
//        $price = !empty($introduction->introductionReward) ? preDollar($introduction->introductionReward->wallet) : '';
        $description = 'با ایشان برای دریافت پاداش ریفرال تماس گرفته شود. ';
        $description .= " جایزه ی انتخاب شده : ";
        $description .= preDollar($reward->wallet);

        // action plan
        $action = ActionPlan::create([
            'apply_id' => $introduction->apply_id,
            'client_id' => $introduction->user_id,
            'description' => $description,
            'type' => ActionPlanConstant::TYPE_Referral,
            'priority' => 'medium',
            'deadline_date' => date('Y-m-d H:i', strtotime('+1 week')),
            'creator_id' => $user->id
        ]);

        // 349:MARZIEH-HOMAPOUR 771:Zahra-Jahani
        $assignees = array_unique([$user->id, 349, 771]);
        foreach ($assignees as $assignee) {
            // action plan user
            DB::table('action_plan_user')->insert([
                'action_plan_id' => $action->id,
                'user_id' => $assignee,
                'type' => $assignee === $user->id ? 'creator' : 'assignee',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);

            // action plan notifications
            ActionPlanNotification::create([
                'action_plan_id' => $action->id,
                'user_id' => $assignee,
                'action_plan_user_id' => $assignee,
                'operator_id' => $user->id,
                'is_read' => $assignee === $user->id ? 1 : 0,
                'type' => $assignee === $user->id ? 'create' : 'add_user',
            ]);
        }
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
        //
    }


    /**
     * @param $request
     *
     * @return array
     */
    public function dataTable($request)
    {
        $q = Introduction::Filter($request);
        $a = collect(AjaxParam($request));
        if (!empty($request->search['value'])) {
            $q = Introduction::WhereLike($request->search['value']);
        }
        $total = $q->count();
        $all = $q->offset($a['start'])->with([
            'user',
//            'visa',
            'introductionReward',
//            'apply' => function ($q) {
//                $q->with([
//                    'applyLineup' => function ($q) {
//                        $q->where('lineup_id', 42);
//                    }
//                ]);
//            }
        ])->limit($a['limit'])->orderBy($a['order'], $a['dir'])->get();
        //        return $all;
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                $data[] = [
                    'id'                          => ($key + 1),
                    'user_id'                     => !empty($value->user) ? $this->applyButton($value, $value->user->full_name, 'introduction') : '',
                    'visa_id'                     => null,//$this->visaButton($value->visa->id, $value->visa->full_en_name),
                    'referred_visa_name'          => $value->referred_visa_name,
                    'rewarded_visas_id'            => $value->selectedVisaName,
                    'full_name'                   => $value->full_name,
                    'mobile'                      => $value->mobile,
                    'description'                 => $this->makeTooltip($value->description, 30),
                    'introductionReward'          => $value->introductionReward,
                    'price'                       => !empty($value->introductionReward) ? $value->introductionReward->title : '',
                    'status'                      => $value->status_name,
                    'paid_status'                 => $value->paid_status_name,
                    'note'                        => $value->note,
                    'contract_with_visapick_date' => !empty($value->apply->applyLineup[0]) ? $value->apply->applyLineup[0]->show_date : '',
                    'created_at'                  => $value->show_created_at,
                    'updated_at'                  => $value->show_updated_at,
                    'action'                      => !empty($value->id) ? $this->showModalButton($value->id, "changeStatusIntroductionModal", 'introductions.show') : '',
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }
}
