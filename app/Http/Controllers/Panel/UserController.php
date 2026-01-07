<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Pkg\VisapickHashController;
use App\Http\Requests\Panel\UserRequest;
use App\Models\User;
use App\Models\UserLoginToken;
use App\Models\UserMedia;
use Carbon\Carbon;
use DB;
use Google\Service\Directory\Users;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;


class UserController extends Controller
{
    protected $feature = 'users';

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     *
     * @return User|array|Application|Factory|View|Builder|Model|object
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->dataTable($request);
        } else {
            return view('panel.user.index');
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Application|Factory|View|Response
     */
    public function create()
    {
        return view('panel.user.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param UserRequest $request
     *
     * @return Application|\Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse|Response|\Illuminate\Routing\Redirector
     */
    public function store(UserRequest $request)
    {
        /** @var User $user */
        return checkBack("store");
        //        $user = User::create(MagicQuery(User::columns(), $request, collect(NULL)));
        //        $user->roles()->sync($request->roles);
        //        $user->permissions()->sync($request->permissions);
        //        $user->save();
        //        $user->assignIdentityDocumentsToUser();
        //        return checkBack("store");
    }

    /**
     * Display the specified resource.
     *
     * @param         $id
     * @param Request $request
     *
     * @return User|Builder|Model|object|void
     */
    public function show($id, Request $request)
    {
        $permissions = \auth()->user()->permissions->pluck('name')->toArray();
        $user = User::where(['id' => $id])->with(['country', 'state', 'city'])->first()
            ->makeHidden([
                             'api_token',
                             'email_verified_at',
                             'address',
                             'ticket_date',
                             'created_at',
                             'updated_at'
                         ]);

        if ($request->autoLoginClientApp == 'yes' && (auth()->user()->hasRole('superAdmin') || in_array('autoLoginClientApp', $permissions))) {
            //UserLoginToken::query()->where(['user_id' => $user->id])->delete();
            $hash = VisapickHashController::generateAuthHash($user->id);
            UserLoginToken::query()->insert([
                'user_id' => $user->id,
                'operator_id' => \auth()->id(),
                'token' => $hash,
                'expired_at' => Carbon::now()->addMinute()]);
            return redirect('https://app.visapickmap.com/#/auto_login?at='.$hash);
//            return redirect('http://localhost:61325/#/auto_login?at='.$hash);
            //return redirect('https://app.visapickmap.com?_at='.$hash);
        }
        if ($request->autoLoginClientAppV2 == 'yes' && (auth()->user()->hasRole('superAdmin') || in_array('autoLoginClientApp', $permissions))) {
            //UserLoginToken::query()->where(['user_id' => $user->id])->delete();
            $hash = VisapickHashController::generateAuthHash($user->id);
            UserLoginToken::query()->insert([
                'user_id' => $user->id,
                'operator_id' => \auth()->id(),
                'token' => $hash,
                'expired_at' => Carbon::now()->addMinute()]);
            return redirect('https://appv2.visapickmap.com/#/auto_login?at='.$hash);
//            return redirect('http://localhost:61325/#/auto_login?at='.$hash);
            //return redirect('https://app.visapickmap.com?_at='.$hash);
        }

        if ($request->autoLogin == 'yes' && auth()->user()->hasRole('superAdmin')) {
            Auth::logout();
            Auth::loginUsingId($user->id);
            return redirect('dashboard');
        }



        return success_true($user);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param $id
     *
     * @return Application|Factory|View
     */
    public function edit(User $user)
    {
        return view('panel.user.edit.form', ['user' => $user]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UserRequest $request
     * @param User $user
     *
     * @return Application|\Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse|Response|\Illuminate\Routing\Redirector
     */
    public function update(UserRequest $request, User $user)
    {
        /** @var User $user */
        $user->update(MagicQuery([
                                     'first_name',
                                     'last_name',
                                     'en_first_name',
                                     'en_last_name',
                                     'avatar',
                                     //            'timezone',
                                     //            'format_date',
                                     'mobile',
                                     //            'theme'
                                 ], $request, collect($user)));
        if ($request->has('roles') && auth()->user()->hasRole('superAdmin')) {
            $user->roles()->sync($request->roles);
            $user->permissions()->sync($request->permissions);
        }
        return checkBack("update");
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param User $user
     *
     * @return bool|Application|\Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function destroy(User $user)
    {
        $user->delete();
        return checkBack("destroy");
    }

    public function listJson(Request $request)
    {
        $users = User::get([
                               'id',
                               'first_name',
                               'last_name',
                               'en_first_name',
                               'en_last_name',
                               'national_code',
                               'avatar'
                           ]);
        return success_true($users);
    }


    public function dataTable($request)
    {
        //        return User::query()->where('id',2)->withSum('educations','user_medias')->first();
        $q = User::Filter($request);
        if (!empty($request->search['value'])) {
            $q = User::WhereLike($request->search['value']);
        }
        $total = $q->count();
        $limit = $request->has('limit') ? $request->get('limit') : $request->get("length", 10);
        $start = $request->has('start') ? $request->get('start') : (($request->get("page", 1) - 1) * $limit);

        $q->offset($start)->limit($limit)->withCount([
                                                         'userIdentityMedias' => function ($q) {
                                                             $q->where('status', 'pending');
                                                         },
                                                         'educations' => function ($q) {
                                                             $q->where('status', 'pending');
                                                         },
                                                         'educationsMedia' => function ($q) {
                                                             $q->where('user_medias.status', 'pending');
                                                         },
                                                         'workExperiences' => function ($q) {
                                                             $q->where('status', 'pending')->orWhere('user_draft_status', 'pending');
                                                         },
                                                         'workExperiencesMedia' => function ($q) {
                                                             $q->where('user_medias.status', 'pending');
                                                         },
                                                         'workExperiencesScenario' => function ($q) {
                                                             $q->where('status', 'pending')->orWhere('user_draft_status', 'pending');
                                                         },
                                                         'workExperiencesScenarioMedia' => function ($q) {
                                                             $q->where('user_medias.status', 'pending');
                                                         },
                                                         'languageCertificates' => function ($q) {
                                                             $q->where('status', 'pending');
                                                         },
                                                         'languageCertificatesMedia' => function ($q) {
                                                             $q->where('user_medias.status', 'pending');
                                                         },
                                                     ]);
        if ($request->user_identity_count == 'InformationPending') {
            $q->whereIn("auth_status", ['pending', 'edited']);
        } elseif ($request->user_identity_count == 'DocumentsPending') {
            $q->orderBy("user_identity_medias_count", 'DESC');
        } elseif ($request->educations_count == 'InformationPending') {
            $q->orderBy("educations_count", 'DESC');
        } elseif ($request->educations_count == 'DocumentsPending') {
            $q->orderBy("educations_media_count", 'DESC');
        } elseif ($request->primary_work_experiences_count == 'InformationPending') {
            $q->orderBy("work_experiences_count", 'DESC');
        } elseif ($request->final_work_experiences_count == 'InformationPending') {
            $q->orderBy("work_experiences_scenario_count", 'DESC');
        } elseif ($request->final_work_experiences_count == 'DocumentsPending') {
            $q->orderBy("work_experiences_scenario_media_count", 'DESC');
        } elseif ($request->language_certificates_count == 'InformationPending') {
            $q->orderBy("language_certificates_count", 'DESC');
        } elseif ($request->language_certificates_count == 'DocumentsPending') {
            $q->orderBy("language_certificates_media_count", 'DESC');
        } else {
            $q->orderBy("id", 'DESC');
        }
        $all = $q->with('applies')->get();
        //        return $all;
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                $data[] = [
                    'id' => ($key + 1),
                    'avatar' => $value->avatar_url,
                    'full_name' => $this->userButton($value->id, $value->full_name, 'edit'),
                    'email' => $value->email,
                    'roles' => $this->MakeRoleButton($value->roles),
                    'badge' => $this->makeCount($value),
                    'applies' => $this->makeApplies($value->applies),
                    'birth_date' => age($value->birth_date),
                    'gender' => __($value->gender),
                    'relation_state' => __('relation_state_' . $value->relation_state),
                    'created_at' => $value->show_created_at,
                    'action' => $this->makeButton($value->id, 'users', ['edit', 'destroy'])
                ];
            }
        }
        $draw = $request->has("draw") && !empty($request->draw) ? $request->draw : 10;
        return ['draw' => $draw, 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }


    public function makeCount($value)
    {
        $user_identity = ($value->auth_status == 'pending' || $value->auth_status == 'edited') ? 1 : 0;
        $all_badge = $user_identity + $value->user_identity_medias_count + $value->educations_count + $value->educations_media_count + $value->work_experiences_count + $value->work_experiences_scenario_count + $value->work_experiences_scenario_media_count + $value->language_certificates_count + $value->language_certificates_media_count;
        $result = [
            "badge" => $all_badge,
            "user_identity_count" => $user_identity,
            "user_identity_medias_count" => $value->user_identity_medias_count,
            "educations_count" => $value->educations_count,
            "educations_media_count" => $value->educations_media_count,
            "work_experiences_scenario_count" => $value->work_experiences_scenario_count,
            "work_experiences_scenario_media_count" => $value->work_experiences_scenario_media_count,
            "language_certificates_count" => $value->language_certificates_count,
            "language_certificates_media_count" => $value->language_certificates_media_count,
        ];
        return $result;
    }

    public function makeApplies($applies)
    {
        $links = '';
        foreach ($applies as $apply) {
            $links .= $this->applyButtonWithVisaName($apply);
        }
        return $links;
    }


    public function checkNationalCode(Request $request)
    {
        $check = User::query()->where(['national_code' => $request->national_code])->first();
        return success_true((bool)$check);
    }

    public function checkMobileNumber(Request $request)
    {
        $check = User::query()->where(['mobile' => $request->mobile])->first();
        return success_true((bool)$check);
    }
    public function checkEmailAddress(Request $request)
    {
        $check = User::query()->where(['email' => $request->email])->first();
        return success_true((bool)$check);
    }

}
