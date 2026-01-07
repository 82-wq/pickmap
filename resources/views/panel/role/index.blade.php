@extends(panelBladeType(), ["page_title"=> __('Role')])

@php
    $columns = [
        ["name"=>"ID", "data"=> 'id', "className"=> "text-center", "bSortable"=> true],
        ["name"=>"Name", "data"=> 'name', "className"=> "text-center", "bSortable"=> true],
        ["name"=>"GuardName", "data"=> 'guard_name', "className"=> "text-center max-width-100", "bSortable"=> false],
        ["name"=>"User Count", "data"=> 'user_count', "className"=> "text-center max-width-100", "bSortable"=> false],
        ["name"=>"Action", "data"=> 'action', "className"=> "text-center max-width-100", "bSortable"=> false],
    ];
@endphp

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
    		'active'=> __('Role')
    	])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row mb-2">
                            <div class="col-sm-12 text-end">
                                @can('roles.create')
                                    <a type="button"
                                       class="btn btn-danger waves-effect waves-light"
                                       href="{{ route("roles.create") }}">
                                        <i class="mdi mdi-plus-circle me-1"></i>
                                        {{ __("Create New") }}
                                    </a>
                                    <a type="button"
                                       class="btn btn-success waves-effect waves-light"
                                       href="{{ route("roles.show",['role'=>-1]) }}">
                                        <i class="mdi mdi-refresh me-1"></i> {{ __("Fresh Role and Permissions") }}
                                    </a>
                                @endcan
                            </div>
                        </div>
                        @component('components.html.datatable',['columns' => $columns,'route'=>MakeUrl('roles.index'),'pageLength'=>25])@endcomponent
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection