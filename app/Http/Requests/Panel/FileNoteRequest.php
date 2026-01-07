<?php

namespace App\Http\Requests\Panel;

use App\Constants\FileNoteConstant;
use Illuminate\Foundation\Http\FormRequest;

/**
 * @property mixed reservation_id
 * @property mixed amount
 * @property mixed date_used
 * @property mixed description
 */
class FileNoteRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return TRUE;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'id'             => "nullable|string|exists:filenotes,id",
            'apply_id'       => "required|exists:applies,id",
            'user_id'        => "required|exists:users,id",
            'visa_id'        => "required|exists:visas,id",
            /**
             این قسمت به دلیل پیچیده کردن روند کار حذف شده است
             فایل درگیر
             /panel/filenote/createNewFileNoteModal.blade.php


            'reservation_id' => "required|exists:reservations,id",
            'unit'           => "required|string",
            */
            'date_used'      => "required|string",
            'creator_id'     => "nullable",
            'level_of_important'     => "nullable|in:".implode(',',FileNoteConstant::LevelOfImportanceKey),
            'amount'         => "required|numeric",
            'description'    => "required|string",
        ];
        switch ($this->method()) {
            case 'POST':
                break;
            case 'PATCH':
                $rules['id'] = "required|string|exists:filenotes,id";
                break;
        }
        return $rules;
    }
}
