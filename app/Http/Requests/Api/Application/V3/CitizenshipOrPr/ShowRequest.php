<?php

namespace App\Http\Requests\Api\Application\V3\CitizenshipOrPr;

use App\Constants\CitizenshipConstant;
use App\Models\CitizenshipOrPr;
use Illuminate\Foundation\Http\FormRequest;

class ShowRequest extends FormRequest
{

    protected function prepareForValidation()
    {
        $this->merge(['id' => $this->route('citizenship')]);
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $nameCitizenshipTable = (new CitizenshipOrPr())->getTable();
        return [
            'id'      => 'required|exists:'.$nameCitizenshipTable.',id',
        ];
    }
}
