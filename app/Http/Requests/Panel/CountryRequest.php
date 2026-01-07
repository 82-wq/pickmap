<?php

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;

class CountryRequest extends FormRequest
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
		$id        = $this->get('id');
		$rules     = [
			'id'           => "nullable|string|exists:countries,id",
			'currency'     => "required|string|max:$maxLength",
			'is_visible'   => "boolean",
		];
		switch ($this->method()) {
			case 'POST':
				$rules['name'] = "required|string|unique:countries,name|max:$maxLength";
				$rules['name_fa'] = "required|string|unique:countries,name_fa|max:$maxLength";
				$rules['abbreviation'] = "required|string|unique:countries,abbreviation|max:$maxLength";
			break;
			case 'PATCH':
				$rules['id']   = "required|string|exists:countries,id";
				$rules['name'] = "required|string|unique:countries,name,$id,id|max:$maxLength";
				$rules['name_fa'] = "required|string|unique:countries,name_fa,$id,id|max:$maxLength";
				$rules['abbreviation'] = "required|string|unique:countries,abbreviation,$id,id|max:$maxLength";
			break;
		}
		return $rules;
	}


}
