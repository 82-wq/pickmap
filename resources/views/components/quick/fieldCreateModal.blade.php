<div class="modal fade"
     id="fieldCreateModal"
     role="dialog"
     aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">
                    {{ __("Create new field") }}
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body " >
                <form action="{{ route('fields.store') }}" method="post"  data-method="post" class="formAjax" data-localstorage-reload="true" data-close-modal-after="true" data-modal-id="fieldCreateModal" id="createFieldFormModal">
                    @csrf
                    <div class="row filter-select-row">
                        <div class="col-sm-4">
                            @component('components.form.select',[
                                        'object'=> NULL,
                                        'name' => 'country_id',
                                        'class' => 'country_id',
                                        'id' => 'country_idFieldsModal',
                                        'label'=>'Choose country',
                                        'required'=>'required',
                                        'autocomplete'=>'off',
                                    ])@endcomponent
                        </div>
                        <div class="col-sm-4">
                            @component('components.form.select',[
                                        'object'=> NULL,
                                        'name' => 'institute_id',
                                        'class' => 'institute_id',
                                        'id' => 'institute_idFieldsModal',
                                        'label'=>'Choose institute',
                                        'required'=>'required',
                                        'autocomplete'=>'off',
                                    ])@endcomponent
                        </div>
                        <div class="col-sm-4">
                            @component('components.form.select',[
                                        'object'=> NULL,
                                        'name' => 'faculty_id',
                                        'class' => 'faculty_id',
                                        'id' => 'faculty_idFieldsModal',
                                        'label'=>'Choose faculty',
                                        'autocomplete'=>'off',
                                    ])@endcomponent
                        </div>
                        <div class="col-sm-12">
                            @component('components.form.input',[
                                'object' => NULL,
                                'name'=>'name',
                                'type'=>'text',
                                'label'=> 'Field name',
                                'required' => 'required',
                                'autocomplete'=>'off'
                            ])@endcomponent
                        </div>
                        <div class="col-sm-12">
                            @component('components.form.textarea',[
                                'object' => NULL,
                                'name'=>'description',
                                'class'=>'edit-text',
                                'label'=> 'Description',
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
