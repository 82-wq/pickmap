@extends(panelBladeType(), ["page_title"=> __('Visas')])

@php
    $columns = [
        ["name"=>"ID",  "data"=> "id", "className"=> "text-center"],
        ["name"=>"Image",   "data"=> "image", "className"=> "text-center", "bSortable"=> false],
        ["name"=>"Name",    "data"=> "name", "className"=> "text-center", "bSortable"=> false],
//        ["name"=>"Type",    "data"=> "type", "className"=> "text-center", "bSortable"=> false],
        ["name"=>"Subclass",    "data"=> "subclass", "className"=> "text-center", "bSortable"=> false],
//        ["name"=>"Description", "data"=> 'description', "className"=> "text-center",  "bSortable"=> false],
        ["name"=>"Action",  "data"=> 'action', "className"=> "text-center", "bSortable"=> false],
     ];
@endphp

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('Visas') ,
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @include('components.html.create_button',['name'=>'visas'])
                        @component('components.html.datatable',['columns' => $columns,'route'=>MakeUrl('visas.index')])@endcomponent
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
