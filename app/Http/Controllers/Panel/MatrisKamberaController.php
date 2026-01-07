<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\AddressRequest;
use App\Models\Address;
use App\Models\ApplyLineup;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;


class MatrisKamberaController extends Controller
{
    protected $feature = 'apply_lineup';

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     *
     * @return array
     */
    public function index(Request $request)
    {
        return view('panel.address.index');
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
        ApplyLineup::query()->where(['id'=>$id])->update(['done_date'=>Carbon::now()]);
        return checkBack("update");
    }


    /**
     * @param $request
     *
     * @return array
     */
    public function dataTable(Request $request)
    {
        $CanberraMatrixRegistration = 54;
        $q = ApplyLineup::query()
            ->where([
                'done_date' => null,
                'cronjob' => 'close',
                'lineup_id' => $CanberraMatrixRegistration]);
        $a = collect(AjaxParam($request));
        $total = $q->count();
        $all = $q->offset($a['start'])->with([
            'apply' => function ($q){
                $q->with(['user']);
            }
        ])->limit($a['limit'])
            ->orderBy($a['order'], $a['dir'])
            ->get();
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
//                && $value->show_add_month_to_date <= 100
                if($value->show_add_month_to_date > 0 )
                {
                    $data[] = [
                        'id'         => ($key + 1),
                        'name'    => !empty($value->apply) ? $value->apply->user->full_name : '',
                        'date'    => !empty($value->date) ? $value->show_date : '',
                        'show_add_month_to_date'    => !empty($value->show_add_month_to_date) ? $value->show_add_month_to_date : '',
                        'action'     => '<a class="action-icon btn-modal" href="javascript:void(0);" onclick="show_modal_matris_kambra_data(' .  $value->id . ')"><i class="fa fa-check-circle"></i></a>',
                    ];
                }
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }

}
