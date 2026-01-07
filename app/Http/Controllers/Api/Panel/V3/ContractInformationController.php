<?php

namespace App\Http\Controllers\Api\Panel\V3;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V3\Apply\StoreRequest;
use App\Http\Resources\Panel\V3\ApplyResource;
use App\Http\Resources\Panel\V3\UserResource;
use App\Models\Apply;
use App\Models\User;
use App\Models\UserMedia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class ContractInformationController extends Controller
{

    protected $feature = 'applies';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function index(Request $request)
    {
        $apply = Apply::query()->where(['id'=>$request->get('apply_id')])->firstOrFail();


        // قرارداد با ویزاپیک
        $mediaDocumentID = findDocumentIDForContract($apply->visa_id);
        $ContractMedia = null;
        if($mediaDocumentID){
            $ContractMedia = UserMedia::where(['apply_id' => $apply->id,'document_id' => $mediaDocumentID])->with(['document'])->first();
            if(!$ContractMedia){
                $ContractMedia = UserMedia::insertGetId(
                    [
                        'document_id' => $mediaDocumentID,
                        'mediaable_type' => 'App\Models\User',
                        'mediaable_id' => $apply->user_id,
                        'apply_id' => $apply->id,
                    ]
                );
                $ContractMedia = UserMedia::where(['id' => $ContractMedia])->with(['document'])->first();
            }
        }



        $mediaDocumentIDRenewal = findDocumentIDForContractRenewal($apply->visa_id);
        if($request->has('create_contract_renewal')){
            // تمدید قرارداد
            if($mediaDocumentIDRenewal){
                $ContractRenewalMedia = UserMedia::where(['apply_id' => $apply->id,'document_id' => $mediaDocumentIDRenewal])->with(['document'])->first();
                if(!$ContractRenewalMedia){
                    $ContractRenewalMedia = UserMedia::insertGetId(
                        [
                            'document_id' => $mediaDocumentIDRenewal,
                            'mediaable_type' => 'App\Models\User',
                            'mediaable_id' => $apply->user_id,
                            'apply_id' => $apply->id,
                        ]
                    );
                    $ContractRenewalMedia = UserMedia::where(['id' => $ContractRenewalMedia])->with(['document'])->first();
                }
            }
        }else{
            if($mediaDocumentIDRenewal) {
                $ContractRenewalMedia = UserMedia::where(
                    ['apply_id' => $apply->id, 'document_id' => $mediaDocumentIDRenewal])
                    ->with(['document'])->first();
                if(!$ContractRenewalMedia){
                    $ContractRenewalMedia = ['document' => ['name' => 'create_contract_renewal','full_name' => 'تمدید قرارداد'],'is_exsist' => false];
                }
            }
        }


        $mediaDocumentIDChangeContractPackage = findDocumentIDForChangeContractPackage($apply->visa_id);
        if($request->has('create_change_contract_package')) {
            if ($mediaDocumentIDChangeContractPackage) {
                $ContractChangePackageMedia = UserMedia::where(['apply_id' => $apply->id, 'document_id' => $mediaDocumentIDChangeContractPackage])->with(['document'])->first();
                if (!$ContractChangePackageMedia) {
                    $ContractChangePackageMedia = UserMedia::insertGetId(
                        [
                            'document_id' => $mediaDocumentIDChangeContractPackage,
                            'mediaable_type' => 'App\Models\User',
                            'mediaable_id' => $apply->user_id,
                            'apply_id' => $apply->id,
                        ]
                    );
                    $ContractChangePackageMedia = UserMedia::where(['id' => $ContractChangePackageMedia])->with(['document'])->first();
                }
            }
        }else{
            if ($mediaDocumentIDChangeContractPackage) {
                $ContractChangePackageMedia = UserMedia::where(['apply_id' => $apply->id, 'document_id' => $mediaDocumentIDChangeContractPackage])->with(['document'])->first();
                if(!$ContractChangePackageMedia){
                    $ContractChangePackageMedia = ['document' => ['name' => 'create_change_contract_package','full_name' => 'تغییر پکیج'],'is_exsist' => false];
                }
            }
        }


        $mediaDocumentIDChangeContract = findDocumentIDForChangeContract($apply->visa_id);
        if($request->has('create_change_contract')) {
            if ($mediaDocumentIDChangeContract) {
                $ContractChangeMedia = UserMedia::where(['apply_id' => $apply->id, 'document_id' => $mediaDocumentIDChangeContract])->with(['document'])->first();
                if (!$ContractChangeMedia) {
                    $ContractChangeMedia = UserMedia::insertGetId(
                        [
                            'document_id' => $mediaDocumentIDChangeContract,
                            'mediaable_type' => 'App\Models\User',
                            'mediaable_id' => $apply->user_id,
                            'apply_id' => $apply->id,
                        ]
                    );
                    $ContractChangeMedia = UserMedia::where(['id' => $ContractChangeMedia])->with(['document'])->first();
                }
            }
        }else{
            if ($mediaDocumentIDChangeContract) {
                $ContractChangeMedia = UserMedia::where(['apply_id' => $apply->id, 'document_id' => $mediaDocumentIDChangeContract])->with(['document'])->first();
                if(!$ContractChangeMedia){
                    $ContractChangeMedia = ['document' => ['name' => 'create_change_contract','full_name' => 'تغییر قرارداد'],'is_exsist' => false];
                }
            }
        }


        $return = [
            'contract_package_id'=> $apply->contract_package_id,
            'contract_start_date'=> $apply->show_contract_start_date,
            'contract_end_date'=> $apply->show_contract_end_date,
            'contract_status'=> $apply->contract_status,
            'contract_media' => $ContractMedia,
           // 'contract_renewal_media' => $ContractRenewalMedia,
           // 'contract_change_package_media' => $ContractChangePackageMedia,
            //'contract_change_media' => $ContractChangeMedia,
            'document_id' => $mediaDocumentID,
            'attached_document' => [
                $ContractRenewalMedia,
                $ContractChangePackageMedia,
                $ContractChangeMedia,
            ],
        ];
        return success_true($return);
    }

}
