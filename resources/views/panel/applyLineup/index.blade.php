@extends(panelBladeType(), ["page_title"=> __('Apply Lineup')])

@php
    $columns = [
        ["name"=>"ID", "data"=> "id","className"=> "text-center"],
        ["name"=>"Client name", "data"=> "apply_id","className"=> "text-center"],
        ["name"=>"Important date title", "data"=> "lineup_id","className"=> "text-center"],
        ["name"=>"Date", "data"=> "date","className"=> "text-center"],
        ["name"=>"Action", "data"=> "action","className"=> "text-center", "bSortable" => false]
    ];
@endphp

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('Apply Lineup'),
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @include('panel.applyLineup.filter',['showUserList'=>true,'showVisaList'=>true])
                        @component('components.html.datatable',['columns' => $columns,'route'=>MakeUrl('applylineups.index')])@endcomponent
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('panel.applyLineup.showApplyLineupModal')
@endsection
