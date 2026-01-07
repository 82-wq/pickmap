<?php

namespace App\Http\Resources\Panel\V1;

use Illuminate\Http\Resources\Json\ResourceCollection;

class ApplyGroupFormCollection extends ResourceCollection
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
                    $amount = $item->amount;

                    $amountValue = Null;
                    $amountError = Null;
                    $amountStatus = 'notSend';
                    $amountNote = Null;
                    $amountCreatedAt = '----/--/--';
                    $amountUpdatedAt = '----/--/--';

                    if (!empty($amount)) {
                        // Amount Value
                        if ($form->type == 'file') {
                            $amountValue = url('/') . '/' . $amount->value;
                        }
                        else {
                            $amountValue = $amount->value;
                        }

                        // Amount Value
                        $amountError = $amount->error;

                        // Amount Value
                        $amountStatus = $amount->status;

                        // Amount Note
                        $amountNote = $amount->note;

                        // Amount Created At
                        $amountCreatedAt = changeDateFormat($amount->created_at, 'H:i Y-m-d');
                        $amountUpdatedAt = changeDateFormat($amount->updated_at, 'H:i Y-m-d');
                    }


                    $result['id'] = $item->id;
                    $result['type'] = $form->type;
                    $result['full_label'] = $form->full_label;
                    $result['full_content'] = $form->full_content;
                    $result['options'] = $form->options_json;
                    $result['form_field_json'] = $form->form_field_json;
                    $result['value'] = $amountValue;
                    $result['status'] = $amountStatus;
                    $result['error'] = (new ErrorResource($amountError))->LangInfo($request->lang);
                    $result['errors'] = (new ErrorCollection($form->errors))->LangInfo($request->lang);
                    $result['created_at'] = $amountCreatedAt;
                    $result['updated_at'] = $amountUpdatedAt;
                    return $result;
                }

            });
        }
        return $data;
    }
    // 'product' => new ProductResource($item->product),
}
