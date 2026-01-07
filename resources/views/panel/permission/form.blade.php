@extends(panelBladeType(), ["page_title"=> (isset($role) ? __("Edit Permission") : __("Create New Permission"))])

@section('content')
    <div class="container-fluid">

        @component('components.html.breadcrumb',[
    		'active'=> (isset($role) ? __("Edit Permission") : __("Create New Permission")) ,
    		'items' => [
    			['title'=>__('Permission'),'url'=>route('permissions.index')]
    		],
    	])@endcomponent

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('permissions.update', $permission) }} "
                              method="post" id="quickForm" enctype="multipart/form-data"
                    >
                            @csrf
                            @if(isset($permission))
                                @method('patch')
                                <input type="hidden" name="id" id="id" value="{{ $permission->id }}">
                            @endif

                            <div class="row">
                                <div class="col-sm-6">
                                    <label for="name">{{__('Permission name')}}</label>
                                    <input type="text" name="name" class="form-control" value="{{$permission->name}}" disabled>
                                </div>
                                <div class="col-sm-6">
                                    <label for="guard_name">{{__('Guard Name')}}</label>
                                    <input type="text" name="guard_name" class="form-control" value="{{$permission->guard_name}}" disabled>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group mt-3">
                                        <label for="description">{{__('Description')}}</label>
                                        <textarea name="description" class="form-control " rows="5">{{$permission->description}}</textarea>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <button class="btn btn-success btn-block" type="submit">
                                        {{__("Save And Update")}}
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')

@endpush
