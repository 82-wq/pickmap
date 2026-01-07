<?php

namespace App\Http\Controllers\Api\MicroService;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Morilog\Jalali\Jalalian;

class ConvertDateController extends Controller
{
    /***
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     * @OA\Get(
     *     path="/api/micro-service/convert-jalali-to-miladi",
     *     summary="Convert Date Jajali To Miladi",
     *     tags={"ConvertDate","JalaliToMiladi"},
     *     @OA\Parameter(
     *          name="date",
     *          description="date => Y/m/d => 1403/02/07",
     *          example=1403/02/07,
     *          in="query",
     *          required=true,
     *          @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="get bells list",
     *         @OA\JsonContent()
     *     )  ,
     * )
     */
    function JalaliToMiladi(Request $request)
    {
        $date = (string)$request->get('date');
        $result = Jalalian::fromFormat('Y-m-d', $date)->toCarbon()->format('Y/m/d');
        return success_true($result);
    }

    /***
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     * @OA\Get(
     *     path="/api/micro-service/convert-miladi-to-jalali",
     *     summary="Convert Date Miladi To Jajali",
     *     tags={"ConvertDate","MiladiToJalali"},
     *     @OA\Parameter(
     *          name="date",
     *          description="date => Y/m/d => 2024/02/07",
     *          example=2024/02/07,
     *          in="query",
     *          required=true,
     *          @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="get bells list",
     *         @OA\JsonContent()
     *     )  ,
     * )
     */
    function MiladiToJalali(Request $request)
    {
        $date = $request->get('date');
        $result = Jalalian::forge(strtotime($date))->format('Y/m/d');
        return success_true($result);
    }
}
