@extends(panelBladeType(), ["page_title"=> __('Discount Code')])

@php
    $columns = [
        ["name"=>"ID", "data"=> "id", "className"=> "text-center max-width-50"],
        ["name"=>"Discount Code", "data"=> "code", "className"=> "text-center"],
        ["name"=>"Price", "data"=> "price", "className"=> "text-center"],
        ["name"=>"Action", "data"=> 'action', "className"=> "text-center max-width-100", "bSortable"=> false],
    ];
@endphp

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('Discount Code') ,
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @include('components.html.create_button',['name'=>'discount-codes'])
                        @component('components.html.datatable',['columns' => $columns,'route'=>MakeUrl('discount-codes.datatable')])@endcomponent
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

