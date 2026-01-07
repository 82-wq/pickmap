<?php

namespace App\Http\Requests\Api\Panel\V3\EOILogs;


use App\Constants\EOIConstant;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{

    protected function prepareForValidation()
    {
        $this->merge(['operator_id'=>auth()->id()]);
    }

    public function rules()
    {

        return [
            'eoi_id' => 'required|integer|exists:eoi,id',
            'operator_id' => 'required|integer|exists:users,id',
            'last_update' => 'required|date',
            'eoi_file' => 'nullable|file|max:204800|mimes:pdf,png,jpeg,jpg',
            'eoi_point_file' => 'nullable|file|max:204800|mimes:pdf,png,jpeg,jpg',
        ];

    }
}
