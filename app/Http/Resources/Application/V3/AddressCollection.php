<?php

namespace App\Http\Resources\Application\V3;

use Illuminate\Http\Resources\Json\ResourceCollection;

class AddressCollection extends ResourceCollection
{

    public $lang;

    public function LangInfo($lang)
    {
        $this->lang = $lang;
        return $this;
    }


    /**
     * Transform the resource collection into an array.
     *
     * @param \Illuminate\Http\Request
     *
     * @return array
     */
    public function with($request)
    {
        return [
            'status'  => 'success',
            'message' => 'عملیات دریافت اطلاعات انجام شد',
        ];
    }

    public function toArray($request)
    {
        $data = NULL;
        if (!empty($this->collection[0])) {
            $data = $this->collection->map(function ($item) use ($request) {
                return [
                    'id'           => $item->id,
                    'from_date'    => changeDateFormat($item->from_date, 'Y-m-d'),
                    'to_date'      => changeDateFormat($item->to_date, 'Y-m-d'),
                    'is_until_now' => HandleBooleanForResource($item->is_until_now),
                    'address'      => $item->address,
                    'note'         => $item->note,
                    'status'       => $item->status,
                    'zip_code'     => $item->zip_code,
                    'owner_address_name' => $item->user->full_name,
                    'country'      => $this->makeCountry($item->country),
                    'state'        => $this->makeState($item->state),
                    'city'         => $this->makeCity($item->city),
                ];
            });
        }
        return [
            'data' => $data,
        ];
    }


    public function makeCountry($country)
    {
        if (!empty($country)) {
            return [
                'id'        => $country->id,
                'full_name' => $country->name
            ];
        }
        else {
            return NULL;
        }
    }

    public function makeState($state)
    {
        if (!empty($state)) {
            return [
                'id'        => $state->id,
                'full_name' => $state->name
            ];
        }
        else {
            return NULL;
        }
    }

    public function makeCity($city)
    {
        if (!empty($city)) {
            return [
                'id'        => $city->id,
                'full_name' => $city->name
            ];
        }
        else {
            return NULL;
        }
    }

}
