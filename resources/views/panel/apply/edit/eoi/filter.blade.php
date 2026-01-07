<div id="actions" class="filter_box " xmlns="">
    <div class="row mb-2">
        <div class="col-sm-6 ">
            <h3>
                {{ __("EOI") }}
            </h3>
        </div>
        <div class="col-sm-6 d-flex justify-content-end gap-1">

            <div>
                <a href="{{ MakeFilterDeleteUrl('invitations','eoi') }}"
                   class="btn btn-outline-danger btn-block  d-block w-100">
                    {{ __("Del filter") }}
                </a>
            </div>
            <div>
                @include('components.html.button',[
                  'modal' => true,
                  'target' => 'createEoiModal',
                  'btnClass'  =>  'btn-primary wave-effect ',
                  'icon' => 'fe-plus',
                  'title' => 'Create New',
              ])
            </div>


        </div>
    </div>
    <div>
        <div class="row mt-2">
            <div class="col-md-3">
                <x-user-list-by-role-select
                    name="operator_id"
                    id="invitation_operator_idFilter"
                    title="Invitation operator"
                    class="urlAddParameterFilterEOI "
                    selected="{{ old('operator_id',request()->get('operator_id','')) }}"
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
                <x-a-u-dstates name="state_id" id="stateFilter" label="State"  class="urlAddParameterFilterEOI " :filter="true"/>
            </div>
            <div class="col-md-3">
                @component('components.form.select',[
                    "items" => \App\Constants\InvitationsConstant::SubclassKeyValue,
                    'itemsKeyValue' => true,
                    "label" => "Subclass",
                    "name" => "subclass",
                    "id" => "subclassFilter",
                    'filter' => true,
                    "class" => "urlAddParameterFilterEOI ",
                    "selected" => request()->get('subclass',''),
                ])@endcomponent
            </div>
{{--            <div class="col-md-3">--}}
{{--                @component('components.form.select',[--}}
{{--                    "items" => \App\Constants\InvitationsConstant::FinalInvitationResultKeyValue,--}}
{{--                    'itemsKeyValue' => true,--}}
{{--                    "label" => "Final invitation result",--}}
{{--                    "name" => "final_invitation_result",--}}
{{--                    "id" => "final_invitation_result_filter",--}}
{{--                    'filter' => true,--}}
{{--                    "class" => "urlAddParameterFilterEOI ",--}}
{{--                    "selected" => request()->get('final_invitation_result',''),--}}
{{--                ])@endcomponent--}}
{{--            </div>--}}
        </div>
    </div>
</div>

