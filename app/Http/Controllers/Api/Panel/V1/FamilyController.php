<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Constants\UserConstant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V1\FamilyDestroyRequest;
use App\Http\Requests\Api\Panel\V1\FamilyStoreRequest;
use App\Http\Resources\Panel\V1\UserWithApplyAndFamilyResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FamilyController extends Controller
{
    protected $feature = 'users';

    public function __construct()
    {
        $this->middleware('auth:sanctum')->only(['index', 'store', 'destroy']);
//        parent::__construct();
        $this->middleware(["permission:".$this->feature.".edit"])->only(['index', 'store', 'destroy']);
    }

    public function index(Request $request, $user_id)
    {
        $user = User::with([
            'applies',
            'father',
            'mother',
            'partner'
        ])->findOrFail($user_id);
        $user->children;
        return new UserWithApplyAndFamilyResource($user);
    }

    public function store(FamilyStoreRequest $familyStoreRequest, User $user)
    {
        $related_user = User::findOrFail($familyStoreRequest->related_user_id);
        $type = $familyStoreRequest->type;

        if (empty($user->gender) || empty($related_user->gender)) {
            return success_false([[__('Users must have gender')]]);
        }

        if (($type == 'partner' && !empty($user->partner_id)) || ($type == 'father' && !empty($user->father_id)) || ($type == 'mother' && !empty($user->mother_id))) {
            return success_false([[__('This relationship already exists')]]);
        }

        if (in_array($related_user->id,$user->getUserRelatedUserIds()->toArray())){
            return success_false([[__('This relationship already exists')]]);
        }

        switch ($type) {
            case 'partner':
                if ($user->gender == $related_user->gender) {
                    return success_false([[__('Partner gender must be different from user')]]);
                }
                break;
            case 'father':
                if ($related_user->gender == UserConstant::FEMALE) {
                    return success_false([[__('User gender is wrong')]]);
                }
                break;
            case 'mother':
                if ($related_user->gender == UserConstant::MALE) {
                    return success_false([[__('User gender is wrong')]]);
                }
                break;
            case 'child':
                if ($user->gender == UserConstant::MALE && !empty($related_user->father_id)) {
                    return success_false([[__('This user already have father')]]);
                }

                if ($user->gender == UserConstant::FEMALE && !empty($related_user->mother_id)) {
                    return success_false([[__('This user already have mother')]]);
                }
        }

        return $this->saveRelationShip($familyStoreRequest->type, $user, $related_user);

    }

    private function saveRelationShip($type, $user, $related_user): JsonResponse
    {
        switch ($type) {
            case 'partner':
                $user->update(['partner_id' => $related_user->id]);
                $related_user->update(['partner_id' => $user->id]);
                break;
            case 'mother':
                $user->update(['mother_id' => $related_user->id]);
                break;
            case 'father':
                $user->update(['father_id' => $related_user->id]);
                break;
            case 'child':
                if ($user->gender == UserConstant::MALE) {
                    $related_user->update(['father_id' => $user->id]);
                    if (!empty($user->partner)) {
                        $related_user->update(['mother_id' => $user->partner->id]);
                    }
                }
                else {
                    $related_user->update(['mother_id' => $user->id]);
                    if (!empty($user->partner)) {
                        $related_user->update(['father_id' => $user->partner->id]);
                    }
                }
                break;
        }
        return success_true(null,__('Relationship registered successfully'));
    }

    public function destroy(FamilyDestroyRequest $familyDestroyRequest, User $user)
    {
        $related_user = User::findOrFail($familyDestroyRequest->related_user_id);

        switch ($familyDestroyRequest->type) {
            case 'partner':
                $user->update(['partner_id' => null]);
                $related_user->update(['partner_id' => null]);
                break;
            case 'child':
                if ($user->gender == UserConstant::MALE) {
                    $related_user->update(['father_id' => null]);
                }
                elseif ($user->gender == UserConstant::FEMALE) {
                    $related_user->update(['mother_id' => null]);
                }
                break;
            case 'father':
                $user->update(['father_id' => null]);
                break;
            case 'mother':
                $user->update(['mother_id' => null]);
                break;
        }

        return success_true(null,__('Relationship deleted successfully'));
    }

}
