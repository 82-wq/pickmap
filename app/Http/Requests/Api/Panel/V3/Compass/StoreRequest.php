<?php

namespace App\Http\Requests\Api\Panel\V3\Compass;


use App\Constants\AddressConstant;
use App\Constants\AssessmentMadeConstant;
use App\Constants\StoryConstant;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{

    public function prepareForValidation()
    {
        $this->merge(['user_id' => auth()->id()]);
    }
    public function rules():array
    {
        return [
            'user_id' => 'nullable|numeric|exists:users,id',
            'visa_id' => 'nullable|numeric|exists:visas,id',
            'title' => 'required|string|max:191',
            'content' => 'nullable|string|max:5000',
//            'file' => 'required',
            'file_link' => 'required|string|max:5000',
            'cover' => 'required',
            'url' => 'nullable|string',
            'sort' => 'required|string',
            'type' => 'required|in:'.implode(',',StoryConstant::TYPES),
        ];

    }
}
