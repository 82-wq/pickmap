<?php

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @property mixed type
 * @property mixed name
 * @property mixed unit
 * @property mixed max_amount
 * @property mixed user_id
 * @property mixed visa_id
 * @property mixed original_price
 * @property mixed discount_percent
 * @property mixed service_id
 */
class ReservationRequest extends FormRequest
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
            'id'               => "nullable|string|exists:reservations,id",
            'apply_id'         => "required|exists:applies,id",
            'user_id'          => "required|exists:users,id",
            'visa_id'          => "required|exists:visas,id",
            'service_id'       => "required_if:type,==,5X|exists:services,id",
            'type'             => 'required|in:5X,FileNote',
            'unit'             => "required|string",
            'max_amount'       => "required|numeric",
            'original_price'   => "required_if:type,==,5X|string",
            'discount_percent' => "required_if:type,==,5X|string",
            'price_paid'       => "required_if:type,==,5X|string",

        ];
        switch ($this->method()) {
            case 'POST':
                break;
            case 'PATCH':
                $rules['id'] = "required|string|exists:reservations,id";
                break;
        }
        return $rules;
    }
}
