@php
    $columns = [
        ["name"=>"ID", "data"=> "id", "className"=> "text-center"],
        ["name"=>"Name", "data"=> "name", "className"=> "text-center"],
        ["name"=>"English name", "data"=> "en_name", "className"=> "text-center"],
        ["name"=>"Action", "data"=> "action", "className"=> "text-center", "bSortable"=> false],
     ];
@endphp

<div class="card">
    <div class="card-body">
        @include('components.html.create_button',[
            'name'=>'accounting',
            'modal' => true,
            'target' => 'createItemModal'
        ])
        @include('panel.item.filter',[
    'showUserList'=>false,
    'showVisaList'=>false
    ])
        @include('components.html.datatable',[
                'columns'=>$columns,
                'route' => MakeUrl('items.index',['section','file','for','visa_id'])])
    </div>
</div>

@include('panel.item.editItemModal')
@include('panel.item.createItemModal')
