<?php

namespace App\Http\Controllers\Panel;

use App\Models\EventRegister;
use Illuminate\Contracts\Foundation\Application;
use App\Http\Requests\Panel\EventRequest;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\RedirectResponse;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Routing\Redirector;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use App\Models\Event;


class EventController extends Controller
{

    protected $feature = 'events';

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return array|Application|Factory|View
     */
    public function index(Request $request)
    {
        return view('panel.event.index');
    }

    public function show($id)
    {
        $data = EventRegister::where(['event_id'=>$id])->with(['user'])->orderBy('id','DESC')->paginate(10);
        return view('panel.event.show',['data'=>$data]);
    }
}
