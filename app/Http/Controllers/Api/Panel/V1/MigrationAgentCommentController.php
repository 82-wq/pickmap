<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V1\BusinessStartOperating\BusinessStartOperatingStoreRequest;
use App\Http\Requests\Api\Panel\V1\BusinessStartOperating\BusinessStartOperatingUpdateRequest;
use App\Http\Requests\Api\Panel\V1\MigrationAgentComment\MigrationAgentCommentStoreRequest;
use App\Http\Requests\Api\Panel\V1\MigrationAgentComment\MigrationAgentCommentUpdateRequest;
use App\Http\Resources\Panel\V1\BusinessStartOperatingResource;
use App\Http\Resources\Panel\V1\MigrationAgentCommentResource;
use App\Models\Address;
use App\Models\BusinessStartOperating;
use App\Models\MigrationAgentComment;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class MigrationAgentCommentController extends Controller
{
    protected $feature = 'migration-agent-comment';

    public function __construct()
    {
//        $this->middleware('auth:sanctum');
//        parent::__construct();
    }


    public function index(Request $request)
    {
        $data = MigrationAgentComment::Filter($request);
        $data = $data->orderBy('id','DESC');
        if($request->has('list') && $request->get('list') == 1){
            $data = $data->get();
        }else{
            $data = $data->paginate($request->get('limit',10));
        }
        return MigrationAgentCommentResource::collection($data);
    }

    /**
     * Display the specified resource.
     *
     * @param int|null $id
     *
     * @return Address|Model|object|null
     */
    public function show(int $id,Request $request)
    {
        $data = MigrationAgentComment::query()->where(['id'=>$id])->firstOrFail();
        return success_true(new MigrationAgentCommentResource($data));
    }


    public function store(MigrationAgentCommentStoreRequest $request)
    {
        $data = MigrationAgentComment::create(MagicQuery(MigrationAgentComment::columns(), collect($request->validated()), collect([])));
        $data->refresh();
        return success_true(new MigrationAgentCommentResource($data),__('created successfully'));
    }

    public function update(int $id, MigrationAgentCommentUpdateRequest $request)
    {
        $data = MigrationAgentComment::query()->where(['id'=>$id])->firstOrFail();
        $data->update(MagicQuery(MigrationAgentComment::columns(), collect($request->validated()), collect([$request])));
        $data->refresh();
        return success_true(new MigrationAgentCommentResource($data));
    }

    public function destroy(int $id,Request $request)
    {
        $delete = MigrationAgentComment::query()->where(['id'=>$id])->first()->delete();
        return success_true($delete,__("Delete successfully"));
    }


}
