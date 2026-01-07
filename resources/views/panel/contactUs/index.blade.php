@extends(panelBladeType(), ["page_title"=> __('Contact Us')])

@php
    $columns = [
        ["name"=>"ID", "data"=> "id", "className"=> "text-center"],
        ["name"=>"Client name", "data"=> "user_id", "className"=> "text-center"],
        ["name"=>"Visa Name", "data"=> "visa_id","className"=> "text-center"],
        ["name"=>"Contact with", "data"=> 'contact_with', "className"=> "text-center"],
        ["name"=>"Text", "data"=> 'context', "className"=> "text-center"],
        ["name"=>"Status", "data"=> 'status', "className"=> "text-center"],
        ["name"=>"Created at", "data"=> 'show_created_at', "className"=> "text-center"],
        ["name"=>"Action", "data"=> 'action', "className"=> "text-center", "bSortable"=> false],
    ];
@endphp

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('Contact Us') ,
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @include('panel.contactUs.filter',['showUserList'=>true,'showVisaList'=>true])
                        @component('components.html.datatable',['columns' => $columns,'route'=>MakeUrl('contactus.index'),])@endcomponent
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('panel.contactUs.showContactUsModal')
@endsection

