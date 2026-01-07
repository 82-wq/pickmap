<?php

namespace App\Http\Requests\Api\Application\V3\CitizenshipOrPr;

use App\Models\CitizenshipOrPr;
use App\Models\User;
use phpDocumentor\Reflection\Types\Boolean;

class UpdateRequest extends StoreRequest
{
    protected function prepareForValidation()
    {
        $citizenshipId  = $this->route('citizenship');
        $citizenship    = CitizenshipOrPr::query()->findOrFail($citizenshipId);
        $this->merge(['user_id' => $citizenship->user_id]);
    }
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        $result = auth()->user()->getUserOrUserFamilyByRequest($this);
        return (Boolean)$result;
    }
}
