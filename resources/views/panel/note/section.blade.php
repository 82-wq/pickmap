@php
    $columns = [
        ["name"=>"ID","data"=> "id", "className"=> "text-center"],
		["name"=>"Title","data"=> 'title', "className"=> "text-center"],
		["name"=>"Text Content","data"=> 'text', "className"=> "text-center"],
		["name"=>"Is read","data"=> 'is_seen', "className"=> "text-center"],
		["name"=>"Action","data"=> 'action', "className"=> "text-center", "bSortable"=> false],
    ];
@endphp

<div class="card">
    <div class="card-body">
        @include('components.html.create_button',[
            'name'=>'notes',
            'modal' => true,
            'target' => 'createNoteModal'
        ])

        @include('components.html.datatable',['columns'=>$columns,'route' => MakeUrl('notes.index')])
    </div>
</div>
@include('panel.note.noteShowModal')
@include('panel.note.createNoteModal')
