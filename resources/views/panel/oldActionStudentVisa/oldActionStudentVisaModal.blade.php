<div class="modal fade" id="oldActionStudentVisaModal" role="dialog" aria-modal="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="oldActionStudentVisaModal-body">
                <form class="formAjax"
                      method="post"
                      data-close-modal-after="true"
                      id="oldActionStudentVisaModal-form"
                      data-modal-id="oldActionStudentVisaModal"
                      data-table-reload="true"
                      data-method="post"
                      action="{{ route('old-action-student-visa.store') }}">
                    @csrf
                    @method('POST')
                    <input type="hidden" name="visa_id" id="visa_id" value="0">
                    <input type="hidden" name="user_id" id="user_id" value="0">
                    <input type="hidden" name="apply_id" id="apply_id" value="0">
                    <input type="hidden" name="id" id="id" value="0">
                    <div class="row">
                        <div class="col-md-6">
                            <x-country-select id="country_id_oldActionStudentVisaModalBody" />
                        </div>
                        <div class="col-md-6">
                            @component('components.form.input',[
                                'name' => 'institute',
                                'label' => 'Institute',
                                'required' => true,
                            ])@endcomponent
                        </div>
                        <div class="col-md-12">
                            @component('components.form.input',[
                                'name' => 'course',
                                'label' => 'Course',
                                'required' => true,
                            ])@endcomponent
                        </div>
                        <div class="col-md-6">
                            @component('components.form.input',[
                                'name' => 'application_registration_date',
                                'type' => 'date',
                                'label' => 'Application registration date',
                            ])@endcomponent
                        </div>
                        <div class="col-md-6">
                            @component('components.form.input',[
                                'name' => 'date_of_receiving_the_result',
                                'type' => 'date',
                                'label' => 'Date of receiving the result',
                            ])@endcomponent
                        </div>
                        <div class="col-md-12">
                            @component('components.form.textarea',[
                                'name' => 'description',
                                'label' => 'Description',
                                'rows' => 8
                            ])@endcomponent
                        </div>
                        <div class="col-md-12">
                            @component('components.form.select',[
                                'items' => ['offer_received','offer_not_received'],
                                'name' => 'offer_status',
                                'placeholder' => 'Nothing',
                                'label' => 'Offer status',
                            ])@endcomponent
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <button class="btn btn-success waves-effect width-md waves-light" type="submit">{{ __("Save And Update") }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        let oldActionStudentVisaModalParent = $("#oldActionStudentVisaModal");
        let oldActionStudentVisaModalBody = $("#oldActionStudentVisaModal-body");
        $('#oldActionStudentVisaModal').on('show.bs.modal',function(event){
            const id = $(event.relatedTarget).data('id');
            oldActionStudentVisaModalBody.find('#visa_id').val(getUrlParameter('visa_id'))
            oldActionStudentVisaModalBody.find('#apply_id').val(getUrlParameter('apply_id'))
            oldActionStudentVisaModalBody.find('#user_id').val(getUrlParameter('user_id'))
            if(id == 0){
                resetFormById('oldActionStudentVisaModal-form');
                oldActionStudentVisaModalBody.find('#id').val(0)
                $(oldActionStudentVisaModalBody).find("form").attr('data-method', "POST");
                $(oldActionStudentVisaModalBody).find("form input[name='_method']").attr('value', "POST");
            }else{
                const fullPath = "{{ route('old-action-student-visa.show', ':path') }}";
                const fullUrl = fullPath.replace(':path', id);
                ajaxSender(fullUrl, 'get', 'get', '', function (response) {
                    const data = response.data;
                    const formUrl = "{{ route('old-action-student-visa.update',':path')  }}";
                    const fullFormUrl = formUrl.replace(':path', data.id);
                    $(oldActionStudentVisaModalBody).find("form").attr('action', fullFormUrl);
                    $(oldActionStudentVisaModalBody).find("form").attr('data-method', "PATCH");
                    $(oldActionStudentVisaModalBody).find("form input[name='_method']").attr('value', "PATCH");

                    $(oldActionStudentVisaModalBody).find("#country_id_oldActionStudentVisaModalBody").val(data.country_id).change();
                    $(oldActionStudentVisaModalBody).find("#id").val(data.id);
                    $(oldActionStudentVisaModalBody).find("#institute").val(data.institute);
                    $(oldActionStudentVisaModalBody).find("#course").val(data.course);
                    $(oldActionStudentVisaModalBody).find("#application_registration_date").val(data.application_registration_date);
                    $(oldActionStudentVisaModalBody).find("#date_of_receiving_the_result").val(data.date_of_receiving_the_result);
                    $(oldActionStudentVisaModalBody).find("#offer_status").val(data.offer_status).change();
                    $(oldActionStudentVisaModalBody).find("#description").val(data.description);
                });
            }
            reloadSelect2();
        });
    </script>
@endpush
