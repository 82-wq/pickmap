<div class="modal fade"
     id="showContactUsModal"
     role="dialog"
     aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered"
         role="document">
        <div class="modal-content"
             id="contact-us-info-modal-body">
            <div class="modal-header border-bottom border-light">
                <span>{{ __("Show details") }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex justify-content-between">
                    <div class="col">
                        <p>
                            <strong>
                                <i class=" fas fa-user-alt font-18 me-2 " style="color:#36454F"></i>
                                {{ __("Client name") }}:
                            </strong>
                            <span id="full_name"></span>
                        </p>
                    </div>
                    <div class="col">
                        <p>
                            <strong>
                                <i class=" fas fa-status font-18 me-2 " style="color:#36454F"></i>
                                {{ __("Status") }}:
                            </strong>
                            <span id="status_countact_us"></span>
                        </p>
                    </div>
                </div>
                <div class="box bg-light p-2 rounded border-light m-2 rounded-4">
                    <p class="mb-0 ">
                        <strong>
                            <i class=" fab fa-rocketchat font-18 me-2" style="color: #38414a"></i>
                            {{ __("Client request text") }}:
                        </strong>
                    </p>
                    <p id="context"></p>
                </div>
                <hr>
                <form action="#" class="formAjax" method="POST" data-method="PATCH" data-flash="true" data-close-modal-after="true" data-modal-id="showContactUsModal" data-table-reload="true" data-reload-function="true" data-function-name="removeContactTr" data-function-run-delay="500">
                    <input type="hidden" name="apply_id" id="apply_id" value="">
                    <input type="hidden" name="visa_id" id="visa_id" value="">
                    <input type="hidden" name="user_id" id="user_id" value="">


                    <div class="row">
                        <div class="col-sm-12 d-none">
                            @component('components.form.select',[
                                'items' => \App\Constants\ContactUsConstant::STATUSES,
                                'label' => 'Status',
                                'name' => 'status',
                                'selected' => \App\Constants\ContactUsConstant::STATUS_Answered,
                                'id' => 'statusShowContactUsModal',
                                'required' => 'required',
                            ])@endcomponent
                        </div>

                        <div class="col-sm-6">
                            @component('components.form.textarea',[
                               'name' => 'contact_result',
                               'label' => 'Reply to send client',
                               'required' => 'required',
                               'attributes' => 'rows=15 '
                           ])@endcomponent
                        </div>
                        <div class="col-sm-6">
                            @component('components.form.textarea',[
                                 'name' => 'en_contact_result',
                                 'label' => 'Reply to send client(english)',
                                 'attributes' => 'rows=15 '
                             ])@endcomponent
                        </div>

                        <div class="col-md-12">
                            <button class="btn btn-success">{{ __("Save") }}</button>
                        </div>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>

@push('js')
    <script>
        $('#showContactUsModal').on('show.bs.modal', function (event) {
            const parentContactUsModal = $('#contact-us-info-modal-body');
            const id = $(event.relatedTarget).data('id');
            const fullPath = "{{ route('contactus.show', ':path') }}";
            const fullUrl = fullPath.replace(':path', id);
            TrContactUsEvent = $(event.relatedTarget);
            if ($(event.relatedTarget).data('position') === 'dashboard') {
                $(parentContactUsModal).find('form').attr('data-table-reload', 'false');
            } else {
                $(parentContactUsModal).find('form').attr('data-table-reload', 'true');
            }
            ajaxSender(fullUrl, 'get', 'get', '', function (response) {
                const data = response.data;
                const formUrl = "{{ route('contactus.update',':path')  }}";
                const fullFormUrl = formUrl.replace(':path', data.id);
                $(parentContactUsModal).find("form").attr('action', fullFormUrl);
                $(parentContactUsModal).find('#full_name').html(data.user.full_name);
                $(parentContactUsModal).find('#status_countact_us').html(data.show_status);
                $(parentContactUsModal).find('#context').html(data.context);

                $(parentContactUsModal).find('#apply_id').val(data.apply_id);
                $(parentContactUsModal).find('#visa_id').val(data.visa_id);
                $(parentContactUsModal).find('#user_id').val(data.user_id);

                $(parentContactUsModal).find('#contact_result').val(data.contact_result);
                $(parentContactUsModal).find('#en_contact_result').val(data.en_contact_result);
            });
        });
    </script>
@endpush

