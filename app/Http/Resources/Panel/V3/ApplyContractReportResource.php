<?php

namespace App\Http\Resources\Panel\V3;

use App\Http\Resources\Panel\V1\ApplyResource;
use App\Http\Resources\Panel\V1\UserSimpleResource;
use App\Models\Label;
use Illuminate\Http\Resources\Json\JsonResource;

class ApplyContractReportResource extends JsonResource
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
            'user_id' => (int) $this->user_id,
            'visa_id' => (int) $this->visa_id,
            'visa' => !empty($this->visa) ? VisaSummeryResource::make($this->visa) : null,
            'user' => !empty($this->user) ? UserSummeryResource::make($this->user) : null,
            'operator' => !empty($this->operator) ? UserSummeryResource::make($this->operator) : null,
            'package' => !empty($this->package) ?ContractPackageResource::make($this->package) : null,
            'label' => !empty($this->label) ?LabelSummeryResource::make($this->label) : null,
            'file_number' => $this->file_number,
            'is_active' => $this->is_active,
            'status' => $this->status,
            'status_fa' => $this->status_fa,
            'show_case_number' => $this->show_case_number,
            'contract_start_date' => $this->show_contract_start_date,
            'contract_end_date' => $this->show_contract_end_date,
            'delivery_date_to_executive' => $this->show_delivery_date_to_executive,
            'delivery_date_to_client' => $this->show_delivery_date_to_client,
            'contract_renewal_end_date' => $this->show_contract_renewal_end_date,

        ];
    }
}
