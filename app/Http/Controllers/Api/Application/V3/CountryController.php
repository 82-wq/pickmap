<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Http\Resources\Application\V3\CountryCollection;
use App\Models\Country;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;



class CountryController extends BaseController
{

    /**
     * @OA\Get(
     *     path="/api/v3/country",
     *     security={ {"sanctum": {} }},
     *     description="لیست کشور ها",
     *     tags={"main","all"},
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
     * @return CountryCollection
     */
    public function index(Request $request)
    {
        $countries = Country::query()->where('flag', 1)->select('id', 'name','phone')->orderBy('name')->get();
        return (new CountryCollection($countries))->withChild(false)->LangInfo($request->lang);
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
