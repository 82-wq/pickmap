<?php

namespace App\Http\Resources\Panel\V3;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

class ContractPackageResource extends JsonResource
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
            'status'  => 'success',
            'message' => 'عملیات دریافت اطلاعات انجام شد',
        ];
    }

    public function toArray($request){
        return [
            'id' => $this->id,
            'visa_id' => $this->visa_id,
            'visa' => !empty($this->visa) ? new VisaSummeryResource($this->visa) : null,
            'fa_name' => $this->fa_name,
            'en_name' => $this->en_name,
            'description' => $this->description,
            'description_summery' => shortText($this->description,50),
            'fivex_credit_amount' => $this->fivex_credit_amount,
            'packages_image'  => $this->packages_image_url,
        ];
    }

}
