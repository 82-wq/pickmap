@php
    $columns = [
        ["name"=>"ID", "data"=> "id","className"=> "text-center"],
        ["name"=>"Title", "data"=> "lineup_id","className"=> "text-center"],
        ["name"=>"Date", "data"=> "date","className"=> "text-center"],
        ["name"=>"Description", "data"=> "description","className"=> "text-center"],
        ["name"=>"Action", "data"=> "action","className"=> "text-center", "bSortable" => false]
   ];
@endphp

<div class="card">
    <div class="card-body">
        @include('components.html.create_button',[
            'name'=>'applylineups',
            'modal' => true,
            'target' => 'createApplyLineupModal'
        ])
        @include('panel.applyLineup.filter')
        @include('components.html.datatable',['columns'=>$columns,'route' => MakeUrl('applylineups.index',['user_id','visa_id','apply_id'])])
    </div>
</div>
@include('panel.applyLineup.showApplyLineupModal')
@include('panel.applyLineup.createApplyLineupModal')
