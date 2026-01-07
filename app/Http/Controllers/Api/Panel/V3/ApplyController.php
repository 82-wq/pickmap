<?php

namespace App\Http\Controllers\Api\Panel\V3;

use App\Constants\UserConstant;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Pkg\UploadFileController;
use App\Http\Requests\Api\Panel\V3\Apply\StoreRequest;
use App\Http\Resources\Panel\V3\ApplyResource;
use App\Http\Resources\Panel\V3\UserResource;
use App\Models\Apply;
use App\Models\ApplyFamily;
use App\Models\ApplyLineup;
use App\Models\Call;
use App\Models\Contactus;
use App\Models\FileNote;
use App\Models\Installment;
use App\Models\InstallmentLog;
use App\Models\Item;
use App\Models\Media;
use App\Models\Note;
use App\Models\NoteBook;
use App\Models\Reservation;
use App\Models\ReservationLog;
use App\Models\ReservationSession;
use App\Models\User;
use App\Models\UserItem;
use App\Models\UserMedia;
use App\Models\UserStep;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class ApplyController extends Controller
{

    protected $feature = 'applies';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function index(Request $request)
    {
        $roles = auth()->user()->roles()->pluck('name')->toArray();
        $justSee = [];
        $executionMode = false;

        $applies = Apply::Filter($request);
        if (!empty($request->get('search')))
            $applies = Apply::WhereLike($request->get('search'));

        $roles_filter_by_visa = [
            'executionAgent888' => [1, 7],
            'executionAgent888Limit' => [1],
            'executionAgent188' => [3],
            'executionAgent188&888' => [3, 1, 7],
            'executionAgentSkill' => [6, 9, 11, 17],
            'operatorSkill' => [6, 9, 11, 17,22,23],
            'executionTourist' => [15],
            'executionAgentSkill&operator' => [6, 9, 11, 17],
            'executionAgentStudent' => [8, 12, 10],
            'executionAgentStudent&operator' => [8, 12, 10],
            'operatorStudent' => [8, 12, 10, 24],
            'executionAgentSkill&Student' => [6, 9, 11, 8, 12, 10, 17],
            'operatorSponsership' => [16, 18, 19],
            'executionSponsership' => [16, 18, 19],
            'executionAgentSkillSponsership' => [6, 9, 11, 16, 18, 19],
        ];

        $visasIDsByroles = [];
        foreach ($roles as $roleItem) {
            if (array_key_exists($roleItem, $roles_filter_by_visa)) {
                array_push($visasIDsByroles, $roles_filter_by_visa[$roleItem]);
                //$justSee = $roles_filter_by_visa[$roleItem];
                $isExecution = stripos($roleItem, 'execution');
                if (is_integer($isExecution))
                    $executionMode = true;
            }
        }
        //dd($executionMode);
//        $visasIDs = array_unique($visasIDs);
        $visasIDs = [];
        if ($visasIDsByroles) {
            // Merge all arrays into one
            $visasIDs = array_merge(...$visasIDsByroles);
        }
        // Remove duplicates
        $visasIDs = array_unique($visasIDs);

        // Re-index the array
        $visasIDs = array_values($visasIDs);

        if (!in_array('superAdmin', $roles)
            && !in_array('executionAgent', $roles)
            && !in_array('execution', $roles)
            && $visasIDs) {
            if ($executionMode){
                $applies = $applies->whereIn('visa_id', $visasIDs);
            } else {
                $applies = $applies->whereIn('visa_id', $visasIDs)
                    ->where('operator_id', auth()->user()->id);
            }
        }

        $applies = $applies->with([
            'state',
            'user' => function ($query) {
                $query->with(['partner'])->select('id', 'first_name', 'last_name','partner_id','avatar');
            },]);

        $applies = $applies->orderBy($request->get('order_by_key','id'), $request->get('order_by_value','DESC'));
        if($request->has('pagination')){
            $applies = $applies->paginate($request->get("limit", 5));
        }else{
            $applies = $applies->get();
        }

        return ApplyResource::collection($applies);
    }

    public function store(StoreRequest $storeRequest)
    {
        $apply = Apply::create(MagicQuery(Apply::columns(), $storeRequest, collect(NULL)));

        $groupIDS = explode(',',$storeRequest->group_id);
        if(!empty($groupIDS)){
            foreach ($groupIDS as $groupId){
                DB::table('apply_group')->insert([
                    'apply_id' => $apply->id,
                    'group_id' => $groupId,
                    'status' => 'open']);
            }
        }
        $apply->refresh();

        //check if contract file Exists
        if($storeRequest->has('file')){
            $mediaDocumentID = findDocumentIDForContract($apply->visa_id);
            if($mediaDocumentID){
                $file = $storeRequest->file('file');
                $fileSave = UploadFileController::upload($file);
//                $fileUrl = $file->store('uploads/file', ['disk' => 'uploads']);
                $ContractMedia = UserMedia::insert(
                    [
                        'document_id' => $mediaDocumentID,
                        'mediaable_type' => 'App\Models\User',
                        'mediaable_id' => $apply->user_id,
                        'apply_id' => $apply->id,
                        'file' => $fileSave ? $fileSave['url'] : null,
                        'status' => 'accepted',
                    ]
                );
            }
        }

        DB::table('users')
            ->where('id', $apply->user_id)
            ->update(['type'=>UserConstant::TYPE_CLIENT]);
//        $user = User::find($apply->user_id);
//        $user->update(['type'=>UserConstant::TYPE_CLIENT]);


        return success_true(new ApplyResource($apply),__("Create Successfully"));
    }



    public function update($id, Request $request)
    {
        $apply = Apply::query()->where(['id' => $id])->first();
        if ($request->has('where') && $request->get('where') == 'stopped_by_finance') {
            $apply->update(['stopped_by_finance' => $request->get('stopped_by_finance')]);
        }else if ($request->has('where') && $request->get('where') == 'applyVisaUpdate') {
            $apply->update(
                [
                    'visa_lodge_date' => $request->get('visa_lodge_date'),
                    'visa_get_result_date' => $request->get('visa_get_result_date'),
                    'visa_status' => $request->get('visa_status'),
                ]
            );
        }else if ($request->has('where') && $request->get('where') == 'contract_information'){
            $apply->update(
                [
                    'contract_package_id'=>$request->get('contract_package_id'),
                    'contract_end_date'=>$request->get('contract_end_date'),
                    'contract_start_date'=>$request->get('contract_start_date'),
                    'sign_contract_date' => $request->get('sign_contract_date'),
                    'contract_status'=>$request->get('contract_status'),
                    'delivery_date_to_executive'=>$request->get('delivery_date_to_executive'),
                    'delivery_date_to_client'=>$request->get('delivery_date_to_client'),
                    'contract_renewal_date'=>$request->get('contract_renewal_date'),
                    'contract_renewal_end_date'=>$request->get('contract_renewal_end_date'),
                    'contract_description'=>$request->get('contract_description'),
                ]
            );
        }else if ($request->has('where') && $request->get('where') == 'apply_information'){
            $apply->update(
                [
                    'case_number'=>$request->get('case_number'),
                    'file_number'=>$request->get('file_number'),
                    'is_active'=>$request->get('is_active'),
                    'status'=>$request->get('status'),
                    'lawyer_id'=>$request->get('lawyer_id'),
                    'execution_id'=>$request->get('execution_id'),
                    'operator_id'=>$request->get('operator_id'),
                    'accountant_id'=>$request->get('accountant_id'),
                ]
            );
        }
        $apply->refresh();
        return success_true(new ApplyResource($apply),__("Update successfully"));
    }

    public function destroy($id)
    {
        $canDelete = false;
        $role = auth()->user()->roles()->pluck('name')->toArray();
        if(in_array('superAdmin', $role)) $canDelete = true;
//        $permissions = auth()->user()->permissions()->pluck('name')->toArray();
//        if(in_array('applies.destroy', $permissions)) $canDelete = true;
        if (!auth()->user()->hasRole('superAdmin')) {
            return success_true(['error'=>[__("Access Denied!")]]);
        }
        if($canDelete){
            $apply = Apply::query()->where(['id' => $id])->first();
            $apply_id = $apply->id;
            $visa_id = $apply->visa_id;
            $user_id = $apply->user_id;
            ApplyLineup::query()->where('apply_id', $apply_id)->delete();
            Call::query()->where(['user_id' => $user_id, 'visa_id' => $visa_id])->delete();
            Contactus::query()->where(['user_id' => $user_id, 'visa_id' => $visa_id])->delete();
            FileNote::query()->where(['user_id' => $user_id, 'visa_id' => $visa_id])->delete();

            //Start Installment
            $installmentIds = Installment::query()->where(['user_id' => $user_id, 'visa_id' => $visa_id])->pluck('id');
            InstallmentLog::query()->whereIn('installment_id', $installmentIds)->delete();
            Installment::query()->where(['user_id' => $user_id, 'visa_id' => $visa_id])->delete();
            //End Installment

            Media::query()->where(['user_id' => $user_id, 'visa_id' => $visa_id])->delete();
            NoteBook::query()->where(['user_id' => $user_id, 'visa_id' => $visa_id])->delete();
            Note::query()->where(['user_id' => $user_id, 'visa_id' => $visa_id])->delete();

            // Start Reservation
            $reservationIds = Reservation::query()->where(['user_id' => $user_id, 'visa_id' => $visa_id])->pluck('id');
            ReservationLog::query()->whereIn('reservation_id', $reservationIds)->delete();
            ReservationSession::query()->whereIn('reservation_id', $reservationIds)->delete();
            Reservation::query()->where(['user_id' => $user_id, 'visa_id' => $visa_id])->delete();
            //End Reservation

            //start UserItem
            $itemIds = Item::query()->where('itemable_id', $visa_id)->pluck('id');
            UserItem::query()->where('user_id', $user_id)->whereIn('item_id', $itemIds)->delete();
            // End UserItem
            UserStep::query()->where(['user_id' => $user_id, 'visa_id' => $visa_id])->delete();

            ApplyFamily::query()->where(['apply_id' => $apply_id])->delete();
            $apply->delete();

            return success_true(true,__("Delete Successfully"));
        }
        return success_true(['error'=>[__("Access Denied!")]]);
    }
}
