@extends(panelBladeType(), ["page_title"=> __('Events')])

@php
    $columns = [
        ["name"=>"ID", "data"=> "id", "className" => "text-center"],
        ["name"=>"Visa", "data"=> "visa_id", "className" => "text-center"],
        ["name"=>"Name", "data"=> "name", "className" => "text-center"],
        ["name"=>"En Name", "data"=> "en_name", "className" => "text-center"],
        ["name"=>"Action", "data"=> 'action', "className" => "text-center", "bSortable" => false],
    ];
@endphp

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('Events') ,
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @include('panel.item.filter',['showUserList'=>true,'showVisaList'=>true,'for'=>true])
                        @component('components.html.datatable',['columns' => $columns,'pageLength'=>2000,'route'=>MakeUrl('items.index')])@endcomponent
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('panel.item.editItemModal')
@endsection
