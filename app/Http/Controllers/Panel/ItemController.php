<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\ItemRequest;
use App\Models\Item;
use App\Models\Visa;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ItemController extends Controller
{

    protected $feature = 'items';

    /**
     * Display a listing of the resource.
     *
     * @return array|Application|Factory|View
     */
    public function index(Request $request)
    {
        return null;
        if ($request->ajax()) {
            return $this->dataTable($request);
        }
        else {
            return view('panel.item.index');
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
        if ($request->id) {
            $item = Item::query()->where(['id' => $request->id])->first();
            Item::query()->where(['id' => $request->id])->update(MagicQuery(Item::columns(), $request, collect($item)));
            return checkBack("update");
        }
        else {
            $item = Item::query()->create(MagicQuery(Item::columns(), $request, collect(NULL)));
            if (!empty($request->child)) {
                foreach ($request->child as $value) {
                    if (!empty($value['name'])) {
                        $query[] = [
                            'itemable_type' => $request->itemable_type,
                            'itemable_id'   => $request->itemable_id,
                            'parent_id'     => $item->id,
                            'name'          => $value['name'],
                            'en_name'       => $value['en_name'],
                            'type'          => 'input',
                            'description'   => $value['description'],
                            'more_info'     => 0,
                            'for'           => $request->for,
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

    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     *
     * @return Builder|Model|object
     */
    public function show($id)
    {
        return null;
        return Item::query()->where('id', $id)->with(['children', 'parent'])->first();
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int     $id
     *
     * @param Request $request
     *
     * @return Response
     */
    public function edit($id, Request $request)
    {
        return null;
        $item = Item::query()->with([
            'children' => function (Builder $q) {
                $q->where(['type' => 'input']);
            }
        ])->find($id);
        $visa = Visa::query()->where('id', $request->visa_id)->with([
            'items' => function (Builder $q) {
                $q->orderBy('position', 'ASC');
            }
        ])->first();
        return view('panel.visa.edit', ['item' => $item, 'visa' => $visa]);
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
        if ($request->ajax()) {
            $data = json_decode($request->data, TRUE);
            foreach ($data as $key => $value) {
                Item::query()->where(['id' => $value["id"]])->update([
                    'position'  => $key,
                    'parent_id' => $value['parent'] == '#' ? 0 : $value['parent'],
                ]);
            }
            return $data;
        }
        else {
            $item = Item::where(['id' => $id])->first();
            $item->update(MagicQuery(Item::columns(), $request, collect($item)));
            return checkBack("update");
        }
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
//        $item->children()->delete();
        $item->delete();
        return checkBack("destroy");
    }

    public function listJson(Request $request)
    {
        return null;
        $result = Item::Filter($request, [
            'id',
            'itemable_type',
            'itemable_id',
            'parent_id',
            'name',
            'for'
        ])->get()->makeHidden(['itemable_type', 'itemable_id', 'parent_id', 'for_name', 'for']);
        return success_true($result);
    }


    public function infoJson(Request $request)
    {
        return null;
        return Item::Filter($request)->first();
    }


    public function dataTable($request)
    {
        return null;
        $q = Item::Filter($request);
//        $q = Item::query();
        $a = collect(AjaxParam($request));
        if (!empty($request->search['value'])) {
            $keyword = $request->search['value'];
            $q->orWhere('id', 'LIKE', "%{$keyword}%");
            $q->orWhere('name', 'LIKE', "%{$keyword}%");
            $q->orWhere('en_name', 'LIKE', "%{$keyword}%");
            //            $q = Item::WhereLike($request->search['value']);
        }
        $total = $q->count();
        $all = $q->offset($a['start'])->limit($a['limit'])->with(['visa'])->orderBy('position', 'ASC')->get();
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                $data[] = [
                    'id'      => $value->id,
                    'visa_id' => $this->visaButton($value->visa->id, $value->visa->full_en_name),
                    'name'    => $this->makeTooltip($value->name, 50),
                    'en_name' => $this->makeTooltip($value->en_name, 50),
                    'action'  => $this->showModalButton($value->id, "editItemModal", "items.show", null, 'ti-write '),
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }
}
