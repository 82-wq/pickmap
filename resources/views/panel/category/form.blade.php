@extends(panelBladeType(), ["page_title"=> (isset($category) ? __("Edit category") : __("Create New category"))])

@push('css')
    <link rel="stylesheet" href="{{ asset('assets/panel/libs/codemirror/codemirror.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/panel/libs/codemirror/theme/monokai.css') }}">
@endpush

@section('content')

    <div class="container-fluid">

        @component('components.html.breadcrumb',[
    		'active'=> isset($category) ? __("Edit category") : __("Create New category") ,
    		'items' => [
    			['title'=>__('Category'),'url'=>route('categories.index')]
    		],
    	])@endcomponent

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ isset($category) ? route('categories.update', ['category'=>$category]) : route('categories.store') }}"
                              method="post"
                              id="quickForm"
                              enctype="multipart/form-data">
                            @csrf
                            @if(isset($category))
                                @method('PATCH')
                                <input type="hidden" name="id" id="id" value="{{ $category->id }}">
                            @else
                                @method('POST')
                            @endif
                            <input type="hidden" name="redirectBack" value="{{ url()->previous() }}">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm-4">
                                        @component('components.form.select',[
                                            'items' => \App\Constants\CategoryConstant::ModelName,
                                            'selected' => isset($category) ? $category->model_name : NULL,
                                            'name' => 'model_name',
                                            'label' => 'Table name',
                                            'required'=>'required',
                                        ])@endcomponent
                                    </div>
                                    <div id="divTableName" class="col-md-4">
                                        <x-visa-list multiple="{{ TRUE }}"  isArraySelect="{{ TRUE }}" :selected="isset($category) ? $category->visas->pluck('id')->toArray() : []"/>
                                    </div>
                                    <div class="col-sm-4">
                                        @component('components.form.input',[
                                            'object' => isset($category) ? $category : NULL,
                                            'name' => 'symbol',
                                            'label' => 'Dedicated ID',
                                            'alertTextLabel' => 'only english word without space',
                                            'required'=>'required',
                                            'attributes' => 'dir=rtl '
                                        ])@endcomponent
                                    </div>
                                    <div class="col-sm-6">
                                        @component('components.form.input',[
                                           'object' => isset($category) ? $category : NULL,
                                           'name' => 'name',
                                           'label' => 'Name',
                                           'required'=>'required',
                                       ])@endcomponent
                                    </div>
                                    <div class="col-sm-6">
                                        @component('components.form.input',[
                                           'object' => isset($category) ? $category : NULL,
                                           'name' => 'en_name',
                                           'label' => 'En Name',
                                           'required'=>'required',
                                            'attributes' => 'dir=rtl '
                                       ])@endcomponent
                                    </div>
                                    <div class="col-sm-12">
                                        @component('components.form.textarea',[
                                           'value' => isset($category) ? json_encode(json_decode($category->other), JSON_PRETTY_PRINT) : NULL,
                                           'name' => 'other',
                                           'id' => 'codeMirrorDemo2',
                                           'label' => 'Json code',
                                           'attributes' => "rows=10"
                                       ])@endcomponent
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-sm-12 d-flex justify-content-between">
                                        <button type="submit" class="btn btn-success">{{ __("Save and update") }}</button>
                                        @include('components.form.activities',['object'=>(isset($category) ? $category : null)])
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
    <script src="{{ asset('assets/panel/libs/codemirror/codemirror.js') }}"></script>
    <script src="{{ asset('assets/panel/libs/codemirror/mode/css/css.js') }}"></script>
    <script src="{{ asset('assets/panel/libs/codemirror/mode/xml/xml.js') }}"></script>
    <script src="{{ asset('assets/panel/libs/codemirror/mode/php/php.js') }}"></script>
    <script src="{{ asset('assets/panel/libs/codemirror/mode/htmlmixed/htmlmixed.js') }}"></script>
    <script>

        $(function () {
            // CodeMirror
            CodeMirror.fromTextArea(document.getElementById("codeMirrorDemo"), {
                mode: "php",
                theme: "monokai"
            });
        })

        // change table name to documents_visa OR lineups
        // $(document).on('change', 'select[name="model_name"]',function () {
        //     if(['documents_visa', 'lineups'].includes(this.value)) {
        //         $('#divTableName').removeClass('d-none')
        //     } else {
        //         $('#divTableName').addClass('d-none')
        //     }
        // })

        // $(document).ready(function () {
        //     let tableName = $('select[name="model_name"]').val()
        //     if (['documents_visa', 'lineups'].includes(tableName)) {
        //         $('#divTableName').removeClass('d-none')
        //     }
        // })
    </script>
@endpush
