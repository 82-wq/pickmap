@php
    $columns = [
        ["name" => "ID",        "data"=> "id", "className"=> "text-center"],
        ["name" => "From date", "data"=> 'from_date', "className"=> "text-center"],
        ["name" => "To datee", "data"=> 'to_date', "className"=> "text-center"],
        ["name" => "Address",   "data"=> 'address', "className"=> "text-center"],
        ["name" => "Status",   "data"=> 'status', "className"=> "text-center"],
        ["name" => "Action",    "data"=> 'action', "className"=> "text-center", "bSortable"=> false],
    ];
@endphp

<div class="card">
    <div class="card-body">
        @include('components.html.datatable',['columns'=>$columns,'route' => MakeUrl('addresses.index')])
    </div>
</div>

@include('panel.address.changeStatusAddressModal')

