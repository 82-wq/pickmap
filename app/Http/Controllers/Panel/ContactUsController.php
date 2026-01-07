<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\CountactusRequest;
use App\Models\Contactus;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Redirector;


class ContactUsController extends Controller
{
    protected $feature = 'contactus';


    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     *
     * @return array|Application|Factory|View
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->dataTable($request);
        }
        else {
            return view('panel.contactUs.index');
        }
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
     * @param CountactusRequest $request
     *
     * @return RedirectResponse
     */
    public function store(CountactusRequest $request)
    {
        Contactus::create(MagicQuery(Contactus::columns(), $request, collect(null)))->save();
        return checkBack("store");
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     *
     * @return JsonResponse
     */
    public function show($id)
    {
        $contactus = Contactus::where(['id' => $id])->with(['apply', 'user', 'visa'])->first();
        return success_true($contactus);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     *
     * @return Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request   $request
     * @param Contactus $contactus
     *
     * @return Application|JsonResponse|RedirectResponse|Response|Redirector
     */
    public function update(Request $request, $id)
    {
        $contactus = Contactus::where(['id'=> $id])->first();
        $contactus->update($request->only(['status', 'contact_result']));
        return checkBack("update");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Contactus $contactus
     *
     * @return Application|JsonResponse|RedirectResponse|Redirector|int
     */
    public function destroy(Contactus $contactus)
    {
        $contactus->delete();
        return checkBack("destroy");
    }


    /**
     * @param $request
     *
     * @return array
     */
    public function dataTable($request)
    {
        $q = Contactus::Filter($request);
        $a = collect(AjaxParam($request));
        if (!empty($request->search['value'])) {
            $q = Contactus::WhereLike($request->search['value']);
        }
        $total = $q->count();
        $all = $q->offset($a['start'])->limit($a['limit'])->orderBy($a['order'], $a['dir'])->get();
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                $data[] = [
                    'id'              => ($key + 1),
                    'user_id'         => $this->applyButton($value, $value->user->full_name),
                    'visa_id'         => $this->visaButton($value->visa->id, $value->visa->full_en_name),
                    'contact_with'    => $value->show_contact_with,
                    'context'         => $this->makeTooltip($value->context, 30) ,
                    'status'          => $this->makeSpan($value->status),
                    'show_created_at' => $value->show_created_at,
                    'action'          => $this->showModalButton($value->id, 'showContactUsModal', 'contactus.show'),
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }

}
