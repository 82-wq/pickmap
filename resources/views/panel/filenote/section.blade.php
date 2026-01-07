@can('filenotes.index')

@php
    $columns = [
         ["name"=>"ID", "data" => "id", "className"=> "text-center"],
         ["name"=>"Subject", "data" => 'subject', "className"=> "text-center max-width-200  text-wrap"],
         ["name"=>"دپارتمان", "data" => 'department', "className"=> "text-center max-width-200  text-wrap"],
         ["name"=>"Amount minutes", "data" => 'amount', "className"=> "text-center", "bSortable"=> false],
         ["name"=>"Creator", "data" => "creator_id", "className"=> "text-center", "bSortable"=> false],
         ["name"=>"Level of important", "data" => "level_of_important_badge", "className"=> "text-center", "bSortable"=> false],
         ["name"=>"Action", "data" => 'action', "className"=> "text-center", "bSortable"=> false],
     ];
@endphp

<div class="card">
    <div class="card-body">
        <div class="row mb-3">

            <div class="col">
                <div class="d-flex gap-2 align-items-center justify-content-start">
                    <x-user-list-by-role-select
                        name="creator_id"
                        id="creator_id_filter"
                        title="Creator"
                        class="urlAddParameter"
                        selected="{{ old('creator_id',isset($apply) ? $apply->creator_id : '') }}"
                        :role="\App\Constants\RoleConstant::OPERATORS_ROLES"/>
                    @component('components.form.select',[
                        'items' => \App\Constants\FileNoteConstant::LevelOfImportanceKey,
                        'name' => 'level_of_important',
                        'id' => 'level_of_important_filter',
                        'class' => ' urlAddParameter ',
                        'filter' => true,
                        'label' => 'Type',
                    ])@endcomponent
                    @component('components.form.select',[
                        'items' => \App\Constants\FileNoteConstant::DEPARTMENTS,
                        'name' => 'department',
                        'id' => 'department_filter',
                        'class' => ' urlAddParameter ',
                        'filter' => true,
                        'label' => 'Department',
                    ])@endcomponent
                </div>
            </div>
            <div class="col d-flex align-items-center justify-content-end">


                @include('components.html.button',[
                    'title'=>'Create New',
                    'btnClass'=>'btn-danger',
                    'icon'=> 'fe-plus',
                    'modal' => true,
                    'target' => 'createNewFileNoteModal'
                ])
            </div>
        </div>
        @include('components.html.datatable',['columns'=>$columns,'route' => MakeUrl('filenotes.index',['level_of_important','department','creator_id'])])
    </div>
</div>

{{--@include('panel.filenote.helpFileNoteModal')--}}
@include('panel.filenote.createNewFileNoteModal')
{{--@include('panel.filenote.fileNoteCategoryModal')--}}
{{--@include('panel.filenote.showFileNoteLogModal')--}}
@include('panel.filenote.editFileNoteModal')
@include('panel.filenote.showFileNoteModal')

@endcan

@cannot('filenotes.index')
    <div class="card alert alert-warning border border-warning">
        <div class="card-body w-100 p-3 text-center fw-bold font-20">
            {{ __("Access denied!") }}
        </div>
    </div>
@endcannot
