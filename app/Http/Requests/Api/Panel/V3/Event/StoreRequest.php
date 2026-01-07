<?php

namespace App\Http\Requests\Api\Panel\V3\Event;


use App\Constants\AddressConstant;
use App\Constants\AssessmentMadeConstant;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{

    protected function prepareForValidation()
    {
        $this->merge(['user_id_created' => auth()->id()]);
    }

    public function rules():array
    {
        return [
            'user_id_created' => 'required|numeric|exists:users,id',
//            'visa_id' => 'nullable|numeric|exists:visas,id',
//            'label_id' => 'nullable|numeric|exists:labels,id',
//            'is_for_visa' => 'nullable|int|max:1',
            'is_active' => 'nullable|int|max:1',
            //'is_public' => 'nullable|int|max:1',
            'hide_for_client' => 'nullable|int|max:1',
            'name' => 'required|string|max:191',
            'description' => 'nullable|string|max:500',
            'start_date' => 'nullable|date|max:10',
            'end_date' => 'nullable|date|max:10',
            'start_date_jalali' => 'nullable|string|max:10',
            'end_date_jalali' => 'nullable|string|max:10',
            'day_ir' => 'nullable|string|max:191',
            'day_aud' => 'nullable|string|max:191',
            'start_time_ir' => 'nullable|string',
            'end_time_ir' => 'nullable|string',
            'start_time_aud' => 'nullable|string',
            'end_time_aud' => 'nullable|string',
            'link' => 'nullable|string',
        ];

    }
}
