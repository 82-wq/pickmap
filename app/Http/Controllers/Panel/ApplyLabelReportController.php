<?php

namespace App\Http\Controllers\Panel;

use App\Constants\ApplyConstant;
use App\Constants\RoleConstant;
use App\Exports\ApplyAssessmentExport;
use App\Exports\ApplyLabelReportExport;
use App\Http\Controllers\Controller;
use App\Models\Apply;
use App\Models\ApplyLabelDuration;
use App\Models\Label;
use App\Models\OperatorHistory;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use function Clue\StreamFilter\fun;
use function Laravel\Prompts\select;

class ApplyLabelReportController extends Controller
{
    protected $feature = 'apply-label-report';

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Foundation\Application|\Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function index(Request $request)
    {
        if ($request->has('export') && $request->get('export') == 'excel') {
            ini_set('memory_limit', '1G');
            ini_set('max_execution_time', 300);

            $user = User::query()->where(['id' => $request->get('operator_id')])->first();
            $time = Carbon::now()->setTimezone("Asia/Tehran")->format('Y-m-d-H-i-s');
            $name = 'apply-label-report__' . str_replace(' ', '', $user->en_first_name) . '_' . str_replace(' ', '', $user->en_last_name) . '__' . $time . '.xlsx';
            return Excel::download(new ApplyLabelReportExport($request), $name);
        }
        return view('panel.applyLabelReport.index');
    }

