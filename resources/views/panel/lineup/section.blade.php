@php
    $columns = [
        ["name"=>"ID", "data"=> "id","className"=> "text-center"],
        ["name"=>"Name", "data"=> "user_id","className"=> "text-center"],
        ["name"=>"Action", "data"=> "action","className"=> "text-center", "bSortable" => false]
    ];
@endphp

<div class="card">
    <div class="card-body">
        @include('components.html.datatable',['columns'=>$columns,'route' => MakeUrl('lineups.index')])
    </div>
</div>