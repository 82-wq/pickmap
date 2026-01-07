<?php

namespace App\Http\Requests\Api\Panel\V3\Invitation;

use App\Constants\AustralianFamilyConstant;
use App\Constants\CountryConstant;
use App\Constants\InvitationsConstant;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use PHPUnit\TextUI\XmlConfiguration\Constant;

class UpdateRequest extends FormRequest
{

    protected function prepareForValidation() {}

    public function rules()
    {

        return [
            'id' => 'required|integer|exists:invitations,id',
            'user_id' => 'required|integer|exists:users,id',
            'apply_id' => 'required|integer|exists:applies,id',
            'visa_id' => 'required|integer|exists:visas,id',
            'state_id' => 'nullable|integer|exists:states,id',
            'invitation_operator_id' => 'required|integer|exists:users,id',
            'apply_operator_id' => 'nullable|integer|exists:users,id',
            'job_code_id' => 'required|integer|exists:job_codes,id',
            'date_of_Registration_eoi' => 'nullable|date',
            'score_eoi' => 'nullable|integer',
            'subclass' => 'nullable|in:' . implode(',', InvitationsConstant::SubclassKey),
            'first_invitation_date' => 'nullable|date',
            'first_invitation_deadline' => 'nullable|date',
            'state_application_registration_date' => 'nullable|date',
            'final_invitation_result' => 'nullable|in:' . implode(',', InvitationsConstant::FinalInvitationResultKey),
            'receiving_final_invitation_date' => 'nullable|date',
            'lodge_status_of_case' => 'nullable|in:' . implode(',', InvitationsConstant::LodgeStatusOfCaseKey),
            'lodge_date' => 'nullable|date',
            'visa_result' => 'nullable|in:' . implode(',', InvitationsConstant::VisaResultKey),
            'visa_result_date' => 'nullable|date',

            'appraiser_organization_has_comment' => 'nullable|boolean',
            'appraiser_organization_comment_date' => 'nullable|date',
            'appraiser_organization_comment_has_deadline_date' => 'nullable|boolean',
            'appraiser_organization_comment_deadline_date' => 'nullable|date',
        ];

    }
}
