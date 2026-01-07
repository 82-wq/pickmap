@extends(panelBladeType(), ["page_title"=> __('File Note')])

@php

$columns = [
         ["name"=>"ID", "data" => "id", "className"=> "text-center"],
         ["name"=>"User Name", "data" => "creator_id", "className"=> "text-center"],
         ["name"=>"Visa Name", "data" => 'reservation_id', "className"=> "text-center"],
         ["name"=>"Job Type", "data" => "reservation_id", "className"=> "text-center"],
         ["name"=>"Subject", "data" => 'subject', "className"=> "text-center"],
         ["name"=>"Using date", "data" => 'date_used', "className"=> "text-center"],
         ["name"=>"Amount", "data" => 'amount', "className"=> "text-center"],
         ["name"=>"Creator", "data" => "creator_id", "className"=> "text-center"],
         ["name"=>"Action", "data" => 'action', "className"=> "text-center", "bSortable"=> false],
     ];
@endphp

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('File Note') ,
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @include('panel.filenote.filter',['showUserList'=>true,'showVisaList'=>true])
                        @component('components.html.datatable',['columns' => $columns,'route'=>MakeUrl('filenotes.index')])@endcomponent
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
