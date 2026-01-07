<?php

namespace App\Http\Requests\Api\Application\V3\CitizenshipOrPr;

use App\Constants\CitizenshipConstant;
use Illuminate\Foundation\Http\FormRequest;

class IndexRequest extends FormRequest
{

    protected function prepareForValidation()
    {
        if (! $this->user_id) 
        {
            $this->merge(['user_id' => auth()->user()->id]);
        }
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'type' =>  'sometimes|required|'.CitizenshipConstant::TYPES_FOR_VALIDATION,
            'user_id' => 'required|exists:users,id'
        ];
    }
}
