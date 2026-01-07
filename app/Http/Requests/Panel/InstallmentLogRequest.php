<?php

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @property mixed status
 * @property mixed date
 * @property mixed installment_id
 */
class InstallmentLogRequest extends FormRequest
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
            'id' => "nullable|string|exists:installment_log,id",
            'installment_id' => "required|exists:installments,id",
            'status' => "required",
            'date' => "required|string",
            'date_jalali' => "nullable|string",
            'description' => "nullable|string|max:500",
            'payment_receipt' => "nullable",
            'admin_type' => "nullable",
            'received_on_whatsapp' => "nullable",
        ];
        switch ($this->method()) {
            case 'POST':
                break;
            case 'PATCH':
                $rules['id'] = "required|string|exists:installment_log,id";
                break;
        }
        return $rules;
    }
}
