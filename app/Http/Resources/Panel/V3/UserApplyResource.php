<?php

namespace App\Http\Resources\Panel\V3;

use App\Http\Resources\Panel\V1\ApplyResource;
use App\Http\Resources\Panel\V1\UserSimpleResource;
use App\Models\Label;
use Illuminate\Http\Resources\Json\JsonResource;

class UserApplyResource extends JsonResource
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

    public function toArray($request)
    {
        return [
            'id' => (int) $this->id,
            'is_active' => (bool) $this->is_active,
            'operator_id' => (int) $this->operator_id,
            'visa_id' => (int) $this->visa->id,
            'visa_name' => (string) $this->visa->just_name,
            'case_number' => (int) $this->case_number,
            'gift_wallet' => (int) $this->gift_wallet,
            'balance_gift_wallet' => (int) $this->balance_gift_wallet,
            'visa' => $this->Visa($this->visa?:null),
            'show_case_number' => $this->show_case_number,
            "current_label" =>  $this->Label($this->label?:null),
        ];
    }

    private function Visa($visa){
        if(empty($visa))
            return null;
        return [
            'id' =>  $visa['id'],
            'name' =>  $visa['name'],
            'en_name' =>  $visa['en_name'],
            'just_name' =>  $visa['just_name'],
            'full_name' =>  $visa['full_name'],
            'image_url' =>  $visa['image_url'],
        ];
    }

    private function Label($label)
    {
        if(empty($label))
            return null;
        return [
            'id' => $label['id'],
            'full_name' => $label['full_name'],
            'parent_id' => $label['parent_id'] > 0 ? $label['parent_id'] : null,
            'parent' => $label['parent_id'] > 0  ? $this->ParentLabel($label['parent_id']) : null,
        ];
    }

    private function ParentLabel($labelID)
    {
        if(!empty($labelID) && $labelID > 0){
            $label = Label::query()->where(['id'=>$labelID])->select(['id','name','en_name','parent_id'])->first();
            return [
                'id' => $label['id'],
                'full_name' => $label['full_name'],
                'parent_id' => $label['parent_id'] > 0 ? $label['parent_id'] : null,
                'parent' => $label['parent_id'] > 0 ? $this->ParentLabel($label['parent_id']) : null,
            ];
        }else{
            return null;
        }

    }
}
