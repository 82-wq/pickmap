<div id="actions" class="row " xmlns="">
    <div>
        <div class="row mt-2">
            <div class="col-md-3">
                <x-user-list-by-role-select
                    name="invitation_operator_id"
                    id="invitation_operator_idFilter"
                    title="Invitation operator"
                    class="urlAddParameterFilterInvitation "
                    selected="{{ old('invitation_operator_id',request()->get('invitation_operator_id','')) }}"
                    :role="[\App\Constants\RoleConstant::SUPER_ADMIN,
                        \App\Constants\RoleConstant::ADMIN,
                        \App\Constants\RoleConstant::AUDIT_AGENT,
                        \App\Constants\RoleConstant::LAWYER_AGENT,
                        \App\Constants\RoleConstant::ACCOUNTANT_AGENT,
                        \App\Constants\RoleConstant::ACCOUNTANT_AGENT_888,
                        \App\Constants\RoleConstant::EXECUTION_AGENT_888,
                        \App\Constants\RoleConstant::EXECUTION_AGENT_188,
                        \App\Constants\RoleConstant::EXECUTION_AGENT_888_Limit,
                        \App\Constants\RoleConstant::EXECUTION_AGENT_Skill,
                        \App\Constants\RoleConstant::executionAgent,
                        \App\Constants\RoleConstant::EXECUTION_AGENT_Skill_Student,
                        \App\Constants\RoleConstant::Operator_Skill,
                        \App\Constants\RoleConstant::Operator_Student,
                        \App\Constants\RoleConstant::Operator_skill_and_student,
                        \App\Constants\RoleConstant::EXECUTION_AGENT_Student,
                        \App\Constants\RoleConstant::EXECUTION_AGENT_Skill_Operator,
                        \App\Constants\RoleConstant::EXECUTION_AGENT_Student_Operator,
                        ]"/>
            </div>
            <div class="col-md-3">
                <x-a-u-dstates name="state_id" id="stateFilter" label="State"  class="urlAddParameterFilterInvitation " :filter="true"/>
            </div>
            <div class="col-md-3">
                @component('components.form.select',[
                    "items" => \App\Constants\InvitationsConstant::SubclassKeyValue,
                    'itemsKeyValue' => true,
                    "label" => "Subclass",
                    "name" => "subclass",
                    "id" => "subclassFilter",
                    'filter' => true,
                    "class" => "urlAddParameterFilterInvitation ",
                    "selected" => request()->get('subclass',''),
                ])@endcomponent
            </div>
            <div class="col-md-3">
                @component('components.form.select',[
                    "items" => \App\Constants\InvitationsConstant::FinalInvitationResultKeyValue,
                    'itemsKeyValue' => true,
                    "label" => "Final invitation result",
                    "name" => "final_invitation_result",
                    "id" => "final_invitation_result_filter",
                    'filter' => true,
                    "class" => "urlAddParameterFilterInvitation ",
                    "selected" => request()->get('final_invitation_result',''),
                ])@endcomponent
            </div>
            <div class="col-md-3">
                @component('components.form.input',[
                    'name' => 'first_invitation_date',
                    'id' => 'first_invitation_dateFilter',
                    'label' => 'First invitation date',
                    'class' => 'datepicker urlAddParameterFilterInvitation',
                    'attributes' => 'data-provide=datepicker ',
                        'inputStyle' => 'min-height: 47px;' ,
                ])@endcomponent
            </div>
            <div class="col-md-3">
                @component('components.form.input',[
                    'name' => 'first_invitation_deadline',
                    'id' => 'first_invitation_deadlineFilter',
                    'label' => 'First invitation deadline',
                    'class' => 'datepicker urlAddParameterFilterInvitation',
                    'attributes' => 'data-provide=datepicker ',
                    'inputStyle' => 'min-height: 47px;' ,
                ])@endcomponent
            </div>
            <div class="col-md-2">
                @component('components.form.select',[
                    "items" => \App\Constants\InvitationsConstant::LodgeStatusOfCaseKeyValue,
                    'itemsKeyValue' => true,
                    "label" => "Lodge status of case",
                    "name" => "lodge_status_of_case",
                    "id" => "lodge_status_of_case_filter",
                    'filter' => true,
                    "class" => "urlAddParameterFilterInvitation ",
                    "selected" => request()->get('lodge_status_of_case',''),
                ])@endcomponent
            </div>
            <div class="col-md-2">
                @component('components.form.select',[
                    "items" => \App\Constants\InvitationsConstant::VisaResultKeyValue,
                    'itemsKeyValue' => true,
                    "label" => "Visa result",
                    "name" => "visa_result",
                    "id" => "visa_result_filter",
                    'filter' => true,
                    "class" => "urlAddParameterFilterInvitation ",
                    "selected" => request()->get('visa_result',''),
                ])@endcomponent
            </div>
            <div class="col-2">
                <label><p></p></label>
                <a href="{{ MakeFilterDeleteUrl('invitations','invitation-V2') }}"
                   class="btn btn-outline-danger btn-block  d-block w-100">
                    {{ __("Del filter") }}
                </a>
            </div>
        </div>
    </div>
</div>

