<?php

namespace App\Http\Requests\Api\Panel\V1;

use App\Constants\CategoryConstant;
use App\Constants\UserMediaConstant;
use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserMediaStoreRequest extends FormRequest
{

    protected function prepareForValidation()
    {
        $this->merge([
            'user_id' => $this->route('user'),
        ]);

        if ($this->isUserCategory()) {
            $this->merge([
                'mediaable_id' => $this->get('user_id')
            ]);
        }
    }

    public function rules()
    {

        $mediaableValidation = ['required'];
        if ($this->isUserCategory()) {
            $mediaableValidation[] = 'exists:users,id';
        }
        else {
            $mediaableValidation[] = Rule::exists(app(CategoryConstant::MODELS[$this->get('category')])->getTable(), 'id')->where('user_id', $this->get('user_id'));
        }

        return [
            'user_id'     => 'required|numeric|exists:users,id',
            'category'    => [
                'required',
                CategoryConstant::DOCUMENTS_FOR_VALIDATION
            ],
            'mediaable_id' => $mediaableValidation,
            'document_id' => [
                'required',
                Rule::exists('documents', 'id')->whereIn('category_id', Category::query()->where('model_name', CategoryConstant::DOCUMENTS[$this->get('category')])->get()->pluck('id')->toArray())
            ]
        ];
    }

    private function isUserCategory(): bool{
        return $this->has('category') && $this->get('category') == CategoryConstant::DOCUMENTS_USER_KEY;
    }
}
