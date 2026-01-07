<div class="modal fade" id="createErrorModal" role="dialog" aria-hidden="true">
    <div class="modal-dialog  modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <span>{{ __("Create new") }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="error-create-modal-body">
                <form action="{{ route('errors.store') }}"
                      data-method="POST"
                      class="formAjax"
                      method="POST"
                      id="createErrorModalForms"
                      data-form-reset="true"
                      data-method="POST"
                      data-flash="true"
                      data-close-modal-after="true"
                      data-reload-function="true"
                      data-function-name="appendErrorMultiSelect"
                      data-function-run-delay="0"
                      data-modal-id="createErrorModal"
                      data-table-reload="true">
                    @csrf
                    @method('POST')
                    <div class="row">
                        <div class="col-md-12">
                            @component('components.form.input',[
                                'name' => 'name',
                                'label' => 'Error title',
                                'required' => 'required',
                            ])@endcomponent
                        </div>
                        <div class="col-md-12">
                            @component('components.form.input',[
                              'name' => 'en_name',
                              'label' => 'Error title (English)',
                              'required' => 'required',
                              'attributes' => 'ltr',
                              'class' => 'ltr'
                          ])@endcomponent
                        </div>

                        <div class="col-md-12">
                            <button class="btn btn-success btn-block">{{ __("Save and update") }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
