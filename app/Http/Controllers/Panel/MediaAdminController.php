<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\UpdateMediaRequest;
use App\Models\Media;
use Illuminate\Support\Facades\Storage;


class MediaAdminController extends Controller
{

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateMediaRequest $request
     * @param int           $id
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateMediaRequest $request, $id)
    {
        $media = Media::where('id' , $id)->with('document')->first();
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
            $url = $request->file('document_file')->store('uploads/document', ['disk' => 'uploads']);
            $media->update(['path' => $url, 'status' => 'pendding']);
            return success_true(['url' => $media->url, 'status' => $media->status], __("File uploaded successfully"));
        }
    }
}
