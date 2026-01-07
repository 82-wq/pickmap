<?php

namespace App\Http\Requests\Api\Panel\V1\MigrationAgentComment;

use App\Constants\BusinessInformationConstant;
use Illuminate\Foundation\Http\FormRequest;

class MigrationAgentCommentStoreRequest extends FormRequest
{

    protected function prepareForValidation()
    {
        if (!$this->has('creator_id')) {
            $this->merge(['creator_id' => auth()->id()]);
        }
        $this->merge(['department' => 'Executive']);
    }

    public function rules()
    {
        return [
            'business_information_id' => 'required|exists:business_information,id',
            'creator_id' => 'required|exists:users,id',
            'subject' => 'nullable|string',
            'department' => 'nullable|in:'.implode(',',BusinessInformationConstant::MigrationAgentCommentDepartments),
            'time' => 'nullable|integer',
            'using_date' => 'nullable|date',
        ];
    }
}
