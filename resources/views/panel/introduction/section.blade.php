@php
    $columns = [
        ["name"=>"ID","data"=> "id", "className"=> "text-center"],
        ["name"=>"Personal introduced","data"=> 'full_name', "className"=> "text-center"],
        ["name"=>"Mobile","data"=> 'mobile', "className"=> "text-center"],
        ["name"=>"Description","data"=> 'description', "className"=> "text-center"],
        ["name"=>"Status","data"=> 'status', "className"=> "text-center"],
        ["name"=>"Action","data"=> 'action', "className"=> "text-center", "bSortable"=> false],
     ];
@endphp


<div class="card">
    <div class="card-body">

        @include('components.html.datatable',['columns'=>$columns,'route' => MakeUrl('introductions.index')])
    </div>
</div>

@include('panel.introduction.changeStatusIntroductionModal')


