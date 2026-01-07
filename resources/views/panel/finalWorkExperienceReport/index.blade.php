@extends(panelBladeType(), ["page_title"=> __('Apply Lineup')])

@php
    $columns = [
        ["name"=>"ID", "data"=> "id","className"=> "text-center","bSortable" => false],
        ["name"=>"Full Name", "data"=> "full_name","className"=> "text-center", "bSortable" => false],
        ["name"=>"Label", "data"=> "label","className"=> "text-center", "bSortable" => false],
        ["name"=>"Final Code job", "data"=> "final_work_experience_code","className"=> "text-center", "bSortable" => true],
        ["name"=>"Course title", "data"=> "course_title","className"=> "text-center", "bSortable" => true],
        ["name"=>"Appraiser organization", "data"=> "appraiser_organization","className"=> "text-center", "bSortable" => true],
        ["name"=>"Reference number", "data"=> "reference_number","className"=> "text-center", "bSortable" => true],
    ];
@endphp

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('Work experience report'),
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @include('panel.finalWorkExperienceReport.filter')
                        @component('components.html.datatable',['columns' => $columns,'route'=>MakeUrl('final-work-experience-report.datatable')])@endcomponent
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
