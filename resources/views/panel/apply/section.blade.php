{{--check to delete--}}
@php use App\Constants\ApplyConstant; @endphp
<div class="card py-3">
    <div class="card-body" id="edit-apply-form-section">
        <form action="{{ route('applies.update',['apply'=>$apply->id]) }}"
              method="POST"
              data-method="PATCH"
              data-flash="true"
              class="formAjax2"
              data-log="false">
            <input name="id" type="hidden" value="{{ isset($apply) ? $apply->id : '' }}">
            <input name="redirectBack" type="hidden" value="{{ url()->full() }}">
            <input name="type" type="hidden" value="applyDocumentUpdate">
            @csrf
            @method('PATCH')
            <!-- start base info -->
            <div class="row mb-3">
                <div class="col-md-12">
                    <h4 class="text-success  title-line">
                        <i class="fe-info"></i>
                        {{ __('Base Info') }}
                    </h4>
                </div>
                <div class="col-md-4">
                    <x-user-list filter="{{ FALSE }}" disabled="disabled"/>
                </div>

                <div class="col-md-3">
                    <x-visa-list filter="{{ FALSE }}" disabled="disabled"/>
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
                <div class="col-md-2">
                    @component('components.form.input',[
                        'object' => isset($apply) ? $apply : NULL,
                        'name' => 'file_number',
                        'label' => 'File number',
                        'required' => 'required',
                    ])@endcomponent
                </div>

                <div class="col-sm-2">
                    @component('components.form.select',[
                        "items" => ApplyConstant::ContractType,
                        "label" => "Contract type",
                        "name"  => "contract_type",
                        "selected" => old('contract_type',isset($apply) ? $apply->contract_type : '') ,
                        "required" => "required",
                    ])@endcomponent
                </div>
                <div class="col-sm-2">
                    @component('components.form.input',[
                        'object' => isset($apply) ? $apply : NULL,
                        "type" => 'number',
                        "label" => "Contract duration (Months)",
                        "name"  => "contract_duration",
                        "required" => "required",
                        "class" => " justNumber inputNumberEn "
                    ])@endcomponent
                </div>
                <div class="col-sm-3">
                    @component('components.form.select',[
                        "items" => ApplyConstant::statusKeyValue,
                        'itemsKeyValue' => true,
                        'translate' => false,
                        "label" => "Executive status of the case",
                        "name" => "status",
                        "id" => "statusApplySection",
                        "selected" => old('status',isset($apply) ? $apply->status : ''),
                        "required" => "required",
                    ])@endcomponent
                </div>
                <div class="col-sm-2">
                    @component('components.form.select',[
                        "items" => ApplyConstant::contractStatusKeyValue,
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
                        'items' => ApplyConstant::IS_ACTIVE_KEY_VALUE,
                        'itemsKeyValue' => true,
                        'selected' => isset($apply) ? $apply->is_active : '',
                        'name' => 'is_active',
                        'label' => 'File access in the application?',
                        'required' => 'required',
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
                <div class=" row form_location_information">
                    <div class="col-md-3">
                        @component('components.form.select',[
                            'name' => 'country_id',
                            'id'=>'country_id_info',
                            'class' => 'country_id',
                            'label' => 'Country',
                            'required' => 'required',
                            'onchange'=>'changeCountry(this)',
//                            'attributes' => 'onchange=getStateListEditApply(this)'
                        ])@endcomponent
                    </div>
                    <div class="col-md-3">
                        @component('components.form.select',[
                            'name' => 'state_id',
                            'id'=>'state_id_info',
                            'class' => 'state_id',
                            'label' => 'State',
                             'onchange'=>'changeState(this)',
//                             'attributes' => 'onchange=getCityListEditApply(this)'
                        ])@endcomponent
                    </div>
                    <div class="col-md-3">
                        @component('components.form.select',[
                            'name' => 'city_id',
                            'id'=>'city_id_info',
                            'class' => 'city_id',
                            'label' => 'City/Suburb',
                             'attributes' => ' '
                        ])@endcomponent
                    </div>
                    <div class="col-md-3">
                        @component('components.form.select',[
                            'items' => ApplyConstant::REGIONALS,
                            'selected' => isset($apply) ? $apply->regional : '',
                            'name' => 'regional',
                            'class' => 'regional',
                            'label' => 'Regional',
                            'required' => 'required',
                             'attributes' => ' '
                        ])@endcomponent
                    </div>
                </div>

            </div>

            <!-- start Human resource information -->
            <div class="row mb-3">
                <div class="col-md-12 ">
                    <h4 class="text-success title-line">
                        <i class="fe-user-check"></i>
                        {{ __('Human resource information') }}
                    </h4>
                </div>
                <div class="col-md-2">
                    <x-user-list-by-role-select
                        name="lawyer_id"
                        id="lawyer_id"
                        title="Choose agent"
                        selected="{{ old('lawyer_id',isset($apply) ? $apply->lawyer_id : '') }}"
                        role="lawyerAgent"/>
                </div>
                <div class="col-sm-3">
                    <x-user-list-by-role-select
                        name="execution_id"
                        id="execution_id"
                        title="Choose expert"
                        selected="{{ old('execution_id',isset($apply) ? $apply->execution_id : '') }}"
                        :role="[
                        \App\Constants\RoleConstant::SUPER_ADMIN,
                        \App\Constants\RoleConstant::ADMIN,
                        \App\Constants\RoleConstant::AUDIT_AGENT,
                        \App\Constants\RoleConstant::LAWYER_AGENT,
                        \App\Constants\RoleConstant::ACCOUNTANT_AGENT,
                        \App\Constants\RoleConstant::ACCOUNTANT_AGENT_888,
                        \App\Constants\RoleConstant::EXECUTION_AGENT_888,
                        \App\Constants\RoleConstant::EXECUTION_AGENT_188,
                        \App\Constants\RoleConstant::EXECUTION_AGENT_888_Limit,
                        \App\Constants\RoleConstant::EXECUTION_AGENT_Skill,
                        \App\Constants\RoleConstant::executionAgent,
                        \App\Constants\RoleConstant::EXECUTION_AGENT_Skill_Student,
                        \App\Constants\RoleConstant::Operator_Skill,
                        \App\Constants\RoleConstant::Operator_Student,
                        \App\Constants\RoleConstant::Operator_skill_and_student,
                        \App\Constants\RoleConstant::EXECUTION_AGENT_Student,
                        \App\Constants\RoleConstant::EXECUTION_AGENT_Skill_Operator,
                        \App\Constants\RoleConstant::EXECUTION_AGENT_Student_Operator,
                        ]"/>
                </div>
                <div class="col-sm-3">
                    <x-user-list-by-role-select
                            name="operator_id"
                            id="operator_id"
                            title="Choose operator"
                            selected="{{ old('operator_id',isset($apply) ? $apply->operator_id : '') }}"
                            :role="[
                            \App\Constants\RoleConstant::SUPER_ADMIN,
                            \App\Constants\RoleConstant::ADMIN,
                            \App\Constants\RoleConstant::AUDIT_AGENT,
                            \App\Constants\RoleConstant::LAWYER_AGENT,
                            \App\Constants\RoleConstant::ACCOUNTANT_AGENT,
                            \App\Constants\RoleConstant::ACCOUNTANT_AGENT_888,
                            \App\Constants\RoleConstant::EXECUTION_AGENT_888,
                            \App\Constants\RoleConstant::EXECUTION_AGENT_188,
                            \App\Constants\RoleConstant::EXECUTION_AGENT_888_Limit,
                            \App\Constants\RoleConstant::EXECUTION_AGENT_Skill,
                            \App\Constants\RoleConstant::executionAgent,
                            \App\Constants\RoleConstant::EXECUTION_AGENT_Skill_Student,
                            \App\Constants\RoleConstant::Operator_Skill,
                            \App\Constants\RoleConstant::Operator_Student,
                            \App\Constants\RoleConstant::Operator_skill_and_student,
                            \App\Constants\RoleConstant::EXECUTION_AGENT_Student,
                            \App\Constants\RoleConstant::EXECUTION_AGENT_Skill_Operator,
                            \App\Constants\RoleConstant::EXECUTION_AGENT_Student_Operator,
                        ]"/>
                </div>
                <div class="col-md-2">
                    <x-user-list-by-role-select
                        name="accountant_id"
                        id="accountant_id"
                        title="Choose accountant"
                        selected="{{ old('accountant_id',isset($apply) ? $apply->accountant_id : '') }}"
                        role="accountantAgent888"/>
                </div>
                <div class="col-md-2">
                    <x-user-list-by-role-select
                        name="audit_agent_id"
                        id="audit_agent_id2"
                        title="Choose audit"
                        selected="{{ old('audit_agent_id',isset($apply) ? $apply->audit_agent_id : '') }}"
                        role="auditAgent" disabled="{{ TRUE }}"/>
                </div>
            </div>
            <!-- end Human resource information -->

            <!-- start Financial Info -->
            <div class="row mb-3">
                <div class="col-md-12  ">
                    <h4 class="text-success title-line">
                        <i class="fe-dollar-sign"></i>
                        {{ __('Financial Info') }}
                    </h4>
                </div>
                <div class="col-md-3">
                    @component('components.form.select',[
                         'name' => 'contract_package_id',
                         'id' => 'contract_package_id',
                         'label' => 'Contract package'
                     ])@endcomponent
                </div>
                <div class="col-sm-3">
                    @component('components.form.input',[
                      'object' => isset($apply) ? $apply : NULL,
                      'label' => '5X Credit',
                      'name' => 'gift_wallet',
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
                       'value' => isset($apply) ? $apply->use_gift_wallet : 0,
                       'inputGroup' => true,
                       'inputAppend' => true,
                       'inputAppendText' => 'Dollar',
                       'attributes' => 'disabled ',
                   ])@endcomponent
                </div>
                <div class="col-sm-3">
                    @component('components.form.input',[
                        'object' => isset($apply) ? $apply : NULL,
                        'label' => 'Remaining 5X credit',
                        'labelClass' => 'text-success',
                        'name' => 'balance_gift_wallet',
                        'inputGroup' => true,
                        'inputAppend' => true,
                        'inputAppendText' => 'Dollar',
                        'attributes' => 'disabled ',
                    ])@endcomponent
                </div>
            </div>
            <!-- end Financial Info -->

            <!-- start More Info -->
            <div class="row mb-3">
                <div class="col-md-12  ">
                    <h4 class="text-success title-line">
                        <i class="fe-plus-circle"></i>
                        {{ __('More Info') }}
                    </h4>
                </div>
                <div class="col-sm-6">
                    @component('components.form.textarea',[
                       'object' => isset($apply) ? $apply : NULL,
                       'name'=> 'state_requirements',
                       'label'=>'State requirements',
                       'class'=>'text-editor ',
                       'attributes'=>'rows=10 '
                    ])@endcomponent
                </div>
                <div class="col-sm-6">
                    @component('components.form.textarea',[
                       'object' => isset($apply) ? $apply : NULL,
                       'name'=> 'en_state_requirements',
                       'label'=>'State requirements (English)',
                       'class'=>'text-editor text-left ltr',
                       'attributes'=>'rows=10 dir=ltr'
                    ])@endcomponent
                </div>
                <div class="col-sm-6">
                    @component('components.form.textarea',[
                        'object' => isset($apply) ? $apply : NULL,
                        'name' => 'description',
                        'label' => 'Admin Description',
                        'attributes'=>'rows=10 ',
                        //'class'=>'text-editor '
                    ])@endcomponent
                </div>
                <div class="col-sm-6">
                    @component('components.form.textarea',[
                         'object' => isset($apply) ? $apply : NULL,
                         'name' => 'en_description',
                         'label' => 'Admin Description (English)',
                         //'class' => 'text-editor ',
                         'attributes'=>'rows=10 ',
                       ])@endcomponent
                </div>
            </div>
            <!-- end More Info -->

            <div class="row">
                <div class="col-sm-12 d-flex justify-content-between">
                    <button type="submit" class="btn btn-success">{{ __("Save and update") }}</button>
                    @include('components.form.activities',['object'=>(isset($apply) ? $apply : null)])
                </div>
            </div>
        </form>
    </div>
