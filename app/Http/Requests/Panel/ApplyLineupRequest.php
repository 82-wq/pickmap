<?php

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @property mixed id
 * @property mixed apply_id
 * @property mixed lineup_id
 * @property mixed date
 */
class ApplyLineupRequest extends FormRequest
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
            'id'        => "nullable|string|exists:apply_lineup,id",
            'apply_id'  => "required|exists:applies,id",
            'lineup_id' => "required|exists:lineups,id",
            'date'      => "required",
        ];
        return $rules;
    }


}
