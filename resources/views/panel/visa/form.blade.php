@extends(panelBladeType(), ["page_title"=> (isset($visa) ? __("Edit Visa") : __("Create New Visa"))])

@push('css')
    <style>
        .ms-container .ms-list {
            min-height: 350px;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> isset($visa) ? __("Edit Visa") : __("Create New Visa") ,
            'items' => [
                ['title'=>__('Visa'),'url' => route('visas.index')]
            ],
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ isset($visa) ? route('visas.update', ['visa'=>$visa]) : route('visas.store') }}"
                              method="post"
                              id="quickForm"
                              enctype="multipart/form-data">
                            @csrf
                            @if(isset($visa))
                                @method('patch')
                                <input type="hidden" name="id" id="id" value="{{ $visa->id }}">
                            @else
                                @method('post')
                            @endif

                            <input type="hidden" name="redirectBack" value="{{ url()->previous() }}">
                            <div class="card-body">

                                <div class="row">
                                    <div class="col-sm-2">
                                        @component('components.form.input',[
                                            'name' => 'image',
                                            'label' => 'Choose Image',
                                            'type' => 'file',
                                            'class' => 'dropify',
                                            'id' => 'image',
                                            'attributes' => 'data-max-file-size=1M data-default-file='.old('logo',(isset($visa) && !empty($visa->image) ? $visa->image_path : NULL))
                                        ])@endcomponent
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3">
                                        @component('components.form.input',[
                                            'object'=> isset($visa) ? $visa : NULL,
                                            'name' => 'name',
                                            'label' => 'Visa Name',
                                            'required' => 'required'
                                        ])@endcomponent
                                    </div>
                                    <div class="col-md-3">
                                        @component('components.form.input',[
                                            'object'=> isset($visa) ? $visa : NULL,
                                            'name' => 'en_name',
                                            'label' => 'English name',
                                            'required' => 'required'
                                        ])@endcomponent
                                    </div>
                                    <div class="col-md-3">
                                        @component('components.form.input',[
                                            'object'=> isset($visa) ? $visa : NULL,
                                            'name' => 'subclass',
                                            'label' => 'Subclass',
                                        ])@endcomponent
                                    </div>
                                    <div class="col-md-3">
                                        @component('components.form.input',[
                                            'object'=> isset($visa) ? $visa : NULL,
                                            'name' => 'short_name',
                                            'label' => 'Short Name',
                                            'required' => 'required'
                                        ])@endcomponent
                                    </div>
                                    <div class="col-md-3">
                                        @component('components.form.select',[
                                            'pleasechoose' => true,
                                            'label' => 'Category',
                                            'name' => 'category_type',
                                            'items' => \App\Constants\VisaConstant::Categories,
                                            'selected' => old('category_type', (isset($visa) ? $visa->category_type : ''))
                                         ])@endcomponent
                                    </div>
                                    <div class="col-md-3">
                                        @component('components.form.select',[
                                            'label' => 'Type',
                                            'name' => 'type',
                                            'itemsKeyValue' =>true,
                                            'items' => [''=>'No Select','Before 1 July 2021'=>'Before 1 July 2021','After 1 July 2021'=>'After 1 July 2021'],
                                            'selected' => old('type', (isset($visa) ? $visa->type : ''))
                                         ])@endcomponent
                                    </div>
                                    <div class="col-md-3">
                                        @component('components.form.select',[
                                            'label' => 'Status',
                                            'required' => 'required',
                                            'name' => 'status',
                                            'items' => ['active','inactive'],
                                            'selected' => old('status', (isset($visa) ? $visa->status : ''))
                                         ])@endcomponent
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        @component('components.form.textarea',[
                                            'object'=> isset($visa) ? $visa : NULL,
                                            'name' => 'description',
                                            'label' => 'Description',
                                            'attributes' => 'rows=8 '
                                        ])@endcomponent
                                    </div>
                                    <div class="col-md-6">
                                        @component('components.form.textarea',[
                                            'object'=> isset($visa) ? $visa : NULL,
                                            'name' => 'en_description',
                                            'label' => 'Description (English)',
                                            'attributes' => 'rows=8 '
                                        ])@endcomponent
                                    </div>
                                </div>

                                <hr>
                                <div class="row">
                                    <div class="col-sm-5">
                                        <x-lineup-select class="multi-select w-50"
                                                         multiple="{{ TRUE }}"
                                                         isArraySelect="{{ TRUE }}"
                                                         :selected="isset($visa) ? $visa->lineups->pluck('id')->toArray() : []"/>
                                    </div>
                                    <div class="col-sm-2"></div>
                                    <div class="col-sm-5">
                                        <x-document-list-visa class="multi-select w-50"
                                                              multiple="{{ TRUE }}"
                                                              isArraySelect="{{ TRUE }}"
                                                              :selected="isset($visa) ? $visa->documents->pluck('id')->toArray() : []"/>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-12 d-flex justify-content-between">
                                        <button type="submit" class="btn btn-success">{{ __("Save and update") }}</button>
                                        @include('components.form.activities',['object'=>(isset($visa) ? $visa : null)])
                                    </div>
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
