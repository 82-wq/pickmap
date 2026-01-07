<?php

namespace App\Http\Resources\Application\V3;
use \App\Http\Resources\Application\V3\ApplySummeryLabelCollection;
use App\Models\ApplyLabelDuration;
use App\Models\Label;
use Illuminate\Http\Resources\Json\ResourceCollection;

class ApplySummeryCollection extends ResourceCollection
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
            'status' => 'success',
            'message' => 'عملیات دریافت اطلاعات انجام شد',
        ];
    }

    public function toArray($request)
    {
        $data = NULL;
        if (!empty($this->collection[0])) {
            $data = $this->collection->map(function ($item) use ($request) {
                $APPLY_ID = (int) $item->id;
                return array(
                    'id' => $APPLY_ID,
                    'is_active' => (bool) $item->is_active,
                    'operator_id' => (int) $item->operator_id,
                    'operator_name' => (!empty($item->operator)) ? $item->operator->full_name : null,
                    'visa_id' => (int) $item->visa->id,
                    'visa_name' => (string) $item->visa->just_name,
                    'case_number' => (int) $item->case_number,
                    'gift_wallet' => (int) $item->gift_wallet,
                    'balance_gift_wallet' => (int) $item->balance_gift_wallet,
                    'visa' => $this->Visa($item->visa?:null),
                    'show_case_number' => $item->show_case_number,
                    'stopped_by_finance' => (boolean) $item->stopped_by_finance,
                    "current_label" =>  $this->Label($item->label?:null),
                    "visa_labels" => !empty($item->visa->id)
                        ? $this->generateVisaLabels($item->visa->id,$APPLY_ID)
                        : null,
                    'package_name' => !empty($item->package) ? $item->package->en_name : null,
                );
            });
        }
        return $data;
    }

    private function generateVisaLabels($VisaID,$APPLY_ID)
    {
        $arr = [];
        $parents = Label::query()
            ->where(['visa_id'=>$VisaID,'parent_id' => 0,'show_for_client'=>1])
            ->select(['id','name','en_name','show_for_client','text_color','bg_color'])
            ->orderBy('position','ASC')->get();
        if($parents){
            foreach ($parents as $parent){
                $child_arr = [];
                $childList = Label::query()
                    ->where(['visa_id'=>$VisaID,'parent_id' => $parent->id,'show_for_client'=>1])
                    ->select(['id','step_duration','min_step_duration','name','en_name','show_for_client','text_color','bg_color'])
                    ->orderBy('position','ASC')->get();
                $parentIsActive = false;
                if($childList){
                    foreach ($childList as $child){
                        //check is active
                        $check = ApplyLabelDuration::query()
                            ->where(['apply_id'=>$APPLY_ID,'label_id'=>$child->id,'is_active'=>1])
                            ->orderBy('created_at','ASC')->exists();
                        if($check) {
                            $childIsActive = true;
                            $parentIsActive = true;
                        }else{
                            $childIsActive = false;
                        }

                        //check enter date
                        $enterDateCheck = ApplyLabelDuration::query()
                            ->where(['apply_id'=>$APPLY_ID,'label_id'=>$child->id])
                            ->select(['id','created_at','operator_id'])
                            ->with(['operator:id,first_name,last_name'])
                            ->orderBy('created_at','ASC')->first();

                        $child_new_arr = [
                            'is_active' => $childIsActive,
                            'step_duration' => $child->step_duration??null,
                            'min_step_duration' => $child->min_step_duration??null,
                            'date_enter' => isset($enterDateCheck) ? $enterDateCheck->show_created_at : null,
                            'name' => $child->name,
                            'en_name' => $child->en_name,
                            'show_for_client' => (boolean) $child->show_for_client,
                            'full_name' => $child->full_name,
                            'text_color' => $child->text_color,
                            'bg_color' => $child->bg_color,
                            'operator_name' => isset($enterDateCheck) && !empty($enterDateCheck->operator)
                                ? $enterDateCheck->operator->full_name
                                : null,
                        ];
                        array_push($child_arr,$child_new_arr);
                    }
                }
                $new_arr = [
                    'is_active' => $parentIsActive,
                    'name' => $parent->name,
                    'en_name' => $parent->en_name,
                    'full_name' => $parent->full_name,
                    'show_for_client' => (boolean) $parent->show_for_client,
                    'text_color' => $parent->text_color,
                    'bg_color' => $parent->bg_color,
                    'child' => $child_arr,
                ];
                array_push($arr,$new_arr);
            }
        }
        return $arr;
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
            'text_color' => $label['text_color'],
            'bg_color' => $label['bg_color'],
            'full_name' => $label['full_name'],
            'min_step_duration' => $label['min_step_duration'],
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
