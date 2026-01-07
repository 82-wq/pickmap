@extends(panelBladeType(), ["page_title"=> __('Reservations')])


@php
    $columns = [
        ["name"=>"ID", "data"=> "id", "className"=> "text-center"],
        ["name"=>"User Name", "data"=> "user_id", "className"=> "text-center"],
        ["name"=>"Visa", "data"=> "visa_id", "className"=> "text-center"],
        ["name"=>"Service", "data"=> 'service_id', "className"=> "text-center"],
        ["name"=>"Max Amount", "data"=> 'max_amount', "className"=> "text-center"],
        ["name"=>"Use Amount", "data"=> 'use_amount', "className"=> "text-center", "bSortable"=> false],
        ["name"=>"Original Price", "data"=> 'original_price', "className"=> "text-center"],
        ["name"=>"Discount Percent", "data"=> 'discount_percent', "className"=> "text-center"],
        ["name"=>"Price Paid", "data"=> 'price_paid', "className"=> "text-center"],
        ["name"=>"Action", "data"=> 'action', "className"=> "text-center", "bSortable"=> false],
    ];
@endphp

@section('content')

    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('Reservations') ,
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @include('components.html.datatable',['columns' => $columns,'route'=>MakeUrl('reservations.index'),'parameter'=>['type'=>'5X']])
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('panel.reservation.showReservationModal')
    @include('panel.reservation.showReservationLogModal')
    @include('panel.filenote.editFileNoteModal')
    @include('panel.filenote.showFileNoteModal')
@endsection