<?php

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;

class CityRequest extends FormRequest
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
		$id        = $this->get('id');
		$rules     = [
			'id'              => "nullable|string|exists:cities,id",
			'state_id'        => "required|exists:states,id",
			'description'     => "nullable",
		];
		switch ($this->method()) {
			case 'POST':
				$rules['name'] = "required|string|unique:cities,name|max:191";
			break;
			case 'PATCH':
				$rules['id']   = "required|string|exists:cities,id";
				$rules['name'] = "required|string|unique:cities,name,$id,id|max:191";
			break;
		}
		return $rules;
	}

}
