<div id="actions" class="row filter_box" xmlns="">
    <div class="row">
        <div class="col-md-2">
            <x-user-list class="urlAddParameterFilterApplyAssessmentReport" filter="true"/>
        </div>
        <div class="col-md-2">
            <x-user-list-by-role-select
                name="apply_assessment_operator_id"
                id="apply_assessment_operator_idFilter"
                title="Apply assessment operator"
                class="urlAddParameterFilterApplyAssessmentReport "
                selected="{{ old('apply_assessment_operator_id',request()->get('apply_assessment_operator_id','')) }}"
                :role="\App\Constants\RoleConstant::OPERATORS_ROLES"/>
        </div>
        <div class="col-md-2">
            <x-user-list-by-role-select
                name="submit_assessment_operator_id"
                id="submit_assessment_operator_idFilter"
                title="Submit assessment operator"
                class="urlAddParameterFilterApplyAssessmentReport "
                selected="{{ old('submit_assessment_operator_id',request()->get('submit_assessment_operator_id','')) }}"
                :role="\App\Constants\RoleConstant::OPERATORS_ROLES"/>
        </div>

        <div class="col-lg">
            @component('components.form.select',[
                    'items'=> [
                        'positive' => __("Positive"),
                        'negative' => __("Negative"),
                        ],
                    'itemsKeyValue' => true,
                    'name' => 'assessment_result',
                    "id" => "assessment_result",
                    "class" => "urlAddParameterFilterApplyAssessmentReport",
                    'pleasechoose' => 'Please Choose',
                    'label' => 'نتیجه اسسمنت ',
                    'selected' => request()->get('assessment_result','')
                ])@endcomponent
        </div>


        <div class="col-sm-2">
            @component('components.form.select',[
                    'items'=> [
                        'complete_document_date' => __("تاریخ تکمیل مدارک"),
                        'assessment_submit_date' => __("Assessment submit date"),
                        'assessment_result_date' => __("Assessment result date"),
                        ],
                    'itemsKeyValue' => true,
                    'name' => 'date_type',
                    "id" => "date_type",
                    "class" => "urlAddParameterFilterApplyAssessmentReport",
                    'pleasechoose' => 'Please Choose',
                    'label' => 'فیلتر بر اساس',
                    'selected' => request()->get('date_type','')
                ])@endcomponent
        </div>

        <div class="col-sm-2 col-lg">
            @component("components.form.input",[
                'value' => isset(request()->from_date) ? date("Y/m/d", strtotime(request()->from_date)) : NULL,
                'name' => 'from_date',
                'label' => 'From date',
                'class' => 'datepicker urlAddParameterFilterApplyAssessmentReport',
                'autocomplete' => "off",
                'placeholder' => 'Y/m/d',
                'attributes' => 'data-provide=datepicker placeholder=yyyy/mm/dd'
            ])@endcomponent
        </div>

        <div class="col-sm-2  col-lg">
            @component("components.form.input",[
                'value' => isset(request()->to_date) ? date("Y/m/d", strtotime(request()->to_date)) : NULL,
                'name' => 'to_date',
                'label' => 'To date',
                'class' => 'datepicker urlAddParameterFilterApplyAssessmentReport',
                'autocomplete' => "off",
                'placeholder' => 'Y/m/d',
                'attributes' => 'data-provide=datepicker placeholder=yyyy/mm/dd'
            ])@endcomponent
        </div>
    </div>
</div>