    public function show($id)
    {

        $user_id = $id;
        $user = User::query()->where(['id' => $user_id])->withCount('applyOperatorInprogressFile')->first();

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

        //ویزا
        $visaId = (int)$request->visa_id;
        //اپراتور
        $operatorId = (int)$request->operator_id;
        //وضعیت پرونده
        $apply_status = $request->apply_status;

        //تاریخ امروز
        $currentDate = Carbon::now()->format('Y-m-d');
        $oneWeekLeftFromNow = Carbon::parse($currentDate)->subWeek(1)->format('Y-m-d');

        //لیست تمام مراحل ویزا
        $labels = Label::query()
            ->where(['visa_id' => $visaId])
            ->orderBy('position', 'ASC')
            ->select(['id', 'name', 'bg_color', 'text_color', 'step_duration'])
            ->get();

        //لیست تمام پرونده براساس فیلتر
        $applies = Apply::query()->where(['visa_id' => $visaId, 'operator_id' => $operatorId]);

        if (!empty($apply_status)) {
            $applies = $applies->where('status', $apply_status);
        } else {
            $applies = $applies->where('status', ApplyConstant::Status_In_progress);
        }

        $applies = $applies->select(
            [
                'id',
                'visa_id',
                'operator_id',
                'user_id',
                'label_id',
                'status',
                'sign_contract_date',
                'contract_start_date',
                'delivery_date_to_executive'
            ]
        );
        if (!empty($only_expired_steps)) {
            //lastLabelDuration == is_active=1
            $applies = $applies->whereHas(
                'lastLabelDuration',

                function ($q) use ($currentDate) {
                    $q->whereDate('final_end_date', '<', $currentDate)
                        ->whereHas('label', function ($q2) {
                        $q2->where('step_duration', '>', 0);
                    });
                }
            )->with(
                [
                    'lastLabelDuration' => function ($q) use ($currentDate) {
                        $q->whereDate('final_end_date', '<', $currentDate);
                    }
                ]
            );
        } else {
            $applies = $applies->with(
                [
                    'user:id,first_name,last_name',
                    'label:id,name,bg_color,text_color'
                ]);
        }
        $applies = $applies->get();

        // مرتب سازی بر اساس اساین اخرین پرونده هنوز نیاز نیست
        //            ->addSelect([
        //                            'latest_assigned_at' => OperatorHistory::query()
        //                                ->select('created_at')
        //                                ->whereColumn('apply_id', 'applies.id')
        //                                ->where('operator_id', $operatorId)
        //                                ->orderByDesc('created_at')
        //                                ->limit(1)
        //                        ])
        //            ->orderByDesc(DB::raw('ISNULL(latest_assigned_at)')) // رکوردهای null پایین بمانند
        //            ->orderByDesc('latest_assigned_at')

        $applyIds = $applies->pluck('id')->toArray();

        // یکجا گرفتن ApplyLabelDurations های مربوطه
        // گروه بندی
        //$item->apply_id . '_' . $item->label_id
        $applyLabelDurations = ApplyLabelDuration::query();
        if (!empty($only_expired_steps)) {
            $applyLabelDurations = $applyLabelDurations
                ->where('is_active', 1)
                ->whereDate('final_end_date', '<', $currentDate);
        }
        $applyLabelDurations = $applyLabelDurations->whereIn('apply_id', $applyIds)
            ->select(['apply_id', 'label_id', 'created_at', 'extends_date', 'who_request_extra_date', 'is_active', 'final_end_date','exit_date'])
            ->orderBy('created_at', 'ASC')
            ->get()
            ->groupBy(function ($item) {
                return $item->apply_id . '_' . $item->label_id;
            });

        $arr = [];

        foreach ($applies as $k => $apply) {
            $arr[$k] = [
                'user' => [
                    'id' => $apply->user_id,
                    'full_name' => $apply->user->full_name ?? '--',
                ],
                'current_label' => [
                    'bg_color_check' => '#C5D4F2',
                    'is_passed' => false,
                    'id' => $apply->label->id ?? '--',
                    'name' => $apply->label->name ?? '--',
                    'bg_color' => $apply->label->bg_color ?? '',
                    'text_color' => $apply->label->text_color ?? '',
                    'enter_date' => $apply->lastLabelDuration->show_created_at ?? '--',
                ],
                'apply' => [
                    'id' => $apply->id,
                    'visa_id' => $apply->visa_id,
                    'status' => $apply->status,
                    'sign_contract_date' => $apply->show_sign_contract_date,
                    'contract_start_date' => $apply->show_contract_start_date,
                    'delivery_date_to_executive' => $apply->show_delivery_date_to_executive,

                ],
                'steps' => [],
            ];

            foreach ($labels as $label) {
                //ساخت کلید
                $key = $apply->id . '_' . $label->id;
                // گرفتن لیست براساس کلید
                $durations = $applyLabelDurations->get($key);
                $createdAt = null;
                $createdAtJalali = null;
                $diff = null;
                $extends = null;
                //اگر رکورد برای اون مرحله بود؟
                $extendsArr = [];
                $extendsText = '';
                if ($durations) {
                    //دریافت اولین رکورد بر اساس تاریخ ورود
                    $firstDuration = $durations ? $durations->first() : null;
                    // دریافت اخیرن رکورد بر اساس تاریخ ورود
                    $lastDuration = $durations ? $durations->last() : null;
                    // تاریخ ورود اول شمسی و میلادی
                    $createdAt = $firstDuration ? $firstDuration->show_created_at : '';
                    $createdAtJalali = $firstDuration ? $firstDuration->show_created_at_jalali : '';

                    // اختلاف بازه اولی ورود با آخرین خروج
                    $diff = $lastDuration && $firstDuration
                        ? Carbon::parse($lastDuration->exit_date)->diffInDays(Carbon::parse($firstDuration->created_at), true)
                        : '';
                    // جمع روزهای اضافه شده
                    $extends = $durations ? $durations->sum('extends_date') : 0;

                    //generate extends arr
                    foreach ($durations as $du){
                        if((int) $du->extends_date > 0){
                            $extendsArr[] = [
                                'who_request_extra_date' => $du->who_request_extra_date,
                                'extends_date' => $du->extends_date,
                            ];
                            $extendsText .= $du->who_request_extra_date == 'Client'
                                ? (' +'.$du->extends_date.'C')
                                : (' +'.$du->extends_date.'O');
                        }
                    }

                    // درخواست های اضافه شدن
                    $who_request_extra_date = $durations ? $durations->whereNotNull('who_request_extra_date')->pluck('who_request_extra_date') ?? [] : '';


                    //وضعیت فعال در مراحل
                    $active_duration = $durations ? $durations->where('is_active', 1) ->first() : null;

                    $max_step_duration = 0;
                    if($active_duration){
                        $last_label = Label::query()->where(['id'=>$active_duration->label_id])->first();
                        if($last_label && $last_label->step_duration){
                            $max_step_duration = $last_label->step_duration;
                        }
                    }

                    // شروع
                    $start = $active_duration && $active_duration->created_at ? Carbon::parse($active_duration->created_at) : null;
                    // پایان
                    $end = $active_duration && $active_duration->final_end_date ? Carbon::parse($active_duration->final_end_date) : null;
                    // حال حاضر
                    $now = Carbon::now();

                    $is_passed = $end && $end->lt($now);

                    $lArr = [
                        'label_id' => $label->id,
                        'name' => $label->name,
                        'bg_color' => $label->bg_color,
                        'text_color' => $label->text_color,

                        'created_at' => $createdAt,
                        'created_at_jalali' => $createdAtJalali,
                        'day_in_step' => $diff ? round($diff) : '',
                        'extends_date' => $extends,
                        'extends_date_arr' => $extendsArr,
                        'extends_date_txt' => $extendsText,
                        'is_passed' => isset($is_passed) ? $is_passed : false,
                        //'who_request_extra_date' => $who_request_extra_date,
                    ];


                    // برای ست کردن رنگ+
                    $bgColor = null;
                    if ($end && $start) {
                        $totalDuration = $start->diffInSeconds($end);
                        $elapsed = $start->diffInSeconds($now);
                        $percent = ($elapsed / $totalDuration) * 100;

                        if (!empty($only_expired_steps)  && $max_step_duration > 0) {
                            //قرمز
                            $bgColor = '#fee8e6';
                        }else{
                            if ($percent > 100 && $max_step_duration > 0) {
                                // اگر درصدر روز های سپری شده در مرحله فعال گذشته بود
                                //قرمز
                                $bgColor = '#fee8e6';

                            } elseif ($percent >= 80 && $max_step_duration > 0) {
                                // اگر 80 درصد روزهای مجاز مرحله فعال گذشته بود
                                // نارنجی
                                $bgColor = '#fef2d7';
                            } else {
                                // سایر زمان بندی ها
                                $bgColor = null;
                            }
                        }
                    }
                    $lArr['complete_percent_duration'] = $bgColor;
                    // اضافه کردن به ارایه اصلی
                    array_push($arr[$k]['steps'], $lArr);
                    $arr[$k]['current_label']['bg_color_check'] = $bgColor??'#C5D4F2';
                    $arr[$k]['current_label']['is_passed'] = isset($is_passed) ? $is_passed : false;

                } else {
                    $lArr = [
                        'label_id' => $label->id,
                        'name' => $label->name,
                        'bg_color' => $label->bg_color,
                        'text_color' => $label->text_color,

                        'created_at' => null,
                        'created_at_jalali' => null,
                        'day_in_step' => null,
                        'extends_date' => null,
                        'extends_date_arr' => $extendsArr,
                        'extends_date_txt' => $extendsText,
                        'complete_percent_duration' => null,
                        //                        'who_request_extra_date' => [],
                    ];

                    array_push($arr[$k]['steps'], $lArr);
                }

            }
        }


        return success_true([
                                'labels' => $labels,
                                'applies' => $arr,
                            ]);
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
            $roleArray = ['operatorSkill', 'executionAgentSkill&operator', 'operatorSkill&Student', 'executionAgentSkill&Student','executionAgent'];
        } else if ($request->visa_id == 8) {
            //Student
            $roleArray = ['operatorStudent', 'executionAgentStudent&Operator', 'executionAgentStudent', 'operatorSkill&Student', 'executionAgentSkill&Student'];
        } else if ($request->visa_id == 9) {
            //skill assessment
            $roleArray = ['operatorSkill', 'executionAgentSkill&operator','executionAgent'];
        } else if ($request->visa_id == 3) {
            //188
            $roleArray = ['executionAgent188', 'execution188'];
        } else if ($request->visa_id == 1) {
            //188
            $roleArray = ['accountantAgent888', 'executionAgent888', 'executionAgent888Limit'];
        } else {
            $roleArray = RoleConstant::OPERATORS_ROLES;
        }

