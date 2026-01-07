<?php

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;

class StepRequest extends FormRequest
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
		$rules     = [
			'id'      => "nullable|string|exists:steps,id",
			'visa_id' => "required|exists:visas,id",
			'name'    => "required|string|max:$maxLength",
		];
		return $rules;
	}
}
