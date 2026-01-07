@php
    $columns = [
        ["name" => "ID",        "data" => "id", "className"=> "text-center"],
        ["name" => "Client name", "data"=> "user_id", "className"=> "text-center"],
        ["name" => "Count",    "data"=> 'installments_count', "className"=> "text-center"],
    ];
@endphp


<div class="col-12">
    <div class="card">
        <div class="card-body">
            <h6 class="header-title mb-3 fw-bold">اقساط در انتظار تایید</h6>
     <div class="card-body">
            @include('components.html.datatable',['table'=>'installmentsCountTable','id'=>'installmentsCountTable','columns'=>$columns,'route' => ['parameter' => '', 'queryString' => "", 'url' => route("applies.index")."?installments_count=1"]])
        </div>
        </div>
    </div>
</div>
