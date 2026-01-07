<div class="modal fade" id="applyCreateModal">
    <div class="modal-dialog modal-xl"
         role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div class="d-flex justify-content-start gap-2 align-items-center">
                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    <span class="modal-title">
                    ایجاد پرونده جدید
                    </span>
                    <span class="loadingCreateApplyModal d-none"><x-spinner-15px color="text-primary"/></span>
                </div>
                <div class="d-flex justify-content-end gap-2 align-items-center">
                    <button type="button"
                            data-bs-toggle="modal"
                            data-bs-target="#createUserModal"
                            class="btn btn-danger waves-effect waves-light ms-1">
                        <i class="fe-plus"></i>
                        ایجاد کاربر جدید
                    </button>

                </div>

            </div>
            <div class="modal-body p-0">

                <div class="row" id="create-apply-form-section">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body pt-0">
                                <form action="javascript:void(0)" class="form-validate" id="applyCreateModal-form"
                                      method="POST" data-log="false">
                                    <input name="id" type="hidden" value="">
                                    @csrf
                                    @method('POST')
                                    <!-- start base info -->
                                    <div class="row ">
                                        <div class="col-sm-12">
                                            <h4 class="text-success title-line">
                                            <span>
                                                <i class="fe-info"></i>
                                                {{ __('Base Info') }}
                                            </span>
                                            </h4>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="lineup_id">
                                                {{ __("Client name") }}
                                                <span class="loadingUsersListCreateApplyModal d-none"><x-spinner-15px
                                                        color="text-primary"/></span>
                                            </label>
                                            <select id="user_id_applyCreateModal" name="user_id"
                                                    class="form-control select2"></select>
                                        </div>
                                        <div class="col-md-3">
                                            @component('components.form.input',[
                                                'name' => 'file_number',
                                                'label' => 'File number',
                                                'required' => 'required',
                                                'class'=>  'ltr text-left',
                                                'attributes' => 'dir=ltr '
                                            ])@endcomponent
                                        </div>
                                        <div class="col-md-3">
                                            <x-visa-list filter="{{ FALSE }}" placeholder="Please Choose"
                                                         onchange="visaChange(this)"/>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="lineup_id">
                                                {{ __("Choose group") }}<i class="text-danger">*</i>
                                                <span class="loadingGroupCreateApplyModal d-none"><x-spinner-15px
                                                        color="text-primary"/></span>
                                            </label>
                                            @component('components.form.select',[
                                                 'name' => 'group_id',
                                                 'id'=>'group_idSelect',
                                                 'multiple' => true,
                                                 'required' => 'required',
                                                 'attributes' => ' autofocus=off '
                                             ])@endcomponent
                                        </div>
                                        <div class="col-md-3">
                                            <label for="lineup_id">
                                                {{ __("Contract package") }}<i class="text-danger">*</i>
                                                <span class="loadingPackagesCreateApplyModal d-none"><x-spinner-15px
                                                        color="text-primary"/></span>
                                            </label>
                                            @component('components.form.select',[
                                                 'name' => 'contract_package_id',
                                                 'id' => 'contract_package_id_applyCreateModal',
                                                 'required' => 'required',
                                             ])@endcomponent
                                        </div>
                                        <div class="col-sm-3">
                                            @component('components.form.select',[
                                                "items" => \App\Constants\ApplyConstant::statusKeyValue,
                                                'itemsKeyValue' => true,
                                                'translate' => false,
                                                "label" => "Visa status",
                                                "name" => "status",
                                                "id" => "statusApplySection",
                                                "selected" => old('status',isset($apply) ? $apply->status : ''),
                                                "required" => "required",
                                            ])@endcomponent
                                        </div>
                                        <div class="col-sm-3">
                                            @component('components.form.select',[
                                                "items" => \App\Constants\ApplyConstant::contractStatusKeyValue,
                                                'itemsKeyValue' => true,
                                                'translate' => false,
                                                "label" => "Contract status",
                                                "name" => "contract_status",
                                                "id" => "contract_statusApplySection",
                                                "selected" => old('contract_status',isset($apply) ? $apply->contract_status : ''),
                                                "required" => "required",
                                            ])@endcomponent
                                        </div>
                                        <div class="col-sm-3">
                                            @component('components.form.select',[
                                                "items" => \App\Constants\ApplyConstant::ApplyCaseNumberArray,
                                                'itemsKeyValue' => true,
                                                'translate' => false,
                                                "label" => "Case number",
                                                "name" => "case_number",
                                                "selected" => old('case_number',isset($apply) ? $apply->case_number : ''),
                                                "required" => "required",
                                            ])@endcomponent
                                        </div>
                                    </div>
                                    <!-- end base info -->

                                    <!-- start Human resource information -->
                                    <div class="row ">
                                        <div class="col-sm-12">
                                            <h4 class="text-success title-line">
                                                <span>
                                                    <i class="fe-user-check"></i>
                                                    {{ __('Responsible people') }}
                                                </span>
                                            </h4>
                                        </div>
                                        <div class="col-md-3">
                                            <x-user-list-by-role-select
                                                name="lawyer_id"
                                                id="lawyer_id"
                                                title="Choose agent"
                                                selected="{{ old('lawyer_id') }}"
                                                role="lawyerAgent"/>
                                        </div>
                                        <div class="col-sm-3">
                                            <x-user-list-by-role-select
                                                name="execution_id"
                                                id="execution_id"
                                                title="Choose expert"
                                                selected="{{ old('execution_id') }}"
                                                :role="\App\Constants\RoleConstant::OPERATORS_ROLES"/>
                                        </div>
                                        <div class="col-md-3">
                                            <x-user-list-by-role-select
                                                name="accountant_id"
                                                id="accountant_id"
                                                title="Choose accountant"
                                                selected="{{ old('accountant_id') }}"
                                                :role="\App\Constants\RoleConstant::OPERATORS_ROLES"/>
                                        </div>
                                        <div class="col-sm-3">
                                            <x-user-list-by-role-select
                                                name="audit_agent_id"
                                                id="audit_agent_id"
                                                title="Choose audit"
                                                selected="{{ old('audit_agent_id') }}"
                                                :role="\App\Constants\RoleConstant::OPERATORS_ROLES"/>
                                        </div>
                                    </div>
                                    <!-- end Human resource information -->

                                    <!-- start location information -->
                                    <div class="row ">
                                        <div class="col-sm-12">
                                            <h4 class="text-success title-line">
                                                <span>
                                                    <i class="fe-map-pin"></i>
                                                    {{ __('Action taken state') }}
                                                </span>
                                            </h4>
                                        </div>
                                        <div class="row px-0 mx-0 form_location_information">
                                            <div class="col-md-3">
                                                <label for="lineup_id">
                                                    {{ __("Country") }}
                                                    <span class="loadingCountryCreateApplyModal d-none"><x-spinner-15px
                                                            color="text-primary"/></span>
                                                </label>
                                                @component('components.form.select',[
                                                    'name' => 'country_id',
                                                    'class' => 'country_id',
                                                    'onchange'=>'changeCountry(this) '
                                                ])@endcomponent
                                            </div>
                                            <div class="col-md-3">
                                                <label for="lineup_id">
                                                    {{ __("State") }}
                                                    <span class="loadingStateCreateApplyModal d-none"><x-spinner-15px
                                                            color="text-primary"/></span>
                                                </label>
                                                @component('components.form.select',[
                                                    'name' => 'state_id',
                                                    'class' => 'state_id',
                                                    'onchange'=>'changeState(this)'
                                                ])@endcomponent
                                            </div>
                                            <div class="col-md-3">
                                                <label for="lineup_id">
                                                    {{ __("City/Suburb") }}
                                                    <span class="loadingCityCreateApplyModal d-none"><x-spinner-15px
                                                            color="text-primary"/></span>
                                                </label>
                                                @component('components.form.select',[
                                                    'name' => 'city_id',
                                                    'class' => 'city_id',
                                                ])@endcomponent
                                            </div>
                                            <div class="col-md-3">
                                                @component('components.form.select',[
                                                    'items' => \App\Constants\ApplyConstant::REGIONALS,
                                                    'name' => 'regional',
                                                    'class' => 'regional',
                                                    'label' => 'Regional',
                                                    'required' => 'required',
                                                     'attributes' => ' '
                                                ])@endcomponent
                                            </div>
                                        </div>
                                    </div>
                                    <!-- end location info -->




                                    <!-- start More Info -->
                                    <div class="row">
                                        <div class="col-md-12">
                                            <h4 class="text-success title-line">
                                                <span>
                                                    <i class="fe-plus-circle"></i>
                                                    {{ __('More') }}
                                                </span>
                                            </h4>
                                        </div>
                                        <div class="col-sm-6">
                                            @component('components.form.textarea',[
                                               'name'=> 'state_requirements',
                                               'label'=>'State requirements',
                                               'class'=>'text-right rtl',
                                                'attributes'=>'rows=2 dir=rtl'
                                               ])@endcomponent
                                        </div>
                                        <div class="col-sm-6">
                                            @component('components.form.textarea',[
                                               'name'=> 'en_state_requirements',
                                               'label'=>'State requirements (English)',
                                               'class'=>'text-left ltr',
                                                'attributes'=>'rows=2 dir=ltr'
                                               ])@endcomponent
                                        </div>
                                    </div>
                                    <!-- end More Info -->

                                    <div class="d-flex justify-content-end">
                                            <button type="button" onclick="SaveApply();"
                                                    class="btn btn-primary">{{ __("Save and update") }}<span
                                                    class="loadingCreateApplyModal d-none"><x-spinner-15px
                                                        color="text-white"/></span></button>

                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>

        const applyCreateModalParent = $("#applyCreateModal");
        let CountryList = null;
        let StateList = null;
        let CityList = null;

        $('#applyCreateModal').on('shown.bs.modal', function (event) {
            resetFormById('applyCreateModal-form')
            $('#execution_id').select2({
                dropdownParent: $('#applyCreateModal')
            });
            $('#accountant_id').select2({
                dropdownParent: $('#applyCreateModal')
            });
            $('#audit_agent_id').select2({
                dropdownParent: $('#applyCreateModal')
            });

            //user select
            {{--$('#user_id_applyCreateModal').select2({--}}
            {{--    dropdownParent: $('#applyCreateModal'),--}}
            {{--    minimumInputLength: 2,--}}
            {{--    ajax: {--}}
            {{--        delay: 500,--}}
            {{--        url: "{{url('/')}}/api/panel/v3/users?list=1",--}}
            {{--        dataType: 'json',--}}
            {{--        type: "GET",--}}
            {{--        data: function (params) {--}}
            {{--            return {--}}
            {{--                search: params.term--}}
            {{--            };--}}
            {{--        },--}}
            {{--        processResults: function (response) {--}}
            {{--            return {--}}
            {{--                results: response?.data?.map((item) => {--}}
            {{--                    console.log(item)--}}
            {{--                    return {--}}
            {{--                        text: item?.full_name,--}}
            {{--                        en_first_name: item?.en_first_name,--}}
            {{--                        en_last_name: item?.en_last_name,--}}
            {{--                        national_code: item?.national_code,--}}
            {{--                        id: item?.id--}}
            {{--                    }--}}
            {{--                })--}}
            {{--            };--}}
            {{--        },--}}
            {{--        cache: true--}}
            {{--    },--}}
            {{--    templateResult: function (data) {--}}
            {{--        // Display how the item should appear in the dropdown--}}
            {{--        if (!data.id) {--}}
            {{--            return data.text; // Placeholder for non-selected state--}}
            {{--        }--}}

            {{--        // Use a custom field here to add your data attribute--}}
            {{--        var $result = $('<div></div>');--}}
            {{--        $result.text(data.text + ` (${data?.national_code})`); // Display the text--}}
            {{--        $result.attr('data-national_code', data?.national_code); // Add custom data attribute--}}

            {{--        return $result;--}}
            {{--    },--}}
            {{--    templateSelection: function (data) {--}}
            {{--        // Display how the selected item should appear--}}
            {{--        return data.text + ` (${data?.national_code})`; // or any other formatting--}}
            {{--    }--}}
            {{--});--}}
            $('#user_id_applyCreateModal').on('change', function () {
                let selectedValue = $(this).val();
                let selectedData = $(this).find('option[value="' + selectedValue + '"]').data();
                $(applyCreateModalParent).find('#file_number').val(selectedData?.applyNumber);
            });

            GetLocationList();
        });
        getUserList();

        function GetLocationList() {
            openLoading(true, 'loadingCountryCreateApplyModal');
            let url = '/api/panel/v1/country';
            ajaxSender(url, 'get', 'get', '', function (res) {
                CountryList = res.data;
                generateCountry(0, false, null, true, CountryList);
                openLoading(false, 'loadingCountryCreateApplyModal');
                reloadSelect2();
            });
        }

        function changeCountry(object) {
            let LocationObject = $(object).closest('.form_location_information')[0];
            let countryId = $(object).val();
            if (countryId) {
                openLoading(true, 'loadingStateCreateApplyModal');
                let url = '/api/panel/v1/country/' + countryId + '/state';
                ajaxSender(url, 'get', 'get', '', function (res) {
                    StateList = res.data;
                    generateState(countryId, 0, false, LocationObject, res.data);
                    generateCity(0, 0, false, LocationObject);
                    openLoading(false, 'loadingStateCreateApplyModal');

                })
            }
        }

        function changeState(object) {
            let LocationObject = $(object).closest('.form_location_information')[0];
            let stateId = $(object).val();
            if (stateId) {
                openLoading(true, 'loadingCityCreateApplyModal');
                let url = '/api/panel/v1/state/' + stateId + '/city';
                ajaxSender(url, 'get', 'get', '', function (res) {
                    CityList = res.data;
                    generateCity(stateId, 0, false, LocationObject, res.data);
                    openLoading(false, 'loadingCityCreateApplyModal');

                })
            }
        }

        function generateCountry(selected = 0, filter = false, parentTag = null, all = false, list) {
            let text = generateOptionSelect('{{__('Choose item')}}', list, selected, filter);
            if (parentTag) {
                $(parentTag).find('.country_id').html(text).select2();
            } else if (all) {
                $('.country_id').html(text);
            } else {
                return text;
            }
        }

        function generateState(countryId, selected = 0, filter = false, parentTag = null, list) {
            let text = '';
            $.each(CountryList, function (key, value) {
                if (value.id == countryId) {
                    text = generateOptionSelect('{{__('Choose item')}}', list, selected, filter);
                }
            })
            if (parentTag) {
                $(parentTag).find('.state_id').html(text).select2();
            } else {
                return text;
            }
        }

        function generateCity(stateId, selected = 0, filter = false, parentTag = null, list) {
            let text = '';
            $.each(StateList, function (key, value) {
                if (value.id == stateId) {
                    text = generateOptionSelect('{{__('Choose item')}}', list, selected, filter);
                }
            })
            if (parentTag) {
                $(parentTag).find('.city_id').html(text).select2();
            } else {
                return text;
            }
        }

        function generateOptionSelect(placeholder, data, selected = null, filter = false) {
            if (filter) {
                text += '<option value="" selected>all Item</option>';
            } else if (placeholder != null) {
                var text = '<option value="" disabled selected>' + placeholder + '</option>';
            }
            if (data != null) {
                $.each(data, function (key, value) {
                    text += '<option value="' + value['id'] + '" ' + isSelected(value['id'], selected) + '>' + value['full_name'];
                    +'</option>';
                });
            }
            return text;
        }


        // user select get list
        function getUserList(){
            let Url = '{{ url('/') }}/api/panel/v3/users?list=1';
            openLoading(true, 'loadingUsersListCreateApplyModal');
            ajaxSender(Url,'get','get','',function (res){
                let data = res.data;
                $("#applyCreateModal").find('select#user_id_applyCreateModal').html('');
                $("#applyCreateModal").find('select#user_id_applyCreateModal').html(generateNewListItem(data)).select2();
                openLoading(false, 'loadingUsersListCreateApplyModal');

                function generateNewListItem(data){
                    if(data.length == 0) return '';
                    let ROW = '';
                    $.each(data, function (key,value){
                        ROW += `<option value="${value.id}" data-apply-number="${
                            (value?.en_last_name?.toUpperCase())?.substring(0, 4) + (value?.en_first_name?.toUpperCase())?.substring(0, 2) + '.' + (new Date().getFullYear().toString()).substring(2, 4) + '.' + Math.floor(Math.random() * 9000 + 1000) }">${value.full_name} (${value.national_code})</option>`
                    })
                    return ROW;
                }
            });
        }


        //change visa
        function visaChange(object) {
            openLoading(true, 'loadingPackagesCreateApplyModal');
            openLoading(true, 'loadingGroupCreateApplyModal');
            let visaId = $(object).val();
            let url = '/api/panel/v3/contract-packages';
            let param = `visa_id=${visaId}`
            ajaxSender(url, 'get', 'get', param, function (res) {
                let {data} = res;
                let row = '';
                data?.map((item) => row += `<option value="${item?.id}" data-amount="${item?.fivex_credit_amount}">${item?.fa_name}</option>`)
                $(applyCreateModalParent).find('select#contract_package_id_applyCreateModal').html(row).select2();
                openLoading(false, 'loadingPackagesCreateApplyModal');
            });

            $(applyCreateModalParent).find("#group_idSelect").val('').change();
            ajaxSender("{{ route('groups.list') }}", 'get', 'get', param, function (res) {
                let {data} = res;
                let row = '';
                data?.map((item) => row += `<option value="${item?.id}">${item?.name}</option>`);
                $(applyCreateModalParent).find("#group_idSelect").html(row).select2();
                openLoading(false, 'loadingGroupCreateApplyModal');
            });
        }


        function SaveApply() {
            let parent = $("#applyCreateModal");
            let data = new FormData;
            data.append("user_id", parent.find("#user_id_applyCreateModal").val());
            data.append("file_number", parent.find("#file_number").val());
            data.append("visa_id", parent.find("#visa_id").val());
            data.append("group_id", parent.find("#group_idSelect").val());
            // data.append("contract_type", parent.find("#contract_type").val());
            data.append("status", parent.find("#statusApplySection").val());
            data.append("contract_status", parent.find("#contract_statusApplySection").val());
            data.append("contract_package_id", parent.find("#contract_package_id_applyCreateModal").val());
            data.append("country_id", parent.find("#country_id").val());
            if (parent.find("#state_id").val() != null) {
                data.append("state_id", parent.find("#state_id").val());
            }
            if (parent.find("#city_id").val() != null) {
                data.append("city_id", parent.find("#city_id").val());
            }

            data.append("regional", parent.find("#regional").val());
            data.append("lawyer_id", parent.find("#lawyer_id").val());
            data.append("execution_id", parent.find("#execution_id").val());
            data.append("accountant_id", parent.find("#accountant_id").val());
            data.append("audit_agent_id", parent.find("#audit_agent_id").val());
            // data.append("gift_wallet", parent.find("#gift_wallet").val());
            // data.append("use_gift_wallet", parent.find("#use_gift_wallet").val());
            // data.append("balance_gift_wallet", parent.find("#balance_gift_wallet").val());
            data.append("state_requirements", parent.find("#state_requirements").val());
            data.append("en_state_requirements", parent.find("#en_state_requirements").val());
            // data.append("description", parent.find("#description").val());
            // data.append("en_description", parent.find("#en_description").val());
            data.append("case_number", parent.find("#case_number").val());

            data.append('_token', '{{ csrf_token() }}');
            data.append("_method", "POST");
            openLoading(true, 'loadingCreateApplyModal');
            $.ajax({
                url: "/api/panel/v3/applies",
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    $('#applyCreateModal').modal('hide');
                    openLoading(false, 'loadingCreateApplyModal');
                    getListApplies(1)
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                    openLoading(false, 'loadingCreateApplyModal');
                },
            });
        }
    </script>

@endpush
