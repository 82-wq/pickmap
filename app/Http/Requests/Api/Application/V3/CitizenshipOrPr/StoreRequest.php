<?php

namespace App\Http\Requests\Api\Application\V3\CitizenshipOrPr;

use App\Constants\CitizenshipConstant;
use App\Models\CitizenshipOrPr;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        if (! $this->user_id) 
        {
            $this->merge(['user_id' => auth()->user()->id]);
        }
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
        $typeState = $this->method() == 'PUT' ? 'nullable|': 'required|';
        return [
            'country_id' => ['required','exists:countries,id',$this->checkUniqueness()],
            'type' =>  $typeState.CitizenshipConstant::TYPES_FOR_VALIDATION,
            'user_id' => 'required|exists:users,id'
        ];
    }

    // WHEN 'type' REQUEST IS EQUAL 'pr'  NEED TO BE REQUIRED 'start_date' AND 'end_date'
    public function withValidator($validator)
    {
        $validator->sometimes('start_date','required|date',function($input){
           return $input->type == CitizenshipConstant::TYPE_CITIZENSHIP;
        });

        $validator->sometimes('end_date','required|date|after:start_date',function($input){
          return $input->type == CitizenshipConstant::TYPE_CITIZENSHIP;
        });
    }

    // THE FOLLOWING METHOD VERIFIES THE UNIQUENESS OF THE 'country_id' AND 'user_id' AND 'type' COLUMNS
    public function checkUniqueness()
    {
        // below if will be skip this rule if user whant to store citizenship
        // user can insert multi record type citizenship but just can insert one 'pr'
        if ($this->type == CitizenshipConstant::TYPE_CITIZENSHIP) 
            return false;

        $baseTable = (new CitizenshipOrPr)->getTable();
        return Rule::unique($baseTable,'country_id')->where(function($query){
            // JUST IN CLIENT SIDE WORK
            // AND CLIENT JUST CAN ADD ONE UNIQUE:'country_id,user_id,type' CITIZENSHIP
            return $query->where('user_id',$this->user_id)->where('type',request()->get('type'));
        });
    }
}
