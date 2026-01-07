<?php

namespace App\Http\Requests\Api\Panel\V1\ContractPackage;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $id = $this->route('contract_package');
        if($id) {
            $this->merge(['id' => $id]);
        }
    }

    public function rules()
    {
        $rules = [
            'visa_id' => 'required|numeric|exists:visas,id',
//            'fa_name' => "required|string|max:100",
            'en_name' => "required|string|max:100",
            'description' => "nullable|string|max:5000",
//            'fivex_credit_amount' => "required|max:10"
        ];

//        switch ($this->method()) {
//            case 'POST':
////                $rules['packages_image'] = 'required|image|mimes:jpeg,jpg,png';
//                break;
//            case 'PATCH':
////                $rules['packages_image'] = "nullable|image|mimes:jpeg,jpg,png";
//                break;
//        }

        return $rules;
    }
}
