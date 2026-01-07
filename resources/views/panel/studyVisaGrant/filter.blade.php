<div class="d-flex justify-content-end gap-2 align-items-center mb-3">
    @canany(['exportExcel','admissionExportExcel'])
        <button onclick="downloadExcel();" class="btn btn-soft-success">
            <i class="fa fa-download"></i>
            Excel
            <span class="d-none excelDownload_Loading">
                                    <x-spinner-15px/>
                                </span>
        </button>
    @endcan
    <a href="{{ route('study-visa-grant.index') }}"
       class="btn btn-outline-danger">
        {{ __("Del filter") }}
    </a>
</div>
<div class="row">
    <div class="col-md-2">
        <x-select-user-id-fitlter-by-visa-id class="urlAddParameterFilterStudyVisaGrant" visaId="8" filter="true"/>
    </div>
    <div class="col-md-2">
        <x-aud-institute class="urlAddParameterFilterStudyVisaGrant" filter="true"/>
    </div>
    <div class="col-md-2">
        @component('components.form.select',[
            'items' => \App\Constants\AdmissionConstant::Affer_Status_Filter_Visa_Grant,
            'name' => 'offer_status',
            'label' => 'Admission status',
            'class'=> 'urlAddParameterFilterStudyVisaGrant',
            'filter' => true,
        ])@endcomponent
    </div>
    <div class="col-md-2">
        @component('components.form.select',[
                'filter' => true,
                'name' => 'filter_date_by',
                'label' => 'فیلتر بر اساس',
                'class' => ' urlAddParameterFilterStudyVisaGrant ',
                'itemsKeyValue' => true,
                'items' => [
                    'date_receipt_coe'=>'تاریخ دریافت COE',
                    'date_of_visa_grant'=>'تاریخ دریافت نتیجه ویزا',
                    'date_of_visa_lodgement'=>'تاریخ لاج ویزا',
                    'date_of_receiving_the_result'=>'تاریخ دریافت آفر نهایی',
                    'deletion_and_addition_date'=>'تاریخ جلسه حذف و اضافه',

                    ],
            ])@endcomponent
    </div>
    <div class="col-md-2">
        @component('components.form.input',[
            "label" => "از تاریخ",
            "type" => "date",
            "name" => "start_date_at",
            "class" => "urlAddParameterFilterStudyVisaGrant ",
             "inputStyle" => 'padding:13px 10px!important;',
            "value" => request()->get('start_date_at',''),
        ])@endcomponent
    </div>
    <div class="col-md-2">
        @component('components.form.input',[
            "label" => "تا تاریخ",
            "type" => "date",
            "name" => "end_date_at",
            "class" => "urlAddParameterFilterStudyVisaGrant ",
            "inputStyle" => 'padding:13px 10px!important;',
            "value" => request()->get('end_date_at',''),
        ])@endcomponent
    </div>
</div>
<div id="actions" class="row" xmlns="">

    <div class="col-md-1">
        @component('components.form.select',[
            'filter' => true,
            'name' => 'start_term_year',
            'id' => 'start_term_year_FilterStudyVisaGrant',
            'label' => 'Choose year',
            'class' => ' urlAddParameterFilterStudyVisaGrant ',
            'items' => \App\Constants\DateConstant::yearsList,
        ])@endcomponent
    </div>
    <div class="col-md-1">
        @component('components.form.select',[
            'filter' => true,
            'name' => 'start_term',
            'id' => 'start_term_FilterStudyVisaGrant',
            'label' => 'Start term',
            'class' => ' urlAddParameterFilterStudyVisaGrant ',
            'items' => \App\Constants\DateConstant::monthsList,
        ])@endcomponent
    </div>
    <div class="col-md-2">
        <div class="d-flex justify-content-between align-items-center">
            <label>Agent</label>
            <div>
                <label>
                    بدون Agent
                    <input type="checkbox"
                           value="1"
                           class="urlAddParameterFilterStudyVisaGrant"
                           name="without_agent" id="without_agent">
                </label>
            </div>
        </div>
        @component('components.form.select',[
            'filter' => true,
            'name' => 'agent',
            'id' => 'agent_FilterStudyVisaGrant',
            'class' => ' urlAddParameterFilterStudyVisaGrant ',
            'items' => \App\Constants\AdmissionConstant::AGENT,
        ])@endcomponent
    </div>

    <div class="col-md-2">
        @component('components.form.select',[
            'filter' => true,
            'name' => 'sub_agent',
            'id' => 'sub_agent_FilterStudyVisaGrant',
            'label' => 'Sub Agent',
            'class' => ' urlAddParameterFilterStudyVisaGrant ',
            'items' => \App\Constants\AdmissionConstant::SUB_AGENT,
        ])@endcomponent
    </div>
    <div class="col-md-2">
        @component('components.form.select',[
            'filter' => true,
            'name' => 'followup_status',
            'id' => 'followup_status_FilterStudyVisaGrant',
            'label' => 'Followup status',
            'class' => ' urlAddParameterFilterStudyVisaGrant ',
            'items' => \App\Constants\AdmissionConstant::followup_status,
        ])@endcomponent
    </div>
    <div class="col-md-2">
        @component('components.form.select',[
            'filter' => true,
            'name' => 'with_ended',
            'id' => 'end_date_FilterStudyVisaGrant',
            'label' => 'پایان پیگیری',
            'class' => ' urlAddParameterFilterStudyVisaGrant ',
            'itemsKeyValue' => true,
            'items' => ['1'=>'اتمام پیگیری','0'=>'در حال پیگیری'],
        ])@endcomponent
    </div>
{{--    <div class="col-md-2">--}}
{{--        @component('components.form.select',[--}}
{{--            'filter' => true,--}}
{{--            'name' => 'has_reminder_date',--}}
{{--            'label' => 'یاداوری دارد؟',--}}
{{--            'class' => ' urlAddParameterFilterStudyVisaGrant ',--}}
{{--            'itemsKeyValue' => true,--}}
{{--            'items' => ['0'=>'یادآوری ندارد','1'=>'یادآوری دارد'],--}}
{{--        ])@endcomponent--}}
{{--    </div>--}}


</div>


@push('js')
    <script>
    </script>
@endpush
