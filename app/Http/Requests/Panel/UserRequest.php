<?php

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @property mixed permissions
 * @property mixed roles
 */
class UserRequest extends FormRequest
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
			'id'          => "nullable|string|exists:users,id",
			'roles'       => "nullable|array",
			'permissions' => "nullable|array",
		];
		switch ($this->method()) {
			case 'POST':
				$rules['email'] = "required|string|unique:users,email|max:$maxLength";
                $rules['mobile'] = "required";
                break;
			case 'PATCH':
				$rules['id']    = "required|string|exists:users,id";
				$rules['email'] = "nullable|string|unique:users,email,$id,id|max:$maxLength";
                $rules['mobile'] = "nullable";
                break;
		}
		return $rules;
	}
}
