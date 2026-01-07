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
                        <form action="{{ route('permissions.store') }}"
                              method="post"
                              id="quickForm"
                              enctype="multipart/form-data">
                            <input type="hidden" name="redirectBack" value="{{ url()->previous() }}">
                            @csrf
                            @method('POST')
                            <div class="row">
                                <div class="col-sm-9">
                                    @component('components.form.input',[
                                        'name' => 'name',
                                        'id' => 'permissionNameInp',
                                        'label'=>'Permission name',
                                    ])@endcomponent
                                </div>
                                <div class="col-sm-3">
                                    @component('components.form.select',[
                                        'items' => \App\Constants\PermissionConstant::GUARDS,
                                        'name' => 'guard_name',
                                        'id' => 'multi_select_permission',
                                        'label'=>'Guard Name',
                                        'required' => 'required',
                                        'class' => 'multi-select multi_select_permission',
                                    ])@endcomponent
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12 d-flex justify-content-between">
                                    <button type="submit" class="btn btn-success">{{ __("Save and update") }}</button>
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

        alert('1')
        $(".multi_select_permission").multiSelect({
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