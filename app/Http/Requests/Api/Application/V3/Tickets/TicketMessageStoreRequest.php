<?php

namespace App\Http\Requests\Api\Application\V3\Tickets;


use App\Constants\TicketConstant;
use App\Models\TicketMessageFile;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\File;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class TicketMessageStoreRequest extends FormRequest
{


    protected function prepareForValidation()
    {

        if ($this->has('is_web') && $this->get('is_web') && $this->get('is_web') == 1){
            if($this->get('file_number') > 0){
                $webAppFile = $this->handleStringFile();
                $this->merge(['file_web_format_type' => $webAppFile['file_web_format_type']]);
                $this->merge(['file_web_url' => $webAppFile['file_web_url']]);
            }
        }else{
            $this->merge(['is_web' => 0]);
        }
        if (!$this->has('user_id')) {
            $this->merge(['user_id' => auth()->id()]);
        }
    }

    public function rules()
    {
        return [
            'user_id' => 'required|numeric|exists:users,id',
            'ticket_id' => 'required|numeric|exists:tickets,id',
            'role' => 'required|in:' . TicketConstant::TicketMessageRole_Client,
            'content' => 'required|string|max:10000',
            'is_web' => 'nullable',
            'file' => 'nullable',
        ];
    }

    private function handleStringFile()
    {
        $fileContent = base64_decode($this->file);
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->buffer($fileContent);
        $this->file('');
        $ext = [
            'application/pdf' => 'pdf',
            'application/docx' => 'docx',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
            'image/jpg' => 'jpg',
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'text/plain' => 'docx',
        ];

//        if (!in_array($mimeType, $ext)) {
//            return false;
//        }

        $rand = Str::random(35).time();
        $url = 'uploads/'. date('Ym') .'/' . $rand . '.' . $ext[$mimeType];
        $path = public_path($url);
        file_put_contents($path, $fileContent);
        $file = new File($path);


        return [
            'file_web_url'=>(string) $url,
            'file_web_format_type'=>(string) $this->FindFormat($ext[$mimeType]),
        ];

    }

    private function FindFormat($format)
    {
        if ($format == 'pdf' || $format == 'PDF' || $format == "application/pdf") {
            $format = TicketConstant::TicketMessageFileType_PDF;
        } else if ($format == 'jpg' || $format == 'png' || $format == 'jpeg' || $format == 'JPG' || $format == 'PNG' || $format == 'JPEG' || $format == "image/jpg" || $format == "image/jpeg" || $format == "image/png") {
            $format = TicketConstant::TicketMessageFileType_Image;
        } else if ($format == 'mp4' || $format == 'avi' || $format == 'wav' || $format == 'MP$' || $format == 'AVI' || $format == 'WAV') {
            $format = TicketConstant::TicketMessageFileType_Video;
        } else if ($format == 'mp3' || $format == 'MP3') {
            $format = TicketConstant::TicketMessageFileType_Audio;
        } else if ($format == 'doc' || $format == 'docx' || $format == 'xlx' || $format == 'xlsx' || $format == "text/plain" || $format == "application/docx" || $format == "application/vnd.openxmlformats-officedocument.wordprocessingml.document") {
            $format = TicketConstant::TicketMessageFileType_Doc;
        }
        return $format;
    }


}
