@php
    $columns = [
       ["name"=>"ID", "data"=> "id","className"=> "text-center"],
       ["name"=>"Title", "data"=> "title","className"=> "text-center"],
       ["name"=>"Status", "data"=> "is_read", "className"=> "text-center"],
       ["name"=>"Send Date", "data"=> "show_date", "className"=> "text-center"],
       ["name"=>"Action", "data"=> "action", "className"=> "text-center", "bSortable" => false]
   ];
@endphp

<div class="card">
    <div class="card-body">
        @include('components.html.create_button',[
           'name'=>'bells',
           'modal' => true,
           'target' => 'createBellModal'
       ])
        @include('components.html.datatable',['columns'=>$columns,'route' => MakeUrl('bells.index')])
    </div>
</div>
@include('panel.bell.createBellModal')
@include('panel.bell.showBellModal')
