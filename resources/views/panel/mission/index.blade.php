@extends(panelBladeType(), ["page_title"=> __('Missions')])

@php
    $columns = [
        ["name"=>"ID", "data"=> "id", "className"=> "text-center"],
        ["name"=>"Name", "data"=> "name", "className"=> "text-center max-width-300  text-wrap"],
        ["name"=>"English name", "data"=> "en_name", "className"=> "text-center max-width-300  text-wrap"],
        ["name"=>"Is head", "data"=> "is_head", "className"=> "text-center"],
        ["name"=>"Structure clients count", "data"=> "structureClients", "className"=> "text-center","bSortable"=> false],
        ["name"=>"Action", "data"=> 'action', "className"=> "text-center", "bSortable"=> false],
    ];
@endphp


@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('Missions') ,
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @include('components.html.create_button',[
                           'name'=>'missions',
                           'modal' => true,
                           'target' => 'searchMissionModal'
                       ])
                        @component('components.html.datatable',['columns' => $columns,'route'=>MakeUrl('missions.index')])@endcomponent
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('panel.mission.searchMissionModal')
    @include('panel.mission.formMissionModal')
@endsection
