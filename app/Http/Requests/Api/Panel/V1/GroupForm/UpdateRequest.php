<?php

namespace App\Http\Requests\Api\Panel\V1\GroupForm;

use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;


class UpdateRequest extends BaseRequest
{
    protected function prepareForValidation()
    {
        $group_id = $this->route('group');
        $mission_id = $this->route('mission');
        $structure_id = $this->route('structure');
        $form_id = $this->route('form');
        $this->merge(['group_id' => $group_id, 'mission_id' => $mission_id,'structure_id'=>$structure_id,'form_id'=>$form_id]);
    }


    public function rules()
    {
        $group_id = $this->get('group_id');
        $rules['rows.*.structure_id'] = [
            'required',
            Rule::exists('structures', 'id')->where(function ($query) use ($group_id) {
                //                return $query->where('group_id' , $group_id);
            })
        ];
        $rules['rows.*.position'] = ['required'];
        return $rules;
    }

}