<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Http\Resources\Panel\V1\CountryResource;
use App\Models\Country;
use Illuminate\Routing\Controller as BaseController;

class CountryController extends BaseController
{

    public function index()
    {
        return CountryResource::collection(Country::query()->where('flag', 1)
            ->select('id','name','iso2','phone','emojiU')
            ->orderBy('name')->get());
    }

}
