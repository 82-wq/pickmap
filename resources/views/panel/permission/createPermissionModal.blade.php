<div class="modal fade" id="createPermissionModal" role="dialog" aria-labelledby="createMotivationalModal" aria-hidden="true">
    <div class="modal-dialog  modal-dialog-centered" role="document">
        <div class="modal-content" id="modal_body">
            <div class="modal-header">
                {{ __("Create New") }}
            </div>
            <div class="modal-body">
                <form action="{{ route('permissions.store') }}"
                      class="formAjax"
                      data-method="POST"
                      method="POST"
                      data-log="false"
                      data-flash="true"
                      data-close-modal-after="true"
                      data-modal-id="createPermissionModal"
                      data-table-reload="true">
                    @csrf
                    <div class="row">
                        <div class="col-sm-12">
                            @component('components.form.input',[
                                'name' => 'name',
                                'id' => 'permissionNameInp',
                                'label'=>'Permission name',
                            ])@endcomponent
                        </div>
                        <div class="col-sm-12">
                            @component('components.form.textarea',[
                                'name' => 'description',
                                'id' => 'descriptionId',
                                'label'=>'Description',
                            ])@endcomponent
                        </div>
                        <div class="col-sm-12">
                            @component('components.form.select',[
                                'items' => \App\Constants\PermissionConstant::GUARDS,
                                'name' => 'guard_name',
                                'label'=>'Guard Name',
                                'required' => 'required',
                            ])@endcomponent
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
