<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;

class SuccessWayCategoryController extends Controller
{
    protected $feature = 'success-way-categories';

    public function index(){
        return view('panel.successWayCategory.index', []);
    }

}
