<?php

namespace App\Http\Controllers\Panel\V2;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\InstallmentRequest;
use App\Models\Installment;
use Illuminate\Http\Request;
use Illuminate\Http\Response;


class InstallmentController extends Controller
{

    protected $feature = 'installments-v2';


    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     *
     * @return array
     */
    public function index(Request $request)
    {
        return view('panel.installment-v2.index');
    }

    public function show($id,Request $request)
    {
        $return = ['id'=>$id];
        if($request->get('json') && $request->get('json') == 1) return $return;
        return view('panel.installment-v2.show', $return);
    }
}
