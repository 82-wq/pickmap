<?php

namespace App\Http\Controllers\Panel;

use App\Http\Resources\Panel\V3\LogResource;
use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use Illuminate\View\View;


class CompassController extends Controller
{
    protected $feature = 'compasses';

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|JsonResponse|View
     */
    public function index(Request $request)
    {
        return view('panel.compass.index');
    }

}
