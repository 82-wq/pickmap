<?php

namespace App\Http\Controllers\Panel;

use App\Constants\OperatorReportConstant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\ApplyLineupRequest;
use App\Models\Apply;
use App\Models\ApplyLineup;
use App\Models\Label;
use App\Models\Scenario;
use App\Models\User;
use App\Models\Visa;
use App\Models\WorkExperience;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class FinalWorkExperienceReportController extends Controller
{

    protected $feature = 'final-work-experience-report';

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     *
     * @return array
     */
    public function index(Request $request)
    {
        return view('panel.finalWorkExperienceReport.index');
    }

    public function show($id)
    {
        $list = WorkExperience::query()->where('id',$id)->with(['user'])->first();
        return success_true($list);
    }

    public function infoJson(Request $request)
    {
        $labels = Label::query()->where(['visa_id' => 6])->orderBy('position','ASC')->get();
        $applies = Apply::query()->where(['operator_id'=>$request->operator_id])->with([
            'applyLabelChanges'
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
        $q = Scenario::Filter($request);
        $a = collect(AjaxParam($request));
        if (!empty($request->search['value'])) {
            $q = Scenario::WhereLike($request->search['value']);
        }
        $total = $q->count();
        $all = $q->offset($a['start'])->limit($a['limit'])->with(['user'])->orderBy($a['order'], $a['dir'])->get();
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                //visa skill id == 6

                $apples = Apply::query()->where(['user_id'=>$value->user->id,'visa_id'=>6])->latest()->first();
                if($apples){
                    $labelStepID = $apples->label_id;
                    if($labelStepID > 0){
                        $label = Label::query()->where(['id'=>$labelStepID])->first();
                        $label = $label->full_name;
                    }else{
                        $label = '--';
                    }
                }else{
                    $label = '--';
                }

                $data[] = [
                    'id' => ($key + 1),
                    'avatar' => $this->makeUserAvatar($value->user->avatar_url),
                    'full_name' => $this->makeATag(url('/users').'/'.$value->user->id.'/edit',$value->user->full_name),
                    'label' => $label,
                    'final_work_experience_code' => $value->final_work_experience_code,
                    'appraiser_organization' => $value->appraiser_organization,
                    'reference_number' => $value->reference_number,
                    'course_title' => $value->course_title,
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }


}
