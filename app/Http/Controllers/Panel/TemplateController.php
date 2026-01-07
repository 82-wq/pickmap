<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\GroupRequest;
use App\Models\Country;
use App\Models\Group;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Redirector;

class TemplateController extends Controller
{
    protected $feature = 'templates';

    /**
     * Display a listing of the resource.
     *
     * @return array
     */
    public function index(Request $request)
    {
        return view('panel.template.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return Application|JsonResponse|RedirectResponse|Response|Redirector
     */
    public function store(GroupRequest $request)
    {

    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show($id)
    {
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {

    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int                      $id
     * @return Application|JsonResponse|RedirectResponse|Response|Redirector
     */
    public function update(GroupRequest $request, $id)
    {

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return Application|JsonResponse|RedirectResponse|Response|Redirector
     */
    public function destroy($id)
    {
    }

    public function listJson(Request $request)
    {

    }


    public function infoJson(Request $request)
    {

    }

    /**
     * @param $request
     *
     * @return array
     */
    public function dataTable($request)
    {
    }

}
