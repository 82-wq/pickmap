<?php

namespace App\Http\Requests\Panel;

use App\Constants\AdmissionConstant;
use App\Constants\DateConstant;
use Illuminate\Foundation\Http\FormRequest;

/**
 * @property mixed status
 * @property mixed note
 */
class AdmissionUpdateRequest extends FormRequest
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

            'apply_id' => "required|integer|exists:applies,id",
            'user_id' => "required|integer|exists:users,id",
            'visa_id' => "required|integer|exists:visas,id",
            'country_id' => "required|integer|exists:countries,id",
            'institute' => "required|integer|exists:institutes,id",
            'type' => "required|string|in:".implode(',',AdmissionConstant::AdmissionTypes),
            'course' => "required|string|max:500",
            'start_term_year' => "required|in:".implode(',',DateConstant::yearsList),
            'start_term' => "required|in:".implode(',',DateConstant::monthsList),
            'officer_id' => "required|integer|exists:users,id",
            'contact' => "nullable|string|max:500",

        ];
        switch ($this->method()) {
            case 'POST':
                break;
            case 'PATCH':
                $rules['id'] = "nullable|string|exists:admission,id";
                break;
        }
        return $rules;
    }


}
