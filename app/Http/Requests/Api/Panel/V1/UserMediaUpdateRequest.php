<?php

namespace App\Http\Requests\Api\Panel\V1;

use App\Constants\CategoryConstant;
use App\Constants\UserMediaConstant;
use App\Models\UserMedia;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserMediaUpdateRequest extends FormRequest
{

    protected function prepareForValidation()
    {
        $this->request->add([
            'user_id' => $this->route('user'),
            'id'      => $this->route('user_media')
        ]);

        $userMedia = UserMedia::query()->with('document')->where('id', $this->get('id'))->first();
        if (!empty($userMedia)) {
            $this->merge([
                'mediaable_id'         => $userMedia->mediaable_id,
                'model'                => $userMedia->mediaable_type,
                'need_confirm_by_user' => $userMedia->document->need_confirm_by_user
            ]);
        }

        if (!empty($this->status) && $this->status == "accepted"){
            $this->merge([
                "reject_note" => NULL
            ]);
        }

        if (!empty($this->need_confirm_by_user) && $this->need_confirm_by_user){
            $this->merge([
                "status" => "pending",
                "reject_note" => NULL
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

        $rules = [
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
            'file'         => 'filled|file|mimes:pdf|max:20480',
//            'file'         => 'nullable|mimes:pdf,jpg,PDF,png,jpeg',
            'user_note'    => 'nullable|max:1024',
            'status'       => 'required|in:'.implode(',',UserMediaConstant::STATUSES),
            'reject_note'  => 'required_if:status,rejected',
        ];

        return $rules;
    }

    private function isUserModel(): bool
    {
        return $this->has('model') && $this->get('model') == CategoryConstant::MODELS[CategoryConstant::DOCUMENTS_USER_KEY];
    }

}
