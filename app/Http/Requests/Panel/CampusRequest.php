<?php

namespace App\Http\Requests\Panel;

use App\Models\Invitation;
use Illuminate\Foundation\Http\FormRequest;

class CampusRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name'          => 'required|string|min:3',
            'institute_id'  => 'required|exists:institutes,id',
            'min_cost_dorm' => 'nullable|integer',
            'max_cost_dorm' => 'nullable|integer',
            'number_of_weeks'=> 'nullable|integer',
        ];
    }
}
