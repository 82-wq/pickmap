<?php

namespace App\Http\Controllers\Panel;

use App\Constants\ApplyConstant;
use App\Constants\RoleConstant;
use App\Http\Controllers\Controller;
use App\Models\Apply;
use App\Models\Label;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use function Clue\StreamFilter\fun;

class ApplyLabelReportMultiController extends Controller
{
    protected $feature = 'apply-label-report-multi';

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     *
     * @return array
     */
    public function index(Request $request)
    {
        return view('panel.applyLabelReportMulti.index');
    }

    public function show($id)
    {

        $user_id = $id;
        $user = User::query()->where(['id' => $user_id])->withCount('applyOperator')->first();

        return success_true($user);
    }

    public function infoJson(Request $request)
    {
        //"فقط مراحل در حال منقضی
        //تا ۱ هفته مانده به انقضا
        $expiring_steps_only = $request->expiring_steps_only;
        //فقط مراحل منقضی شده
        // اونایی ک گذشته
        $only_expired_steps = $request->only_expired_steps;

        $currentDate = Carbon::parse(Carbon::now())->format('Y-m-d');
        $oneWeekLeftFromNow = Carbon::parse($currentDate)->subWeek(1)->format('Y-m-d');

        $labels = Label::query()->where(['visa_id' => $request->visa_id ?: 6])->orderBy('position', 'ASC')->get();
        $applies = Apply::query();
        $applies = $applies->where(['status' => $request->apply_status?:'open']);
        $applies = $applies->where(['operator_id' => $request->operator_id]);
        if (!empty($expiring_steps_only)) {
            $applies = $applies->with([
                'applyLabelDurations' => function ($q) use ($currentDate, $oneWeekLeftFromNow) {
//                    $q->where('final_end_date', '>', $currentDate);
                    $q->whereBetween('final_end_date', [$currentDate, $oneWeekLeftFromNow]);
                }
            ]);
        } else if (!empty($only_expired_steps)) {
            $applies = $applies->with([
                'applyLabelDurations' => function ($q) use ($currentDate) {
                    $q->where('final_end_date', '<', $currentDate);
                }
            ]);
        } else {
            $applies = $applies->with(['applyLabelDurations','lastLabelDuration']);
        }
        $applies = $applies->get();


        return success_true(['applies' => $applies, 'labels' => $labels]);
    }

    /**
     * @param $request
     *
     * @return array
     */
    public function dataTable(Request $request)
    {
        if ($request->visa_id == 6) {
            //skill worker
            $roleArray = ['operatorSkill', 'executionAgentSkill&operator'];
        } else if ($request->visa_id == 8) {
            //Student
            $roleArray = ['operatorStudent', 'executionAgentStudent&Operator', 'executionAgentStudent'];
        } else if ($request->visa_id == 9) {
            //skill assessment
            $roleArray = ['operatorSkill', 'executionAgentSkill&operator'];
        } else if ($request->visa_id == 3) {
            //188
            $roleArray = ['executionAgent188', 'execution188'];
        } else if ($request->visa_id == 1) {
            //188
            $roleArray = ['accountantAgent888', 'executionAgent888', 'executionAgent888Limit'];
        } else {
            $roleArray = is_array(RoleConstant::OPERATORS_ROLES) ? RoleConstant::OPERATORS_ROLES : RoleConstant::OPERATORS_ROLES->toArray();
        }

        $q = User::Filter($request);
        $q = $q->whereHas('roles', function ($qq) use ($roleArray) {
            $qq->whereIn('name', $roleArray);
        });
        $a = collect(AjaxParam($request));
        if (!empty($request->search['value'])) {
            $q = User::WhereLike($request->search['value']);
        }
        $total = $q->count();
        $all = $q->offset($a['start'])->limit($a['limit'])->orderBy($a['order'], $a['dir'])->get();
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                $data[] = [
                    'id' => ($key + 1),
                    'avatar' => $this->makeUserAvatar($value->avatar_url),
                    'full_name' => $value->full_name,
                    'total_file' => $this->returnTotalFileNumber($value->id, $request->visa_id??null),
                    'action' => $request->visa_id ? $this->showModalButton($value->id, 'showOperatorUserReportModal', 'users.show') : '',
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }

    private function returnTotalFileNumber($userID, $visaID)
    {
        $visa = Apply::query();
        $visa = $visa->where(['operator_id' => $userID]);
        if (!empty($visaID)) {
            $visa = $visa->where(['visa_id' => $visaID]);
        }
        return $visa->count();
    }

}
