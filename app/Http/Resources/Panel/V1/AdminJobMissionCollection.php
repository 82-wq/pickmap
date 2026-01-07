<?php

namespace App\Http\Resources\Panel\V1;

use App\Http\Resources\Application\V2\MissionOrFormCollection;
use Illuminate\Http\Resources\Json\ResourceCollection;

class AdminJobMissionCollection extends ResourceCollection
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
        $result = [];
        if (!empty($this->collection[0])) {
            $data = $this->collection->map(function ($item) use ($request) {
                $fff = $item->childrenAdmin->first();
                if (!empty($fff->form)) {
                    $form = $fff->form;
                    $mission = $fff->mission;
                    $amount = $fff->amount;

                    $amountValue = Null;
                    $amountError = Null;
                    $amountStatus = 'NotCompleted';
                    $amountNote = Null;
                    $amountUpdatedAt = Null;
                    $amountUpdatedUser = Null;

                    if (!empty($amount)) {
                        $amountStatus = 'Completed';
                        $amountValue = $amount->value;
                        $amountUpdatedUser = new ExpertResource($amount->updatedUser);
                        $amountUpdatedAt = changeDateFormat($amount->updated_at, 'Y-m-d H:i a');
                    }


                    $result['id'] = $fff->id;
                    $result['type'] = $form->type;
                    $result['full_label'] = $mission->full_name;
                    $result['expert'] = new ExpertResource($fff->expert);;
                    $result['status'] = $amountStatus;
                    $result['value'] = $amountValue;
                    $result['updated_at'] = $amountUpdatedAt;
                    $result['updated_user'] = $amountUpdatedUser;

                }
                return $result;
            });
        }
        return $data;
    }
}
