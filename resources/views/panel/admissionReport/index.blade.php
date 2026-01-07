@extends(panelBladeType(), ["page_title"=> __('Report by Admission')])

@php
    $columns = [
        ["name"=>"ID","data"=> "id","className"=> "text-center","bSortable" => false],
        ["name"=>"Client", "data"=> "full_name","className"=> "text-center", "bSortable" => false],
        ["name"=>"Institute","data"=> "institute_name","className"=> "text-center", "bSortable" => false],
        ["name"=>"Course","data"=> "course","className"=> "text-center", "bSortable" => false],
        ["name"=>"agent","data"=> "agent","className"=> "text-center", "bSortable" => false],
        ["name"=>"Start term","data"=> "start_term","className"=> "text-center", "bSortable" => false],
        ["name"=>"Years","data"=> "start_term_year","className"=> "text-center", "bSortable" => false],
        ["name"=>"Date of meeting final course","data"=> "date_of_meeting_final_course","className"=> "text-center", "bSortable" => false],
        ["name"=>"Date sent to agent","data"=> "date_sent_to_agent","className"=> "text-center", "bSortable" => false],
        ["name"=>"Application registration date","data"=> "application_registration_date","className"=> "text-center", "bSortable" => false],
        ["name"=>"Date of receiving the result","data"=> "date_of_receiving_the_first_result","className"=> "text-center", "bSortable" => false],
        ["name"=>"Date of receiving the final result","data"=> "date_of_receiving_the_result","className"=> "text-center", "bSortable" => false],
        ["name"=>"Date of receipt of coe","data"=> "date_receipt_coe","className"=> "text-center", "bSortable" => false],
        ["name"=>"Date of visa lodgement","data"=> "date_of_visa_lodgement","className"=> "text-center", "bSortable" => false],
        ["name"=>"Date of visa grant","data"=> "date_of_visa_grant","className"=> "text-center", "bSortable" => false],
        ["name"=>"action",    "data"=> "action","className"=> "text-center" ,"bSortable" => false],
    ];




@endphp

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('Report by Admission'),
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-end gap-2 align-items-center">
                            @can('exportExcel')
                                <button onclick="downloadExcel();" class="btn btn-soft-success">
                                    <i class="fa fa-download"></i>
                                    Excel
                                    <span class="d-none excelDownload_Loading">
                                    <x-spinner-15px/>
                                </span>
                                </button>
                            @endcan
                            <a href="{{ route('admission-report.index') }}"
                               class="btn btn-outline-danger">
                                {{ __("Del filter") }}
                            </a>
                        </div>
                        @include('panel.admissionReport.filter',['showVisaList'=>false,'admissionUsers' => $admissionUsers ])

                        @component('components.html.datatable',['columns' => $columns,'route'=>MakeUrl('admission-report.datatable')])@endcomponent
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('panel.admissionReport.admissionModal')
{{--    @include('panel.admissionReport.showAdmissionReportModal')--}}
@endsection

@push('js')
    <script>
        function downloadExcel(){
            openLoading(true,'excelDownload_Loading')
            window.location.href = window.location.href+"&export=excel";
            delayToRun(function (){openLoading(false,'excelDownload_Loading')},3000);
        }
    </script>
@endpush
