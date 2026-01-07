<div class="modal fade" id="businessNameInformationEditModal" role="dialog" aria-modal="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <span class="loadingModal d-none"><x-spinner-15px color="text-primary"/></span>
                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>
            <div class="modal-body px-4" id="businessNameInformationEditModal-body">
                <form class="formAjax"
                      method="post"
                      data-close-modal-after="true"
                      id="businessNameInformationEditModal-form"
                      data-modal-id="businessNameInformationEditModal"
                      data-table-reload="true"
                      data-show-messgae="true"
                      data-method="post"
                      data-reload-function="true"
                      data-function-name="GetBusinessInformationData"
                      action="">
                    @csrf
                    @method('POST')
                    <input type="hidden" name="id" id="id" value="0">
                    <input type="hidden" name="business_information_id" id="business_information_id" value="0">
                    <div class="row" dir="ltr">
                        <div class="col-12">
                            <div class="form-check form-check-inline mx-0 mb-2">
                                <label class="m-0"><b>Have registration name</b></label>
                                <input class="form-check-input" name="have_registration_name"
                                       id="have_registration_name" type="checkbox">
                            </div>
                        </div>
                        <div class="col-md-6">
                            @component('components.form.input',[
                                'name' => 'name',
                                'label' => 'Business name'
                            ])@endcomponent
                        </div>
                        <div class="col-md-6">
                            @component('components.form.input',[
                                'name' => 'registration_date',
                                'label' => 'Registration date',
                                'type' => 'text',
                                'class' => 'datepicker',
                                'attributes' => 'data-provide=datepicker ',
                            ])@endcomponent
                        </div>
                        <div class="col-md-6">
                            @component('components.form.input',[
                                'name' => 'company_name',
                                'label' => 'Company name'
                            ])@endcomponent
                        </div>
                        <div class="col-md-6">
                            @component('components.form.input',[
                                'name' => 'principal_place_of_business',
                                'label' => 'Principal place of business'
                            ])@endcomponent
                        </div>
                        <div class="col-md-12">
                            @component('components.form.textarea',[
                                'rows' => '5',
                                'name' => 'business_activity',
                                'label' => 'Business activity'
                            ])@endcomponent
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <button class="btn btn-success waves-effect width-md waves-light"
                                    type="button"
                                    onclick="saveBusinessNameInformation(this);">{{ __("Save And Update ") }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        let businessNameInformationEditModalParent = $("#businessNameInformationEditModal");
        let businessNameInformationEditModalBody = $("#businessNameInformationEditModal-body");
        let businessNameInformationEditModal_BusinessInformationId = 0;
        let businessNameInformationEditModal_SelectedRowId = 0;
        let loadingModal2 = 'loadingModal';


        $('#businessNameInformationEditModal').on('shown.bs.modal', function (event) {
            businessNameInformationEditModal_SelectedRowId = $(event.relatedTarget).data('id');
            businessNameInformationEditModal_BusinessInformationId = $(event.relatedTarget).data('business-information-id');

            if (businessNameInformationEditModal_SelectedRowId == 0) {
                resetFormById('businessNameInformationEditModal-form');
                businessNameInformationEditModalParent.find('input#id').val(businessNameInformationEditModal_SelectedRowId)
                businessNameInformationEditModalParent.find('input#business_information_id').val(businessNameInformationEditModal_BusinessInformationId)

            } else {
                let URL = `{{url('/')}}/api/panel/v1/business-name-information/${businessNameInformationEditModal_SelectedRowId}`;
                let Para = `business_name_information_id=${businessNameInformationEditModal_SelectedRowId}`;
                ajaxSender(URL, 'get', 'get', Para, function (response) {
                    let data = response.data;
                    businessNameInformationEditModalParent.find('#id').val(data.id);
                    businessNameInformationEditModalParent.find('#business_information_id').val(data.business_information_id);

                    businessNameInformationEditModalParent.find('#name').val(data.name);
                    businessNameInformationEditModalParent.find('#registration_date').val(data.registration_date);
                    businessNameInformationEditModalParent.find('#company_name').val(data.company_name);
                    businessNameInformationEditModalParent.find('#principal_place_of_business').val(data.principal_place_of_business);
                    businessNameInformationEditModalParent.find('#business_activity').val(data.business_activity);

                    if (data.have_registration_name == 1) {
                        businessNameInformationEditModalParent.find('#have_registration_name').prop("checked", true);

                    } else {
                        businessNameInformationEditModalParent.find('#have_registration_name').prop("checked", false);
                    }


                });
            }
        });

        function saveBusinessNameInformation(object) {
            openLoading(true, loadingModal2);
            let data = new FormData;
            let URL = ``;
            let method = "POST";
            if (businessNameInformationEditModalParent.find('input#id').val() != 0) {
                URL = `{{url('/')}}/api/panel/v1/business-name-information/${businessNameInformationEditModal_SelectedRowId}`;
                data.append("_method", 'PATCH');
                method = 'PATCH';
                data.append("id", businessNameInformationEditModalParent.find('input#id').val());
            } else {
                URL = `{{url('/')}}/api/panel/v1/business-name-information`;
                data.append("_method", 'POST');
            }
            if (businessNameInformationEditModalParent.find("input#have_registration_name").is(":checked")) {
                data.append("have_registration_name", 1);
            } else {
                data.append("have_registration_name", 0);
            }
            data.append('_token', '{{ csrf_token() }}');
            data.append("business_information_id", businessNameInformationEditModalParent.find("input#business_information_id").val());
            data.append("name", businessNameInformationEditModalParent.find("input#name").val());

            data.append("registration_date", businessNameInformationEditModalParent.find("input#registration_date").val());
            data.append("company_name", businessNameInformationEditModalParent.find("input#company_name").val());
            data.append("principal_place_of_business", businessNameInformationEditModalParent.find("input#principal_place_of_business").val());
            data.append("business_activity", businessNameInformationEditModalParent.find("textarea#business_activity").val());

            $.ajax({
                url: URL,
                type: 'post',
                _method: method,
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    GetBusinessInformationData();
                    $("#businessNameInformationEditModal").modal('hide');
                    openLoading(false, loadingModal2);
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        openLoading(false, loadingModal2);
                        flash(value[0], 'error');
                    });
                },
            });
        }

    </script>
@endpush
