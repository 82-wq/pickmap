<?php

namespace App\Http\Resources\Panel\V3;

use App\Constants\AddressConstant;
use Illuminate\Http\Resources\Json\JsonResource;

class UserAddressResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return array
     */
    public function with($request)
    {
        return [
            'status' => 'success',
            'message' => 'عملیات دریافت اطلاعات انجام شد',
        ];
    }

    public function toArray($request)
    {
        return [
            'id' => (int)$this->id,
            'is_until_now' => (boolean) $this->is_until_now,
            'note' => $this->note,
            'address' => $this->address,
            'zip_code' => $this->zip_code,

            'country_id' => $this->country_id,
            'state_id' => $this->state_id,
            'city_id' => $this->city_id,
            'country' => !empty($this->country) ? new CountrySummeryResource($this->country) : null,
            'state' => !empty($this->state) ? new StateSummeryResource($this->state) : null,
            'city' => !empty($this->city) ? new CitySummeryResource($this->city) : null,

            'status' => $this->status,
            'status_list' => $this->generateStatusList(),
            'status_translation' => __($this->status),

            'from_date' => $this->show_from_date,
            'show_from_date_jalali' => $this->show_from_date_jalali,
            'to_date' => $this->show_to_date,
            'show_to_date_jalali' => $this->show_to_date_jalali,

            'created_at' => $this->show_created_at,
            'updated_at' => $this->show_updated_at,
        ];
    }

    private function generateStatusList()
    {
        $arr = [];
        if (!empty(AddressConstant::Status)) {
            foreach (AddressConstant::Status as $STATUSES) {
                $arr[] = ['value' => $STATUSES, 'label' => __($STATUSES)];
            }
        }
        return $arr;
    }
}
