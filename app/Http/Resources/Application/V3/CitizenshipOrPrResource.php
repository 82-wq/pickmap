<?php

namespace App\Http\Resources\Application\V3;

use Illuminate\Http\Resources\Json\JsonResource;

class CitizenshipOrPrResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'country' => new CountryResource($this->country),
            'status'=>$this->status,
            'start_date'=> $this->dateHandler($this->start_date) ,
            'end_date'=>  $this->dateHandler($this->end_date),
            'start_date_jalali'=> date_to_jdate($this->start_date,false),
            'end_date_jalali'=> date_to_jdate($this->end_date,false),
        ];
    }

    private function dateHandler($date , $jalali = false)
    {
        $format = 'Y-m-d';
        $result = null;
        if ($date)
        {
            $result =  $jalali ? jdate($date)->format($format) :
                                changeDateFormat($date,$format,$format);
        }

        return $result;
    }
}
