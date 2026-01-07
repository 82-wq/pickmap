<?php

namespace App\Http\Requests\Api\Panel\V1\CitizenshipOrPr;

use App\Constants\CitizenshipConstant;
use Illuminate\Foundation\Http\FormRequest;
use App\Http\Requests\Api\Application\V3\CitizenshipOrPr\StoreRequest as StoreParent;

class StoreRequest extends StoreParent
{
    public function prepareForValidation()
    {
        $this->merge([
            'user_id' => $this->route('user'),
            'citizenship_id' => $this->route('citizenship'),
        ]);
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $parentRules = parent::rules();
        $parentRules['status'] = 'required|'.CitizenshipConstant::STATUS_FOR_VALIDATION;

        if ($this->method() == 'POST')
            $parentRules['user_id'] = 'required|exists:users,id';

        if ($this->method() == 'PUT')
            $parentRules['citizenship_id'] ='required|exists:citizenship_or_pr,id';

        return $parentRules;
    }
}
