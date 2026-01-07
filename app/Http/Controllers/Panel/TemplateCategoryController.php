<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;

class TemplateCategoryController extends Controller
{
    protected $feature = 'template';

    public function index()
    {
        return view('panel.templateCategory.index');
    }

}
