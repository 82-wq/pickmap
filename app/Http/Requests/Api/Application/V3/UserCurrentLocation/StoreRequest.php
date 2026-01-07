<?php

namespace App\Http\Requests\Api\Application\V3\UserCurrentLocation;

use App\Constants\UserChangeConstant;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        if (!$this->has('user_id')) {
            $this->merge(['user_id' => auth()->id()]);
        }
        $this->merge(['expired_at'=>Carbon::now()->addMonth()->format('Y-m-d')]);
    }

    public function rules()
    {
        return [
            'user_id'          => 'required|numeric|exists:users,id',
            'country_id' => 'nullable|numeric|exists:countries,id',
            'state_id' => 'nullable|numeric|exists:states,id',
            'city_id' => 'nullable|numeric|exists:cities,id',
            'visa_id' => 'nullable|numeric|exists:visas,id',
            'expired_at' => 'nullable|date',
        ];
    }

}
