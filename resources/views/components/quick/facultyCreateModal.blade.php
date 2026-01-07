<div class="modal fade"
     id="facultyCreateModal"
     role="dialog"
     tabindex="-1"
     aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">
                    {{ __("Create new faculty") }}
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body " >
                <form action="{{ route('faculties.store') }}" method="post"  data-method="post" class="formAjax" data-localstorage-reload="true" data-close-modal-after="true" data-modal-id="facultyCreateModal" id="createFacultyCreateModal">
                    @csrf
                    <div class="row filter-select-row">
                        <div class="col-sm-4">
                            @component('components.form.select',[
                                        'name' => 'country_id',
                                        'class' => 'country_id',
                                        'id' => 'country_idFacultiesModel',
                                        'label'=>'Choose country',
                                        'required'=>'required',
                                    ])@endcomponent
                        </div>
                        <div class="col-sm-4">
                            @component('components.form.select',[
                                        'name' => 'institute_id',
                                        'class' => 'institute_id',
                                        'id' => 'institute_idFacultiesModel',
                                        'label'=>'Choose institute',
                                        'required'=>'required',
                                    ])@endcomponent

                        </div>
                        <div class="col-sm-4">
                            @component('components.form.input',[
                                'name' => 'name',
                                'label'=>'Faculty name',
                                'required'=>'required',
                                'autocomplete'=>'off',
                            ])@endcomponent
                        </div>
                        <div class="col-sm-12">
                            @component('components.form.input',[
                               'name' => 'contact_info',
                               'label'=> 'Contact info',
                               'placeholder' => 'http://'
                           ])@endcomponent
                        </div>
                        <div class="col-sm-12">
                            @component('components.form.input',[
                                'name' => 'site_address',
                                'label'=>'Faculty website',
                                'placeholder' => 'http://'
                            ])@endcomponent
                        </div>

                        <div class="col-sm-12">
                            @component('components.form.textarea',[
                                'name' => 'description',
                                'label'=>'Description',
                                'class'=>'edit-text'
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
