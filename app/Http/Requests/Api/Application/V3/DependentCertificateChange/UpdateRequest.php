<?php

namespace App\Http\Requests\Api\Application\V3\DependentCertificateChange;

use App\Models\DependentCertificateChange;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        $this->merge(['user_id' => auth()->id()]);
    }

    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $types  = DependentCertificateChange::TYPE_CHANGES;
        return [
            'user_id'              => 'required|exists:users,id',
            'dependent_id'         => 'required|exists:dependents,id',
            'type'          => 'required|in:'.implode(',',$types),
            'change_at'          => 'required|date',
            'old'        => 'nullable',
            'new'         => 'required',
            'description'          => 'nullable',
        ];
    }
}
