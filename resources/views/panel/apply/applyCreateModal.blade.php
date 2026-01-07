<div class="modal fade" id="applyCreateModal">
    <div class="modal-dialog modal-xl"
         role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <span>
                        {{ __("Create new") }}
                    </span>
                </h5>
                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">

                <div class="row" id="create-apply-form-section">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-12 text-end">
                                        @component('components.html.button',[
                                            'modal' => true,
                                            'target' => 'createUserModal',
                                            'btnClass' => 'btn-danger',
                                            'icon' => 'fe-plus',
                                            'title' => 'Create new user',
                                        ])@endcomponent
                                    </div>
                                </div>
                                <form action="{{ route('applies.store')  }}" class="form-validate"
                                      method="POST" data-log="false">
                                    <input name="id" type="hidden" value="">
                                    @csrf
                                    @method('POST')
                                    <!-- start base info -->
                                    <div class="row mb-3">
                                        <div class="col-sm-12">
                                            <h4 class="text-success title-line">
                                        <span>
                                            <i class="fe-info"></i>
                                        {{ __('Base Info') }}
                                        </span>
                                            </h4>
                                        </div>
                                        <div class="col-md-3">
                                            <x-user-list-with-avatar filter="{{ TRUE }}" label="Client name"/>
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
                                            <x-visa-list filter="{{ FALSE }}" placeholder="Please Choose" onchange="visaChange(this)"/>
                                        </div>
                                        <div class="col-md-3">
                                            @component('components.form.select',[
                                                 'name' => 'group_id',
                                                 'id'=>'group_idSelect',
                                                 'label' => 'Choose group',
                                                 'multiple' => true,
                                                 'required' => 'required',
                                                 'attributes' => ' autofocus=off '
                                             ])@endcomponent
                                        </div>
                                    </div>
                                    <div class="row mb-3">
{{--                                        <div class="col-md-3">--}}
{{--                                            @component('components.form.input',[--}}
{{--                                                'name' => 'estimated_time',--}}
{{--                                                'class' => 'inputNumberEn',--}}
{{--                                                'label' => 'Estimated time',--}}
{{--                                                'required' => 'required',--}}
{{--                                                'value' => '0',--}}
{{--                                                'inputGroup' => true,--}}
{{--                                                'inputAppend' => true,--}}
{{--                                                'inputAppendText' => 'Hour',--}}
{{--                                            ])@endcomponent--}}
{{--                                        </div>--}}
                                        <div class="col-md-3">
                                            @component('components.form.select',[
                                                 "items" => \App\Constants\ApplyConstant::ContractType,
                                                 "label" => "Contract type",
                                                 "name" => "contract_type",
                                                 "required" => "required",
                                             ])@endcomponent
                                        </div>
{{--                                        <div class="col-md-3">--}}
{{--                                            تو اپدیت بعدی باید حذف بشه--}}
{{--                                            @component('components.form.select',[--}}
{{--                                                 "items" =>  \App\Constants\ApplyConstant::MainPerson,--}}
{{--                                                 "label" => "Main applicant",--}}
{{--                                                 "name" => "main_applicant",--}}
{{--                                                 "required" => "required",--}}
{{--                                             ])@endcomponent--}}
{{--                                        </div>--}}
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

                                    <!-- start location information -->
                                    <div class="row mb-3">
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
                                                @component('components.form.select',[
                                                    'name' => 'country_id',
                                                    'class' => 'country_id',
                                                    'label' => 'Country',
                                                    'onchange'=>'changeCountry(this) '
                                                ])@endcomponent
                                            </div>
                                            <div class="col-md-3">
                                                @component('components.form.select',[
                                                    'name' => 'state_id',
                                                    'class' => 'state_id',
                                                    'label' => 'State',
                                                    'onchange'=>'changeState(this)'
                                                ])@endcomponent
                                            </div>
                                            <div class="col-md-3">
                                                @component('components.form.select',[
                                                    'name' => 'city_id',
                                                    'class' => 'city_id',
                                                    'label' => 'City/Suburb',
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

                                    <!-- start Human resource information -->
                                    <div class="row mb-3">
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

                                    <!-- start Financial Info -->
                                    <div class="row mb-3">
                                        <div class="col-md-12">
                                            <h4 class="text-success title-line">
                                        <span>
                                            <i class="fe-dollar-sign"></i>
                                        {{ __('5X credit') }}

                                        </span>
                                            </h4>
                                        </div>
                                        <div class="col-md-3">
                                            @component('components.form.select',[
                                                 'name' => 'contract_package_id',
                                                 'id' => 'contract_package_id',
                                                 'label' => 'Contract package',
                                                 'required' => 'required',
                                             ])@endcomponent
                                        </div>

                                        <div class="col-sm-3">
                                            @component('components.form.input',[
                                                'label' => 'Initial 5X credit',
                                                'labelClass' => 'text-success',
                                                'name' => 'gift_wallet',
                                                'class' => 'inputNumberEn',
                                                'value' => 0,
                                                'inputGroup' => true,
                                                'inputAppend' => true,
                                                'inputAppendText' => 'Dollar',
                                            ])@endcomponent
                                        </div>
                                        <div class="col-sm-3">
                                            @component('components.form.input',[
                                               'label' => 'Use Gift Wallet',
                                               'labelClass' => 'text-danger',
                                               'name' => 'use_gift_wallet',
                                               'value' => 0,
                                               'inputGroup' => true,
                                               'inputAppend' => true,
                                               'inputAppendText' => 'Dollar',
                                               'attributes' => 'disabled ',
                                           ])@endcomponent
                                        </div>
                                        <div class="col-sm-3">
                                            @component('components.form.input',[
                                               'label' => 'Remaining 5X credit',
                                                'labelClass' => 'text-success',
                                               'name' => 'balance_gift_wallet',
                                               'value' => 0,
                                               'inputGroup' => true,
                                               'inputAppend' => true,
                                               'inputAppendText' => 'Dollar',
                                               'attributes' => 'disabled ',
                                           ])@endcomponent
                                        </div>
                                    </div>
                                    <!-- end Financial Info -->

                                    <!-- end More Info -->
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
                                               'class'=>'edit-text text-right rtl',
                                                'attributes'=>'rows=8 dir=rtl'
                                               ])@endcomponent
                                        </div>
                                        <div class="col-sm-6">
                                            @component('components.form.textarea',[
                                               'name'=> 'en_state_requirements',
                                               'label'=>'State requirements (English)',
                                               'class'=>'edit-text text-left ltr',
                                                'attributes'=>'rows=8 dir=ltr'
                                               ])@endcomponent
                                        </div>
                                        <div class="col-sm-6">
                                            @component('components.form.textarea',[
                                             'name' => 'description',
                                             'label' => 'Admin Description',
                                             'class' => 'text-editor ',
                                             'attributes'=>'rows=8 ',
                                         ])@endcomponent
                                        </div>

                                        <div class="col-sm-6">
                                            @component('components.form.textarea',[
                                              'name' => 'en_description',
                                              'label' => 'Admin Description (English)',
                                              'class' => 'text-editor ',
                                              'attributes'=>'rows=8 ',
                                          ])@endcomponent
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-sm-12 d-flex justify-content-between">
                                            <button type="button" onclick="SaveApply();" class="btn btn-success">{{ __("Save and update") }}<span class="loadingModal d-none"><x-spinner-15px color="text-primary"/></span></button>
                                        </div>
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
        let CountryIDCreateApply = 0;
        let StateIDCreateApply = 0;
        let CityIDCreateApply = 0;
        let loadingModal = 'loadingModal';

        $(document).ready(function () {
            // getCountryListCreateApply();
            // GetUserList();

        });

        $('#applyCreateModal').on('shown.bs.modal', function (event) {
            $('#execution_id').select2({
                dropdownParent: $('#applyCreateModal')
            });
            $('#accountant_id').select2({
                dropdownParent: $('#applyCreateModal')
            });
            $('#audit_agent_id').select2({
                dropdownParent: $('#applyCreateModal')
            });
            $('#user_idWithAvatar').select2({
                dropdownParent: $('#applyCreateModal')
            });
        });

        $(applyCreateModalParent).find('#visa_id').on('change', function () {
            let para = 'visa_id=' + $(this).val();
            $(applyCreateModalParent).find("#group_idSelect").val('').change();
            ajaxSender("{{ route('groups.list') }}", 'get', 'get', para, function (response) {
                const data = response.data;
                $(applyCreateModalParent).find("#group_idSelect").html(generateGroupSelect(data)).change().select2();
            });

        });

        function generateGroupSelect(data) {
            let item = '';
            if (data.length > 0) {
                $.each(data, function (key, value) {
                    item += '<option value="' + value.id + '">' + value.name + '</option>';
                });
            }
            return item;
        }


        let CountryList = null;
        let StateList = null;
        let CityList = null;

        $(document).ready(function () {
            GetLocationList();

            // let visaId = $('#visa_id').val()
            // visaChange(visaId)
        })

        function GetLocationList() {
            loading(1);
            let url = '/api/panel/v1/country';
            ajaxSender(url, 'get', 'get', '', function (res) {
                CountryList = res.data;
                generateCountry(0, false, null, true, CountryList);
                loading(-1);
                reloadSelect2();
            });
        }

        function changeCountry(object) {
            let LocationObject = $(object).closest('.form_location_information')[0];
            let countryId = $(object).val();
            if (countryId) {
                loading(1);
                let url = '/api/panel/v1/country/' + countryId + '/state';
                ajaxSender(url, 'get', 'get', '', function (res) {
                    StateList = res.data;
                    generateState(countryId, 0, false, LocationObject, res.data);
                    generateCity(0, 0, false, LocationObject);
                    loading(-1);
                })
            }
        }

        function changeState(object) {
            let LocationObject = $(object).closest('.form_location_information')[0];
            let stateId = $(object).val();
            if (stateId) {
                loading(1);
                let url = '/api/panel/v1/state/' + stateId + '/city';
                ajaxSender(url, 'get', 'get', '', function (res) {
                    CityList = res.data;
                    generateCity(stateId, 0, false, LocationObject, res.data);
                    loading(-1);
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

        // change visa
        // $(applyCreateModalParent).find('select#visa_id').onchange(function () {
        //     // console.log(1)
        //     // visaChange(this.value)
        //
        // })

        function visaChange(object) {
            let visaId = $(object).val();
            let url = '/api/panel/v1/contract-packages?visa_id=' + visaId;
            ajaxSender(url, 'get', 'get', '', function (res) {

                // Empty select
                $(applyCreateModalParent).find('select#contract_package_id').empty().trigger("change");

                let newOptions = []
                let newOption = []
                newOption = new Option("{{__('Select One Item')}}", '0', true, true);
                newOptions.push(newOption)
                $.each(res.data, function (key, value) {
                    var option = document.createElement("option");
                    option.text = value.name;
                    option.value = value.id;
                    option.setAttribute("data-amount", value.fivex_credit_amount);
                    newOptions.push(option)
                })

                // Append select
                $('#contract_package_id').append(newOptions).trigger('');
            });
        }

        // change contract package
        $('#contract_package_id').change(function () {
            let amount = String($(this).find(':selected').data('amount'))
            let price = parseInt(amount.replaceAll(",", ""))

            if (price > 0) {
                $('#gift_wallet').val(price)
            } else {
                $('#gift_wallet').val(0)
            }
        })



        function getUserList(){
            let Url = '{{ url('/') }}/api/panel/v1/user-list';
            ajaxSender(Url,'get','get','',function (res){
               let data = res.data;
                $("#applyCreateModal").find('select#user_idWithAvatar').html('');
                $("#applyCreateModal").find('select#user_idWithAvatar').html(generateNewListItem(data));

               function generateNewListItem(data){
                   if(data.length == 0) return '';
                   let ROW = '';
                   $.each(data, function (key,value){
                       ROW += `<option value="${value.id}" data-apply-number="${
                           (value?.en_last_name?.toUpperCase())?.substring(0, 4) + (value?.en_first_name?.toUpperCase())?.substring(0, 2) + '.' + (new Date().getFullYear().toString()).substring(2, 4) + '.' + Math.floor(Math.random() * 9000 + 1000) }">${value.full_name}</option>`
                   })
                   return ROW;
               }
            });
        }



        function SaveApply(){
            let parent = $("#applyCreateModal");
            let data = new FormData;
            data.append("user_id", parent.find("#user_idWithAvatar").val());
            data.append("file_number", parent.find("#file_number").val());
            data.append("visa_id", parent.find("#visa_id").val());
            data.append("group_id", parent.find("#group_idSelect").val());
            data.append("contract_type", parent.find("#contract_type").val());
            data.append("status", parent.find("#statusApplySection").val());
            data.append("contract_status", parent.find("#contract_statusApplySection").val());
            data.append("country_id", parent.find("#country_id").val());
            if(parent.find("#state_id").val() != null){
                data.append("state_id", parent.find("#state_id").val());
            }
            if(parent.find("#city_id").val() != null){
                data.append("city_id", parent.find("#city_id").val());
            }

            data.append("regional", parent.find("#regional").val());
            data.append("lawyer_id", parent.find("#lawyer_id").val());
            data.append("execution_id", parent.find("#execution_id").val());
            data.append("accountant_id", parent.find("#accountant_id").val());
            data.append("audit_agent_id", parent.find("#audit_agent_id").val());
            data.append("contract_package_id", parent.find("#contract_package_id").val());
            data.append("gift_wallet", parent.find("#gift_wallet").val());
            data.append("use_gift_wallet", parent.find("#use_gift_wallet").val());
            data.append("balance_gift_wallet", parent.find("#balance_gift_wallet").val());
            data.append("state_requirements", parent.find("#state_requirements").val());
            data.append("en_state_requirements", parent.find("#en_state_requirements").val());
            data.append("description", parent.find("#description").val());
            data.append("en_description", parent.find("#en_description").val());
            data.append("case_number", parent.find("#case_number").val());

            data.append('_token', '{{ csrf_token() }}');
            data.append("_method", "POST");
            openLoading(true, loadingModal);
            $.ajax({
                url: "{{ route('applies.store')  }}",
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    $('#applyCreateModal').modal('hide');
                    openLoading(false, loadingModal);
                    getListApplies(1)
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }
    </script>

@endpush
