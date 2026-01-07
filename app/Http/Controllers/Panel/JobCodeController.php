<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\AddressRequest;
use App\Models\Address;
use App\Models\JobCode;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;


class JobCodeController extends Controller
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
        return view('panel.jobCode.index');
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
          JobCode::create(MagicQuery(JobCode::columns(), $request, collect(null)))->save();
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
        $JobCode = JobCode::where('id', $id)->first();
        return success_true($JobCode);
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
        $JobCode = JobCode::where('id', $id)->first();
        return view('panel.jobCode.form');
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

        JobCode::where(['id' => $id])->update($request->only([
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
        JobCode::query()->where(['id'=>$id])->first()->delete();
        return checkBack("destroy");
    }


    /**
     * @param $request
     *
     * @return array
     */
    public function dataTable($request)
    {
        $q = JobCode::Filter($request);
        $a = collect(AjaxParam($request));
        if (!empty($request->search['value'])) {
            $q = JobCode::WhereLike($request->search['value']);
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
                    'code'    => !empty($value->user) ? $value->user->full_name : '',
                    'name' => !empty($value->country) ? $value->country->name : '',
                    'action'     => $this->showModalButton($value->id, 'changeStatusAddressModal', 'job-codes.show') . $this->makeButton($value->id, 'job-codes', ['destroy']),
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }

}
