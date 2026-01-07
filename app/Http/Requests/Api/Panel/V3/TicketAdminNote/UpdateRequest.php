<?php

namespace App\Http\Requests\Api\Panel\V3\TicketAdminNote;

use App\Constants\AustralianFamilyConstant;
use App\Constants\CountryConstant;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use PHPUnit\TextUI\XmlConfiguration\Constant;

class UpdateRequest extends FormRequest
{

    protected function prepareForValidation()
    {
        $this->merge([
            'user_id' => $this->route('user'),
            'id'      => $this->route('gap')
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
            'id'           => ['required', Rule::exists('gaps', 'id')->where('user_id', $this->user_id)],
            'title'        => 'nullable|max:127',
            'from_date'    => 'nullable|date',
            'to_date'      => 'nullable|date',
            'is_until_now' => 'nullable|boolean',
            'description'  => 'nullable|max:1024'
        ];

    }
}
