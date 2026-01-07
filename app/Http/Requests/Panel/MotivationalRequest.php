<?php

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;

class MotivationalRequest extends FormRequest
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
		$rules     = [
			'sentence'    => "required|string|max:2000",
		];
		switch ($this->method()) {
			case 'POST':
			break;
			case 'PATCH':
				$rules['id']   = "required|string|exists:motivational,id";
			break;
		}
		return $rules;
	}
}
