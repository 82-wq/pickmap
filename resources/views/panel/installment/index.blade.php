@extends(panelBladeType(), ["page_title"=> __('Installments')])
@push('css')
    <style>
        input.urlAddParameter {
            padding: 13px 10px !important;
        }
    </style>
@endpush
@php
    $columns = [
        ["name"=>"ID","data"=> "id", "className"=> "text-center", "bSortable"=> false],
        ["name"=>"User Name","data"=> "user_id", "className"=> "text-center", "bSortable"=> false],
        ["name"=>"Visa Name","data"=> 'visa_id', "className"=> "text-center", "bSortable"=> false],
        ["name"=>"Title","data"=> 'title', "className"=> "text-center", "bSortable"=> false],
        ["name"=>"Total Price","data"=> 'price', "className"=> "text-center", "bSortable"=> false],
        ["name"=>"GST","data"=> 'gst_percentage', "className"=> "text-center", "bSortable"=> false],
        ["name"=>"SureCharge","data"=> 'sure_charge', "className"=> "text-center", "bSortable"=> false],
        ["name"=>"Payment Step","data"=> 'payment_step', "className"=> "text-center", "bSortable"=> false],
        ["name"=>"Invoice Step","data"=> 'invoice_step', "className"=> "text-center", "bSortable"=> false],
        ["name"=>"Status","data"=> 'status', "className"=> "text-center", "bSortable"=> false],
        ["name"=>"Action","data"=> 'action', "className"=> "text-center", "bSortable"=> false],
    ];
@endphp

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('Installments') ,
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @include('panel.installment.filter',['showUserList'=>true,'showVisaList'=>true])
                        @include('components.html.datatable',['columns' => $columns,'route'=>MakeUrl('installments.index')])
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('panel.installment.showInstallmentModal')
    @include('panel.installment.editInstallmentModal')
@endsection




