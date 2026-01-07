<?php

namespace App\Http\Controllers\Api\Application\V3;

use Illuminate\Routing\Controller as BaseController;

class FAQController extends BaseController
{

    /**
     * @OA\Get(
     *     path="/api/v3/faq",
     *     security={ {"sanctum": {} }}, 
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
     */
    public function index()
    {
        return view('App.faq');
    }
    public function index_en()
    {
        return view('App.faq_en');
    }
}
