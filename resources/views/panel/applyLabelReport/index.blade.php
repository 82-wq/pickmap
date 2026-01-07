@extends(panelBladeType(), ["page_title"=> __('Reporting based on file card')])

@php
    $columns = [
        ["name"=>"ID", "data"=> "id","className"=> "text-center","bSortable" => false],
        ["name"=>"Full Name", "data"=> "full_name","className"=> "text-center", "bSortable" => false],
        ["name"=>"Total file", "data"=> "total_file","className"=> "text-center", "bSortable" => false],
        ["name"=>"action", "data"=> "action","className"=> "text-center" ,"bSortable" => false],
    ];
@endphp

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('Reporting based on file card'),
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @include('panel.applyLabelReport.filter',['showVisaList'=>true])

                    @component('components.html.datatable',['columns' => $columns,'route'=>MakeUrl('apply-label-report.datatable')])@endcomponent
                    </div>
                </div>
            </div>
        </div>
    </div>


    @include('panel.applyLabelReport.showOperatorUserReportModal')
@endsection
