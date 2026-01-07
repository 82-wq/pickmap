<div class="modal fade"
     id="changeStatusAddressModal"
     role="dialog"
     aria-modal="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <span>{{ __("Show details") }}</span>
                <button type="button"
                        class="btn-close text-white"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>
            <div class="modal-body"
                 id="changeStatusAddressModal-body">
                <form action="/api/panel/v1/addresses"
                      data-method="PATCH"
                      method="POST"
                      class="formAjax"
                      data-close-modal-after="true"
                      data-modal-id="changeStatusAddressModal"
                      data-table-reload="true"
                      data-table-id="{{ isset($tableId) ? $tableId : 'table' }}"
                      data-flash="true">
                    <input type="hidden"
                           name="is_until_now"
                           id="is_until_now"
                           value="0">
                    <input type="hidden" name="id" id="id" value="0">
                    @csrf
                    @method("PATCH")
                    <div class="row">
                        <div class="col-md-4">
                            @component('components.form.select',[
                                'name' => 'country_id',
                                'class' => 'country_id',
                                'label' => 'Country',
                                'required' => 'required',
                                'onchange' => 'getStateListEditAddressModal(this) '
                            ])@endcomponent
                        </div>
                        <div class="col-md-4">
                            @component('components.form.select',[
                                'name' => 'state_id',
                                'class' => 'state_id',
                                'label' => 'State',
                                'required' => 'required',
                                 'onchange' => 'getCityListEditAddressModal(this) '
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
                            <button type="button" onclick="changeStatusAddressModalStore();"
                                    class="btn btn-success btn-block">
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

        let CountryIDEditAddressModal = 0;
        let StateIDEditAddressModal = 0;
        let CityIDEditAddressModal = 0;

        function changeStatusAddressModalOpen(id) {
            $('#changeStatusAddressModal').modal('show')
            $('#changeStatusAddressModal-body').find('input[name="id"]').val(id);
            changeStatusAddressModalFetchData(id);
        }

        function changeStatusAddressModalFetchData(id) {
            const changeStatusAddressModalParent = $('#changeStatusAddressModal-body');
            const fullPath = "/api/panel/v1/addresses/" + id;
            ajaxSender(fullPath, 'get', 'get', '', function (response) {
                const data = response.data;
                const formUrl = fullPath;
                const fullFormUrl = formUrl.replace(':path', data.id);
                $(changeStatusAddressModalParent).find("form").attr('action', fullFormUrl);
                //$(changeStatusAddressModalParent).find("#username").html(data.user.full_name);
                let fromDT = data.show_from_date;//.split('-');
                let toDT = data.show_to_date;//.split('-');
                $(changeStatusAddressModalParent).find("input#from_date").val(fromDT);
                $(changeStatusAddressModalParent).find("input#to_date").val(toDT);
                $(changeStatusAddressModalParent).find("input#zip_code").val(data.zip_code);
                $(changeStatusAddressModalParent).find("textarea#address").val(data.address);
                $(changeStatusAddressModalParent).find("select#statusChangeStatusAddressModal").val(data.status).change();
                $(changeStatusAddressModalParent).find("textarea#addressNote").val(data.note);
                $(changeStatusAddressModalParent).find("#is_until_now").val(data.is_until_now);
                if (data.is_until_now == 1) {
                    $(changeStatusAddressModalParent).find("#is_until_now_check").prop('checked', true);
                    $(changeStatusAddressModalParent).find('#to_date').val('').prop('disabled', true)
                } else {
                    $(changeStatusAddressModalParent).find("#is_until_now_check").prop('checked', false);
                    $(changeStatusAddressModalParent).find('#to_date').val(toDT).prop('disabled', false)
                }
                CountryIDEditAddressModal = data.country ? data.country.id : 0;
                StateIDEditAddressModal = data.state ? data.state.id : 0;
                CityIDEditAddressModal = data.city ? data.city.id : 0;


                getCountryListEditAddressModal();
                getStateListEditAddressModal();

                delayToRun(function () {
                    getCityListEditAddressModal();
                }, 200)

            });
        }

        $('#changeStatusAddressModal').on('show.bs.modal', function (event) {
            // return true;
            //     console.log(2)
            // changeStatusAddressModalParent.find("form")[0].reset();
            // const id = ;
            <?php if ( url()->current() == (url('/').'/addresses')){ ?>

            changeStatusAddressModalFetchData($(event.relatedTarget).data('id'))
            <?php } ?>
            // const fullPath = "/api/panel/v1/addresses/"+id;
            // ajaxSender(fullUrl, 'get', 'get', '', function (response) {
            //     const data = response.data;
            //     const formUrl = fullPath  ;
            //     const fullFormUrl = formUrl.replace(':path', data.id);
            //     $(changeStatusAddressModalParent).find("form").attr('action', fullFormUrl);
            //     $(changeStatusAddressModalParent).find("#username").html(data.user.full_name);
            //     let fromDT = data.show_from_date;//.split('-');
            //     let toDT = data.show_to_date;//.split('-');
            //     $(changeStatusAddressModalParent).find("#from_date").val(fromDT);
            //     $(changeStatusAddressModalParent).find("#to_date").val(toDT);
            //     $(changeStatusAddressModalParent).find("#zip_code").val(data.zip_code);
            //     $(changeStatusAddressModalParent).find("#address").val(data.address);
            //     $(changeStatusAddressModalParent).find("#statusChangeStatusAddressModal").val(data.status).change();
            //     $(changeStatusAddressModalParent).find("#addressNote").val(data.note);
            //     $(changeStatusAddressModalParent).find("#is_until_now").val(data.is_until_now);
            //     if (data.is_until_now == 1) {
            //         $(changeStatusAddressModalParent).find("#is_until_now_check").prop('checked', true);
            //         $(changeStatusAddressModalParent).find('#to_date').val('').prop('disabled', true)
            //     } else {
            //         $(changeStatusAddressModalParent).find("#is_until_now_check").prop('checked', false);
            //         $(changeStatusAddressModalParent).find('#to_date').val(data.to_date).prop('disabled', false)
            //     }
            //     CountryIDEditAddressModal = data.country ? data.country.id : 0;
            //     StateIDEditAddressModal = data.state ? data.state.id : 0;
            //     CityIDEditAddressModal = data.city ? data.city.id : 0;
            //
            //
            //     getCountryListEditAddressModal();
            //     getStateListEditAddressModal();
            //
            //     delayToRun(function () {
            //         getCityListEditAddressModal();
            //     }, 200)
            //
            // });
        });
        $('#changeStatusAddressModal-body').find('select#statusChangeStatusAddressModal').change(function (e) {
            let selectedItem = $(this).find('option:selected');
            if (selectedItem.attr('value') === "{{ \App\Constants\AddressConstant::Status_Accepted }}") {
                $('#changeStatusAddressModal-body').find('#addressNote').val('');
                $('#changeStatusAddressModal-body').find('#addressNote').removeAttr('required');
            } else {
                $('#changeStatusAddressModal-body').find('#addressNote').attr('required', 'required');
            }
        });

        function isUnitlNowAddressStatusModal(object = null) {
            let checked = $('#changeStatusAddressModal-body').find('#is_until_now_check').is(':checked');
            $('#changeStatusAddressModal-body').find('#is_until_now').val((checked ? '1' : '0'));
            if (checked) {
                $('#changeStatusAddressModal-body').find('#to_date').val('').prop('disabled', true)
                $('#changeStatusAddressModal-body').find('#to_date').prop('required', false)
            } else {
                $('#changeStatusAddressModal-body').find('#to_date').val('').prop('disabled', false)
                $('#changeStatusAddressModal-body').find('#to_date').prop('required', true)
            }
        }

        function getCountryListEditAddressModal() {
            $.ajax({
                method: "get",
                url: '/api/panel/v1/country',
                data: '',
                dataType: "json",

                success: function (response) {
                    let row = '<option value="" hidden> choose item</option>';
                    $.each(response.data, function (key, value) {
                        row += '<option value="' + value.id + '"' + (CountryIDEditAddressModal == value.id ? 'selected' : '') + '>' + value.full_name + '</option>';
                    })
                    $('#changeStatusAddressModal-body').find(".country_id").html(row).select2().change();
                },

            });
        }

        function getStateListEditAddressModal(object = null) {
            CountryIDEditAddressModal = object ? $(object).val() : CountryIDEditAddressModal;
            let url = '/api/panel/v1/country/' + CountryIDEditAddressModal + '/state';
            $.ajax({
                method: "get",
                url: url,
                data: '',
                dataType: "json",

                success: function (response) {
                    let row = '<option value="" hidden> choose item</option>';
                    $.each(response.data, function (key, value) {
                        row += '<option value="' + value.id + '"' + (StateIDEditAddressModal == value.id ? 'selected' : '') + '>' + value.full_name + '</option>';
                    })
                    // console.log(row)
                    $('#changeStatusAddressModal-body').find("select.state_id").html(row).change();
                    reloadSelect2();
                },

            });
        }

        function getCityListEditAddressModal(object = null) {
            StateIDEditAddressModal = object ? $(object).val() : StateIDEditAddressModal;
            let url = '/api/panel/v1/state/' + StateIDEditAddressModal + '/city';
            $.ajax({
                method: "get",
                url: url,
                data: '',
                dataType: "json",

                success: function (response) {
                    let row = '<option value="" hidden> choose item</option>';
                    $.each(response.data, function (key, value) {
                        row += '<option value="' + value.id + '"' + (CityIDEditAddressModal == value.id ? 'selected' : '') + '>' + value.full_name + '</option>';
                    })
                    $('#changeStatusAddressModal-body').find(".city_id").html(row).select2().change();

                },

            });
        }


        function changeStatusAddressModalStore() {
            // loading(1);
            let id = $('#changeStatusAddressModal-body').find('input[name="id"]').val();
            let data = new FormData();
            data.append('_token', $('#changeStatusAddressModal-body').find('input[name="_token"]').val());

            data.append('_method', 'PATCH');
            data.append('user_id', UserId);
            data.append('country_id', CountryIDEditAddressModal)
            data.append('state_id', StateIDEditAddressModal)
            data.append('city_id', CityIDEditAddressModal)
            data.append('zip_code', $("#changeStatusAddressModal-body").find("#zip_code").val())
            data.append('is_until_now', $("#changeStatusAddressModal-body").find("#is_until_now").val())
            data.append('from_date', $("#changeStatusAddressModal-body").find("#from_date").val())
            data.append('to_date', $("#changeStatusAddressModal-body").find("#to_date").val())
            data.append('address', $("#changeStatusAddressModal-body").find("#address").val())
            data.append('status', $("#changeStatusAddressModal-body").find("#statusChangeStatusAddressModal").val())
            data.append('note', $("#changeStatusAddressModal-body").find("#addressNote").val())
            $.ajax({
                url: '/api/panel/v1/addresses/' + id,
                _method: 'PATCH',
                processData: false,
                contentType: false,
                enctype: 'multipart/form-data',
                type: 'post',
                data: data,
                success: function (response) {
                    loading(-1);
                    flash(response.data, 'success');
                    $('#changeStatusAddressModal').modal('hide');
                    if ($(".further-information").find('.address-content')[0])
                        FurtherInformationAddress()
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        loading(-1);
                        flash(value[0], 'error');
                    });
                },
            });
        }
    </script>
@endpush
