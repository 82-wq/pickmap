<?php

namespace App\Http\Controllers\Api\MicroService;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class LanguagesController extends Controller
{

    function languages(Request $request)
    {
        $code = $request->get('code', 'en');
        $path = resource_path() . '/data/languages/' . $code . '.json';
        if (File::exists($path)) {
            $file = File::get($path);
            $languages = json_decode($file);
            return success_true($languages,'لیست کد زبان های کشور های جهان');
        }
        else {
            return success_true(null,'چنین فایلی یافت نشد');
        }
    }

}
