<?php

namespace App\Http\Controllers\Api\MicroService;


use App\Models\Analyze;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;

class AnalyzeController extends Controller
{
    function store(Request $request){
        $keyword = $request->get('keyword',null);
        $country_id = $request->get('country_id',null);
        $site_from = $request->get('site',null);
        Analyze::query()->create([
            'keyword' => $keyword,
            'country_id' => $country_id,
            'ip' => $request->ip(),
            'site' => $site_from,
        ]);
        return success_true();
    }
}
