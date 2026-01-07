<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Http\Requests\Api\Application\V3\Contactus\IndexRequest;
use App\Http\Requests\Api\Application\V3\Contactus\StoreRequest;
use App\Models\Contactus;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;

class ContactusController extends BaseController
{

    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index(IndexRequest $request)
    {
        $contact = Contactus::where([
            'apply_id' => $request->apply_id,
            'status'   => 'New'
        ])->whereIn('contact_with', ['lawyer', 'consultant', 'finance'])->get();
        $consultant = $contact->where('contact_with', 'consultant')->count() == 0 ? FALSE : TRUE;
        $result = $this->makeCallResult($consultant);
        return success_true($result);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     *
     * @return Response
     */
    public function store(StoreRequest $request)
    {
        Contactus::firstOrCreate([
            'user_id'      => Auth::Id(),
            'apply_id'     => $request->apply_id,
            'visa_id'      => $request->visa_id,
            'contact_with' => $request->contact_with,
            'status'       => 'New'
        ], ['context' => $request->context]);
        $result = $this->makeCallResult(true);
        return success_true($result,__("Your call request has been successfully registered and you will be contacted after review"));
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     *
     * @return Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int     $id
     *
     * @return Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     *
     * @return Response
     */
    public function destroy($id)
    {
        //
    }


    public function makeCallResult($consultant=false,$lawyer=false,$finance=false)
    {
        $result = [
            'call_with_consultant' => $consultant,
            //'call_with_lawyer'     => $lawyer,
            //'call_with_finance'    => $finance,
        ];
        return $result;
    }
}
