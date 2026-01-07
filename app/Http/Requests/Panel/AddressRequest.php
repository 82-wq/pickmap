<?php

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @property mixed status
 * @property mixed note
 */
class AddressRequest extends FormRequest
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
            'id' => "nullable|string|exists:addresses,id",
        ];
        switch ($this->method()) {
            case 'POST':
                break;
            case 'PATCH':
                $rules['status'] = "required|in:waiting,accepted,notAccepted";
                $rules['note'] = "nullable|string|max:500";
                break;
        }
        return $rules;
    }


}
