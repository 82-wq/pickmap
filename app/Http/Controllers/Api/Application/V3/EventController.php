<?php

namespace App\Http\Controllers\Api\Application\V3;



use App\Http\Requests\Api\Application\V3\Event\EventStoreRequest;
use App\Http\Resources\Application\V3\Event\EventResource;
use App\Models\Event;
use App\Models\EventRegister;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

class EventController extends BaseController
{
	public function __construct()
	{
		$this->middleware('auth:sanctum');
	}

	public function index(Request $request)
	{
		$data = Event::where(['is_active' => 1])->whereNull('deleted_at')->get();
		return success_true(EventResource::collection($data));
	}

    public function show($id)
	{
        $data = Event::where(['is_active' => 1,'id'=>$id])->whereNull('deleted_at')->first();
		return success_true(new EventResource($data));
	}

    public function store(EventStoreRequest $request)
    {
        //check is exist or not $request->get('user_id')
//        return success_true();
        $check = EventRegister::query()->where(['user_id'=> auth()->id(),'event_id'=>$request->get('event_id')])->first();
        if($check) return success_false(['event'=>[__("Already registered")]]);
        EventRegister::insertOrIgnore(['user_id'=> auth()->id(),'event_id'=>$request->get('event_id')]);
        return success_true(true,__("Registered successfully"));
    }

}
