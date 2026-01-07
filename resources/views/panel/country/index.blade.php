@extends(panelBladeType(), ["page_title"=> __('Countries')])

@php
    $columns = [
        ["name"=>"ID", "data"=> "id", "className"=> "text-center max-width-50"],
        ["name"=>"Name", "data"=> "name", "className"=> "text-center"],
        ["name"=>"Abbreviation", "data"=> 'abbreviation', "className"=> "text-center max-width-100"],
        ["name"=>"Currency", "data"=> 'currency', "className"=> "text-center max-width-100"],
        ["name"=>"Is Visible", "data"=> 'is_visible', "className"=> "text-center max-width-100"],
        ["name"=>"Action", "data"=> 'action', "className"=> "text-center max-width-100", "bSortable"=> false],
    ];
@endphp

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('Countries') ,
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @include('components.html.create_button',['name'=>'countries'])
                        @component('components.html.datatable',['columns' => $columns,'route'=>MakeUrl('countries.index')])@endcomponent
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

