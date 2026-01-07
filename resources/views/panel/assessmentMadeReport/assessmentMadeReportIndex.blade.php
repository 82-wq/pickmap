@extends(panelBladeType(), ["page_title"=> __('Report by Admission')])

@php
    $columns = [
        ["name"=>"ID","data"=> "id","className"=> "text-center","bSortable" => false],
        ["name"=>"Client", "data"=> "full_name","className"=> "text-center", "bSortable" => false],
        ["name"=>"Assessment result", "data"=> "assessment_result","className"=> "text-center", "bSortable" => false],
        ["name"=>"Final course code", "data"=> "final_course_code","className"=> "text-center", "bSortable" => false],
        ["name"=>"Date received", "data"=> "date_received","className"=> "text-center", "bSortable" => false],
        ["name"=>"Description", "data"=> "description","className"=> "text-center", "bSortable" => false],

    ];




@endphp

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('Report by assessments made'),
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @include('panel.assessmentMadeReport.filter',['showUserList'=>true])

                    @component('components.html.datatable',['columns' => $columns,'route'=>MakeUrl('assessments-made-report.datatable')])@endcomponent
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
