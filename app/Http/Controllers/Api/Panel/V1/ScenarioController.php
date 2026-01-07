<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Constants\UserConstant;
use App\Constants\UserMilitaryConstant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V1\Scenario\IndexRequest;
use App\Http\Requests\Api\Panel\V1\Scenario\StoreRequest;
use App\Http\Resources\Panel\V1\ScenarioResource;
use App\Models\Scenario;
use App\Models\User;
use Carbon\Carbon;

class ScenarioController extends Controller
{

    protected $feature = 'users';

    public function __construct()
    {
        $this->middleware('auth:sanctum')->only(['index', 'store']);
        parent::__construct();
    }

    public function index(IndexRequest $request)
    {
        $user = User::query()->with([
            'scenario',
            'userMilitary',
            'educations'              => function ($q) {
                $q->with('city');
            },
            'workExperiencesScenario' => function ($q) {
                $q->with('city');
            },
            'gaps'
        ])->findOrFail($request->user_id);


        return success_true([
            'scenario'         => ScenarioResource::make($user->scenario ?? new Scenario()),
            'user_history'     => $this->calculateUserHistory($user)
        ]);
    }

    public function store(StoreRequest $request){
        $validated = $request->validated();
        $user = User::query()->with('scenario')->findOrFail($request->user_id);
        $validated['id'] = $user->scenario->id ?? null;
        $user->scenario()->upsert($validated,'id');
        $user->load('scenario');
        return ScenarioResource::make($user->scenario);
    }

