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
            'name'=>'labels',
            'modal' => true,
            'target' => 'createLabelModal'
        ])
        @include('components.html.datatable',['columns'=>$columns,'route' => MakeUrl('labels.index')])
    </div>
</div>

@include('panel.label.editLabelModal')
@include('panel.label.createLabelModal')
