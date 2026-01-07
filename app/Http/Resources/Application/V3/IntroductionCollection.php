<?php

namespace App\Http\Resources\Application\V3;

use Illuminate\Http\Resources\Json\ResourceCollection;

class IntroductionCollection extends ResourceCollection
{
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
            'status' => 'success',
            'message' => 'عملیات دریافت اطلاعات انجام شد',
        ];
    }

    public function toArray($request)
    {


        $data = NULL;
        if (!empty($this->collection[0])) {
            $data = $this->collection->map(function ($item) use ($request) {
                return [
                    'id' => $item->id,
                    'full_name' => $item->full_name,
                    'mobile' => $item->mobile,
                    'description' => $item->description,
                    'status' => $item->status,
                    'price' => $item->price,
                    'show_unit' => ' AUD',
                    'only_note' => $item->note,
                    'discount_code_note' => $this->AppendDes($item->discountCode),

                    'note' => $item->paid_status && ($item->paid_status == 'paid' || $item->paid_status == 'ReferralToFinanceTeam'|| $item->paid_status == 'pending')
                        ?  $this->AppendDes($item->discountCode)
                        : (!empty($item->note) ? $item->note : null),

                    'paid_status' => $item->paid_status,
                    'rewarded_visa' => $item->rewarded_visas_id,
                    'introduction_reward' => $item->introductionReward,
                    'referred_visa_name' => $item->referred_visa_name,
                    'discount_code_id' => $item->discount_code_id,
                    'discount_code' => !empty($item->discountCode) ? $item->discountCode->code : '',
                    'created_at' => changeDateFormat($item->created_at, 'Y-m-d'),
                    'updated_at' => changeDateFormat($item->updated_at, 'Y-m-d'),
                ];
            });
        }
        return [
            'data' => $data,
        ];
    }

    public function AppendDes($discount)
    {
        $appendDes = null;
        if (!empty($discount)) {
//            $appendDes .= '\n';
            $appendDes .= 'با استفاده از کد زیر، می‌توانید کیف پول خود را در سایت';
            $appendDes .= ' ';
            $appendDes .= 'https://migrantsuccessacademy.com';
            $appendDes .= ' ';
            $appendDes .= 'شارژ کنید.';
//            $appendDes .= '\n';
//            $appendDes .= 'کد شارژ:' . $discount->code;
        }
        return $appendDes;

    }
}