    private function calculateUserHistory(User $user): array
    {
        $DATE_FORMAT = "Y-m-d";
        $TODAY_KEY = 'today';

        $result[] = [
            'key'        => $TODAY_KEY,
            'start_date' => Carbon::now()->format($DATE_FORMAT),
        ];

        if (!empty($user->birth_date)) {

            $result[] = [
                'key'        => 'birth_date',
                'title'      => __('Birth'),
                'start_date' => (new Carbon($user->birth_date))->format($DATE_FORMAT),
                'rows'       => [
                    [
                        'key'   => __('Age'),
                        'value' => $this->calculateAge($user->birth_date, Carbon::now()->format($DATE_FORMAT))
                    ]
                ]
            ];
        }

        if (!empty($user->married_at)) {
            $result[] = [
                'key'        => 'married_at',
                'title'      => __('Marriage'),
                'start_date' => (new Carbon($user->married_at))->format($DATE_FORMAT),
                'rows'       => []
            ];
        }

        if (!empty($user->userMilitary) && $user->userMilitary->status != UserMilitaryConstant::STATUS_DONT_HAVE) {

            $start_date = null;
            $end_date = null;
            $status_title = null;

            switch ($user->userMilitary->status) {
                case UserMilitaryConstant::STATUS_FINISHED:
                    $status_title = __("Have military card");
                    $start_date = $user->userMilitary->from_date;
                    $end_date = $user->userMilitary->to_date;
                    break;
                case UserMilitaryConstant::STATUS_MEDICAL:
                    $status_title = __("Have medical military card");
                    $start_date = $user->userMilitary->to_date;
                    break;
                case UserMilitaryConstant::STATUS_NON_MEDICAL:
                    $status_title = __("Have non-medical military card");
                    $start_date = $user->userMilitary->to_date;
                    break;
            }

            $result[] = [
                'key'        => 'military_service',
                'title'      => __('Military service'),
                'start_date' => is_null($start_date) ? null : (new Carbon($start_date))->format($DATE_FORMAT),
                'end_date'   => is_null($end_date) ? null : (new Carbon($end_date))->format($DATE_FORMAT),
                'rows'       => [
                    [
                        'key'   => __('Military status'),
                        'value' => __($status_title)
                    ],
                    [
                        'key'   => __('Military description'),
                        'value' => $user->military_note ?? '---'
                    ],
                ]
            ];
        }

        foreach ($user->educations as $education) {
            if (!empty($education->from_date) && !empty($education->to_date)) {

                $result[] = [
                    'key'          => 'education',
                    'title'        => __($education->type),
                    'is_until_now' => $education->is_until_now,
                    'start_date'   => (new Carbon($education->from_date))->format($DATE_FORMAT),
                    'end_date'     => (!empty($education->is_until_now) && $education->is_until_now) ? Carbon::now()->format($DATE_FORMAT) : (new Carbon($education->to_date))->format($DATE_FORMAT),
                    'rows'         => array_values(array_filter([
                        [
                            'key'   => __('University section'),
                            'value' => $education->university_section ?? '---'
                        ],
                        [
                            'key'   => __('Name'),
                            'value' => $education->name ?? '---'
                        ],
                        [
                            'key'   => __('Field'),
                            'value' => $education->field ?? '---'
                        ],
                        [
                            'key'   => __('Average'),
                            'value' => $education->average ?? '---'
                        ],
                        [
                            'key'   => __('City'),
                            'value' => $education->city->name ?? '---'
                        ],
                    ]))
                ];

            }
        }

        foreach ($user->gaps as $gap) {
            if (!empty($gap->from_date) && !empty($gap->to_date)) {

                $result[] = [
                    'key'          => 'other',
                    'title'        => $gap->title,
                    'is_until_now' => $gap->is_until_now,
                    'start_date'   => (new Carbon($gap->from_date))->format($DATE_FORMAT),
                    'end_date'     => (!empty($gap->is_until_now) && $gap->is_until_now) ? Carbon::now()->format($DATE_FORMAT) : (new Carbon($gap->to_date))->format($DATE_FORMAT),
                    'rows'         => []
                ];

            }
        }

        foreach ($user->workExperiencesScenario as $workExperience) {
            if (!empty($workExperience->from_date) && !empty($workExperience->to_date)) {

                $result[] = [
                    'key'          => 'work_experience',
                    'title'        => $workExperience->title,
                    'is_until_now' => $workExperience->is_until_now,
                    'start_date'   => (new Carbon($workExperience->from_date))->format($DATE_FORMAT),
                    'end_date'     => (!empty($workExperience->is_until_now) && $workExperience->is_until_now) ? Carbon::now()->format($DATE_FORMAT) : (new Carbon($workExperience->to_date))->format($DATE_FORMAT),
                    'rows'         => array_values(array_filter([
                        [
                            'key'   => __('Job code'),
                            'value' => $workExperience->code ?? '---'
                        ],
                        [
                            'key'   => __('Company'),
                            'value' => $workExperience->company ?? '---'
                        ],
                        [
                            'key'   => __('Job type'),
                            'value' => empty($workExperience->type) ? '---' : __($workExperience->type)
                        ],
                        [
                            'key'   => __('Has insurance'),
                            'value' => (!empty($workExperience->has_insurance)) ? __('Yes') : ((isset($workExperience->has_insurance) && !$workExperience->has_insurance) ? __('No') : '---')
                        ],
                        [
                            'key'   => __('City'),
                            'value' => $workExperience->city->name ?? '---'
                        ],
                    ]))
                ];
            }
        }

        // This is user history
        $sortedResult = collect($result)->sortBy(['start_date', 'end_date']);


        // This combine user history together and calculates areas
        $areas = $sortedResult->toArray();
        $count = count($areas);
        for ($i = 0; $i < $count - 1; $i++) {
            $itemStartDate = new Carbon($areas[$i]['start_date']);
            $itemEndDate = empty($areas[$i]['end_date']) ? new Carbon($areas[$i]['start_date']) : new Carbon($areas[$i]['end_date']);

            $itemNextStartDate = new Carbon($areas[$i + 1]['start_date']);
            $itemNextEndDate = empty($areas[$i + 1]['end_date']) ? new Carbon($areas[$i + 1]['start_date']) : new Carbon($areas[$i + 1]['end_date']);
            $flagRemove = false;
            if ($itemNextStartDate->lessThan($itemStartDate) && $itemNextEndDate->greaterThanOrEqualTo($itemStartDate)) {
                $flagRemove = true;
                $areas[$i]['start_date'] = $itemNextStartDate->format($DATE_FORMAT);
                $itemStartDate = new Carbon($areas[$i]['start_date']);
            }

            if ($itemNextEndDate->greaterThan($itemEndDate) && $itemNextStartDate->lessThanOrEqualTo($itemEndDate)) {
                $flagRemove = true;
                $areas[$i]['end_date'] = $itemNextEndDate->format($DATE_FORMAT);
                $itemEndDate = new Carbon($areas[$i]['end_date']);
            }

            if ($itemNextStartDate->greaterThanOrEqualTo($itemStartDate) && $itemNextEndDate->lessThanOrEqualTo($itemEndDate)) {
                $flagRemove = true;
            }

            if ($flagRemove) {
                array_splice($areas, $i + 1, 1);
                $i--;
                $count--;
            }
        }

        // This calculates gaps
        $gaps = [];
        for ($i = 0; $i < count($areas) - 1; $i++) {
            $itemEndDate = empty($areas[$i]['end_date']) ? new Carbon($areas[$i]['start_date']) : new Carbon($areas[$i]['end_date']);
            $itemNextStartDate = new Carbon($areas[$i + 1]['start_date']);

            $end = $itemNextStartDate->subDay();
            if ($end->greaterThan(Carbon::now())) {
                $end = Carbon::now();
            }

            if ($itemEndDate->addDay()->greaterThan($end)) {
                continue;
            }
            $gaps[] = [
                'key'        => 'gap',
                'title'      => '',
                'start_date' => $itemEndDate->format($DATE_FORMAT),
                'end_date'   => $end->format($DATE_FORMAT)
            ];
        }

        if (!empty($user->passport_expired_at)) {
            $sortedResult = $sortedResult->merge([
                [
                    'key'        => 'passport_expired_at',
                    'title'      => __('passport expiration date'),
                    'start_date' => (new Carbon($user->passport_expired_at))->format($DATE_FORMAT),
                    'rows'       => []
                ]
            ]);
        }


        $sortedResult = $sortedResult->reject(function ($item) use ($TODAY_KEY) {
            return $item['key'] === $TODAY_KEY;
        });

        $finalDateList = $sortedResult->merge($gaps)->sortBy([
            'start_date',
            'end_date'
        ])->reverse()->values()->toArray();

        foreach ($finalDateList as $index => $item) {
            if (!empty($item['end_date'])) {
                $finalDateList[$index]['long_date'] = $this->calculateLong($item['start_date'], $item['end_date']);
            }
            if (!empty($item['is_until_now'])) {
                $finalDateList[$index]['end_date'] = __('Until now');
            }
        }

        return $finalDateList;
    }

    private function calculateAge($startDate, $endDate)
    {
        $diff = (new Carbon($startDate))->diff(new Carbon($endDate));

        $result = [];
        if ($diff->y > 0) {
            $result[] = $diff->y . ' ' . __('Years');
        }

        if ($diff->m > 0) {
            $result[] = $diff->m . ' ' . __('months');
        }

        if ($diff->d > 0) {
            $result[] = $diff->d . ' ' . __('Days');
        }

        return implode(' ', $result);
    }

    private function calculateLong($startDate, $endDate)
    {
        $diff = (new Carbon($startDate))->diff(new Carbon($endDate));

        $result = [];
        if ($diff->y > 0) {
            $result['year'] = [
                'label' => __('Years'),
                'value' => $diff->y
            ];
        }

        if ($diff->m > 0) {
            $result['month'] = [
                'label' => __('months'),
                'value' => $diff->m
            ];
        }

        if ($diff->d >= 0) {
            $result['day'] = [
                'label' => __('Days'),
                'value' => $diff->d == 0 ? 1 : $diff->d
            ];
        }

        return $result;
    }

}
