<?php

namespace App\Http\Controllers\Api\MicroService;

use App\Models\Degree;
use App\Models\Hashtag;
use App\Models\Country;
use App\Models\Institute;
use Illuminate\Http\Request;
use App\Constants\HashtagConstant;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;

class CountriesController extends Controller
{
    function countries(Request $request){
        return 1;
        $code = $request->get('code','en');
        $path = resource_path() . '/data/countries/' . $code.'.json';
        if(File::exists($path)) {
            $file = File::get($path);
            $languages = json_decode($file,true);
            return success_true($languages,'لیست کد زبان های کشور های جهان');

        }else{
            return success_true(null,'چنین فایلی یافت نشد');
        }
    }
}
