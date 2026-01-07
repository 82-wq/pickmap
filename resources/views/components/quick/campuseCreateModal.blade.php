<div class="modal fade"
     id="campusesCreateModal"
     tabindex="-1"
     role="dialog"
     aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">
                    {{ __("Create new campuses") }}
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body ">
                <form action="{{ route('campuses.store') }}" method="post" data-method="post" class="formAjax" data-localstorage-reload="true" data-close-modal-after="true" data-modal-id="campusesCreateModal" id="createCampusesCreateModal">
                    @csrf
                    <div class="row">
                        <div class="row filter-select-row">
                            <div class="col-sm-4">
                                @component('components.form.select',[
                                    'label' => 'Choose country',
                                    'name' => 'country_id',
                                    'class' => 'country_id',
                                    'id' => 'country_idCampusesModel',
                                    'required' => 'required'
                                ])@endcomponent
                            </div>
                            <div class="col-sm-4">
                                @component('components.form.select',[
                                    'label' => 'Choose institute',
                                    'name' => 'institute_id',
                                    'class' => 'institute_id',
                                    'id' => 'institute_idCampusesModel',
                                    'required' => 'required'
                                ])@endcomponent
                            </div>
                            <div class="col-sm-4">
                                @component('components.form.input',[
                                    'name'=>'name',
                                    'type'=>'text',
                                    'label'=> 'Campuse name',
                                    'required'=>'required',
                                ])@endcomponent
                            </div>
                            <div class="col-sm-4">
                                @component('components.form.input',[
                                    'name'=>'number_of_weeks',
                                    'type'=>'text',
                                    'label'=> 'Weeks',
                                ])@endcomponent
                            </div>
                            <div class="col-sm-4">
                                @component('components.form.input',[
                                    'name'=>'min_cost_dorm',
                                    'type'=>'number',
                                    'label'=> 'Min accommodation cost',
                                    'attributes' => 'pattern=([0-9]{1,3}).([0-9]{1,3})',
                                ])@endcomponent
                            </div>
                            <div class="col-sm-4">
                                @component('components.form.input',[
                                    'name'=>'max_cost_dorm',
                                    'type'=>'number',
                                    'label'=> 'Max accommodation cost',
                                    'attributes' => 'pattern=([0-9]{1,3}).([0-9]{1,3})',
                                ])@endcomponent
                            </div>
                            <div class="col-sm-12">
                                @component('components.form.textarea',[
                                    'name'=> 'other_details',
                                    'label'=>'Other details',
                                    'class'=>'edit-text'
                                ])@endcomponent
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12 d-flex justify-content-between">
                                <button type="submit" class="btn btn-success">{{ __("Save and update") }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
