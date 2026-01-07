<?php

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @property mixed apply_id
 * @property mixed user_id
 * @property mixed visa_id
 * @property mixed contact_with
 * @property mixed contact_result
 * @property mixed message
 */
class CallRequest extends FormRequest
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

    protected function prepareForValidation()
    {
        if ($this->get('call_on_date')) {
            $this->merge(['call_on_date' => str_replace('/','-',$this->get('call_on_date'))]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'apply_id' => "required|exists:applies,id",
            'user_id'  => "required|exists:users,id",
            'visa_id'  => "required|exists:visas,id",
        ];

        if($this->method() === 'POST') {
            if(!$this->get('call_on_date')) {
                $rules['period'] = "required";
                $rules['day'] = "required";
                $rules['type'] = "required|in:dataNumber,dataPeriod";
                $rules['end_number_period'] = "required_if:type,==,dataNumber";
                $rules['end_date_period'] = "required_if:type,==,dataPeriod";
            } else {
                $rules['call_on_date'] = "required|date";
            }
        } else if ($this->method() === 'PATCH') {
            $rules['contact_result'] = "required|max:500";
            $rules['message'] = "required|max:500";
        }

        return $rules;
    }


}
