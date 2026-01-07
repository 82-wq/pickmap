@php
    $columns = [
        ["name"=>"ID", "data"=> "id", "className"=> "text-center"],
        ["name"=>"Item Name", "data"=> "item_id", "className"=> "text-center"],
        ["name"=>"For", "data"=> "for", "className"=> "text-center"],
        ["name"=>"Value", "data"=> "value", "className"=> "text-center"],
        ["name"=>"Status", "data"=> "status", "className"=> "text-center"],
        ["name"=>"Created At", "data"=> "created_at", "className"=> "text-center"],
        ["name"=>"Action", "data"=> "action", "className"=> "text-center", "bSortable"=> false],
     ];
@endphp


<div class="card">
    <div class="card-body">
        @include('components.html.datatable',['columns'=>$columns,'route' => MakeUrl('useritems.index')])
    </div>
</div>

