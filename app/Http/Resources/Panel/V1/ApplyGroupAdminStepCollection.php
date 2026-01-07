<?php

namespace App\Http\Resources\Panel\V1;

use Illuminate\Http\Resources\Json\ResourceCollection;

class ApplyGroupAdminStepCollection extends ResourceCollection
{
    public $lang;
    public $structure_type;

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
                if (!empty($item->form)) {
                    $form = $item->form;
                    $mission = $item->mission;
                    $amount = $item->amount;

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


                    $result['id'] = $item->id;
                    $result['type'] = $form->type;
                    $result['full_label'] = $mission->full_name;
                    $result['expert'] = new ExpertResource($item->expert);;
                    $result['status'] = $amountStatus;
                    $result['value'] = $amountValue;
                    $result['position'] = $item->parent->position;
                    $result['updated_at'] = $amountUpdatedAt;
                    $result['updated_user'] = $amountUpdatedUser;
                    return $result;
                }

            })->sortBy("position");
        }
        return $data;
    }


}
