<?php

namespace App\Http\Resources\Application\V3;

use Illuminate\Http\Resources\Json\ResourceCollection;

class ApplyCollection extends ResourceCollection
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
                $groups = (new GroupCollection($item->groups))->LangInfo($request->lang)->moreInfo($item->id, $item->user_id);
                $installments = $this->InstallmentCalculations($item->installments);
                $documents = $this->DocumentCalculations($item->medias);
                return [
                    'id'                     => $item->id,
                    'operator_id'            => $item->operator_id,
                    'visa_id'                => $item->visa->id,
                    'visa_image'             => $item->visa->image_url,
                    'visa_name'              => $item->visa->just_name,
                    'visa_short_name'        => $item->visa->short_name,
                    'gift_wallet'            => $item->gift_wallet,
                    'is_active'              => $item->is_active,
                    'use_gift_wallet'        => $item->use_gift_wallet,
                    'balance_gift_wallet'    => $item->balance_gift_wallet,
                    'percentage_gift_wallet' => $item->gift_wallet > 0 ? round(($item->balance_gift_wallet * 100) / $item->gift_wallet) : 0,
                    'status'                 => $item->status == "in_progress" ? "open" : $item->status,
                    'label'                  => $item->label,
                    'visa_labels'            => !empty($item->visa->labels) ? $item->visa->labels : [],
                    'label_durations'        => $item->labelDurations,
                    'last_label_duration'    => $item->lastLabelDuration,
                    'case_number'            => !empty($item->case_number) ? $item->case_number : null,
                    'show_case_number'       => !empty($item->case_number) ? $item->show_case_number : null,
                    'groups'                 => $groups,
                    'installments'           => $installments,
                    'documents'              => $documents,
                ];
            });
        }
        return $data;
    }

    private function InstallmentCalculations($installments)
    {
        $installments = collect($installments);
        return [
            'all'               => $installments->count(),
            'show_badge'        => $installments->whereIn('status', ['AskingForPayment', 'DifficultyPaying'])->count(),
            'unpaid'            => $installments->where('status', 'Unpaid')->count(),
            'askingForPayment'  => $installments->where('status', 'AskingForPayment')->count(),
            'pending'           => $installments->where('status', 'Pending')->count(),
            'difficultyPaying'  => $installments->where('status', 'DifficultyPaying')->count(),
            'paidAndReceipt'    => $installments->where('status', 'PaidAndReceipt')->count(),
            'invoiceAndReceipt' => $installments->where('status', 'InvoiceAndReceipt')->count(),
            'borrowAndReceipt'  => $installments->where('status', 'BorrowAndReceipt')->count(),
        ];
    }

    private function DocumentCalculations($medias)
    {
        $medias = collect($medias);
        return [
            'all'        => $medias->count(),
            'show_badge' => $medias->whereIn('status', ['notsend', 'reject'])->count(),
            'notSend'    => $medias->where('status', 'notsend')->count(),
            'pending'    => $medias->where('status', 'pendding')->count(),
            'accept'     => $medias->where('status', 'accept')->count(),
            'reject'     => $medias->where('status', 'reject')->count(),
        ];
    }

}
