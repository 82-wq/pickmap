<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Http\Requests\Api\Application\V3\Structure\ListRequest;
use App\Http\Requests\Api\Application\V3\Structure\StoreRequest;
use App\Http\Resources\Application\V3\MissionOrFormCollection;
use App\Models\Group;
use App\Models\structureLabel;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\UploadedFile;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Constants\FormConstant;
use Illuminate\Http\Response;
use App\Models\UserStructure;
use Illuminate\Http\Request;
use App\Models\Structure;
use Carbon\Carbon;


class StructureV2Controller extends BaseController
{

    protected $apply_id = 0;
    protected $user_id = 0;

    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index(Request $request)
    {
        ini_set('memory_limit', '1G');
        $this->apply_id = $request->apply_id;
        $this->user_id = Auth::id();
        $parent_id = $request->parent_id;

        $apply_id = $request->apply_id;
        $user_id = Auth::id();
        if ($parent_id > 0) return success_true(false);

        $structure = Structure::where(
            [
                'for' => 'client',
                'group_id' => $request->group_id,
                'parent_id' => $request->parent_id
            ]
        )->with(
            [
                'structure_label',
                //                'mission',
                //                'form',
                'amount' => function (HasOne $q4) use ($apply_id, $user_id) {
                    $q4->where('apply_id', $apply_id)->where('user_id', $user_id)->select('status');
                },
                'childrenClient' => function (HasMany $q3) use ($apply_id, $user_id) {
                    $q3->with(
                        [
                            'mission',
                            'form',
                            'amount' => function (HasOne $q4) use ($apply_id, $user_id) {
                                $q4->where('apply_id', $apply_id)->where('user_id', $user_id);
                            },
                            'childrenClient' => function (HasMany $q3) use ($apply_id, $user_id) {
                                $q3->with(
                                    [
                                        'form',
                                        'amount' => function (HasOne $q4) use ($apply_id, $user_id) {
                                            $q4->where('apply_id', $apply_id)->where('user_id', $user_id);
                                        }
                                    ]
                                )->orderBy('position', 'ASC');
                            }
                        ]
                    )->orderBy('position', 'ASC');
                }
            ]
        )->orderBy('position', 'ASC')->get();

        $structureNotNullStructureLabelId = $structure->whereNotNull('structure_label_id')->groupBy('structure_label_id');
        $structureNullStructureLabelId = $structure->whereNull('structure_label_id');

        $data = array_merge($this->generateListNotNull($structureNotNullStructureLabelId), $this->generateListNull($structureNullStructureLabelId));
        return success_true($data);
    }

    private function generateListNotNull($data)
    {
        if (empty($data)) return null;
        $array = [];
        foreach ($data as $structure_label_id => $list) {
            $structure_label = structureLabel::query()->where(['id' => $structure_label_id])->first();
            if ($structure_label) {
                $new_arr = [
                    'id' => $structure_label->id,
                    'title' => $structure_label->title,
                    'en_title' => $structure_label->en_title,
                    'full_name' => $structure_label->full_name,
                    'list' => $this->generateStructureList($list)
                ];
            }
            array_push($array, $new_arr);
        }
        return $array;
    }

    private function generateListNull($data)
    {
        if (empty($data)) return null;
        $array = [];
        foreach ($data as $item) {
            $new_arr = [
                'id' => null,
                'title' => null,
                'en_title' => null,
                'full_name' => null,
                'list' => $this->generateStructureItem($item)
            ];
            array_push($array, $new_arr);
        }
        return $array;
    }

    private function generateStructureItem($item)
    {
        if (empty($item)) return null;
        $item = Structure::where(['id' => $item->id])->with(['mission'])->orderBy('position', 'ASC')->first();
        $new_array = [
            [
                'id' => $item->id,
                'full_name' => !empty($item->mission) ? $item->mission->full_name : '',
                'show_badge' => 0,
//                'amount' => $this->returnAmountStatus($item),
                'status' => null,//$this->returnStatus($item),
            ]
        ];

        return $new_array;

    }

    private function generateStructureList($list)
    {
        if (empty($list)) return null;
        $apply_id = $this->apply_id;
        $user_id = $this->user_id;
        $array = [];
        foreach ($list as $structure) {
            $item = Structure::where(['id' => $structure->id])->with(['mission'])->orderBy('position', 'ASC')->first();
            $new_array = [
                'id' => $item->id,
                'full_name' => !empty($item->mission) ? $item->mission->full_name : '',
                'show_badge' => 0,
//                'amount' => $this->returnAmountStatus($item),
                'status' => null,// $this->returnStatus($item),
            ];
            array_push($array, $new_array);
        }
        return $array;

    }

    private function returnAmountStatus($item)
    {
        $amount = $item->amount;
        $amountStatus = Null;
        if (!empty($amount)) {
            $amountStatus = $amount->status;
        }
        return $amountStatus;
    }


    private function returnStatus($item)
    {
        return $item->childrenClient[0];
        $result = [];
        if (!empty($item->childrenClient[0])) {
            $children = (new MissionOrFormCollection($item->childrenClient))->LangInfo('fa');
            if (!empty($item->childrenClient[0]['form_id'])) {
                $collect = collect($item->childrenClient)->pluck('amount');
                $collectWhere = $collect->whereNotIn('type', 'html')->filter()->values();
                $allItems = $collectWhere->count();
                $notAccepted = $collectWhere->where('status', 'notAccepted')->count();
                $waiting = $collectWhere->where('status', 'waiting')->count();
                $accepted = $collectWhere->where('status', 'accepted')->count();
                if ($notAccepted) {
                    $status = 'notAccepted';
                } elseif ($waiting) {
                    $status = 'waiting';
                } elseif ($allItems > 0 && $accepted == $allItems) {
                    $status = 'accepted';
                } else {
                    $status = 'notSend';
                }
                $result['show_badge'] = $notAccepted;
                $result['status'] = $status;
                $result['forms'] = $collectWhere;
            } else {
                $collect = collect(data_get($item->childrenClient, '*.childrenClient'))->collapse()->pluck('amount');
                $result['show_badge'] = $collect->where('status', 'notAccepted')->count();
            }
        }
        return $result;
    }
}
