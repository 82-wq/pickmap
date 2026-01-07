<?php

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;

class GroupRequest extends FormRequest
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
			'id'           => "nullable|string|exists:groups,id",
		];
		switch ($this->method()) {
			case 'POST':
				$rules['name'] = "required|string|max:$maxLength";
				$rules['en_name'] = "required|string|max:$maxLength";
			break;
			case 'PATCH':
                $rules['id']   = "required|string|exists:groups,id";
                $rules['name'] = "required|string|max:$maxLength";
                $rules['en_name'] = "required|string|max:$maxLength";
			break;
		}
		return $rules;
	}


}
