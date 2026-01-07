<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Models\Apply;
use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\Application\V3\NoteCollection;
use App\Http\Resources\Application\V3\NoteGroupCollection;
use App\Http\Requests\Api\Application\V3\Note\IndexRequest;
use App\Http\Requests\Api\Application\V3\Note\StoreRequest;
use App\Http\Requests\Api\Application\V3\Note\UpdateRequest;
use App\Http\Requests\Api\Application\V3\Note\DeleteRequest;
use Illuminate\Routing\Controller as BaseController;



class NoteController extends BaseController
{

    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    /**
     * @OA\Get(
     *     path="/api/v3/note",
     *     security={ {"sanctum": {} }}, 
     *     summary="get note list of apply",
     *     tags={"note","all"},
     *     @OA\Parameter(
     *       name="apply_id",
     *       description="apply id",
     *       example=2,
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="get note list"
     *     )  ,
     *     @OA\Response(
     *         response=422,
     *         description="دسترسی ندارید"
     *     )  
     * )
     *
     * @return NoteCollection|NoteGroupCollection
     */
    public function index(IndexRequest $request)
    {
        $q = Note::where(['user_id'=>Auth::id()])->whereNotNull('apply_id');
        if (!empty($request->apply_id)){
            $notes = $q->where(['apply_id'=>$request->apply_id])->orderBy('id','desc')->get();
            return new NoteCollection($notes);
        }else{
            $apply = Apply::where('user_id',Auth::id())
                ->withCount('notes')
                ->withCount(['notes as notes_count_seen' => function($q) {
                    $q->where('is_seen', 0);
                }])
                ->get();
            return new NoteGroupCollection($apply);
        }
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
//        Note::create($request->merge(['user_id'=>auth()->id()])->except(['lang']));
//        return success_true(NULL, __("Note Save Successfully"));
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
     * @OA\Patch(
     *     path="/api/v3/note/{note_id}",
     *     description="just update 'is_seen' by note_id",
     *     security={ {"sanctum": {} }}, 
     *     summary="just update is_seen by note_id",
     *     tags={"note","all"},
     *     @OA\Parameter(
     *       name="note_id",
     *       description="note id",
     *       example=139,
     *       in="path",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="is_seen is updated to 1 from 0",
     *         @OA\JsonContent()
     *     )  ,
     *     @OA\Response(
     *         response=422,
     *         description="دسترسی ندارید",
     *         @OA\JsonContent()
     *     )  
     * )
     *
     *
     * @param Request $request
     * @param int     $id
     *
     * @return Response
     */
    public function update(UpdateRequest $request, $id)
    {
        Note::where(['user_id' => Auth::Id(), 'id' => $id])->update(['is_seen' => 1]);
        return success_true(NULL, __("Note Update Successfully"));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     *
     * @return Response
     */
    public function destroy(DeleteRequest $request)
    {
//        Note::where(['user_id' => Auth::Id(), 'id' => $request->id])->delete();
//        return success_true(NULL, __("Note Delete Successfully"));
    }

}
