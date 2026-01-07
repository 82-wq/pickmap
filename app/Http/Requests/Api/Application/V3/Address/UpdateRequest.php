<?php

namespace App\Http\Requests\Api\Application\V3\Address;

use App\Http\Requests\BaseRequest;
use Carbon\Carbon;
use Illuminate\Validation\Rule;


class UpdateRequest extends BaseRequest
{
    protected function prepareForValidation()
    {
        $id = $this->route('address');
        $this->merge(['id'=>$id,'status'=>'waiting']);

        if ($this->has('is_until_now') && $this->is_until_now) {
            $this->merge([
                'to_date' => Carbon::now()->format('Y-m-d')
            ]);
        }
    }


    public function rules()
    {
        $country_id = $this->get('country_id');
        $state_id = $this->get('state_id');
        $city_id = $this->get('city_id');
        $rules['id'] = [
            'required',
            Rule::exists('addresses','id')->where(function ($query) {
                $userRelations = auth()->user()->getUserRelatedUserIds()->toArray();
                return $query->whereIn('user_id' ,$userRelations);
            })
        ];
        $rules['country_id'] = "required|exists:countries,id";
        $rules['state_id'] = [
            'required',
            Rule::exists('states','id')->where(function ($query) use ($country_id, $state_id) {
                return $query->where(['id' => $state_id,'country_id' => $country_id]);
            })
        ];
        $rules['city_id'] = [
            'required',
            Rule::exists('cities', 'id')->where(function ($query) use ($state_id, $city_id) {
                return $query->where(['id' => $city_id, 'state_id' => $state_id]);
            })
        ];
        $rules['is_until_now'] = "nullable|boolean";
        $rules['from_date'] = "required|date_format:Y-m-d";
        $rules['to_date'] = "required|date_format:Y-m-d";
        $rules['address'] = "required|max:200";
        $rules['zip_code'] = "required|max:20";
        return $rules;
    }
}
