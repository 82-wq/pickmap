<?php

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;

class EvaluatorFeeRequest extends FormRequest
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
            'apply_id'       => "required_if:type,==,CreateNewEvaluatorFee|exists:applies,id",
            'user_id'        => "required_if:type,==,CreateNewEvaluatorFee|exists:users,id",
            'visa_id'        => "required_if:type,==,CreateNewEvaluatorFee|exists:visas,id",
		];
		switch ($this->method()) {
			case 'POST':

			break;
			case 'PATCH':
				$rules['id']   = "required|string|exists:evaluator_fee,id";
			break;
		}
		return $rules;
	}
}
