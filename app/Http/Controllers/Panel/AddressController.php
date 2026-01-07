<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\AddressRequest;
use App\Models\Address;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;


class AddressController extends Controller
{
    protected $feature = 'addresses';

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     *
     * @return array
     */
    public function index(Request $request)
    {
        if ($request->ajax() && $request->get('listType') == 'rest') {
            return $this->listAddress($request);
        }else if($request->ajax()){
            return $this->datatable($request);
        } else {
            return view('panel.address.index');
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
     * @param Request $request
     *
     * @return void
     */
    public function store(Request $request)
    {
        if(!empty($request->is_until_now) && $request->is_until_now){
            $request->merge([
                'to_date' => Carbon::now()->format('Y-m-d')
            ]);
        }
        Address::create(MagicQuery(Address::columns(), $request, collect(null)))->save();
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
        $address = Address::where('id', $id)->with(['user','country','state','city'])->first();
        return success_true($address);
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
     *
     * @param AddressRequest $request
     * @param int            $id
     *
     * @return RedirectResponse
     */
    public function update(AddressRequest $request, $id)
    {
        if(!empty($request->is_until_now) && $request->is_until_now){
            $request->merge([
                'to_date' => Carbon::now()->format('Y-m-d')
            ]);
        }
        $address= Address::where(['id' => $id])->first();
        $address->update($request->only([
            'country_id',
            'state_id',
            'city_id',
            'status',
            'note',
            'zip_code',
            'from_date',
            'to_date',
            'is_until_now',
            'address'
        ]));
        return checkBack("update");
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

        Address::query()->where(['id'=>$id])->first()->delete();
        return checkBack("destroy");
    }


    /**
     * @param $request
     *
     * @return array
     */
    public function dataTable($request)
    {
        $q = Address::Filter($request);
        $a = collect(AjaxParam($request));
        if (!empty($request->search['value'])) {
            $q = Address::WhereLike($request->search['value']);
        }
        $total = $q->count();
        $all = $q->offset($a['start'])->with(['user','country','state','city'])->limit($a['limit'])->orderBy($a['order'], $a['dir'])->get();
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                $data[] = [
                    'id'         => ($key + 1),
                    'user_id'    => !empty($value->user) ? $value->user->full_name : '',
                    'country_id' => !empty($value->country) ? $value->country->name : '',
                    'state_id'   => !empty($value->state) ? $value->state->name : '',
                    'city_id'   => !empty($value->city) ? $value->city->name : '',
                    'location'   => (!empty($value->country) ? $value->country->name : '') .'<hr class="m-0"/>'. (!empty($value->state) ? $value->state->name : '') .'<hr class="m-0"/>'. (!empty($value->city) ? $value->city->name : ''),
                    'from_date'  => $value->show_from_date,
                    'to_date'    => $value->show_to_date . ($value->is_until_now ? ('<br/>' . __("Until now")) : ''),
                    'address'    => shortText($value->address, 60),
                    'status'     => $this->makeSpan($value->status),
                    'action'     => $this->showModalButton($value->id, 'changeStatusAddressModal', 'addresses.show') . $this->makeButton($value->id, 'addresses', ['destroy']),
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }

}
