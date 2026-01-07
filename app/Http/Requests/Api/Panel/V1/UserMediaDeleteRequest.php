<?php

namespace App\Http\Requests\Api\Panel\V1;

use App\Constants\CategoryConstant;
use App\Constants\UserMediaConstant;
use App\Models\UserMedia;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserMediaDeleteRequest extends FormRequest
{

    protected function prepareForValidation()
    {
        $this->merge([
            'user_id' => $this->route('user'),
            'id'      => $this->route('user_media')
        ]);

        $userMedia = UserMedia::query()->where('id', $this->get('id'))->first();
        if (!empty($userMedia)) {
            $this->merge([
                'mediaable_id' => $userMedia->mediaable_id,
                'model'        => $userMedia->mediaable_type
            ]);
        }
    }

    public function rules()
    {

        $mediaableExistRule = null;
        $mediaableColumn = null;
        if ($this->has('model')) {
            if ($this->isUserModel()) {
                $mediaableExistRule = '';
                $mediaableColumn = 'user_id';
            }
            else {
                $mediaableColumn = 'mediaable_id';
                $mediaableExistRule = Rule::exists(app($this->get('model'))->getTable(), 'id')->where('user_id', $this->get('user_id'));
            }
        }

        return [
            'user_id'      => 'required|exists:users,id',
            'id'           => [
                'required',
                Rule::exists('user_medias', 'id')->where('mediaable_id', $this->get($mediaableColumn))
            ],
            'model'        => 'required',
            'mediaable_id' => [
                'required',
                $mediaableExistRule
            ],
        ];
    }

    private function isUserModel(): bool
    {
        return $this->has('model') && $this->get('model') == CategoryConstant::MODELS[CategoryConstant::DOCUMENTS_USER_KEY];
    }
}
