<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\ItemRequest;
use App\Models\Item;
use App\Models\UserItem;
use Carbon\Carbon;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;


class UserStepAccountingController extends Controller
{
    protected $feature = 'accounting';

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     *
     * @return array|Factory|View
     */
    public function index(Request $request)
    {
        return null;
        if ($request->ajax()) {
            if ($request->has('section') && $request->get('section') == 'userStepAccounting' && $request->get('file') == 'sectionVisa') {
                return $this->dataTable($request);
            } else if ($request->has('section') && $request->get('section') == 'userStepAccounting') {
                return $this->makeUserItem($request);
            }
            else {
                return $this->dataTable($request);
            }
        }
        else {
            return view('panel.userStepAccounting.index');
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return void
     */
    public function create()
    {
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param ItemRequest $request
     *
     * @return Response
     */
    public function store(ItemRequest $request)
    {
        return null;
        $item = Item::query()->create(MagicQuery(Item::columns(), $request, collect(NULL)));
        if (!empty($request->child)) {
            foreach ($request->child as $value) {
                if (!empty($value['name'])) {
                    $query[] = [
                        'itemable_type' => $request->itemable_type,
                        'itemable_id'   => $request->itemable_id,
                        'parent_id'     => $item->id,
                        'name'          => $value['name'],
                        'type'          => 'input',
                        'description'   => $value['description'],
                        'more_info'     => 0,
                        'created_at'    => Carbon::now(),
                        'updated_at'    => Carbon::now(),
                    ];
                }
            }
            if (!empty($query[0])) {
                Item::query()->insert($query);
            }
        }
        $item->save();
        return checkBack("store");
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     *
     * @return JsonResponse
     */
    public function show($id)
    {
        return null;
        $userItem = UserItem::where('id', $id)->with(['user', 'visa', 'apply', 'item'])->first();
        return success_true($userItem);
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
     * @return Response
     */
    public function update(Request $request, $id)
    {
        return null;
        UserItem::where('id', $id)->update($request->only(['status', 'note']));
        return checkBack("update");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Item $item
     *
     * @return Response
     */
    public function destroy(Item $item)
    {
        return null;
        $item->children()->delete();
        $item->delete();
        return checkBack("destroy");
    }

    public function dataTable($request)
    {
        return null;
        $q = UserItem::Filter($request)->where('for', 'AccountingSteps');
        $a = collect(AjaxParam($request));
        if (!empty($request->search['value'])) {
            $q = UserItem::WhereLike($request->search['value']);
        }
        $total = $q->count();
        $all = $q->offset($a['start'])->with(['user', 'visa', 'apply', 'item'])->limit($a['limit'])->orderBy($a['order'], $a['dir'])->get();
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                $data[] = [
                    'id'         => ($key + 1),
                    'user_id'    => $this->applyButton($value, $value->user->full_name, 'userStepAccounting'),
                    'visa_id'    => $this->visaButton($value->visa->id, $value->visa->full_en_name),
                    'item_id'    => $value->item->name,
                    'value'      => $value->show_value,
                    'status'     => $this->makeSpan($value->status),
                    'created_at' => $value->show_created_at,
                    'action'     => $this->showModalButton($value->id, "changeStatusUserItemAccountingModal", "accounting.show"),
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }


    public function makeUserItem($request)
    {
        $user_id = $request->user_id;
        $visa_id = $request->visa_id;
        $parent_id = $request->parent_id;
        $item_id = $request->item_id;
        $status = $request->status;
        $a = collect(AjaxParam($request));
        $q = Item::where('for', 'AccountingSteps')->where([
            'itemable_type' => 'App\Models\Visa',
            'itemable_id'   => $visa_id
        ]);
        if (!empty($item_id)) {
            $q->where(function (Builder $query) use ($item_id) {
                $query->where('id', $item_id);
                $query->orWhere('parent_id', $item_id);
            });
        }
        elseif (!empty($request->parent_id)) {
            $q->where('parent_id', $parent_id);
        }
        if (!empty($status)) {
            $q->with([
                'userItem' => function (HasOne $q) use ($user_id, $status) {
                    $q->where(['user_id' => $user_id, 'status' => $status]);
                },
            ]);
        }
        else {
            $q->with([
                'userItem' => function (HasOne $q) use ($user_id) {
                    $q->where(['user_id' => $user_id]);
                },
            ]);
        }
        $total = $q->count();
        $all = $q->with(['parent'])->offset($a['start'])->limit($a['limit'])->orderBy('position', 'ASC')->get();
        $data = [];
        if ($all) {
            foreach ($all as $key => $value) {
                $data[] = [
                    'id'         => ($key + 1),
                    'item_id'    => $value->full_name,
                    'value'      => !empty($value->userItem) ? $value->userItem->show_value : '',
                    'status'     => !empty($value->userItem) ? $this->makeSpan($value->userItem->status) : '',
                    'created_at' => !empty($value->userItem) ? $value->userItem->show_created_at : '',
                    'action'     => !empty($value->userItem) ? $this->showModalButton($value->userItem->id, "changeStatusUserItemAccountingModal", "accounting.show") : '',
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }

}
