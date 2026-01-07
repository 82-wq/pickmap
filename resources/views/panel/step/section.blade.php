@php
    $columns = [
        ["name"=>"ID", "data"=> "id","className"=> "text-center"],
        ["name"=>"Name", "data"=> "name","className"=> "text-center"],
        ["name"=>"English name", "data"=> "en_name","className"=> "text-center"],
        ["name"=>"Action", "data"=> "action","className"=> "text-center", "bSortable" => false]
    ];
@endphp

<div class="card">
    <div class="card-body">
        @include('components.html.create_button',[
           'name'=>'steps',
           'modal' => true,
           'target' => 'createStepModal'
       ])
        @include('components.html.datatable',['columns'=>$columns,'route' => MakeUrl('steps.index')])
    </div>
</div>
@include('panel.step.createStepModal')
@include('panel.step.editStepModal')
