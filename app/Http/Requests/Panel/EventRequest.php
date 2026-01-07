<?php

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;

class EventRequest extends FormRequest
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
			'id'     => "nullable|string|exists:events,id",
			'name'   => "required|string|max:255",
		];
		switch ($this->method()) {
			case 'POST':
			break;
			case 'PATCH':
				$rules['id'] = "required|string|exists:events,id";
			break;
		}
		return $rules;
	}
}
