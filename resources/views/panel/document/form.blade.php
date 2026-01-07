@extends(panelBladeType(), ["page_title"=> (isset($document) ? __("Edit Document") : __("Create New Document"))])

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> isset($document) ? __("Edit Document") : __("Create New Document") ,
            'items' => [
                ['title'=>__('Documents'),'url' => route('documents.index')]
            ],
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form
                            action="{{ isset($document) ? route('documents.update', ['document'=>$document]) : route('documents.store') }}"
                            method="post"
                            id="quickForm"
                            enctype="multipart/form-data">
                            @csrf
                            @if(isset($document))
                                @method('patch')
                                <input type="hidden" name="id" id="id" value="{{ $document->id }}">
                            @else
                                @method('post')
                            @endif
                            <input type="hidden" name="redirectBack" value="{{ url()->previous() }}">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <x-category-document-list filter="{{ False }}" table="documents"
                                                                  selected="{{ isset($document) ? $document->category_id : NULL }}"/>
                                    </div>
                                    <div class="col-sm-4">
                                        @component('components.form.input',[
                                            'object'=> isset($document) ? $document : NULL,
                                            'name' => 'name',
                                            'label' => 'Name',
                                            'required' => 'required'
                                        ])@endcomponent
                                    </div>
                                    <div class="col-sm-4">
                                        @component('components.form.input',[
                                            'object'=> isset($document) ? $document : NULL,
                                            'name' => 'en_name',
                                            'label' => 'En Name',
                                            'required' => 'required'
                                        ])@endcomponent
                                    </div>
                                    <div class="col-sm-4">
                                        @component('components.form.select',[
                                        	'items' => ['image','video','audio','document'],
                                            'selected'=> isset($document) ? $document->type : NULL,
                                            'name' => 'type',
                                            'label' => 'Type',
                                            'required' => 'required'
                                        ])@endcomponent
                                    </div>
                                    <div class="col-sm-3">
                                        @component('components.form.input',[
                                            'object'=> isset($document) ? $document : NULL,
                                            'name' => 'mimes',
                                            'label' => 'Mimes',
                                            'required' => 'required'
                                        ])@endcomponent
                                    </div>
                                    <div class="col-sm-3">
                                        @component('components.form.input',[
                                            'object'=> isset($document) ? $document : NULL,
                                            'name' => 'max_size',
                                            'label' => 'Max Size',
                                            'required' => 'required'
                                        ])@endcomponent
                                    </div>
                                    <div class="col-sm-2 d-flex justify-content-center align-items-center">
                                        <div class="d-flex align-items-center form-check form-switch ">
                                            <input type="checkbox" id="user-approval-doc"
                                                   class="form-check-input mb-1 bg-green-color"
                                                   @if(isset($document) && $document->need_confirm_by_user)
                                                       checked  value="1"
                                                   @endif
                                                   name="need_confirm_by_user"
                                                   style="width: 40px;height:20px;">
                                            <label class="form-check-label" for="activity">{{__("Need confirm by user")}}</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        @component('components.form.textarea',[
                                           'object'=> isset($document) ? $document : NULL,
                                           'name'=> 'description',
                                           'label'=>'Description',
                                           'class'=>'text-editor',
                                           'attributes'=>'rows=8'
                                        ])@endcomponent
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-12 d-flex justify-content-between">
                                        <button type="submit"
                                                class="btn btn-success">{{ __("Save and update") }}</button>
                                        @include('components.form.activities',['object'=>(isset($document) ? $document : null)])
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
