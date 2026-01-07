<div id="actions" class="row filter_box" xmlns="">
    <div>
        <div class="row  justify-content-between pb-4 pt-2">
            <div class="col-md-10">
                <div class="row">
                    <div class="col-md-4">
                        @component('components.form.input',[
                            'name' => 'search',
                            'label' => 'عنوان نظرسنجی',
                            'class' => 'SetSearchAndReload',
                            'placeholder' => 'جستجو عنوان',
                            'attributes' => ' oninput=delayToRun(function(){SetSearchAndReload()},1000); ',
                            'dir' => 'rtl'
                        ])@endcomponent
                    </div>
                    <div class="col-md-2">
                        @component('components.form.select',[
                            'items' => \App\Constants\SurveyConstant::IS_ACTIVE_OR_NOT_FILTER,
                            'itemsKeyValue' => true,
                            'filter' => true,
                            'label' => 'Status',
                            'name' => 'is_active',
                            'class' => 'urlAddParameterFilterSurvey ',
                            "styleFormGroup"=>'margin-bottom:0px!important;',
                        ])@endcomponent
                    </div>
                </div>
            </div>
            <div class="col-md-2">

                <div class="d-flex  justify-content-end gap-2">
                    <a href="{{ route('survey.index') }}" title="حذف فیلتر ها"
                       class="btn btn-outline-danger">
                        <i class="fa fa-trash-alt"></i>
                    </a>
                    <button type="button" class="btn border-primary btn-primary font-12" data-bs-target="#createSurveyModal"
                            data-id="0" data-bs-toggle="modal">
                        {{ __("Create new survey") }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
