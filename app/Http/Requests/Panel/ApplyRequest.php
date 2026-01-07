<?php

namespace App\Http\Requests\Panel;

use App\Constants\ApplyConstant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;


/**
 * @property mixed id
 * @property mixed user_id
 * @property mixed visa_id
 * @property mixed country_id
 * @property mixed state_id
 * @property mixed file_number
 * @property mixed description
 * @property mixed date_of_grant
 * @property mixed first_entry
 * @property mixed invitation_date
 * @property mixed must_not_arrive_after
 * @property mixed is_visible
 */
class ApplyRequest extends FormRequest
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
        $maxLength = config('app.max_string_length');
        $id = $this->get('id');
        $apply_id = $this->get('apply_id');
        $user_id = $this->get('user_id');
        $visa_id = $this->get('visa_id');
        $rules = [
            'id'          => "nullable|string|exists:applies,id",
            //            'country_id'  => "required_if:type,==,applyDocumentUpdate|exists:countries,id",
            //            'state_id'    => "nullable|exists:states,id",
            //            'city_id'     => "nullable|exists:cities,id",
            'file_number' => "required_if:type,==,applyDocumentUpdate|string|max:$maxLength",
            'description' => "nullable|string",
            'contract_type' => "nullable",
            'contract_duration' => "nullable|integer",
            'contract_status' => "nullable|in:".implode(',',ApplyConstant::contract_status),
            'case_number' => "nullable",
            'is_active' => "nullable|in:".implode(',',ApplyConstant::IS_ACTIVE),
        ];

        switch ($this->method()) {
            case 'POST':
                $rules['contract_package_id'] = ['required',
                    Rule::exists('contract_packages', 'id')
                        ->where(function ($query) use ($visa_id) {
                            return $query->where(['visa_id' => $visa_id]);
                        })
                ];
                $rules['file_number'] = "required|string|max:$maxLength";
                $rules['user_id'] = "required|exists:users,id";
                $rules['visa_id'] = [
                    'required',
                    'exists:visas,id',
//                    Rule::unique('applies')->where(function ($query) use ($user_id, $visa_id) {
//                        return $query->where(['user_id' => $user_id, 'visa_id' => $visa_id]);
//                    })
                ];
                break;
            case 'PATCH':
                $rules['contract_package_id'] = 'nullable|string|exists:contract_packages,id';
                $rules['file_number'] = "required_if:type,==,applyDocumentUpdate|string|max:$maxLength";
                $rules['visa_id'] = [
                    'nullable',
                    'exists:visas,id',
//                    Rule::unique('applies')->where(function ($query) use ($id, $user_id, $visa_id) {
//                        return $query->where('id', '!=', $id)->where(['user_id' => $user_id, 'visa_id' => $visa_id]);
//                    })
                ];
                break;
        }
        return $rules;
    }
}
