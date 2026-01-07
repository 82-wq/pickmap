@extends(panelBladeType(), ["page_title"=> __('Based on label and operator')])

@php
    $columns = [
        ["name"=>"ID", "data"=> "id","className"=> "text-center"],
        ["name"=>"Client name", "data"=> "apply_id","className"=> "text-center","bSortable" => false],
        ["name"=>"Visa", "data"=> "visa_id","className"=> "text-center"],
        ["name"=>"Operator name", "data"=> "operator_id", "className"=> "text-center", "bSortable" => false],
        ["name"=>"Label", "data"=> "label_id","className"=> "text-center"],
    ];
@endphp

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('Based on label and operator'),
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @include('panel.applyReport.filter',['showUserList'=>true,'showVisaList'=>true])
                        @component('components.html.datatable',['columns' => $columns,'route'=>MakeUrl('applyreport.index')])@endcomponent
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
