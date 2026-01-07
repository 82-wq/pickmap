@php
    $columns = [
        ["name" => "ID",        "data"=> "id", "className"=> "text-center"],
        ["name" => "From date", "data"=> 'from_date', "className"=> "text-center"],
        ["name" => "To date", "data"=> 'to_date', "className"=> "text-center"],
        ["name" => "Address",   "data"=> 'address', "className"=> "text-center ltr","style" => "direction:ltr !important;"],
        ["name" => "Status",   "data"=> 'status', "className"=> "text-center"],
        ["name" => "Action",    "data"=> 'action', "className"=> "text-center", "bSortable"=> false],
    ];
@endphp

<div class="modal fade" id="showAddressListModal" role="dialog" aria-modal="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content" style="min-height: 700px;">
            <div class="w-100 px-2 py-2">
                <div class="d-flex justify-content-between">
                    <h4>
                        {{ __("Client address list") }}
                    </h4>
                    @can('addresses.create')
                        @component('components.html.button',[
                            'modal' => true,
                            'target' => 'createAddressModal',
                            'btnClass' => 'btn-primary',
                            'icon' => 'fe-plus',
                            'title' => 'Add address',
                        ])@endcomponent
                    @endcan
                </div>
            </div>
            <div class="modal-body" id="address-list-info-modal-body">
                @include('components.html.datatable',[
                    'columns'=>$columns,
                    'route' => MakeUrl('addresses.index'),
                    'table'=>'showAddressListTable',
                    'id'=>'showAddressListTable',
                ])
            </div>
        </div>
    </div>
</div>
