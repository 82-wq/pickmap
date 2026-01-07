@extends(panelBladeType(), ["page_title"=> __('Errors')])

@php
    $columns = [
        ["name"=>"ID", "data"=> "id", "className"=> "text-center"],
        ["name"=>"Name", "data"=> "name", "className"=> "text-center"],
        ["name"=>"English name", "data"=> "en_name", "className"=> "text-center"],
        ["name"=>"Action", "data"=> 'action', "className"=> "text-center", "bSortable"=> false],
    ];
@endphp

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('Errors') ,
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @include('components.html.create_button',[
                           'name'=>'errors',
                           'modal' => true,
                           'target' => 'formErrorModal'
                       ])
                        @component('components.html.datatable',['columns' => $columns,'route'=>MakeUrl('errors.index')])@endcomponent
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('panel.error.formErrorModal')
@endsection

