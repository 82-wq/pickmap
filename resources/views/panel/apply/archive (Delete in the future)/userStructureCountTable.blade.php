@php
    $columns = [
        ["name" => "ID",        "data" => "id", "className"=> "text-center"],
        ["name" => "Client name", "data"=> "user_id", "className"=> "text-center"],
        ["name" => "Count",    "data"=> 'user_structure_count', "className"=> "text-center"],
    ];
@endphp

<div class="col-4">
    <div class="card">
        <div class="card-body">
            <h6 class="header-title mb-3 fw-bold">مراحل در انتظار تایید</h6>
            <hr class="my-1">
            <div class="card-body">
                @include('components.html.datatable',['table'=>'userStructureCountTable','id'=>'userStructureCountTable','columns'=>$columns,'route' => ['parameter' => ["user_structure_count"=>1,"page"=>1], 'queryString' => "", 'url' => route("applies.index")."?user_structure_count=1"]])
            </div>
        </div>
    </div>
</div>
