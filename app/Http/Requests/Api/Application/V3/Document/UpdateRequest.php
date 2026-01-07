<?php

namespace App\Http\Requests\Api\Application\V3\Document;

use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

/**
 * App\Http\Requests\Api\Customer\LoginRequest
 *
 * @property string $mobile
 * @mixin \Request
 */
class UpdateRequest extends BaseRequest
{
    protected function prepareForValidation()
    {
        $document_id = $this->route('document');
        $this->merge(['document_id' => $document_id]);
    }


    public function rules()
    {
        $user_id = auth()->id();
        $rules['document_id'] = [
            'required',
            Rule::exists('medias', 'id')->where(function ($query) use ($user_id) {
                return $query->where(['user_id' => $user_id]);
            })
        ];
        $rules['document_file'] = ['required','file'];
        return $rules;
    }
}