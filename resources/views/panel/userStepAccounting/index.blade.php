@extends(panelBladeType(), ["page_title"=> __('Accounting Step')])

@php
    $columns = [
        ["name"=>"ID", "data"=> "id", "className"=> "text-center"],
        ["name"=>"Client name", "data"=> "user_id", "className"=> "text-center"],
        ["name"=> "Visa", "data"=> "visa_id", "className"=> "text-center", "bSortable"=> true],
        ["name"=>"Item Name", "data"=> "item_id", "className"=> "text-center"],
        ["name"=>"Value", "data"=> "value", "className"=> "text-center"],
        ["name"=>"Created At", "data"=> "created_at", "className"=> "text-center"],
        ["name"=>"Status", "data"=> "status", "className"=> "text-center"],
        ["name"=>"Action", "data"=> "action", "className"=> "text-center", "bSortable"=> false],
     ];
@endphp

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('Accounting Step')
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @include('panel.userStepAccounting.filter',['showUserList'=>true,'showVisaList'=>true])
                        @include('components.html.datatable',['columns'=>$columns,'route' => MakeUrl('accounting.index')])
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('panel.userStepAccounting.changeStatusUserItemAccountingModal')
@endsection
