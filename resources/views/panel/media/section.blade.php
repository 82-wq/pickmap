@php
    $columns = [
        ["name" => "ID", "data"=> "id", "className"=> "text-center"],
        ["name" => "Document Type", "data"=> 'document_id', "className"=> "text-center"],
        ["name" => "Category", "data"=> "category_id","className"=> "text-center"],
        ["name" => "Status", "data"=> 'status', "className"=> "text-center"],
        ["name" => "Note", "data"=> 'note', "className"=> "text-center"],
        ["name" => "Submit status", "data"=> 'status_submit', "className"=> "text-center"],
		["name" => "Admin Note", "data"=> 'admin_note', "className"=> "text-center"],
        ["name" => "Upload Media", "data"=> 'upload_media', "className"=> "text-center", "bSortable"=> false],
        ["name" => "Action", "data"=> 'action', "className"=> "text-center", "bSortable"=> false],
    ];
@endphp


<div class="card">
    <div class="card-body">

        <div class="mb-3 d-flex justify-content-end">
            @include('components.html.button',[
               'name'=>'installments',
               'title' => 'Create new',
               'btnClass' => 'btn-danger',
               'modal' => true,
               'target' => 'createNewMediaModal'
            ])
        </div>
        @include('panel.media.filter',['showUserList'=>false,'showVisaList'=>false])
        @include('components.html.datatable',['columns'=>$columns,'route' => MakeUrl('medias.index')])
    </div>


    @include('panel.media.changeStatusMediaModal')
    @include('panel.media.UploadMediaScript')
    @include('panel.media.createNewMediaModal')
</div>


