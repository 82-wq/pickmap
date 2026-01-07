@extends(panelBladeType(), ["page_title"=> __('Calls')])

@php
    $columns = [
        ["name"=>"ID",          "data"=> "id","className"=> "text-center"],
        ["name"=>"Client name", "data"=> "user_id","className"=> "text-center"],
        ["name"=>"Visa Name",   "data"=> "visa_id","className"=> "text-center"],
        ["name"=>"Contact with","data"=> "contact_with","className"=> "text-center"],
        ["name"=>"Date",        "data"=> "date","className"=> "text-center"],
        ["name"=>"Is call",     "data"=> "is_call","className"=> "text-center"],
        ["name"=>"Action",      "data"=> "action","className"=> "text-center", "bSortable" => false]
    ];
@endphp

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('Calls') ,
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @include('panel.call.filter',['showUserList'=>true,'showVisaList'=>true])
                        @component('components.html.datatable',['columns' => $columns,'route'=>MakeUrl('calls.index')])@endcomponent
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('panel.call.showCallModal')
@endsection
