<?php

namespace App\Http\Requests\Panel;

use App\Models\Invitation;
use Illuminate\Foundation\Http\FormRequest;

class EOIRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'user_id'           => 'required|exists:users,id',
            'apply_id'          => 'required|exists:applies,id',
            'eoi_update_date'   => 'required|date',
            'description'       => 'nullable',
        ];
    }
}
