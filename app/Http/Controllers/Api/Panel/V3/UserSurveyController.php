<?php

namespace App\Http\Controllers\Api\Panel\V3;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V3\Survey\StoreRequest;
use App\Http\Requests\Api\Panel\V3\Survey\UpdateRequest;
use App\Http\Resources\Panel\V3\ApplySurveyResource;
use App\Http\Resources\Panel\V3\SurveyResource;
use App\Models\ApplySurvey;
use App\Models\Survey;
use Carbon\Carbon;
use Illuminate\Http\Request;

class UserSurveyController extends Controller
{
    protected $feature = 'apply-survey';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function index(Request $request)
    {
        $list = ApplySurvey::Filter($request);
        $list = $list->paginate($request->get('limit', 10));
        return ApplySurveyResource::collection($list);
    }

    /**
     * parameters:
     * id = int => apply_survey.id
     **/
    public function show($id)
    {
        $item = ApplySurvey::query()->where(['id'=>$id])->with(['applySurveyResult'])->firstOrFail();
        return success_true(new ApplySurveyResource($item));
    }
}
