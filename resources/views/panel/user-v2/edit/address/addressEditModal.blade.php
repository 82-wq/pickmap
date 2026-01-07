<div class="modal fade"
     id="addressEditModal"
     tabindex="-1"
     role="dialog"
     aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered"
         role="document">
        <div class="modal-content"
             id="gapForModalBody">
            <div class="modal-header ">
                <span class="loadingModal d-none"><x-spinner-15px color="text-primary"/></span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" data-method="PATCH" method="POST" id="addressEditModalForm">
                    <input type="hidden" name="is_until_now" id="is_until_now" value="0">
                    <input type="hidden" name="id" id="id" value="0">
                    @csrf
                    @method("PATCH")
                    <div class="row form_location_information">
                        <div class="col-md-4">
                            @component('components.form.select',[
                                'name' => 'country_id',
                                'class' => 'country_id',
                                'label' => 'Country',
                                'required' => 'required',
                                'onchange'=>'changeCountry(this)',
                            ])@endcomponent
                        </div>
                        <div class="col-md-4">
                            @component('components.form.select',[
                                'name' => 'state_id',
                                'class' => 'state_id',
                                'label' => 'State',
                                'required' => 'required',
                                 'onchange'=>'changeState(this)',
                            ])@endcomponent
                        </div>
                        <div class="col-md-4">
                            @component('components.form.select',[
                                'name' => 'city_id',
                                'class' => 'city_id',
                                'label' => 'City',
                                'required' => 'required',
                            ])@endcomponent
                        </div>


                        <div class="col-sm-4">
                            @component('components.form.input',[
                                'name' => 'from_date',
                                'label' => 'From date',
                                'class' => 'datepicker ',
                                'autocomplete' => 'off',
                                'required' => 'required',
                                'attributes' => 'data-provide=datepicker dir=ltr'
                            ])@endcomponent
                        </div>
                        <div class="col-sm-4 ">
                            @component('components.form.input',[
                             'name' => 'to_date',
                             'label' => 'To date',
                             'autocomplete' => 'off',
                             'class' => 'datepicker ',
                             'required' => 'required',
                             'attributes' => 'data-provide=datepicker dir=ltr'
                         ])@endcomponent
                        </div>

                        <div class="col-sm-4 d-grid">
                            <div class="d-flex align-items-center form-check form-switch">
                                <input onchange="isUnitlNowAddressStatusModal(this)"
                                       class="form-check-input"
                                       name="is_until_now_check"
                                       type="checkbox"
                                       id="is_until_now_check">
                                <label class="form-check-label mx-1"
                                       for="final-work-exp-activity">
                                    {{ __("Yet") }}
                                </label>
                            </div>
                        </div>
                        <div class="col-sm-4 ">
                            @component('components.form.input',[
                                'name' => 'zip_code',
                                'label' => 'Postal Code',
                            ])@endcomponent
                        </div>

                        <div class="col-md-12 mt-2">
                            @component('components.form.textarea',[
                                'name' => 'address',
                                'label' => 'Address',
                                'required' => 'required',
                                'dir' => 'ltr',
                                'class' => 'text-left ltr',
                                'attributes' => 'rows=8 dir=ltr '
                            ])@endcomponent
                        </div>

                        <hr>
                        <div class="col-sm-12 m-auto">
                            @component('components.form.select',[
                                'name' => 'status',
                                'id' => 'statusChangeStatusAddressModal',
                                'label' => 'Status',
                                'required' => 'required',
                                'items' => \App\Constants\AddressConstant::Status,
                            ])@endcomponent
                        </div>
                        <div class="col-md-12 mt-2">
                            @component('components.form.textarea',[
                                'name' => 'note',
                                'label' => 'Note',
                                'id' => 'addressNote',
                                'attributes' => 'rows=4'
                            ])@endcomponent
                        </div>
                        <div class="col-md-12">
                            <button type="button" onclick="SaveAddressEditModal();"
                                    class="btn btn-success btn-block">
                                <span class="loadingModal d-none"><x-spinner-15px color="text-white"/></span>
                                {{ __("Save and update") }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        let addressEditModalParent = $("#addressEditModal");
        let addressEditModalID = 0;
        let loadingModal = 'loadingModal';
        let addressEditModalFormMode = 'ADD';
        $('#addressEditModal').on('shown.bs.modal', function (event) {
            let addressEditModalID = $(event.relatedTarget).data('id');
            resetFormById('addressEditModalForm');
            addressEditModalParent.find("select").val('').change();
            if (addressEditModalID != 0) {
                addressEditModalFormMode = "UPDATE";
                FetchAddressEditModalData(addressEditModalID);
            } else {
                addressEditModalFormMode = "ADD";
                addressEditModalParent.find("input#id").val(0);
                runLocationChanges();
            }


        });

        function FetchAddressEditModalData(id) {
            openLoading(true,loadingModal)
            const fullPath = "/api/panel/v1/addresses/" + id;
            ajaxSender(fullPath, 'get', 'get', '', function (response) {
                const data = response.data;
                addressEditModalParent.find("input#id").val(data.id);
                addressEditModalParent.find("input#from_date").val(data.show_from_date);
                addressEditModalParent.find("input#to_date").val(data.show_to_date);
                addressEditModalParent.find("input#zip_code").val(data.zip_code);
                addressEditModalParent.find("textarea#address").val(data.address);
                addressEditModalParent.find("select#statusChangeStatusAddressModal").val(data.status).change();
                addressEditModalParent.find("textarea#addressNote").val(data.note);
                addressEditModalParent.find("#is_until_now").val(data.is_until_now);
                if (data.is_until_now == 1) {
                    addressEditModalParent.find("#is_until_now_check").prop('checked', true);
                    addressEditModalParent.find('#to_date').val('').prop('disabled', true)
                } else {
                    addressEditModalParent.find("#is_until_now_check").prop('checked', false);
                    addressEditModalParent.find('#to_date').val(data.show_to_date).prop('disabled', false)
                }
                runLocationChanges(
                    data?.country?.id,
                    data?.state?.id,
                    data?.city?.id,
                    addressEditModalParent.find('#country_id'),
                    addressEditModalParent.find('#state_id'),
                    addressEditModalParent.find('#city_id')
                );
                openLoading(false,loadingModal)

            });
        }


        function isUnitlNowAddressStatusModal(object = null) {
            let checked = addressEditModalParent.find('#is_until_now_check').is(':checked');
            addressEditModalParent.find('#is_until_now').val((checked ? '1' : '0'));
            if (checked) {
                addressEditModalParent.find('#to_date').val('').prop('disabled', true)
                addressEditModalParent.find('#to_date').prop('required', false)
            } else {
                addressEditModalParent.find('#to_date').val('').prop('disabled', false)
                addressEditModalParent.find('#to_date').prop('required', true)
            }
        }


        function SaveAddressEditModal(){
            let data = new FormData();
            let id = addressEditModalParent.find('input[name="id"]').val();
            let url = "{{ url('/') }}/api/panel/v1/addresses/";
            if (id == 0) {
                data?.append('_method', "POST");
            } else {
                url = "{{ url('/') }}/api/panel/v1/addresses/"+id;
                data?.append('_method', "PUT");
            }

            data.append('_token', '{{ csrf_token() }}');
            data.append('user_id', UserId);
            data.append('country_id', addressEditModalParent.find("#country_id").val());
            data.append('state_id', addressEditModalParent.find("#state_id").val());
            data.append('city_id', addressEditModalParent.find("#city_id").val())
            data.append('zip_code', addressEditModalParent.find("#zip_code").val())
            data.append('is_until_now', addressEditModalParent.find("#is_until_now").val())
            data.append('from_date', addressEditModalParent.find("#from_date").val())
            data.append('to_date', addressEditModalParent.find("#to_date").val())
            data.append('address', addressEditModalParent.find("#address").val())
            data.append('status', addressEditModalParent.find("#statusChangeStatusAddressModal").val())
            data.append('note', addressEditModalParent.find("#addressNote").val())
            openLoading(true,loadingModal)

            $.ajax({
                url: url,
                processData: false,
                contentType: false,
                enctype: 'multipart/form-data',
                type: 'post',
                data: data,
                success: function (response) {
                    openLoading(false,loadingModal)
                    flash(response.data, 'success');
                    getAddressData();
                    addressEditModalParent.modal('hide');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        openLoading(false,loadingModal)
                        flash(value[0], 'error');
                    });
                },
            });


        }
    </script>
@endpush
