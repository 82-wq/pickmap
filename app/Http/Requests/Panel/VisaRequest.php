<?php

namespace App\Http\Requests\Panel;

use App\Constants\VisaConstant;
use Illuminate\Foundation\Http\FormRequest;

class VisaRequest extends FormRequest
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
			'id'           => "nullable|string|exists:visas,id",
			'description'  => "nullable|string|max:1000",
			'category_type'  => "required|string|in:".implode(',',VisaConstant::Categories),
		];
		switch ($this->method()) {
			case 'POST':
				$rules['name'] = "required|string|max:$maxLength";
				$rules['image'] = "required|file|mimes:jpeg,jpg,png";
			break;
			case 'PATCH':
				$rules['id']   = "required|string|exists:visas,id";
				$rules['name'] = "required|string|max:$maxLength";
				$rules['image'] = "nullable|file|mimes:jpeg,jpg,png";
			break;
		}
		return $rules;
	}


}
