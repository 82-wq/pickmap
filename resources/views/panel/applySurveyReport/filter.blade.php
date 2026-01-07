<div id="actions" class="row filter_box" xmlns="">
    <div>
        <div class="row  justify-content-between pb-4 pt-2">
            <div class="col-md-11">
                <div class="row">
                    <div class="col-md-2">
                        <div class="form-group">
                            <label >
                                وضعیت نظرسنجی
                                <span class="text-danger">*</span>
                            </label>
                            <select name="survey_is_active" id="survey_is_active" class="form-control select2 "
                                    onchange="FilterSurveyStatus(this);">
                                <option value="">تمام موارد</option>
                                <option value="1" {{ request()->get('survey_is_active') == '1' ? 'selected' : '' }}>فعال</option>
                                <option value="0" {{ request()->get('survey_is_active') == '0' ? 'selected' : '' }}>غیر فعال</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <x-survey-select :filter="true" id="survey_id" name="survey_id"
                                         class="urlAddParameterFilterApplySurveyReport"/>
                    </div>
                    <div class="col-md-2">
                        <x-visa-list class="urlAddParameterFilterApplySurveyReport visa_id" id="apply_filter_visa_id"
                                     filter="true"/>
                    </div>
                    <div class="col-md-2">
                        @component('components.form.select',[
                            "items" => [],
                            "filter" => true,
                            "label" => "Label",
                            "name" => "label_id",
                            "id" => "label_id",
                            "class" => "urlAddParameterFilterApplySurveyReport label_id",
                            "selected" => request()->get('label_id',''),
                        ])@endcomponent
                    </div>
                    <div class="col-md-2">
                        <x-user-list class="urlAddParameterFilterApplySurveyReport" filter="true"/>
                    </div>
                    <div class="col-md-2">
                        <x-user-list-by-role-select
                            name="operator_id"
                            id="apply_filter_operator_id2"
                            title="Choose operator"
                            class="urlAddParameterFilterApplySurveyReport"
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
                        \App\Constants\RoleConstant::ticketAll,
                        \App\Constants\RoleConstant::ticketExecutiveAll,
                        \App\Constants\RoleConstant::ticketFinancialAll,
                        \App\Constants\RoleConstant::ticketSkillAll,
                        \App\Constants\RoleConstant::ticketSkillByOperator,
                        \App\Constants\RoleConstant::ticketStudentAll,
                        \App\Constants\RoleConstant::ticketStudentByOperator,
                        ]"/>
                    </div>
                </div>
            </div>
            <div class="col-md-1">

                <div class="d-flex  justify-content-end gap-2">
                    <a href="{{ route('apply-survey-report.index') }}" title="حذف فیلتر ها"
                       class="btn btn-outline-danger">
                        <i class="fa fa-trash-alt"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
