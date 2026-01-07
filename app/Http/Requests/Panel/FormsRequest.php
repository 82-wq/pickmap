<?php

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;

class FormsRequest extends FormRequest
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
			'id'           => "nullable|string|exists:forms,id",
		];
		switch ($this->method()) {
			case 'POST':
				$rules['type'] = "required|string|max:$maxLength";
				$rules['name'] = "required|string|unique:forms,name|max:$maxLength";
				$rules['en_name'] = "required|string|unique:forms,name|max:$maxLength";
			break;
			case 'PATCH':
                $rules['id']   = "required|string|exists:forms,id";
                $rules['name'] = "required|string|unique:forms,name,$id,id|max:$maxLength";
                $rules['en_name'] = "required|string|unique:forms,name,$id,id|max:$maxLength";
			break;
		}
		return $rules;
	}


}
