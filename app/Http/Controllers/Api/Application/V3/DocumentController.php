<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Http\Requests\Api\Application\V3\Document\DeleteRequest;
use App\Http\Requests\Api\Application\V3\Document\IndexRequest;
use App\Http\Requests\Api\Application\V3\Document\UpdateRequest;
use App\Http\Resources\Application\V3\DocumentCategoryCollection;
use App\Models\Category;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;


class DocumentController extends BaseController
{

    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    /**
     * Display a listing of the resource.
     *
     * @param IndexRequest $request
     *
     * @return DocumentCategoryCollection
     */
    public function index(IndexRequest $request)
    {
        $user_id = Auth::id();
        $apply_id = $request->apply_id;
        $category = Category::where('model_name', 'documents')->with([
            'documents' => function ($q1) use ($apply_id, $user_id) {
                $q1->with([
                    'media' => function ($q2) use ($apply_id, $user_id) {
                        $q2->where('user_id', $user_id)->where('apply_id', $apply_id);
                    }
                ]);
            }
        ])->get();
        return new DocumentCategoryCollection($category);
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
     * @param UpdateRequest $request
     * @param int           $id
     *
     * @return Response
     */
    public function update(UpdateRequest $request, $id)
    {
        $media = Media::where(['user_id' => Auth::id(), 'id' => $id])->with('document')->first();
        $size = $request->file('document_file')->getSize();
        $extension = $request->file('document_file')->extension();
        if ($size > $media->document->max_size) {
            return success_false(['document_file' => [__("File size is invalid")]], "The given data was invalid.");
        }
        elseif ($media->document->mimes != $extension) {
            return success_false(['document_file' => [__("File extension is invalid")]], "The given data was invalid.");
        }
        else {
            if (!empty($media->path) && $request->hasFile('document_file')) {
                Storage::disk('uploads')->delete($media->path);
            }
            $url = $request->file('document_file')->store('uploads/'.date("Ym"), ['disk' => 'uploads']);
            $media->update(['path' => $url, 'status' => 'pendding']);
            return success_true(['url' => $media->url, 'status' => $media->status], __("File uploaded successfully"));
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DeleteRequest $request
     *
     * @return void
     */
    public function destroy(DeleteRequest $request)
    {
    }

}
