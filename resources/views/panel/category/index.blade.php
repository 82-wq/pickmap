@extends(panelBladeType(), ["page_title"=> __('Categories')])

@php
    $columns = [
        ["name" => "ID",        "data" => "id", "className"=> "text-center"],
        ["name" => "Name",    "data"=> 'name', "className"=> "text-center"],
        ["name" => "Table name",    "data"=> 'model_name', "className"=> "text-center"],
        ["name" => "Visas",    "data"=> 'visas', "className"=> "text-center"],
        ["name" => "Action",    "data"=> 'action', "className"=> "text-center", "bSortable"=> false],
    ];
@endphp
@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('Categories') ,
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @include('components.html.create_button',[
                            'name' => 'categories',
                        ])
                        @include('components.html.datatable',['columns'=>$columns,'route' => MakeUrl('categories.index')])
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


