@extends(panelBladeType(), ["page_title"=> __('Motivational Phrases')])

@php
    $columns = [
        ["name"=>"ID","data"=> "id", "className"=> "text-center"],
        ["name"=>"Sentence","data"=> 'sentence', "className"=> "text-center"],
        ["name"=>"Sentence (english)","data"=> 'en_sentence', "className"=> "text-center"],
        ["name"=>"Action","data"=> 'action', "className"=> "text-center", "bSortable"=> false],
    ];
@endphp

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('Motivational Phrases') ,
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @include('components.html.create_button',[
                            'name'=>'installments',
                            'modal' => true,
                            'target' => 'createMotivationalModal'
                        ])
                        @include('components.html.datatable',['columns' => $columns,'route'=>MakeUrl('motivational.index')])
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('panel.motivational.motivationalShowModal')
    @include('panel.motivational.createMotivationalModal')
    @include('panel.motivational.editMotivationalModal')
@endsection