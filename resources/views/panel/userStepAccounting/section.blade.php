@php
    $columns = [
        ["name"=>"ID", "data"=> "id", "className"=> "text-center"],
        ["name"=>"Item Name", "data"=> "item_id", "className"=> "text-center"],
        ["name"=>"Value", "data"=> "value", "className"=> "text-center"],
        ["name"=>"Created At", "data"=> "created_at", "className"=> "text-center"],
        ["name"=>"Status", "data"=> "status", "className"=> "text-center"],
        ["name"=>"Action", "data"=> "action", "className"=> "text-center", "bSortable"=> false],
     ];
@endphp

<div class="card">
    <div class="card-body">
        <div class="row mb-3">
            <div class="col d-flex justify-content-end">
                @include('components.html.button',[
                    'id' => 'showTreeViewModalBtn',
                    'modal' => true,
                    'target' => 'showTreeViewModal',
                    'btnClass' => 'btn-warning',
                    //'title' => 'Tree view',
                    //'icon' => 'fe-git-merge',
                    'imgWidth' => 35,
                    'image' => asset('assets/panel/images/tree_view.png')
                ])
            </div>
        </div>
        @include('panel.userStepAccounting.filter',['showUserList'=>false,'showVisaList'=>false])
        @include('components.html.datatable',['columns'=>$columns,'route' => MakeUrl('accounting.index'),'pageLength'=>10])
    </div>
</div>

@include('panel.userStepAccounting.changeStatusUserItemAccountingModal')
@include('panel.userStepAccounting.showTreeViewModal')
