<?php

namespace App\Http\Requests\Api\Application\V3\CriticsAndSuggestions;

use App\Constants\CriticsAndSuggestionsConstant;
use Illuminate\Foundation\Http\FormRequest;

class CriticStoreRequest extends FormRequest
{

    protected function prepareForValidation()
    {
        if (! $this->user_id)
        {
            $this->merge(['user_id' => auth()->user()->id,'status'=>0]);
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
            'user_id' => 'required|exists:users,id',
            'content' => 'required|min:3|string|max:3000',
            'apply_id' => 'required|exists:applies,id',
            'operator_id' => 'required|exists:users,id',
            'type' => 'nullable|in:'.implode(",",CriticsAndSuggestionsConstant::TYPES),
            'status' => 'required|in:0'
        ];
    }
}
