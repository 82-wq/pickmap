@php
    $columns = [
        ["name" => "ID",        "data" => "id", "className"=> "text-center"],
        ["name" => "Client name", "data"=> "user_id", "className"=> "text-center"],
        ["name" => "Count",    "data"=> 'introductions_count', "className"=> "text-center"],
    ];
@endphp

<div class="col-4">
    <div class="card">
        <div class="card-body">
            <h6 class="header-title mb-3 fw-bold">ریفرال‌های در انتظار تایید</h6>
            <hr class="my-1">
            <div class="card-body">
                @include('components.html.datatable',['table'=>'introductionsCountTable','id'=>'introductionsCountTable','columns'=>$columns,'route' => ['parameter' =>'', 'queryString' => "", 'url' => route("applies.index")."?introductions_count=1"]])
            </div>
        </div>
    </div>
</div>

