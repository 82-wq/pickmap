<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\ApplyRequest;
use App\Models\User;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Redirector;

class FamiliesController extends Controller
{

    protected $feature = 'applies';


    /**
     * @param Request $request
     *
     * @return array|Factory|View
     */
    public function index(Request $request)
    {

    }


    /**
     * @return Factory|View
     */
    public function create()
    {
    }


    /**
     * @param ApplyRequest $request
     *
     * @return JsonResponse|RedirectResponse|Redirector
     */
    public function store(ApplyRequest $request)
    {

    }

    /**
     * Display the specified resource.
     *
     * @param int     $id
     *
     * @param Request $request
     *
     * @return Factory|Application|View
     */
    public function show($id, Request $request)
    {

        $user = User::where('id', $id)->with([
            'applies',
            'father',
            'mother',
            'partner',
            'children'
        ])->first();
        if($request->get('json')) return $user;
        return view('panel.family.form',['user'=>$user]);

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     *
     * @return Application|Factory|View|Response
     */
    public function edit($id,Request $request)
    {
        $user = User::where('id', $id)->with([
            'applies',
            'father',
            'mother',
            'partner',
            'children',
            'educations',
            'workExperiences',
            'languageCertificates',
        ])->first();
        if($request->get('json')) return $user;
        return view('panel.family.familyContent',['user'=>$user]);

    }

    /**
     * Update the specified resource in storage.
     *
     * @param ApplyRequest $request
     * @param Apply        $apply
     *
     * @return JsonResponse|RedirectResponse|Redirector
     */
    public function update(ApplyRequest $request, $id)
    {

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Apply $apply
     *
     * @return int
     */
    public function destroy(Apply $apply)
    {

    }


    public function listJson(Request $request)
    {
//        $users = User::get(['id','first_name','last_name','en_first_name','en_last_name','national_code']);
//        return success_true($users);
    }

    public function infoJson(Request $request)
    {
    }

    public function report(Request $request)
    {
    }

    public function dataTable($request)
    {

    }

}
