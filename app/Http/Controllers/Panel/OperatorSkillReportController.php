<?php

namespace App\Http\Controllers\Panel;

use App\Constants\OperatorReportConstant;
use App\Constants\RoleConstant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\ApplyLineupRequest;
use App\Models\Apply;
use App\Models\ApplyLineup;
use App\Models\Label;
use App\Models\User;
use App\Models\Visa;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class OperatorSkillReportController extends Controller
{

    protected $feature = 'operator-skill-report';

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     *
     * @return array
     */
    public function index(Request $request)
    {
        return view('panel.operatorSkillReport.index');
    }

    public function show($id)
    {
        $user_id = $id;
        $user = User::query()->where(['id'=>$user_id])->with([
            'applyOperator' => function ($q){
                $q->with([
                    'applyLineup',
                    'installments',
                    'reservations',
                    'introductions',
                    'notes',
                ]);
            },
        ])->first();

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

        $labels = Label::query()->where(['visa_id' => 6])->orderBy('position','ASC')->get();
        $applies = Apply::query()->where(['operator_id'=>$request->operator_id])->with([
            'applyLabelDurations'
//            => function ($q){
//                $q->with([
//                   'operator',
//                   'label',
//                ]);
//            },
        ])->get();

        return success_true(['applies' => $applies,'labels'=>$labels]);
    }

    /**
     * @param $request
     *
     * @return array
     */
    public function dataTable(Request $request)
    {
        if($request->visa_id == 6){
            //skill worker
            $roleArray = ['operatorSkill','executionAgentSkill&operator'];
        }else if($request->visa_id == 8){
            //Student
            $roleArray = ['operatorStudent','executionAgentStudent&Operator','executionAgentStudent'];
        }else if($request->visa_id == 9){
            //skill assessment
            $roleArray = ['operatorSkill','executionAgentSkill&operator'];
        }else if($request->visa_id == 3){
            //188
            $roleArray = ['executionAgent188','execution188'];
        }else if($request->visa_id == 1){
            //188
            $roleArray = ['accountantAgent888','executionAgent888','executionAgent888Limit'];
        }else{
            $roleArray = RoleConstant::OPERATORS_ROLES;
        }

        $q = User::Filter($request);
        $q = $q->whereHas('roles', function ($qq) use ($roleArray) {
            $qq-> whereIn('name', $roleArray);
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
                    'total_file' => $this->returnTotalFileNumber($value->id),
                    'active_file' => $this->returnActiveFileNumber($value->id),
                    'de_active_file' => $this->returnDeActiveFileNumber($value->id),
                    'action' => $this->showModalButton($value->id, 'showOperatorUserReportModal', 'users.show'),
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }

    private function returnTotalFileNumber($userID){
        $visa = Apply::query();
        $visa = $visa->where(['operator_id'=>$userID,'visa_id'=>6]);
        return $visa->count();
    }

    private function returnActiveFileNumber($userID,$label_id=null){
        $visa = Apply::query();
        $visa = $visa->where(['operator_id'=>$userID,'case_status'=>'active','visa_id'=>6]);
        if($label_id != null){
            $visa = $visa->whereIn('label_id',$label_id);
        }
        return $visa->count();
    }
    private function returnDeActiveFileNumber($userID,$label_id=null){
        $visa = Apply::query();
        $visa = $visa->where(['operator_id'=>$userID,'case_status'=>'inactive','visa_id'=>6]);
        if($label_id != null){
            $visa = $visa->whereIn('label_id',$label_id);
        }
        return $visa->count();
    }
}
