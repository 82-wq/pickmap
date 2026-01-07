<?php

namespace App\Http\Resources\Panel\V3;

use Illuminate\Http\Resources\Json\JsonResource;

class InstallmentResource extends JsonResource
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
//        dd($this->category_type);
        return [
            'id' => $this->id,
            'category_id' => $this->category_id,
            'deposit_id' => $this->deposit_id,
            'category_type' => !empty($this->category_type) ? $this->category_type : '',
            'user_id' => $this->user_id,
            'user' => !empty($this->user_id) ? new UserSummeryResource($this->user) : null,
            'visa_id' => $this->visa_id,
            'visa' => !empty($this->visa_id) ? new VisaSummeryResource($this->visa) : null,
            'apply_id' => $this->apply_id,
            'apply' => !empty($this->apply_id) ? new ApplySummeryResource($this->apply) : null,
            'price' => $this->price,
            'show_price' => $this->show_price,
            'show_full_price' => $this->show_full_price,
            'unit' => $this->unit,
            'unit_translation' => __($this->unit),
            'gst_percentage' => $this->gst_percentage,
            'sure_charge' => !empty($this->sure_charge) ? $this->sure_charge : 0,
            'payment_step' => $this->payment_step,
            'invoice_step' => $this->invoice_step,
            'reminder_date' => $this->reminder_date,
            'description' => $this->description,
            'label' => $this->label,
            'sort' => $this->sort,
            'status' => $this->status,
            'status_fa' => $this->status_fa,
            'full_name' => $this->full_name,
            'created_at' => $this->show_created_at,
            'created_at_jalali' => date_to_jdate($this->show_created_at, true, 'Y/m/d'),
            'updated_at' => $this->show_updated_at,
            'updated_at_jalali' => date_to_jdate($this->show_updated_at, true, 'Y/m/d'),
            'installment_deposit_to_Bank_count' => count($this->installmentDepositToBank),
            'installment_bank_cheque_count' => count($this->installmentBankCheque),
            'installment_cash_count' => count($this->installmentCash),

        ];
    }
}
