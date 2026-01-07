<?php

namespace App\Http\Controllers\Api\Panel\V3;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V3\Event\StoreRequest;
use App\Http\Requests\Api\Panel\V3\Event\UpdateRequest;
use App\Http\Resources\Panel\V3\CitySummeryResource;
use App\Http\Resources\Panel\V3\EventResource;
use App\Models\City;
use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Http\Request;


class EventController extends Controller
{

    /**
     * Check
     */
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    /**
     * list of events
     *
     * @param Request $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index(Request $request)
    {
        // filter by id, user ids , ...
        $list = Event::Filter($request);
        //if search in model use this method
        if($request->has('search')) $list = Event::WhereLike($request->get('search'));
        //relation with
        $list = $list->withCount(['eventRegister']);
        //sort list
        $list = $list->orderBy('id','DESC');
        //use ->get() or ->pagination(10)
        $list = $list->paginate($request->get('limit',10));
        return EventResource::collection($list);
    }

    /**
     * get event data by id
     *
     * @param $id
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id,Request $request)
    {
        $data = Event::query()->where(['id'=>$id])->firstOrFail();
        return success_true(new EventResource($data));
    }


    /**
     * Store new event
     *
     * @param StoreRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreRequest $request)
    {
        $data = Event::create(MagicQuery(Event::columns(), collect($request->validated()), collect([])));
        $data->refresh();
        return success_true(new EventResource($data),__('created successfully'));
    }

    public function update($id,UpdateRequest $updateRequest)
    {
        $data = Event::query()->where(['id'=>$id])->firstOrFail();
        $data->update(MagicQuery(Event::columns(), collect($updateRequest->validated()), collect([$updateRequest])));
        $data->refresh();
        return success_true(new EventResource($data),__('updated successfully'));
    }


    /**
     * update deleted at only
     *
     * if you want hard delete add delete record from DB Delete relation in event_register.event_id
     * @param $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $delete = Event::query()->where(['id'=>$id])->first();
        $delete->update(['deleted_at' => Carbon::now()]);
        return success_true($delete, $delete ? __("Delete Successfully") : __("A problem occurred"));
    }
}
