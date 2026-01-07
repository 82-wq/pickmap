<div class="modal fade" id="formErrorModal" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <span>{{ __("Edit Error") }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="error-form-modal-body">
                <form action="{{ route('errors.store') }}"
                      class="formAjax"
                      method="POST"
                      data-method="POST"
                      data-flash="true"
                      data-close-modal-after="true"
                      data-modal-id="formErrorModal"
                      data-table-reload="true">
                    <input type="hidden" name="id" id="id" value="">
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


@push('js')
    <script>
        let parentFormErrorModal = $('#error-form-modal-body');
        let formSubmitUrlError = formSubmitMethodError = "";
        $('#formErrorModal').on('show.bs.modal', function (event) {
            let id = $(event.relatedTarget).data('id');
            parentFormErrorModal.find("form")[0].reset();
            if(id === 0){
                formSubmitUrlError = "{{ route('errors.store') }}";
                formSubmitMethodError = "POST";
                $(parentFormErrorModal).find("#id").val('');
                $(parentFormErrorModal).find("form").attr('action', formSubmitUrlError);
                $(parentFormErrorModal).find("form").attr('data-method', formSubmitMethodError);
                $(parentFormErrorModal).find("form input[name='_method']").attr('value', formSubmitMethodError);

            }else{
                const fullPath = "{{ route('errors.info', 'id=:path') }}";
                const fullUrl = fullPath.replace(':path', id);
                ajaxSender(fullUrl, 'get', 'get', '', function (response) {
                    const data = response.data;
                    const formUrl = "{{ route('errors.update',':path')  }}";
                    formSubmitUrlError = formUrl.replace(':path', data.id);
                    formSubmitMethodError = "PATCH";
                    $(parentFormErrorModal).find("form").attr('action', formSubmitUrlError);
                    $(parentFormErrorModal).find("form").attr('data-method', formSubmitMethodError);
                    $(parentFormErrorModal).find("form input[name='_method']").attr('value', formSubmitMethodError);

                    $(parentFormErrorModal).find("#id").val(data.id);
                    $(parentFormErrorModal).find("#name").val(data.name);
                    $(parentFormErrorModal).find("#en_name").val(data.en_name);

                });
            }

        });

    </script>
@endpush
