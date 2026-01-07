@extends(panelBladeType(), ["page_title"=> __('Report based on field selection')])

@php
    $columns = [
        ["name"=>"ID","data"=> "id","className"=> "text-center","bSortable" => false],

        ["name"=>"Client", "data"=> "full_name","className"=> "text-center", "bSortable" => false],
        ["name"=>"Institute","data"=> "institute_name","className"=> "text-center", "bSortable" => false],
        ["name"=>"Course","data"=> "course","className"=> "text-center", "bSortable" => false],
        ["name"=>"Year/start term","data"=> "yearStart","className"=> "text-center", "bSortable" => false],
        ["name"=>"Relation state/Age","data"=> "clientAge","className"=> "text-center", "bSortable" => false],
        ["name"=>"Children number","data"=> "children_number","className"=> "text-center", "bSortable" => false],

        ["name"=>"Language certificate","data"=> "lng","className"=> "text-center", "bSortable" => false],

        ["name"=>"Status","data"=> "offer_status","className"=> "text-center", "bSortable" => false],


        ["name"=>"action",    "data"=> "action","className"=> "text-center" ,"bSortable" => false],
    ];




@endphp

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('Report based on field selection'),
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @include('panel.fieldSelectionReportController.filter',['showVisaList'=>false ])

                        @component('components.html.datatable',['columns' => $columns,'route'=>MakeUrl('field-selection-report.datatable')])@endcomponent
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('panel.fieldSelectionReportController.fieldSelectionReportModalINFO')
{{--    @include('panel.admissionReport.showAdmissionReportModal')--}}
@endsection
