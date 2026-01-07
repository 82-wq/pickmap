<div class="modal fade" id="businessStartOperatingEditModal" role="dialog" aria-modal="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <span class="loadingModal d-none"><x-spinner-15px color="text-primary"/></span>
                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>
            <div class="modal-body px-4" id="businessStartOperatingEditModal-body">
                <form class="formAjax"
                      method="post"
                      data-close-modal-after="true"
                      id="businessStartOperatingEditModal-form"
                      data-modal-id="businessStartOperatingEditModal"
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
                        <div class="col-md-6">
                            @component('components.form.input',[
                                'name' => 'business_start_operating',
                                'label' => 'Business start operating',
                                'type' => 'text',
                                'class' => 'datepicker',
                                'attributes' => 'data-provide=datepicker ',
                            ])@endcomponent
                        </div>
                        <div class="col-md-6">
                            @component('components.form.input',[
                                'name' => 'settlement_date',
                                'label' => 'Settlement date',
                                'type' => 'text',
                                'class' => 'datepicker',
                                'attributes' => 'data-provide=datepicker ',
                            ])@endcomponent
                        </div>
                        <div class="col-md-6">
                            @component('components.form.input',[
                                'name' => 'first_sale_date',
                                'label' => 'First sale date',
                                'type' => 'text',
                                'class' => 'datepicker',
                                'attributes' => 'data-provide=datepicker ',
                            ])@endcomponent
                        </div>
                        <div class="col-md-6">
                            @component('components.form.input',[
                                'name' => 'proposed_starting_date_of_the_first_year',
                                'label' => 'Proposed starting date of the first year',
                                'type' => 'text',
                                'class' => 'datepicker',
                                'attributes' => 'data-provide=datepicker ',
                            ])@endcomponent
                        </div>
                        <div class="col-md-6">
                            @component('components.form.input',[
                                'name' => 'starting_the_first_year_of_business_date',
                                'label' => 'Starting the first year of business',
                                'type' => 'text',
                                'class' => 'datepicker',
                                'attributes' => 'data-provide=datepicker ',
                            ])@endcomponent
                        </div>
                        <div class="col-md-6">
                            @component('components.form.input',[
                                'name' => 'starting_the_second_year_of_business_date',
                                'label' => 'Starting the second year of business',
                                'type' => 'text',
                                'class' => 'datepicker',
                                'attributes' => 'data-provide=datepicker ',
                            ])@endcomponent
                        </div>
                        <div class="col-md-12">
                            @component('components.form.input',[
                                'name' => 'company_name',
                                'label' => 'Company name'
                            ])@endcomponent
                        </div>
                        <div class="col-md-12">
                            @component('components.form.textarea',[
                                'rows' => '3',
                                'name' => 'business_activity',
                                'label' => 'Business activity'
                            ])@endcomponent
                        </div>
                        <div class="col-md-12">
                            @component('components.form.textarea',[
                                'rows' => '3',
                                'name' => 'description',
                                'label' => 'Description '
                            ])@endcomponent
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <button class="btn btn-success waves-effect width-md waves-light"
                                    type="button"
                                    onclick="saveBusinessStartOperating(this);">{{ __("Save And Update ") }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        let businessStartOperatingEditModalParent = $("#businessStartOperatingEditModal");
        let businessStartOperatingEditModalBody = $("#businessStartOperatingEditModal-body");
        let businessStartOperatingEditModal_BusinessInformationId = 0;
        let businessStartOperatingEditModal_SelectedRowId = 0;
        let loadingModal3 = 'loadingModal';

        $('#businessStartOperatingEditModal').on('shown.bs.modal', function (event) {
            businessStartOperatingEditModal_SelectedRowId = $(event.relatedTarget).data('id');
            businessStartOperatingEditModal_BusinessInformationId = $(event.relatedTarget).data('business-information-id');

            if (businessStartOperatingEditModal_SelectedRowId == 0) {
                resetFormById('businessStartOperatingEditModal-form');
                businessStartOperatingEditModalParent.find('input#id').val(businessStartOperatingEditModal_SelectedRowId)
                businessStartOperatingEditModalParent.find('input#business_information_id').val(businessStartOperatingEditModal_BusinessInformationId)

            } else {
                let URL = `{{url('/')}}/api/panel/v1/business-start-operating/${businessStartOperatingEditModal_SelectedRowId}`;
                let Para = `business_start_operating_id=${businessStartOperatingEditModal_SelectedRowId}`;
                ajaxSender(URL, 'get', 'get', Para, function (response) {
                    let data = response.data;
                    businessStartOperatingEditModalParent.find('#id').val(data.id);
                    businessStartOperatingEditModalParent.find('#business_information_id').val(data.business_information_id);

                    businessStartOperatingEditModalParent.find('#business_start_operating').val(data.business_start_operating);
                    businessStartOperatingEditModalParent.find('#settlement_date').val(data.settlement_date);
                    businessStartOperatingEditModalParent.find('#first_sale_date').val(data.first_sale_date);
                    businessStartOperatingEditModalParent.find('#proposed_starting_date_of_the_first_year').val(data.proposed_starting_date_of_the_first_year);
                    businessStartOperatingEditModalParent.find('#starting_the_first_year_of_business_date').val(data.starting_the_first_year_of_business_date);
                    businessStartOperatingEditModalParent.find('#starting_the_second_year_of_business_date').val(data.starting_the_second_year_of_business_date);
                    businessStartOperatingEditModalParent.find('#company_name').val(data.company_name);
                    businessStartOperatingEditModalParent.find('#business_activity').val(data.business_activity);
                    businessStartOperatingEditModalParent.find('#description').val(data.description);
                });
            }
        });


        function saveBusinessStartOperating(object) {
            openLoading(true, loadingModal3);
            let data = new FormData;
            let URL = ``;

            let method = 'POST';
            if (businessStartOperatingEditModalParent.find('input#id').val() != 0) {
                URL = `{{url('/')}}/api/panel/v1/business-start-operating/${businessStartOperatingEditModal_SelectedRowId}`;
                data.append("_method", 'PATCH');
                method = 'PATCH';

                data.append("id", businessStartOperatingEditModalParent.find('input#id').val());
            } else {
                URL = `{{url('/')}}/api/panel/v1/business-start-operating`;
                data.append("_method", 'POST');
            }

            data.append('_token', '{{ csrf_token() }}');
            data.append("business_information_id", businessStartOperatingEditModalParent.find("input#business_information_id").val());
            data.append("business_start_operating", businessStartOperatingEditModalParent.find("input#business_start_operating").val());
            data.append("settlement_date", businessStartOperatingEditModalParent.find("input#settlement_date").val());
            data.append("first_sale_date", businessStartOperatingEditModalParent.find("input#first_sale_date").val());
            data.append("proposed_starting_date_of_the_first_year", businessStartOperatingEditModalParent.find("input#proposed_starting_date_of_the_first_year").val());
            data.append("starting_the_first_year_of_business_date", businessStartOperatingEditModalParent.find("input#starting_the_first_year_of_business_date").val());
            data.append("starting_the_second_year_of_business_date", businessStartOperatingEditModalParent.find("input#starting_the_second_year_of_business_date").val());
            data.append("company_name", businessStartOperatingEditModalParent.find("input#company_name").val());
            data.append("business_activity", businessStartOperatingEditModalParent.find("textarea#business_activity").val());
            data.append("description", businessStartOperatingEditModalParent.find("textarea#description").val());

            $.ajax({
                url: URL,
                type: 'post',
                _method: method,
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    GetBusinessInformationData();
                    $("#businessStartOperatingEditModal").modal('hide');
                    openLoading(false, loadingModal3);
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        openLoading(false, loadingModal3);
                        flash(value[0], 'error');
                    });
                },
            });
        }

    </script>
@endpush
