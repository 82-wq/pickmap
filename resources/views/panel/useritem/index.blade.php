@extends(panelBladeType(), ["page_title"=> __('Executive Step')])

@php
    $columns = [
        ["name"=>"ID", "data"=> "id", "className"=> "text-center"],
        ["name"=>"Client name", "data"=> "user_id", "className"=> "text-center"],
        ["name"=>"Item Name", "data"=> "item_id", "className"=> "text-center"],
        ["name"=>"For", "data"=> "for", "className"=> "text-center"],
        ["name"=>"Value", "data"=> "value", "className"=> "text-center"],
        ["name"=>"Status", "data"=> "status", "className"=> "text-center"],
        ["name"=>"Created At", "data"=> "created_at", "className"=> "text-center"],
        ["name"=>"Action", "data"=> "action", "className"=> "text-center", "bSortable"=> false],
     ];
@endphp

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('Executive Step')
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @component('components.html.datatable',['columns' => $columns,'route'=> MakeUrl('useritems.index')])@endcomponent
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('panel.useritem.changeStatusUserItemModal')
@endsection
