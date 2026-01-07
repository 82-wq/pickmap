@extends(panelBladeType(), ["page_title"=> __('Address')])

@php
    $columns = [
        ["name" => "ID",        "data" => "id", "className"=> "text-center"],
        ["name" => "Client name", "data"=> "user_id", "className"=> "text-center"],
        ["name" => "Location", "data"=> "location", "className"=> "text-center"],
//        ["name" => "Country name", "data"=> "country_id", "className"=> "text-center"],
//        ["name" => "State name", "data"=> "state_id", "className"=> "text-center"],
//        ["name" => "City name", "data"=> "city_id", "className"=> "text-center"],
        ["name" => "From date", "data"=> 'from_date', "className"=> "text-center"],
        ["name" => "To date",   "data"=> 'to_date', "className"=> "text-center"],
        ["name" => "Address",   "data"=> 'address', "className"=> "text-center"],
        ["name" => "Status",    "data"=> 'status', "className"=> "text-center"],
        ["name" => "Action",    "data"=> 'action', "className"=> "text-center", "bSortable"=> false],
    ];
@endphp
@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('Address') ,
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @include('panel.address.filter',['showUserList'=>true])
                        @include('components.html.datatable',['table'=>'showAddressListTable','id'=>'showAddressListTable','columns'=>$columns,'route' => MakeUrl('addresses.index')])
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('panel.address.changeStatusAddressModal',['tableId'=>'showAddressListTable'])
    @include('panel.address.editAddressModal')
@endsection


