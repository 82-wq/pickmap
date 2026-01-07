@extends(panelBladeType(), ["page_title"=> __('Apply label change report')])

@php
    $columns = [
        ["name"=>"ID", "data"=> "id","className"=> "text-center","bSortable" => false],
//        ["name"=>"Operator", "data"=> "operator","className"=> "text-center","bSortable" => false],
        ["name"=>"Client", "data"=> "apply","className"=> "text-center", "bSortable" => false],
        ["name"=>"visa", "data"=> "visa","className"=> "text-center", "bSortable" => false],
        ["name"=>"Change step by", "data"=> "operator_id","className"=> "text-center", "bSortable" => false],
        ["name"=>"Step", "data"=> "label","className"=> "text-center", "bSortable" => true],
        ["name"=>"Date of entering the stage", "data"=> "created_at","className"=> "text-center", "bSortable" => false],
    ];
@endphp

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('Apply label change report'),
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @include('panel.applyLabelChangesReport.filter')
                        @component('components.html.datatable',['columns' => $columns,'route'=>MakeUrl('apply-label-changes-report.datatable')])@endcomponent
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
