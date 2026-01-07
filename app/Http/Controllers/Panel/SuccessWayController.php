<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\SuccessWay;
use Illuminate\Http\Request;

class SuccessWayController extends Controller
{
    protected $feature = 'success-ways';

    public function index(Request $request)
    {
        return view('panel.successWays.index', []);
    }
    public function show($id,Request $request)
    {
        $successWay = SuccessWay::find($id);
        return view('panel.successWays.show', ['successWay'=>$successWay]);
    }

}
