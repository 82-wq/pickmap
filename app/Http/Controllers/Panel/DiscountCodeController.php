<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\AddressRequest;
use App\Models\Address;
use App\Models\DiscountCode;
use App\Models\JobCode;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;


class DiscountCodeController extends Controller
{
    protected $feature = 'discount-codes';

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     *
     * @return array
     */
    public function index(Request $request)
    {
        return view('panel.discountCode.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return void
     */
    public function create()
    {
        return view('panel.discountCode.form');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     *
     * @return void
     */
    public function store(Request $request)
    {
        DiscountCode::create(MagicQuery(DiscountCode::columns(), $request, collect(null)))->save();
        return checkBack("store");
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     *
     * @return Address|Model|object|null
     */
    public function show($id)
    {
        $item= DiscountCode::where('id', $id)->first();
        return success_true($item);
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
        $discountCode = DiscountCode::where('id', $id)->first();
        return view('panel.discountCode.form',['discountCode'=>$discountCode]);
    }

    /**
     *
     * @param AddressRequest $request
     * @param int            $id
     *
     * @return RedirectResponse
     */
    public function update($id,Request $request)
    {

        DiscountCode::where(['id' => $id])->update(
            ['code'=>$request->get('code'),'price'=>$request->get('price')]
        );
        return redirect()->back()->with('success','update successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     *
     * @return void
     */
    public function destroy($id)
    {
        DiscountCode::find($id)->delete();
        return checkBack("destroy");
    }


    /**
     * @param $request
     *
     * @return array
     */
    public function dataTable(Request $request)
    {
        $q = DiscountCode::Filter($request);
        $a = collect(AjaxParam($request));
        if (!empty($request->search['value'])) {
            $q = DiscountCode::WhereLike($request->search['value']);
        }
        $total = $q->count();
        $all = $q->offset($a['start'])
            ->limit($a['limit'])
            ->orderBy($a['order'], $a['dir'])
            ->get();
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                $data[] = [
                    'id'         => ($key + 1),
                    'code'    => !empty($value->code) ? $value->code : '',
                    'price' => !empty($value->price) ? $value->price : '',
                    'action'     => $this->makeButton($value->id, 'discount-codes', ['edit','destroy']),
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }

}