        $q = User::Filter($request);
        $q = $q->whereHas('roles', function ($qq) use ($roleArray) {
            $qq->whereIn('name', $roleArray);
        });
        $a = collect(AjaxParam($request));
        if (!empty($request->search['value'])) {
            $q = User::WhereLike($request->search['value']);
            $q = $q->whereHas('roles', function ($qq) use ($roleArray) {
                $qq->whereIn('name', RoleConstant::OPERATORS_ROLES);
            });
        }
        $total = $q->count();
        $all = $q->offset($a['start'])->limit($a['limit'])->orderBy($a['order'], $a['dir'])->get();
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                //$this->showModalButton($value->id, 'showOperatorUserReportModal', 'users.show')
                $data[] = [
                    'id' => ($key + 1),
                    'avatar' => $this->makeUserAvatar($value->avatar_url),
                    'full_name' => $value->full_name,
                    'total_file' => $request->visa_id ? $this->returnTotalFileNumberWithStatus($value->id, $request->visa_id) : '',
                    'action' => $request->visa_id ?
                        "<a href='/apply-label-report?visa_id=$request->visa_id&operator_id=$value->id&export=excel'>
   <i class='fa fa-file-excel text-success font-24 mx-1'></i>
</a>" . $this->showModalButton($value->id, 'showOperatorUserReportModal', 'users.show')
                        : '',
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }

