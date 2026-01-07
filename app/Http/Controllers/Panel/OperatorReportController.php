<?php

namespace App\Http\Controllers\Panel;

use App\Constants\OperatorReportConstant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\ApplyLineupRequest;
use App\Models\Apply;
use App\Models\ApplyLineup;
use App\Models\User;
use App\Models\Visa;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class OperatorReportController extends Controller
{

    protected $feature = 'operatorreport';

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     *
     * @return array
     */
    public function index(Request $request)
    {
        return view('panel.operatorReport.index');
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

    /**
     * @param $request
     *
     * @return array
     */
    public function dataTable(Request $request)
    {
        $roleArray = ['operator'];
        $q = User::Filter($request);
        $q = $q->whereHas('roles', function ($q) use ($roleArray) {
            $q->whereIn('name', $roleArray);
        });
        $a = collect(AjaxParam($request));
        if (!empty($request->search['value'])) {
            $q = Apply::WhereLike($request->search['value']);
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
                    'active_file' => $this->returnActiveFileNumber($value->id,$request->visa_id??0,$request->label_id ?? 0),
                    'de_active_file' => $this->returnDeActiveFileNumber($value->id,$request->visa_id??0,$request->label_id ?? 0),
                    'action' => $this->showModalButton($value->id, 'showOperatorUserReportModal', 'users.show'),
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }

    private function returnActiveFileNumber($userID,$visa_id = 0,$label_id = 0){
        $active_labels = array_merge(OperatorReportConstant::Visa188ActiveLabelID,OperatorReportConstant::Visa888ActiveLabelID,OperatorReportConstant::VisaSkillActiveLabelID,OperatorReportConstant::VisaEasyMoveActiveLabelID);

        $visa = Apply::query();
        $visa = $visa->where(['operator_id'=>$userID]);
        if($visa_id > 0)
            $visa = $visa->where(['visa_id'=>$visa_id]);
        if($label_id > 0){
            $visa = $visa->where(['label_id'=>$label_id]);
        }else{
            $visa = $visa->whereIn('label_id',$active_labels);
        }
        return $visa->count();
    }
    private function returnDeActiveFileNumber($userID,$visa_id = 0,$label_id = 0){

        $De_active_labels = array_merge(OperatorReportConstant::Visa188DeActiveLabelID,OperatorReportConstant::Visa888DeActiveLabelID,OperatorReportConstant::VisaSkillDeActiveLabelID,OperatorReportConstant::VisaEasyMoveDeActiveLabelID);

        $visa = Apply::query();
        $visa = $visa->where(['operator_id'=>$userID]);
        if($visa_id > 0)
            $visa = $visa->where(['visa_id'=>$visa_id]);
        if($label_id > 0){
            $visa = $visa->where(['label_id'=>$label_id]);
        }else{
            $visa = $visa->whereIn('label_id',$De_active_labels);
        }
        return $visa->count();
    }
}
