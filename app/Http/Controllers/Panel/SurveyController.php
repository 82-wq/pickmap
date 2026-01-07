<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Survey;
use Illuminate\Http\Request;

class SurveyController extends Controller
{
    public function index()
    {
        return view('panel.survey.index');
    }

    public function show($id)
    {
        $survey = Survey::query()->where(['id'=>$id])->first();
        return view('panel.survey.show',['survey'=>$survey]);
    }
}
