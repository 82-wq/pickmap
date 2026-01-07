<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Http\Controllers\Controller;
use App\Models\SuccessWay;

class successWayController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }
    function show($id)
    {
        $user = auth()->user();
        dd($user);
        $successWay = SuccessWay::find($id);
        return $id;
    }
}
