<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Constants\RoleConstant;
use App\Constants\UserConstant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V1\FormEightyRequest;
use App\Http\Requests\Api\Panel\V1\UserIndexRequest;
use App\Http\Requests\Api\Panel\V1\UserStoreRequest;
use App\Http\Requests\Api\Panel\V1\UserUpdateRequest;
use App\Http\Resources\Panel\V1\FormEightyResource;
use App\Http\Resources\Panel\V1\UserResource;
use App\Http\Resources\Panel\V1\UserSimpleCollection;
use App\Http\Resources\Panel\V1\UserSimpleResource;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use function Clue\StreamFilter\fun;


class UserController extends Controller
{

    protected $feature = 'users';

    public function __construct()
    {
        $this->middleware('auth:sanctum')->only(['show', 'store', 'index', 'update', 'permissions', 'operatorlist','formEighty']);
        parent::__construct();
    }

    public function index(UserIndexRequest $userIndexRequest)
    {
        if (empty($userIndexRequest->type) || empty($userIndexRequest->main_user_id)) {
            $q = User::query();
            if (!empty($userIndexRequest->keyword)) {
                $q = User::WhereLike($userIndexRequest->keyword, ['national_code']);
            }
            return (new UserSimpleCollection($q->get()));
        }
        else {
            if (($userIndexRequest->type == 'partner' && !empty($main_user->partner_id)) || ($userIndexRequest->type == 'father' && !empty($main_user->father_id)) || ($userIndexRequest->type == 'mother' && !empty($main_user->mother_id))) {
                return success_false([[__('This relationship already exists')]]);
            }

            $main_user = User::where('id', $userIndexRequest->main_user_id)->with([
                'partner',
                'mother',
                'father'
            ])->first();

            $q = User::query();
            if (!empty($userIndexRequest->keyword)) {
                $q = User::WhereLike($userIndexRequest->keyword, ['national_code']);
            }

            $gender = null;
            switch ($userIndexRequest->type) {
                case 'partner':
                    if ($main_user->gender == UserConstant::MALE) {
                        $gender = UserConstant::FEMALE;
                    }
                    elseif ($main_user->gender == UserConstant::FEMALE) {
                        $gender = UserConstant::MALE;
                    }
                    break;
                case 'father':
                    $gender = UserConstant::MALE;
                    break;
                case 'mother':
                    $gender = UserConstant::FEMALE;
                    break;
            }
            if (!empty($gender)) {
                $q->where(function ($query) use ($gender) {
                    $query->where('gender', $gender)->orWhereNull('gender');
                });
            }

            $ids = $main_user->getUserRelatedUserIds();
            $q->whereNotIn('id', $ids);
            return (new UserSimpleCollection($q->get()))->setMainUser($main_user);
        }

    }


    public function store(UserStoreRequest $request)
    {
        $request->merge(['mobile_verified_at'=>Carbon::now(),
                         'type'=>UserConstant::TYPE_USER,
                         'register_from' => UserConstant::RegisterFromPanel]);
        $user = User::create(MagicQuery([
            'first_name',
            'last_name',
            'en_first_name',
            'en_last_name',
            'national_code',
            'gender',
            'email',
            'country_code',
            'mobile',
            'mobile_verified_at',
            'type',
            'register_from',
        ], $request, collect()));

        $user->assignIdentityDocumentsToUser();

        $user->refresh();

        return new UserResource($user);
    }

    public function show(User $user)
    {
//        return success_true([
//            'user' => new \App\Http\Resources\Panel\V3\UserResource($user),
//            'auth_status' => UserConstant::STATUS_OF_AUTH,
//                            ]);
        return success_true([
            'user'  => new UserResource($user->loadCount(['userChanges', 'australianFamilies'])->load([
                'userMilitary' => function($q){
                    return $q->with(['userMedias','userMediasArchive']);
                },
                'userMedias' => function ($query) {
                    return $query->whereNull('apply_id');
                },
                'userMediasArchive' => function ($query) {
                    return $query->whereNull('apply_id')->orderBy('id','DESC');
                }
            ])),
            'auth_status' => UserConstant::STATUS_OF_AUTH
        ]);
    }

    public function update(UserUpdateRequest $userUpdateRequest, User $user)
    {
        if ($userUpdateRequest->auth_status == UserConstant::STATUS_AUTH_ACCEPTED) {
            $userUpdateRequest->request->add([
                'system_note' => null
            ]);
        }

        if ($userUpdateRequest->auth_status != UserConstant::STATUS_AUTH_REJECTED) {
            $userUpdateRequest->request->add([
                'client_note' => null
            ]);
        }
        $user->update(MagicQuery(User::columns(), $userUpdateRequest, collect($user->makeVisible(['password','uph']))));
        $user->refresh();
        return new UserResource($user);
    }

    public function formEighty(FormEightyRequest $request)
    {
        $user  = User::query()
            ->with(['citizenship','workExperiencesScenario','userChanges'])
            ->find($request->user_id) ;

        $user->getUserOrUserFamilyByRequest($request);

        return new FormEightyResource($user);
    }

    public function permissions()
    {
        $isSuperAdmin = false;
        $permissions = [];
        if (in_array('superAdmin', auth()->user()->roles->pluck('name')->toArray())) {
            $isSuperAdmin = true;
        }
        else {
            $permissions = auth()->user()->getAllPermissions()->pluck('name');
        }
        return [
            'is_super_admin' => $isSuperAdmin,
            'permissions'    => $permissions
        ];
    }

    public function operatorlist(Request $request) {
        // check user roles are operators
        $userRoles = auth()->user()->roles->pluck('name')->toArray();
//        if(!count(array_intersect($userRoles, RoleConstant::OPERATORS_ROLES))) {
//            return response()->json(['error' => 'Not authorized.'],403);
//        }

        $request->merge(['guard' => 'operators']);
        $q = User::Filter($request);
        if (!empty($request->search)) {
            $q = User::WhereLike($request->search);
        }

        $users = $q->limit(20)->get();
        return UserSimpleResource::collection($users);
    }

}
