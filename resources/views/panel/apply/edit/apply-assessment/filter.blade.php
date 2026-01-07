<div id="actions" class="row " xmlns="">
    <div>
        <div class="row mt-2">
            <div class="col-md-3">
                <x-job-codes-list-select id="job_code_filter" class="urlAddParameterFilterApplyAssessment"/>
            </div>
            <div class="col-md-3">
                <x-apprasser-organization-select id="apprasser_organization_filter" class="urlAddParameterFilterApplyAssessment"/>
            </div>
            <div class="col-md-2">
                @component('components.form.select',[
                             'items' => \App\Constants\ApplyAssessmentConstant::AssessmentResultKeyValue,
                             'itemsKeyValue' => true,
                             'name' => 'assessment_result',
                             'id' => 'assessment_result_filter',
                             'label' => 'Assessment result',
                             'class' => 'urlAddParameterFilterApplyAssessment ',
                         ])@endcomponent
            </div>
            <div class="col-md-2">
                @component('components.form.select',[
                               'items' => \App\Constants\ApplyAssessmentConstant::AssessmentScoreKeyValue,
                               'itemsKeyValue' => true,
                               'name' => 'assessment_score',
                               'id' => 'assessment_score_filter',
                               'label' => 'Assessment score',
                                 'class' => 'urlAddParameterFilterApplyAssessment ',
                           ])@endcomponent
            </div>
            <div class="col-2">
                <label><p></p></label>
                <a href="{{ MakeFilterDeleteUrl('apply-assessment','apply-assessment') }}"
                   class="btn btn-outline-danger btn-block  d-block w-100">
                    {{ __("Del filter") }}
                </a>
            </div>
        </div>
    </div>
</div>