</div>

@push('css')
    <style>
        input[type="text"], input[type="number"]{
            height: 50px;
        }
    </style>
@endpush
@push('js')
    <script>
        let CountryList = null;

        let parentEditApplyFormSection = $("#edit-apply-form-section");
        let CountryIDEditApply = {{ $apply->country_id ? $apply->country_id : 0}};
        let StateIDEditApply = {{ $apply->state_id ? $apply->state_id : 0 }};
        let CityIDEditApply = {{ $apply->city_id ? $apply->city_id : 0}};

        $(document).ready(function () {
            GetLocationList();
            getPackages()
        })


        let StateList = null;
        let CityList = null;

        function GetLocationList() {
            loading(1);
            let url = '/api/panel/v1/country';
            ajaxSender(url, 'get', 'get', '', function (res) {
                CountryList = res.data;
                runLocationChanges(CountryIDEditApply, StateIDEditApply, CityIDEditApply, $('#country_id_info'))
                loading(-1);
                reloadSelect2();
            });
        }

        function runLocationChanges(countryId, stateId, cityId, countryElement, stateElement, cityElement) {
            if (countryId) {
                let LocationObject = $(countryElement).closest('.form_location_information')[0];
                generateCountry(countryId, false, LocationObject, false, CountryList);
                loading(1);
                // let LocationObjectState = $(stateElement).closest('.form_location_information')[0];
                let url = '/api/panel/v1/country/' + countryId + '/state';
                ajaxSender(url, 'get', 'get', '', function (res) {
                    StateList = res.data;
                    generateState(countryId, stateId, false, LocationObject, res.data);
                    if (stateId) {
                        loading(1);
                        // let LocationObjectCity = $(cityElement).closest('.form_location_information')[0];
                        let url = '/api/panel/v1/state/' + stateId + '/city';
                        ajaxSender(url, 'get', 'get', '', function (res) {
                            CityList = res.data;
                            generateCity(stateId, cityId, false, LocationObject, res.data);
                            loading(-1);
                        })
                    }
                    loading(-1);
                })
            }else{
                let LocationObjectCountry = $(countryElement).closest('.form_location_information')[0];
                generateCountry(0, false, LocationObjectCountry, false, CountryList);
            }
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
                $('.country_id').html(text).select2();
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

        function reloadSelect2() {
            $('select.select2').select2();
            $('select.select2-multiple').select2();
        }

        function getPackages() {
            let url = '/api/panel/v1/contract-packages?visa_id=' + {{request()->visa_id}};
            ajaxSender(url, 'get', 'get', '', function (res) {
                // Empty select
                $('#contract_package_id').empty().trigger("change");

                let newOptions = []
                let newOption = []
                newOption = new Option("{{__('Select One Item')}}", '', true, true);
                newOptions.push(newOption)
                let contractPackageId = parseInt("{{$apply->contract_package_id}}")
                $.each(res.data, function (key, value) {
                    var option = document.createElement("option");
                    option.text = value.name;
                    option.value = value.id;
                    if (value.id === contractPackageId) {
                        option.setAttribute("selected", 'selected');
                    }
                    option.setAttribute("data-amount", value.fivex_credit_amount);
                    newOptions.push(option)
                })
                // Append select
                $('#contract_package_id').append(newOptions).trigger('');
            });
        }

        $('#contract_package_id').change(function () {
            let contractPackage = $('#contract_package_id').find(":selected").data("amount")
            if (contractPackage) {
                let amount = contractPackage.replaceAll(',', '')
                $('#gift_wallet').val(amount)
            }
        })

    </script>
@endpush
