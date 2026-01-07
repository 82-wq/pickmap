<?php

namespace App\Http\Requests\Api\Panel\V3\ActionPlanComment;

use App\Constants\ActionPlanConstant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRequest extends FormRequest
{
    protected function prepareForValidation()
    {
       $this->merge(['user_id' => auth()->id()]);
//       if(!empty($this->content)){
//           $this->merge(['content' => FixFroalaEditorContent($this->content)]);
//       }
    }

    public function rules()
    {
        return [
            'user_id' => 'required|numeric|exists:users,id',
            'action_plan_id' => 'required|numeric|exists:action_plans,id',
            'content' => 'required|string|max:10000',
        ];
    }
}
