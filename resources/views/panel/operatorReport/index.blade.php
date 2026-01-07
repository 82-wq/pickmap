@extends(panelBladeType(), ["page_title"=> __('Apply Lineup')])

@php
    $columns = [
        ["name"=>"ID", "data"=> "id","className"=> "text-center","bSortable" => false],
        ["name"=>"Avatar", "data"=> "avatar","className"=> "text-center","bSortable" => false],
        ["name"=>"Full Name", "data"=> "full_name","className"=> "text-center", "bSortable" => false],
        ["name"=>"Active file", "data"=> "active_file","className"=> "text-center", "bSortable" => false],
        ["name"=>"De-Active file", "data"=> "de_active_file","className"=> "text-center", "bSortable" => false],
        ["name"=>"action", "data"=> "action","className"=> "text-center" ,"bSortable" => false],
    ];
@endphp

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('Apply report'),
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @include('panel.operatorReport.filter',['showVisaList'=>true])

                    @component('components.html.datatable',['columns' => $columns,'route'=>MakeUrl('operatorreport.datatable')])@endcomponent
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('panel.operatorReport.showOperatorUserReportModal')
@endsection