    private function returnTotalFileNumberWithStatus($userID, $visaID = null)
    {
        $applies = Apply::query();
        $applies = $applies->where(['operator_id' => $userID]);
        $applies = $applies->where(['status' => ApplyConstant::Status_In_progress]);
        if (!empty($visaID)) {
            $applies = $applies->where(['visa_id' => $visaID]);
        }
        return $applies->count();
    }

    private function returnTotalFileNumber($userID, $visaID)
    {
        $visa = Apply::query();
        $visa = $visa->where(['operator_id' => $userID]);
        $visa = $visa->where(['status' => ApplyConstant::Status_In_progress]);
        if (!empty($visaID)) {
            $visa = $visa->where(['visa_id' => $visaID]);
        }
        return $visa->count();
    }

    private function returnTotalFileStatus($userID, $status)
    {
        $visa = Apply::query();
        $visa = $visa->where(['operator_id' => $userID]);
        if (!empty($status)) {
            $visa = $visa->where(['status' => $status]);
        }
        return $visa->count();
    }

    private function returnActiveFileNumber($userID, $label_id = null)
    {
        $visa = Apply::query();
        $visa = $visa->where(['operator_id' => $userID, 'case_status' => 'active', 'visa_id' => 6]);
        if ($label_id != null) {
            $visa = $visa->whereIn('label_id', $label_id);
        }
        return $visa->count();
    }

    private function returnDeActiveFileNumber($userID, $label_id = null)
    {
        $visa = Apply::query();
        $visa = $visa->where(['operator_id' => $userID, 'case_status' => 'inactive', 'visa_id' => 6]);
        if ($label_id != null) {
            $visa = $visa->whereIn('label_id', $label_id);
        }
        return $visa->count();
    }
}
