@extends(panelBladeType(), ["page_title"=> __('Note')])

@php
    $columns = [
                ["name"=>"ID","data"=> "id", "className"=> "text-center"],
                ["name"=>"Client name","data"=> "user_id", "className"=> "text-center"],
                ["name"=>"Visa","data"=> 'visa_id', "className"=> "text-center"],
                ["name"=>"Text","data"=> 'text', "className"=> "text-center"],
                ["name"=>"Action","data"=> 'action', "className"=> "text-center", "bSortable"=> false],
    ];
@endphp

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('Note') ,
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @include('panel.note.filter',['showUserList'=>true,'showVisaList'=>true])
                        @component('components.html.datatable',['columns' => $columns,'route'=>MakeUrl('notes.index')])@endcomponent
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('panel.note.noteShowModal')
@endsection




