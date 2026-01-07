<?php

namespace App\Http\Requests\Panel;

use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

/**
 * App\Http\Requests\Api\Customer\LoginRequest
 *
 * @property string $mobile
 * @mixin \Request
 */
class UpdateMediaRequest extends BaseRequest
{
    protected function prepareForValidation()
    {
        $document_id = $this->route('admin_media');
        $this->merge(['document_id' => $document_id]);
    }


    public function rules()
    {
        $rules['document_id'] = [
            'required',
            Rule::exists('medias', 'id')
        ];
        $rules['document_file'] = ['required','file'];
        return $rules;
    }
}