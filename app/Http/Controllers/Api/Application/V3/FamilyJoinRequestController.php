<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Constants\FamilyConstant;
use App\Constants\UserConstant;
use App\Http\Requests\Api\Application\V3\FamilyJoinRequest\StoreRequest;
use App\Models\FamilyJoinRequest;
use App\Models\User;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;


class FamilyJoinRequestController extends BaseController
{


    public function __construct()
    {
        $this->middleware('auth:sanctum')->only(['store']);
    }

    public function store(StoreRequest $storeRequest)
    {
        $user = User::query()->where('id', Auth::id())->first();
        $related_user = User::query()->where('national_code', $storeRequest->national_code)->first();

        if(empty($related_user) && (empty($storeRequest->first_name) || empty($storeRequest->last_name) || empty($storeRequest->gender))){
            return success_true([
                'exists' => false
            ]);
        }

        if (empty($related_user)) {
            $storeRequest->validate([
                'first_name' => 'required',
                'last_name'  => 'required',
                'gender'     => ['required', UserConstant::GENDER_FOR_VALIDATION]
            ]);
            if (!$this->canAddRelation($storeRequest->relation_type, $user->gender, $storeRequest->gender)) {
                return success_false(__('User gender is wrong'));
            }
            $storeRequest->request->add([
                'type' => 'new'
            ]);
            FamilyJoinRequest::query()->create(MagicQuery(FamilyJoinRequest::columns(), $storeRequest, collect([])));
            return success_true(null,__('Request Registered successfully'));
        }
        else {
            if (!$this->canAddRelation($storeRequest->relation_type, $user->gender, $related_user->gender)) {
                return success_false(__('User gender is wrong'));
            }
            else {
                $storeRequest->request->add([
                    'type' => 'exists',
                    'related_user_id' => $related_user->id
                ]);
                FamilyJoinRequest::query()->create(MagicQuery([
                    'user_id',
                    'related_user_id',
                    'relation_type',
                    'status',
                    'national_code',
                    'type'
                ], $storeRequest, collect([])));
                return success_true(null,__('Request Registered successfully'));
            }
        }
    }

    private function canAddRelation($type, $userGender, $relatedUserGender): bool
    {
        switch ($type) {
            case FamilyConstant::PARTNER:
                return $userGender != $relatedUserGender;
            case FamilyConstant::FATHER:
                return $relatedUserGender == UserConstant::MALE;
            case FamilyConstant::MOTHER:
                return $relatedUserGender == UserConstant::FEMALE;
            case FamilyConstant::CHILD:
                return true;
            default:
                return false;
        }
    }

}
