<?php

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;

class NoteRequest extends FormRequest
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
			'id'      => "nullable|string|exists:notes,id",
			'apply_id' => "required|string|exists:applies,id",
			'user_id' => "required|string|exists:users,id",
			'visa_id' => "required|string|exists:visas,id",
			'title'    => "nullable|string|max:100",
			'text'    => "required|string|max:2000",
		];
		switch ($this->method()) {
			case 'POST':
			break;
			case 'PATCH':
				$rules['id']   = "required|string|exists:notes,id";
			break;
		}
		return $rules;
	}
}
