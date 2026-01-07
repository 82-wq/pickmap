@extends(panelBladeType(), ["page_title"=> __('Lineup')])

@php
    $columns = [
        ["name"=>"ID", "data"=> "id","className"=> "text-center"],
        ["name"=>"Name", "data"=> "name","className"=> "text-center"],
        ["name" => "Visas",    "data"=> 'visas', "className"=> "text-center","bSortable" => false],
        ["name"=>"Apply Count", "data"=> "apply_count","className"=> "text-center max-width-50"],
        ["name"=>"Action", "data"=> "action","className"=> "text-center  max-width-100", "bSortable" => false]
    ];
@endphp

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('Lineup'),
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @include('components.html.create_button',['name'=>'lineups'])
                        @component('components.html.datatable',['columns' => $columns,'route'=>MakeUrl('lineups.index')])@endcomponent
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('panel.lineup.showLineupModal')
@endsection
