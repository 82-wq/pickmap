<div class="modal fade" id="showCallModal" role="dialog" aria-labelledby="showCallModal"
     aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content" id="modal_body">
            <div class="modal-header">
                <span>{{ __("Show Call Details") }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="call-info-modal-body">
                <form action="#" class="formAjax"
                      data-method="PATCH"
                      method="POST"
                      data-flash="true"
                      data-close-modal-after="true"
                      data-modal-id="showCallModal"
                      data-table-reload="true">
                    <input name="visa_id" type="hidden" id="visa_id" value="{{ request()->get('visa_id')  }}">
                    <input name="user_id" type="hidden" id="user_id" value="{{ request()->get('user_id')  }}">
                    <input name="apply_id" type="hidden" id="apply_id" value="{{ request()->get('apply_id')  }}">
                    <input name="is_call" id="is_call" type="hidden" value="1">
                    <input name="call_id" id="call_id" type="hidden" value="">
                    @csrf
                    @method('PATCH')
                    <div class="row">
                        <div class="col-md-6 border-end  border-light">
                            <div class="row">
                                <div class="col-sm-12">
                                    @component('components.form.textarea',[
                                        'object'=> NULL,
                                        'name' => 'contact_result',
                                        'label' => 'Contact Result',
                                        'required' => 'required',
                                        'attributes' => 'rows=8 '
                                    ])@endcomponent
                                </div>
                                <div class="col-sm-12">
                                    @component('components.form.textarea',[
                                        'object'=> NULL,
                                        'name' => 'message',
                                        'label' => 'Message For Client',
                                        'required' => 'required',
                                        'attributes' => 'rows=8 '
                                    ])@endcomponent
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-sm-12">
                                    @component('components.form.textarea',[
                                        'object'=> NULL,
                                        'name' => 'en_contact_result',
                                        'label' => 'Contact Result (english)',
                                        'required' => 'required',
                                        'attributes' => 'rows=8 '
                                    ])@endcomponent
                                </div>
                                <div class="col-sm-12">
                                    @component('components.form.textarea',[
                                        'object'=> NULL,
                                        'name' => 'en_message',
                                        'label' => 'Message For Client (english)',
                                        'required' => 'required',
                                        'attributes' => 'rows=8 '
                                    ])@endcomponent
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <br>
                        <button type="submit" class="btn btn-success waves-effect waves-light btn-block" id="SaveCall">
                            {{ __("Save And Update") }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


@push('js')
    <script>
        $('#showCallModal').on('show.bs.modal', function (event) {
            const parentShowCallModal = $('#call-info-modal-body');
            const id = $(event.relatedTarget).data('id');
            const fullPath = "{{ route('calls.show', ':path') }}";
            const fullUrl = fullPath.replace(':path', id);
            ajaxSender(fullUrl, 'get', 'get', '', function (data) {
                const formUrl = "{{ route('calls.update',':path')  }}";
                const fullFormUrl = formUrl.replace(':path', data.id);
                $(parentShowCallModal).find("form").attr('action', fullFormUrl);
                $(parentShowCallModal).find("#contact_result").val(data.contact_result);
                $(parentShowCallModal).find("#en_contact_result").val(data.en_contact_result);
                $(parentShowCallModal).find("#message").val(data.message);
                $(parentShowCallModal).find("#en_message").val(data.en_message);

                $(parentShowCallModal).find('#apply_id').val(data.apply_id);
                $(parentShowCallModal).find('#visa_id').val(data.visa_id);
                $(parentShowCallModal).find('#user_id').val(data.user_id);
            });
        });
    </script>
@endpush
