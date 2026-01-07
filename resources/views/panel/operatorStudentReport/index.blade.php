@extends(panelBladeType(), ["page_title"=> __('Based on student operator')])

@php
    $columns = [
        ["name"=>"ID", "data"=> "id","className"=> "text-center","bSortable" => false],
        ["name"=>"Full Name", "data"=> "full_name","className"=> "text-center", "bSortable" => false],
        ["name"=>"Total file", "data"=> "total_file","className"=> "text-center", "bSortable" => false],
        ["name"=>"Active file", "data"=> "active_file","className"=> "text-center", "bSortable" => false],
        ["name"=>"De-Active file", "data"=> "de_active_file","className"=> "text-center", "bSortable" => false],
        ["name"=>"action", "data"=> "action","className"=> "text-center" ,"bSortable" => false],
    ];
@endphp

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('Based on student operator'),
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @include('panel.operatorStudentReport.filter',['showVisaList'=>true])

                    @component('components.html.datatable',['columns' => $columns,'route'=>MakeUrl('operator-student-report.datatable')])@endcomponent
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('panel.operatorStudentReport.showOperatorUserReportModal')
@endsection
