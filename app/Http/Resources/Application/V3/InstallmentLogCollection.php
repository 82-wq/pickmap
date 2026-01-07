<?php

namespace App\Http\Resources\Application\V3;

use Illuminate\Http\Resources\Json\ResourceCollection;

class InstallmentLogCollection extends ResourceCollection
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
                    'status'      => $item->status,
                    'status_fa'   => $item->status_fa,
                    'full_status' => $this->lang == 'en' ? $item->status : $item->status_fa,
                    'date'        => changeDateFormat($item->date, 'Y-m-d'),
                    'description' => $item->description,
                    'link'        => !empty($item->url) ? $item->url . '?_t=' . time() : null,
                    'link_text'   => $this->showLinkText($item->status),
                ];
            });
        }
        return $data;
    }


    public function showLinkText($status)
    {
        if ($this->lang == 'en') {
            switch ($status) {
                case 'InvoiceAndReceipt';
                    $text = 'Invoice';
                    break;
                case 'BorrowAndReceipt';
                    $text = 'Legal Fee Receipt';
                    break;
                case 'PaidAndReceipt';
                    $text = 'Receipt';
                    break;
                case 'AskingForPayment';
                    $text = 'Payment invoice';
                    break;
                case 'DifficultyPaying';
                    $text = Null;
                    break;
                case 'Pending';
                    $text = 'Deposit receipt';
                    break;
                default;
                    $text = 'Show File';
                    break;
            }
        }
        elseif ($this->lang == 'fa') {
            switch ($status) {
                case 'InvoiceAndReceipt';
                    $text = 'اینویس برداشت';
                    break;
                case 'BorrowAndReceipt';
                    $text = 'فیش واریز به اداره مهاجرت';
                    break;
                case 'PaidAndReceipt';
                    $text = 'رسید دریافت';
                    break;
                case 'AskingForPayment';
                    $text = 'فاکتور پرداخت';
                    break;
                case 'DifficultyPaying';
                    $text = Null;
                    break;
                case 'Pending';
                    $text = 'فیش واریزی';
                    break;
                default;
                    $text = 'نمایش فایل';
                    break;
            }
        }
        return $text;
    }
}
