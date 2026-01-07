<?php

namespace App\Http\Controllers\Api\Panel\V3;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V3\AdmissionFollowUpCommission\StoreRequest;
use App\Http\Requests\Api\Panel\V3\AdmissionFollowUpCommission\UpdateRequest;
use App\Http\Resources\Panel\V3\ApplyAssessmentResource;
use App\Models\AdmissionFollowUpCommission;
use App\Models\ApplyAssessment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use  App\Http\Resources\Panel\V3\AdmissionFollowUpCommissionResource;
/**
 * @PanelAPI
 * @class AdmissionFollowUpCommissionController
 * @Route /api/panel/v3/admission-follow-up-commission
 * @copyright Visapickmap.com | Mehrdad Shirvan
 * DB.T: admission_follow_up_commission
 * User access permission: study-visa-grant
 * Resource Controller:
 * Version: 0.0.1
 * Relation 1: admission.id = admission_follow_up_commission.admission_id
 */
class AdmissionFollowUpCommissionController extends Controller
{

    /**
     * user  access permission
     *
     * @var string
     */
    protected $feature = 'study-visa-grant';

    /**
     * list of admission followup commission
     * DB.T: admission_follow_up_commission
     *
     * @param Request $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index(Request $request)
    {
        $list = AdmissionFollowUpCommission::Filter($request);
        if($request->has('search') && !empty($request->get('search')))
            $list = AdmissionFollowUpCommission::WhereLike($request->get('search'));

        $list = $list->orderBy($request->get('orderBy','id'),$request->get('orderByValue','DESC'));
        if ($request->has('pagination') && $request->get('pagination') == 1){
            $list = $list->paginate($request->get('limit'));
        }else{
            $list = $list->get();
        }
        return AdmissionFollowUpCommissionResource::collection($list);
    }

    /**
     * get item by id
     * only one object return with Resource
     *
     * @param $id
     * @return JsonResponse
     */
    public function show($id)
    {
        $item = AdmissionFollowUpCommission::query()->where(['id' => $id])->with(['admission'])->firstOrFail();
        return success_true(new AdmissionFollowUpCommissionResource($item));
    }

    /**
     * Store in DB
     * @requires int admission_id
     *
     * @param StoreRequest $request
     * @return JsonResponse
     */
    public function store(StoreRequest $request)
    {
        $data = AdmissionFollowUpCommission::create(MagicQuery(AdmissionFollowUpCommission::columns(), collect($request->validated()), collect([])));
        $data->refresh();
        return success_true(new AdmissionFollowUpCommissionResource($data),__('created successfully'));
    }

    /**
     * update item by id
     *
     * @param $id
     * @param Request $request
     * @return JsonResponse
     */
    public function update($id, UpdateRequest $request)
    {
        $item = AdmissionFollowUpCommission::query()->where(['id' => $id])->with(['admission'])->firstOrFail();
        $item->update(MagicQuery(AdmissionFollowUpCommission::columns(), $request, collect($item)));
        $item->refresh();
        return success_true(new AdmissionFollowUpCommissionResource($item));
    }


    /**
     * delete item by id
     * !! dont use delete relation to delete admission !!
     *
     * @param $id
     * @return JsonResponse
     * @throws \Throwable
     */
    public function destroy($id)
    {
        AdmissionFollowUpCommission::query()->where(['id' => $id])->first()->delete();
        return success_true(true);
    }
}
