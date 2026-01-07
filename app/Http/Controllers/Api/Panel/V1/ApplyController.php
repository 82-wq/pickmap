<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Http\Controllers\Controller;

use App\Http\Resources\Panel\V1\ApplyResource;
use Illuminate\Http\Request;
use App\Models\Apply;


class ApplyController extends Controller
{

    /**
     * @var string
     */
    protected $feature = 'applies';


    public function __construct()
    {
        $this->middleware('auth:sanctum')->only(['index', 'show']);
        parent::__construct();
    }


    /**
     * Display a listing of the resource.
     *
     * @return array
     */
    public function index(Request $request)
    {
    }


    /**
     * @param $id
     *
     * @return ApplyResource
     */
    public function show($id)
    {
        $apply = Apply::where('id', $id)->first();
        return new ApplyResource($apply);
    }


    // Store , Update And Delete function after refactor or needed it
}
