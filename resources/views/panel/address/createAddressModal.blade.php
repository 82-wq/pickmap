<div class="modal fade" id="createAddressModal" role="dialog" aria-modal="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <span>{{ __("Create new address") }}</span>
                <button type="button" class="btn-close text-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="createAddressModal-body">
                <form action="/api/panel/v1/addresses"
                      data-method="POST"
                      method="POST"
                      class="formAjax"
                      data-close-modal-after="true"
                      data-modal-id="createAddressModal"
                      data-table-reload="true"
                      data-table-id="{{ isset($tableId) ? $tableId : 'table' }}"
                      data-flash="true">
                    @csrf
                    @method("POST")
                    <input type="hidden"
                           name="is_until_now"
                           id="is_until_now"
                           value="0">
                    <input name="user_id" type="hidden" value="{{ request()->get('user_id') }}">
                    <input name="visa_id" type="hidden" value="{{ request()->get('visa_id') }}">
                    <input name="apply_id" type="hidden" value="{{ request()->get('apply_id') }}">
                    <div class="row">
                        <div class="col-md-4">
                            @component('components.form.select',[
                                'name' => 'country_id',
                                'class' => 'country_id',
                                'label' => 'Country',
                                'required' => 'required',
                                'onchange' => 'getStateListAddressCreateModal(this) '
                            ])@endcomponent
                        </div>
                        <div class="col-md-4">
                            @component('components.form.select',[
                                'name' => 'state_id',
                                'class' => 'state_id',
                                'id' => 'createAddressModalStateId',
                                'label' => 'State',
                                'required' => 'required',
                                 'onchange' => 'getCityListAddressCreateModal(this) '
                            ])@endcomponent
                        </div>
                        <div class="col-md-4">
                            @component('components.form.select',[
                                'name' => 'city_id',
                                'class' => 'city_id',
                                'id' => 'createAddressModalCityId',
                                'label' => 'City',
                                'required' => 'required',
                                 'attributes' => ''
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
                                <input onchange="isUnitlNowAddressCreateModal(this)"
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
                                'required' => 'required',
                            ])@endcomponent
                        </div>

                        <div class="col-md-12 mt-2">
                            @component('components.form.textarea',[
                                'name' => 'address',
                                'label' => 'Address',
                                'required' => 'required',
                                'attributes' => 'rows=4'
                            ])@endcomponent
                        </div>
                        <hr>
                        <div class="col-md-12">
                            @component('components.form.select',[
                                'items' => \App\Constants\AddressConstant::Status,
                                'name' => 'status',
                                'id' => 'statusCreateAddressModal',
                                'selected' => 'accepted',
                                'label' => 'Status',
                            ])@endcomponent
                        </div>
                        <div class="col-md-12 mt-2">
                            @component('components.form.textarea',[
                                'name' => 'note',
                                'label' => 'Note',
                                'attributes' => 'rows=4'
                            ])@endcomponent
                        </div>
                        <div class="col-md-12">
                            <button type="button" onclick="createAddressModalStore();"  class="btn btn-success btn-block">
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
        const createAddressModalParent = $("#createAddressModal");
        let CountryIDCreateAddressModal = 0;
        let StateIDCreateAddressModal = 0;
        let CityIDCreateAddressModal = 0;

        $('#createAddressModal').on('shown.bs.modal', function (event) {
            $('.datepicker2').datepicker({
                format: 'yyyy-mm-dd'
            });

            $("#createAddressModal").find("form")[0].reset();
            $("#createAddressModal").find(".country_id").html('');
            $("#createAddressModal").find(".state_id").html('');
            $("#createAddressModal").find(".city_id").html('');
            getCountryList();
            reloadSelect2();


            function getCountryList() {
                $.ajax({
                    method: "get",
                    url: '/api/panel/v1/country',
                    data: '',
                    dataType: "json",

                    success: function (response) {
                        let row = '<option hidden> choose item</option>';
                        $.each(response.data, function (key, value) {
                            row += '<option value="' + value.id + '">' + value.full_name + '</option>';
                        })
                        $("#createAddressModal").find(".country_id").html(row);
                    },

                });
            }
        });

        function isUnitlNowAddressCreateModal(object = null) {
            let checked = $("#createAddressModal").find('#is_until_now_check').is(':checked');
            $("#createAddressModal").find('#is_until_now').val((checked ? '1' : '0'));
            if (checked) {
                $("#createAddressModal").find('#to_date').val('').prop('disabled', true)
                $("#createAddressModal").find('#to_date').prop('required', false)
            } else {
                $("#createAddressModal").find('#to_date').val('').prop('disabled', false)
                $("#createAddressModal").find('#to_date').prop('required', true)
            }
        }


        function getStateListAddressCreateModal(object = null) {
            CountryIDCreateAddressModal = $(object).val();
            let url = '/api/panel/v1/country/' + CountryIDCreateAddressModal + '/state';
            $.ajax({
                method: "get",
                url: url,
                data: '',
                dataType: "json",

                success: function (response) {
                    let row = '<option hidden> choose item</option>';
                    $.each(response.data, function (key, value) {
                        row += '<option value="' + value.id + '">' + value.full_name + '</option>';
                    })
                    $("#createAddressModal").find("select#createAddressModalStateId").html(row).select2();
                },

            });
        }

        function getCityListAddressCreateModal(object = null) {
            StateIDCreateAddressModal = $(object).val();
            let url = '/api/panel/v1/state/' + StateIDCreateAddressModal + '/city';
            $.ajax({
                method: "get",
                url: url,
                data: '',
                dataType: "json",

                success: function (response) {
                    let row = '<option hidden> choose item</option>';
                    $.each(response.data, function (key, value) {
                        row += '<option value="' + value.id + '">' + value.full_name + '</option>';
                    })
                    $("#createAddressModal").find("select#createAddressModalCityId").html(row).select2();
                },

            });
        }

        function createAddressModalStore() {
            // loading(1);
            let data = new FormData();
            data.append('_token', $("#createAddressModal").find('input[name="_token"]').val());

            data.append('user_id', UserId);
            data.append('country_id', $("#createAddressModal").find(".country_id").val())
            data.append('state_id', $("#createAddressModal").find("#createAddressModalStateId").val())
            data.append('city_id', $("#createAddressModal").find("#createAddressModalCityId").val())
            data.append('zip_code', $("#createAddressModal").find("#zip_code").val())
            data.append('is_until_now', $("#createAddressModal").find("#is_until_now").val())
            data.append('from_date', $("#createAddressModal").find("#from_date").val())
            data.append('to_date',  $("#createAddressModal").find("#to_date").val())
            data.append('address', $("#createAddressModal").find("#address").val())
            data.append('status', $("#createAddressModal").find("#statusCreateAddressModal").val())
            data.append('note', $("#createAddressModal").find("#note").val())
            $.ajax({
                url:  '/api/panel/v1/addresses',
                _method: 'put',
                processData: false,
                contentType: false,
                enctype: 'multipart/form-data',
                type: 'post',
                data: data,
                success: function (response) {
                    loading(-1);
                    flash(response.data, 'success');
                    $('#createAddressModal').modal('hide');
                    if($(".further-information").find('.address-content')[0])
                        FurtherInformationAddress()
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        loading(-1);
                        flash(value[0], 'error');
                    });
                },
            });

            function changeDateFormat(date, split = '/', replace = '-' , add_time = false, formatInput = 'yyyy/mm/dd', formatOutput = 'yyyy/mm/dd'){
                let arr = date.split(split);
                let day = '';
                let month = '';
                let year = '';
                let exportDate = '';
                console.log(formatInput)
                console.log(arr)
                if(formatInput == 'dd/mm/yyyy'){
                    day = arr[0];
                    month = arr[1];
                    year = arr[2];
                }else if(formatInput == 'mm/dd/yyyy'){
                    month = arr[0];
                    day = arr[1];
                    year = arr[2];
                }

                if(formatOutput == 'yyyy/mm/dd'){
                    exportDate = year + replace + month + replace + day;
                }else if(formatOutput == 'dd/mm/yyyy'){
                    exportDate = day + replace + month + replace + year;
                }

                if(add_time){
                    exportDate = exportDate + ' 23:59:59';
                }

                return exportDate;
            }
        }
    </script>
@endpush
