<?php

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @property mixed type
 * @property mixed step_status
 * @property mixed user_id
 * @property mixed visa_id
 * @property mixed step_id
 * @property mixed label_id
 * @property mixed text
 */
class TrelloRequest extends FormRequest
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
		$rules = [
			'user_id'     => "required|exists:users,id",
			'visa_id'     => "required|exists:visas,id",
			'type'        => 'required|in:step,label,note',
			'step_id'     => "required_if:type,==,step|string",
			'step_status' => "required_if:type,==,step|string",
			'label_id'    => "required_if:type,==,label|string",
			'text'        => "required_if:type,==,note|string",
		];
		return $rules;
	}
}
