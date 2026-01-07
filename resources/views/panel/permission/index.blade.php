@extends(panelBladeType(), ["page_title"=> __('Permission')])

@php
    $columns = [
        ["name"=>"ID", "data"=> 'id', "className"=> "text-center  max-width-50", "bSortable"=> true],
        ["name"=>"Name", "data"=> 'name', "className"=> "text-center", "bSortable"=> true],
        ["name"=>"Description", "data"=> 'description', "className"=> "text-center", "bSortable"=> false],
        ["name"=>"GuardName", "data"=> 'guard_name', "className"=> "text-center  max-width-100", "bSortable"=> true],
        ["name"=>"Action", "data"=> 'action', "className"=> "text-center  max-width-100", "bSortable"=> false],
    ];
@endphp

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
    		'active'=> __('Permission')
    	])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row mb-2">
                            <div class="col-sm-12 text-end">
                                @include('components.html.create_button',[
                                     'name'=>'permissions',
                                     'modal' => true,
                                     'target' => 'createPermissionModal'
                                 ])
                            </div>
                        </div>
                        @component('components.html.datatable',['columns' => $columns,'route'=>MakeUrl('permissions.index')])@endcomponent
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('panel.permission.createPermissionModal')
@endsection
