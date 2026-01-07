<?php


namespace App\Http\Controllers\Pkg;

use App\Http\Controllers\Controller;
use App\Models\User;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Support\Facades\Validator;

class UploadFileController extends Controller
{

    public static function upload($file)
    {
        if (empty($file)) return null;

        // Validate the file
        $validator = Validator::make(['file' => $file], [
            'file' => 'required|file|max:20480|mimes:pdf,png,jpeg,jpg,doc,mp3,ogg,docx,doc,xlsx,mp4', // Validate for 20MB, PDF, and image types
        ]);

        // Check if validation failed
        if ($validator->fails()) return null;


        // Proceed with upload if validation passes
        $size = $file->getSize(); // Get file size
        $name = $file->getClientOriginalName();; // Get file name
        $type = $file->getClientOriginalExtension(); // Correct method to get MIME type
        $format = (new UploadFileController)->FindFormat($type); // Correct method to get MIME type
//        $randomName = \Str::random(50) . \Str::random(50) . rand(1,99999999).  \Str::random(100) . '.' . $format;
        // Store the file
        $url = $file->store('uploads/' . date('Ym'), ['disk' => 'uploads']);
//        $url = $file->storeAs('uploads/'.date('Ym'),$randomName, ['disk' => 'private']);

        return [
            'url' => $url,
            'size' => $size,
            'type' => $type,
            'format' => $format,
            'name' => $name,
        ];
    }


    private function FindFormat($format)
    {
        if ($format == 'pdf') {
            $format = 'pdf';
        } else if ($format == 'jpg' || $format == 'png' || $format == 'jpeg') {
            $format = 'image';
        } else if ($format == 'mp4' || $format == 'avi' || $format == 'wav' || $format == 'mpeg') {
            $format = 'video';
        } else if ($format == 'mp3' || $format == 'MP3' || $format == 'ogg') {
            $format = 'audio';
        } else{
            $format = 'doc';
        }
        return $format;
    }

}
