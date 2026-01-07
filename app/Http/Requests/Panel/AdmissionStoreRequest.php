<?php

namespace App\Http\Requests\Panel;

use App\Constants\AdmissionConstant;
use App\Constants\DateConstant;
use Illuminate\Foundation\Http\FormRequest;

/**
 * @property mixed status
 * @property mixed note
 */
class AdmissionStoreRequest extends FormRequest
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
            'gs_writer_user_id' => "nullable",
            'sop_writer_user_id' => "nullable",
            'visa_form_writer_user_id' => "nullable",
            'university_gs_writer_user_id' => "nullable",
            'gs_write_date' => "nullable|date",
            'sop_write_date' => "nullable|date",
            'visa_form_write_date' => "nullable|date",
            'university_gs_writer_date' => "nullable|date",
            'date_of_receiving_the_first_result' => "nullable|date",
            'date_of_deffer' => "nullable|date",
            'type' => "required|string|in:".implode(',',AdmissionConstant::AdmissionTypes),
            'course' => "required|string|max:500",
            'start_term_year' => "required|in:".implode(',',DateConstant::yearsList),
            'start_term' => "required|in:".implode(',',DateConstant::monthsList),
            'officer_id' => "nullable",
            'contact' => "nullable|string|max:500",
            'priority' => "nullable",
            'followup_status' => "nullable",
            'commission_status' => "nullable",
            'offer_status' => "required|in:".implode(',',AdmissionConstant::Affer_Status),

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
