@extends(panelBladeType(), ["page_title"=> (isset($role) ? __("Edit Role") : __("Create New Role"))])

@section('content')

    <div class="container-fluid">

        @component('components.html.breadcrumb',[
    		'active'=> (isset($role) ? __("Edit Role") : __("Create New Role")) ,
    		'items' => [
    			['title'=>__('Role'),'url'=>route('roles.index')]
    		],
    	])@endcomponent

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ isset($role) ? route('roles.update', $role) : route('roles.store') }}" method="post" id="quickForm" enctype="multipart/form-data">
                            <input type="hidden" name="redirectBack" value="{{ url()->previous() }}">
                            @csrf
                            @if(isset($role))
                                @method('PATCH')
                                <input type="hidden" name="id" id="id" value="{{ $role->id }}">
                            @endif
                            <div class="row">
                                <div class="col-sm-5">
                                    @component('components.form.input',[
                                       'object' => isset($role) ? $role : NULL,
                                       'name' => 'name',
                                       'label'=>'Role Name',
                                       'required' => 'required',
                                   ])@endcomponent
                                    @component('components.form.select',[
                                        'object' => isset($role) ? $role : NULL,
                                        'items' => ['web','api'],
                                        'name' => 'guard_name',
                                        'label'=>'Guard Name',
                                        'required' => 'required',
                                    ])@endcomponent
                                    <div class="form-group">
                                        <label for="permissions">{{ __("Permissions") }}
                                            <i class="text-danger">*</i></label>
                                        {!! PermissionList(old('permissions',isset($role) ? $role->permissions->pluck('id')->toArray() : [] )) !!}
                                        @include('components.form.error',['name'=>'permissions'])
                                    </div>
                                </div>
                                <div class="col-md-7">
                                    <br><br>
                                    <img src="{{ asset('/assets/panel/images/Roles-and-Authorization-1.gif') }}" class="img-responsive w-100" alt="">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12 d-flex justify-content-between">
                                    <button type="submit" class="btn btn-success">{{ __("Save and update") }}</button>
                                    @include('components.form.activities',['object'=>(isset($role) ? $role : null)])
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
    <script src="{{asset('assets/panel/libs/jquery-quicksearch/jquery.quicksearch.min.js')}}"></script>
    <script>

        $(".multi-select").multiSelect({
            selectableHeader: "<input type='text' class='form-control search-input' autocomplete='off' placeholder='{{ __("Search") }} ...'>",
            selectionHeader: "<input type='text' class='form-control search-input' autocomplete='off' placeholder='{{ __("Search") }} ... '>",
            afterInit: function (ms) {
                var that = this,
                    $selectableSearch = that.$selectableUl.prev(),
                    $selectionSearch = that.$selectionUl.prev(),
                    selectableSearchString = '#' + that.$container.attr('id') + ' .ms-elem-selectable:not(.ms-selected)',
                    selectionSearchString = '#' + that.$container.attr('id') + ' .ms-elem-selection.ms-selected';

                that.qs1 = $selectableSearch.quicksearch(selectableSearchString)
                    .on('keydown', function (e) {
                        if (e.which === 40) {
                            that.$selectableUl.focus();
                            return false;
                        }
                    });

                that.qs2 = $selectionSearch.quicksearch(selectionSearchString)
                    .on('keydown', function (e) {
                        if (e.which == 40) {
                            that.$selectionUl.focus();
                            return false;
                        }
                    });
            },
            afterSelect: function () {
                this.qs1.cache();
                this.qs2.cache();
            },
            afterDeselect: function () {
                this.qs1.cache();
                this.qs2.cache();
            },
        });
    </script>
@endpush