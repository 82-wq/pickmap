<?php

namespace App\Http\Requests\Api\Panel\V1\Gap;


use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{

    protected function prepareForValidation()
    {
        $this->merge([
            'user_id' => $this->route('user'),
        ]);

        if ($this->has('is_until_now') && $this->is_until_now) {
            $this->merge([
                'to_date' => Carbon::now()->format('Y-m-d')
            ]);
        }
    }

    public function rules()
    {
        return [
            'user_id'      => 'required|numeric|exists:users,id',
            'title'        => 'nullable|max:127',
            'from_date'    => 'nullable|date',
            'to_date'      => 'nullable|date',
            'is_until_now' => 'nullable|boolean',
            'description'  => 'nullable|max:1024'
        ];

    }
}
