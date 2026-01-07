<?php

namespace App\Http\Resources\Panel\V1;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

class ContractPackageResource extends JsonResource
{

    public function toArray($request){
        return [
            'id' => $this->id,
            'visa_id' => $this->visa_id,
            'visa' => new VisaSimpleResource($this->visa),
//            'fa_name' => $this->fa_name,
            'en_name' => $this->en_name,
            'description' => '<p title="'. $this->description . '">' . Str::limit($this->description, 10) . '</p>',
//            'fivex_credit_amount' => money_helper($this->fivex_credit_amount, ''),
//            'packages_image'  => $this->packages_image_url,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'name' => $this->name()
        ];
    }

    private function name() {
        if(auth()->user()->lang == 'fa') {
            return $this->fa_name;
        } else {
            return $this->en_name;
        }
    }

}
