<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Http\Resources\Application\V3\StateCollection;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

class StateController extends BaseController
{

    /**
     * @OA\Get(
     *     path="/api/v3/country/{country_id}/state",
     *     security={ {"sanctum": {} }},
     *     description="لیست شهر ها",
     *     tags={"main","all"},
     *     @OA\Parameter(
     *       name="country_id",
     *       description="valid country_id ",
     *       example=50,
     *       in="path",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="get response",
     *         @OA\JsonContent()
     *     )  ,
     *     @OA\Response(
     *         response=422,
     *         description="دسترسی ندارید"
     *     )
     * )
     *
     * @return StateCollection
     */
    public function index($country_id,Request $request)
    {
        $states = State::query()
            ->where(['country_id'=>$country_id,'flag' => 1])->select('id', 'name')->orderBy('name')->get();
        return (new StateCollection($states))->withChild(false)->LangInfo($request->lang);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     *
     * @return void
     */
    public function store(Request $request)
    {
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     *
     * @return void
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
     * @return void
     */
    public function update(Request $request, $id)
    {
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Request $request
     *
     * @return void
     */
    public function destroy(Request $request)
    {
    }

}
