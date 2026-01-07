@extends(panelBladeType(), ["page_title"=> __('Evaluator fee')])

@php
    $columns = [
        ["name"=>"ID","data"=> "id", "className"=> "text-center"],
        ["name"=>"Client Name","data"=> "user_id", "className"=> "text-center"],
        ["name"=>"Visa Name","data"=> 'visa_id', "className"=> "text-center"],
        ["name"=>"Label","data"=> 'label_id', "className"=> "text-center"],
        ["name"=>"Due date","data"=> 'payment_step', "className"=> "text-center"],
        ["name"=>"Price","data"=> 'price', "className"=> "text-center"],
        ["name"=>"Status","data"=> 'status', "className"=> "text-center"],
        ["name"=>"Action","data"=> 'action', "className"=> "text-center", "bSortable"=> false],
    ];
@endphp

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('Evaluator fee') ,
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @include('panel.evaluatorfee.filter',['showUserList'=>true,'showVisaList'=>true])
                        @include('components.html.datatable',['columns' => $columns,'route'=>MakeUrl('evaluatorfee.index')])
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('panel.evaluatorfee.showEvaluatorModal')
@endsection




