<?php

namespace App\Http\Resources\Application\V3;

use App\Http\Resources\Application\V3\User\UserSummeryResource;
use App\Http\Resources\Panel\V3\SurveyResource;
use App\Models\ApplySurvey;
use App\Models\Survey;
use Illuminate\Http\Resources\Json\JsonResource;

class ApplyResource extends JsonResource
{
//    public function boot()
//    {
//        ApplyCollection::withoutWrapping();
//    }

    public $lang;

    public function LangInfo($lang)
    {
        $this->lang = $lang;
        return $this;
    }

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
        $applyLineup = new ApplyLinupCollection($this->applyLineup);
        $groups = (new GroupCollection($this->groups))->LangInfo($request->lang)->moreInfo($this->id, $this->user_id);
        $installments = $this->InstallmentCalculations($this->installments);
        $documents = $this->DocumentCalculations($this->apply_medias);
        return [
            'id'                      => $this->id,
            'file_number'             => $this->file_number,
            'is_active'               => $this->is_active,
            'contract_type'           => $this->contract_type,
            'contract_type_translation' => __($this->contract_type),
            'operator'                => !empty($this->operator) ? new UserSummeryResource($this->operator) : NULL,
            'lawyer_agent_name'       => !empty($this->lawyer) ? $this->lawyer->full_name : NULL,
            'accountant_name'         => !empty($this->accountant) ? $this->accountant->full_name : NULL,
            'expert_name'             => !empty($this->execution) ? $this->execution->full_name : NULL,
            'audit_agent_name'        => !empty($this->auditAgent) ? $this->auditAgent->full_name : NULL,
            'visa'                    => !empty($this->visa) ? $this->visa->full_name : NULL,
            'country'                 => !empty($this->country) ? $this->country->name : NULL,
            'state'                   => !empty($this->state) ? $this->state->name : NULL,
            'city'                    => !empty($this->city) ? $this->city->name : NULL,
            'package'                    => !empty($this->package) ? new ApplyPackageResource($this->package) : NULL,
            'family'                  => implode(", ",$this->family->pluck('full_name')->toArray()),
            'full_state_requirements' => $this->full_state_requirements,
            'survey'                  => $this->CheckSurveyActive($this->id,$this->visa_id,$this->label_id,$this->user_id),
            'status'                  => $this->status,
            'status_translation'                  => __($this->status),
            'groups'                  => $groups,
            'installments'            => $installments,
            'documents'               => $documents,
            'applyLineup'             => $applyLineup,
            'can_see_eoi_menu'        => in_array($this->visa_id,[9,6,11,17,22]),
            'contract_information' => [
                'sign_contract_date' => $this->show_sign_contract_date,
                'contract_end_date' => $this->show_contract_end_date,
                'contract_start_date' => $this->show_contract_start_date,
                'contract_renewal_date' => $this->show_contract_renewal_date,
                'contract_renewal_end_date' => $this->show_contract_renewal_end_date,
                'delivery_date_to_executive' => $this->show_delivery_date_to_executive,
                'delivery_date_to_client' => $this->show_delivery_date_to_client,
                'contract_status' => $this->contract_status,
                'contract_status_translation' => __($this->contract_status),
            ],
            'label' => [
                'id' => $this->label_id,
                'full_name' => !empty($this->label) ? $this->label->full_name : null,
                'text_color' => !empty($this->label) ? $this->label->text_color : null,
                'bg_color' => !empty($this->label) ? $this->label->bg_color : null,
            ]
        ];
    }

    private function CheckSurveyActive($APPLY_ID,$VISA_ID,$LABEL_ID,$USER_ID){
        $surveyArr = [];
        $surveysByVisa = Survey::query()
            ->where(['visa_id'=>$VISA_ID,'is_active'=>1,'is_for_visa' => 1])
            ->whereNull('deleted_at')
            ->orderBy('label_id','DESC')
            ->without(['visa','label'])
            ->pluck('id')->toArray();

        $surveysByLabel = Survey::query()
            ->where(['visa_id'=>$VISA_ID,'label_id' => $LABEL_ID,'is_for_visa' => 0,'is_active'=>1])
            ->whereNull('deleted_at')
            ->without(['visa','label'])
            ->pluck('id')->toArray();

        $allSurvey = array_unique(array_merge($surveysByVisa, $surveysByLabel));
        $surveys = Survey::query()->whereIn('id',$allSurvey)->get();
        if(!empty($surveys)){
            foreach ($surveys as $survey){
                $userSurvey = ApplySurvey::query()
                    ->where([
                                'survey_id'=> $survey->id,
                                //                    'visa_id'=> $survey->visa_id,
                                //                    'label_id'=> $survey->label_id,
                                'user_id'=> $USER_ID,
                            ])->first();

                if(!$userSurvey){
                    array_push($surveyArr, [
                        'id'=>$survey->id,
                        'title'=>$survey->title,
                        'number_of_questions'=>$survey->surveyQuestionsCount->count()]);
                }
            }
        }
        return !empty($surveyArr) ? $surveyArr : null;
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
        $notSend = $medias->whereNull('status')->count();
        $accept = $medias->where('status', 'accepted')->count();
        $reject = $medias->where('status', 'rejected')->count();
        return [
            'all'        => $medias->count(),
            'show_badge' => $notSend + $reject,
            'notSend'    => $notSend,
            'pending'    => $medias->where('status', 'pending')->count(),
            'accept'     => $accept,
            'reject'     => $reject,
        ];
    }

}
