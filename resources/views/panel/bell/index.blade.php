@extends(panelBladeType(), ["page_title"=> __('Bells')])

@php
    $columns = [
        ["name"=>"ID", "data"=> "id","className"=> "text-center"],
        ["name"=>"Apply", "data"=> "apply_id","className"=> "text-center"],
        ["name"=>"Title", "data"=> "title","className"=> "text-center"],
        ["name"=>"Type", "data"=> "type","className"=> "text-center"],
        ["name"=>"Status", "data"=> "is_read", "className"=> "text-center"],
        ["name"=>"Send Date", "data"=> "show_date", "className"=> "text-center"],
        ["name"=>"Action", "data"=> "action", "className"=> "text-center", "bSortable" => false]
    ];
@endphp

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('Bells') ,
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @include('components.html.create_button',[
                           'name'=>'bells',
                           'modal' => true,
                           'target' => 'creatNewBellByFilter'
                       ])
                        @component('components.html.datatable',['columns' => $columns,'route'=>MakeUrl('bells.index')])@endcomponent
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('panel.bell.creatNewBellByFilter')
    @include('panel.bell.showBellModal')
@endsection
