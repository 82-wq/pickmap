<?php

namespace App\Http\Controllers\Api\Panel\V3;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V3\CurrencyPrice\StoreRequest;
use App\Http\Requests\Api\Panel\V3\CurrencyPrice\UpdateRequest;
use App\Http\Resources\Panel\V3\CurrencyPriceResource;
use App\Models\CurrencyPrice;
use Carbon\Carbon;
use Illuminate\Http\Request;


class CurrencyPriceController extends Controller
{

    //protected $feature = 'currency-prices';

    /**
     * Check
     */
    public function __construct()
    {
        $this->middleware('auth:sanctum')->only(['store', 'update', 'destroy']);
        parent::__construct();
    }

    /**
     * list of events
     *
     * @param Request $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     * @return CurrencyPriceResource
     */
    public function index(Request $request)
    {
        if($request->has('today')){
            return $this->returnTodayPrice();
        }
        // filter by id, user ids , ...
        $list = CurrencyPrice::Filter($request);
        //if search in model use this method
        if($request->has('search')) $list = CurrencyPrice::WhereLike($request->get('search'));
        //sort list
        $list = $list->orderBy('id','DESC');
        //use ->get() or ->pagination(10)
        if($request->has('pagination')){
            $list = $list->paginate($request->get('limit',10));
        }else{
            $list = $list->get();
        }
        return CurrencyPriceResource::collection($list);
    }


    private function returnTodayPrice(){
        $tdate = Carbon::now()->format('Y-m-d');
        $currency = CurrencyPrice::query()->whereDate('created_at',$tdate)->orderBy('id','DESC')->first();
        if($currency){
            return success_true([
                                    'today' =>CurrencyPriceResource::make($currency),
                                    'list' => CurrencyPriceResource::collection(CurrencyPrice::query()->orderBy('created_at','DESC')->limit(7)->get())
                                ]);
        }
        return success_true(null);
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
        $data = CurrencyPrice::query()->where(['id'=>$id])->firstOrFail();
        return success_true(new CurrencyPriceResource($data));
    }


    /**
     * Store new event
     *
     * @param StoreRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreRequest $request)
    {
        if (!auth()->user()->can('currency-prices.create')) {
            return success_false(['access' => ['access denied!']]);
        }
        $tdate = Carbon::now()->format('Y-m-d');
        $data = CurrencyPrice::query()->whereDate('created_at',$tdate)->first();

        $data = CurrencyPrice::create(MagicQuery(CurrencyPrice::columns(), $request, collect([])));
        $data->refresh();
        return success_true(CurrencyPriceResource::make($data),__("created successfully."));

//        if(!$data){
//            $data = CurrencyPrice::create(MagicQuery(CurrencyPrice::columns(), $request, collect([])));
//            $data->refresh();
//            return success_true(CurrencyPriceResource::make($data),__("created successfully."));
//        }else if(auth()->user()->id != $data->user_id) {
////            return success_false(['error' => ['already set price for today']]);
//            $data = CurrencyPrice::create(MagicQuery(CurrencyPrice::columns(), $request, collect([])));
////            $data->update(['price'=>$request->get('price')]);
//            $data->refresh();
//            return success_true(CurrencyPriceResource::make($data),__("created successfully."));
//        }else{
//            return success_false(['error' => ['already set price for today']]);
//        }
    }

    public function update($id,UpdateRequest $updateRequest)
    {
        $data = CurrencyPrice::query()->where(['id'=>$id])->firstOrFail();
        $data->update(MagicQuery(CurrencyPrice::columns(), collect($updateRequest->validated()), collect([$updateRequest])));
        $data->refresh();
        return success_true(new CurrencyPriceResource($data),__('updated successfully'));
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

        $delete = CurrencyPrice::query()->where(['id'=>$id])->first();
        if($delete->user_id == auth()->user()->id){
            $delete->delete();
            return success_true($delete,__('deleted successfully'));
        }
        return success_false(['access denied'=>[__('permission denied')]]);
    }
}
