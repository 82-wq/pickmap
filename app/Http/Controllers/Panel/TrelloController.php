<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\TrelloRequest;
use App\Models\Apply;
use App\Models\ApplyLabelChanges;
use App\Models\ApplyLabelDuration;
use App\Models\Label;
use App\Models\NoteBook;

//use App\Models\Step;
use App\Models\User;
use App\Models\UserStep;
use Carbon\Carbon;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class TrelloController extends Controller
{

    protected $feature = 'trello';

    protected $expert = [];

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     *
     * @return array
     */
    public function index(Request $request)
    {
        $parent_id_show = $request->get("parent_id_show");
        $visa_id = $request->get("visa_id");
        $user_id = $request->get("user_id");
        $apply_id = $request->get("apply_id");
        //        $steps = $this->makeUserStep($user_id, $visa_id);
        //        return $steps;
        $labels = $this->makeLabel($user_id, $visa_id, $apply_id);
        $notes = $this->makeNoteBook($user_id, $visa_id);
        $expert = $this->makeExpert();
        return [
            'visa_id' => $visa_id,
            'user_id' => $user_id,
            //            'steps'          => $steps,
            'labels' => $labels,
            'notes' => $notes,
            'expert' => $expert,
            'parent_id_show' => $parent_id_show
        ];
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
     * @param TrelloRequest $request
     *
     * @return int
     */
    public function store(TrelloRequest $request)
    {
        if ($request->type == 'step') {
            if ($request->step_status == 1) {
                UserStep::query()->insert([
                                              'user_id' => $request->user_id,
                                              'visa_id' => $request->visa_id,
                                              'step_id' => $request->step_id,
                                              'expert_id' => Auth::Id(),
                                              'created_at' => Carbon::now(),
                                              'updated_at' => Carbon::now(),
                                          ]);
            } else {
                UserStep::query()->where([
                                             'user_id' => $request->user_id,
                                             'visa_id' => $request->visa_id,
                                             'step_id' => $request->step_id,
                                         ])->delete();
            }
        } elseif ($request->type == 'label') {
            Apply::query()->where([
                                      'user_id' => $request->user_id,
                                      'visa_id' => $request->visa_id,
                                  ])->update(['label_id' => $request->label_id]);
            ApplyLabelChanges::query()->where([
                                                  'operator_id' => auth()->user()->id,
                                                  'user_id' => $request->user_id,
                                                  'visa_id' => $request->visa_id,
                                                  'apply_id' => $request->apply_id,
                                                  'label_id' => $request->label_id,
                                              ])->delete();
            ApplyLabelChanges::query()->insert([
                                                   'operator_id' => auth()->user()->id,
                                                   'user_id' => $request->user_id,
                                                   'visa_id' => $request->visa_id,
                                                   'apply_id' => $request->apply_id,
                                                   'label_id' => $request->label_id,
                                               ]);


        } elseif ($request->type == 'note') {
            NoteBook::query()->insertGetId([
                                               'user_id' => $request->user_id,
                                               'visa_id' => $request->visa_id,
                                               'text' => $request->text,
                                               'expert_id' => Auth::id(),
                                           ]);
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
    public function show($id) {}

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
     * @param int $id
     *
     * @return void
     */
    public function update(Request $request, $id) {}

    /**
     * Remove the specified resource from storage.
     *
     * @param $id
     *
     * @return void
     */
    public function destroy($id) {}



    //    function makeUserStep($user_id, $visa_id)
    //    {
    //        $result = Step::query()->where(['parent_id' => 0])->where('visa_id', $visa_id)->with([
    //            'children' => function ($q) use ($user_id) {
    //                $q->with([
    //                    'userStep' => function ($q) use ($user_id) {
    //                        $q->where(['user_id' => $user_id])->with('expert');
    //                    },
    //                ])->orderBy('position', 'ASC');
    //            },
    //        ])->orderBy('position', 'ASC')->get();
    //        $steps = [];
    //
    //        $all_count_step = 0;
    //        $checked_count_step = 0;
    //        if ($result) {
    //            foreach ($result as $parent) {
    //                $children = [];
    //                $data['id'] = $parent->id;
    //                $data['name'] = $parent->full_name;
    //                $data['is_check'] = 0;
    //                $data['expert'] = '';
    //                $data['created_at'] = '';
    //                foreach ($parent->children as $value) {
    //                    $full_name = NULL;
    //                    $expert_avatar = NULL;
    //                    $is_check = FALSE;
    //                    $created_at = NULL;
    //                    $updated_at = NULL;
    //                    $all_count_step++;
    //                    if (!empty($value->userStep->expert)) {
    //                        $full_name = $value->userStep->expert->full_name;
    //                        $expert_avatar = $this->makeImageTag($value->userStep->expert->avatar_url,'img-circle rounded-circle',$full_name,'30px','30px');
    //                        array_push($this->expert, $value->userStep->expert->id);
    //                    }
    //                    if (!empty($value->userStep)) {
    //                        $is_check = TRUE;
    //                        $checked_count_step++;
    //                        $created_at = $value->userStep->created_at;
    //                    }
    //                    $child['id'] = $value->id;
    //                    $child['name'] = $value->full_name;
    //                    $child['is_check'] = $is_check;
    //                    $child['expert'] = $full_name;
    //                    $child['expert_avatar'] = $expert_avatar;
    //                    $child['created_at'] = changeDateFormat($created_at, 'd/m/Y H:i');
    //                    $children[] = $child;
    //                }
    //                $data['children'] = $children;
    //                $steps[] = $data;
    //            }
    //        }
    //        $list_steps = collect($steps);
    //        $progress = $all_count_step > 0 ? ($checked_count_step * 100 / $all_count_step) : 0;
    //        $calculations = [
    //            'all_count_step'     => $all_count_step,
    //            'checked_count_step' => $checked_count_step,
    //            'progress'           => $progress,
    //        ];
    //        return ['calculations' => $calculations, 'list' => $list_steps];
    //    }

    function makeLabel($user_id, $visa_id, $apply_id)
    {
        $result = Label::query()->where('visa_id', $visa_id)
            ->orderBy('position', 'ASC')->get()->makeHidden([
                                                                'visa_id',
                                                                'position',
                                                            ]);
        $apply = Apply::query()->where(['visa_id' => $visa_id, 'user_id' => $user_id, 'id' => $apply_id])
            ->with(['labelDurations', 'lastLabelDuration', 'label'])
            ->first();
        $apply_label_durations = ApplyLabelDuration::query()->where(['apply_id' => $apply->id])->get();
        $last_label_durations = ApplyLabelDuration::query()->where(['apply_id' => $apply->id, 'is_active' => 1])->first();

        //$apply_all_label = ApplyLabelDuration::query()->where(['apply_id'=>$apply->id])->with(['label'])->get();
        $active_label = ApplyLabelDuration::query()->where(['apply_id' => $apply->id, 'is_active' => 1])->first();
        $max_step_duration = 0;
        if ($active_label) {
            $all_labels = ApplyLabelDuration::query()->where(['apply_id' => $apply->id, 'label_id' => $active_label->label_id])->get();

            $first_enter = ApplyLabelDuration::query()->where(['apply_id' => $apply->id, 'label_id' => $active_label->label_id])->orderBy('created_at', 'ASC')->first();

            $extends = $all_labels ? $all_labels->sum('extends_date') : 0;

            $diff = $first_enter ? now()->diffInDays($first_enter->created_at, true) : '';


            $last_label = Label::query()->where(['id' => $active_label->label_id])->first();
            if ($last_label && $last_label->step_duration) {
                $max_step_duration = $last_label->step_duration;
            }

            // شروع
            $start = $first_enter && $first_enter->created_at ? Carbon::parse($first_enter->created_at) : null;
            // پایان
            $end = $active_label && $active_label->final_end_date ? Carbon::parse($active_label->final_end_date) : null;
            // حال حاضر
            $now = Carbon::now();

            $is_passed = $end && $end->lt($now);
        }

        $labels = [];
        $selected_label = NULL;
        if ($result) {
            foreach ($result as $value) {
                $is_check = FALSE;
                if ((!empty($apply->label_id) && $apply->label_id == $value->id)) {
                    $selected_label = [
                        'id' => $value->id,
                        'name' => $value->full_name,
                        'parent_id' => $value->parent_id,
                        'bg_color' => $value->bg_color,
                        'text_color' => $value->text_color,
                        'step_duration' => $value->step_duration,
                        'is_check' => TRUE,
                    ];
                    $is_check = TRUE;
                }
                $data['id'] = $value->id;
                $data['name'] = $value->full_name;
                $data['parent_id'] = $value->parent_id;
                $data['bg_color'] = $value->bg_color;
                $data['text_color'] = $value->text_color;
                $data['step_duration'] = $value->step_duration;
                $data['is_check'] = $is_check;
                $labels[] = $data;
            }
        }

        return [
            'selected' => $selected_label,
            'list' => $labels,
            'apply' => $apply,
            'apply_label_durations' => $apply_label_durations,
            'last_label_durations' => $last_label_durations,
            'apply_current_label' => $active_label ? [
                'current_date' => Carbon::now()->timezone("Asia/Tehran")->format('Y/m/d'),
                'show_created_at' => $first_enter->show_created_at,
                'show_created_at_jalali' => $first_enter->show_created_at_jalali,
                'day_in_step' => $diff ? round($diff) : '',
                'extends_date' => $extends,
                'is_passed' => isset($is_passed) && $max_step_duration > 0 ? $is_passed : false,
            ] : [],
        ];
    }

    function makeNoteBook($user_id, $visa_id)
    {
        $result = NoteBook::query()->where([
                                               'user_id' => $user_id,
                                               'visa_id' => $visa_id,
                                           ])->with('expert')->orderBy('id', 'DESC')->get();
        $notes = [];
        $all_note = 0;
        if ($result) {
            foreach ($result as $value) {
                !empty($value->expert) ? array_push($this->expert, $value->expert->id) : NULL;
                $all_note++;
                $data['id'] = $value->id;
                $data['full_name'] = !empty($value->expert) ? $value->expert->full_name : 'نامشخص';
                $data['avatar_url'] = !empty($value->expert) ? $value->expert->avatar_url : '';
                $data['text'] = $value->text;
                $data['created_at'] = changeDateFormat($value->created_at, 'd/m/Y H:i');
                $notes[] = $data;
            }
        }
        return ['all_count_note' => $all_note, 'list' => $notes];
    }

    function makeExpert()
    {
        $result = User::query()->whereIn('id', $this->expert)->get();
        $expert = [];
        $all_expert = 0;
        if ($result) {
            foreach ($result as $value) {
                !empty($value->expert) ? array_push($this->expert, $value->expert->id) : NULL;
                $all_expert++;
                $data['id'] = $value->id;
                $data['full_name'] = $value->full_name;
                $data['avatar_url'] = $value->avatar_url;
                $expert[] = $data;
            }
        }
        return ['all_count_expert' => $all_expert, 'list' => $expert];
    }
}
