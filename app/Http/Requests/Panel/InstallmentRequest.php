<?php

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @property mixed status_reminder_date
 */
class InstallmentRequest extends FormRequest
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
        $rules = [
            'apply_id'       => "required|exists:applies,id",
            'user_id'        => "required|exists:users,id",
            'visa_id'        => "required|exists:visas,id",
            'sort'        => "nullable",
        ];
        switch ($this->method()) {
            case 'POST':
                $rules['price'] = "required|string";
                $rules['payment_step'] = "required|string";
                $rules['gst_percentage'] = "required|int|min:0|max:100";
                $rules['pay_description'] = "nullable|string|max:$maxLength";
                $rules['reject_description'] = "nullable|string|max:$maxLength";
                break;
            case 'PATCH':
                $rules['type'] = "required|in:updateAll,updateDescription,updateReminderDate,updateLabel";
                $rules['price'] = "required_if:type,==,updateAll|string";
                $rules['payment_step'] = "required_if:type,==,updateAll|string";
                $rules['pay_description'] = "nullable|string|max:$maxLength";
                $rules['reject_description'] = "nullable|string|max:$maxLength";

                $rules['description'] = "required_if:type,==,updateDescription|string";
                $rules['label'] = "required_if:type,==,updateLabel|string";

                $rules['status_reminder_date'] = "required_if:type,==,updateReminderDate|string";
                $rules['reminder_date'] = "required_if:status_reminder_date,==,1";
                break;
        }
        return $rules;
    }
}
