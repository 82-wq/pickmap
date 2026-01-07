@php use App\Constants\ApplyConstant; @endphp
@extends(panelBladeType(), ["page_title"=> __('Apply create')])

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
    		'active'=> isset($apply) ? __("Edit Apply") : __("Create new apply") ,
    		'items' => [
    			['title'=>__('Applies'),'url'=>route('applies.index')]
    		],
    	])@endcomponent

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
                                    <x-visa-list filter="{{ FALSE }}" placeholder="Please Choose"/>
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
                                <div class="col-md-3">
                                    @component('components.form.input',[
										'name' => 'estimated_time',
										'class' => 'inputNumberEn',
										'label' => 'Estimated time',
										'required' => 'required',
										'value' => '0',
										'inputGroup' => true,
										'inputAppend' => true,
										'inputAppendText' => 'Hour',
									])@endcomponent
                                </div>
                                <div class="col-md-3">
                                    @component('components.form.select',[
                                         "items" => \App\Constants\ApplyConstant::ContractType,
                                         "label" => "Contract type",
                                         "name" => "contract_type",
                                         "required" => "required",
                                     ])@endcomponent
                                </div>
                                <div class="col-md-3">
                                    @component('components.form.select',[
                                         "items" =>  \App\Constants\ApplyConstant::MainPerson,
                                         "label" => "Main applicant",
                                         "name" => "main_applicant",
                                         "required" => "required",
                                     ])@endcomponent
                                </div>
                                <div class="col-sm-3">
                                    @component('components.form.select',[
                                        "items" => \App\Constants\ApplyConstant::Status,
                                        "label" => "File Status",
                                        "name" => "status",
                                        "id" => "statusApplySection",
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
                                    <button type="submit" class="btn btn-success">{{ __("Save and update") }}</button>
                                    @include('components.form.activities',['object'=>(isset($apply) ? $apply : null)])
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('panel.user.createUserModal2')
@endsection

@push('js')
    <script>

        function searchInUsers() {
            location.reload(true);
        }

        const parentCreateApplyFormSection = $("#create-apply-form-section");
        let CountryIDCreateApply = 0;
        let StateIDCreateApply = 0;
        let CityIDCreateApply = 0;

        $(document).ready(function () {
            getCountryListCreateApply();
            $('#group_idSelect').select2({
                focus: false
            });

        })
        // Event handler for when Select2 dropdown is opened
        $('.select2').on('select2:open', function (e) {
            // Code to run when the dropdown is opened
            // $('body').css({'overflow': "hidden"})
            var $dropdown = $('.select2-dropdown');

            // Scroll to the Select2 dropdown element
            // $('html, body').animate({
            //     scrollTop: $dropdown.offset().top -250
            // }, 500);
        });

        // Event handler for when Select2 dropdown is closed
        $('.select2').on('select2:close', function (e) {
            // Code to run when the dropdown is closed
            // $('body').css({'overflow': "scroll"})
        });

        $(parentCreateApplyFormSection).find('#visa_id').on('change', function () {
            let para = 'visa_id=' + $(this).val();
            $(parentCreateApplyFormSection).find("#group_idSelect").val('').change();
            ajaxSender("{{ route('groups.list') }}", 'get', 'get', para, function (response) {
                const data = response.data;
                $(parentCreateApplyFormSection).find("#group_idSelect").html(generateGroupSelect(data)).change().select2();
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

        {{--function getCountryListCreateApply() {--}}
        {{--    $.ajax({--}}
        {{--        method: "get",--}}
        {{--        url: '{{ url('/api/v2/country') }}',--}}
        {{--        data: '',--}}
        {{--        dataType: "json",--}}

        {{--        success: function (response) {--}}
        {{--            let row = '<option selected value="NULL"> Not define yet</option>';--}}
        {{--            $.each(response.data, function (key, value) {--}}
        {{--                row += '<option value="' + value.id + '">' + value.full_name + '</option>';--}}
        {{--            })--}}
        {{--            parentCreateApplyFormSection.find(".country_id").html(row);--}}
        {{--        },--}}

        {{--    });--}}
        {{--}--}}

        {{--function getStateListCreateApply(object) {--}}
        {{--    CountryIDCreateApply = $(object).val();--}}
        {{--    let url = '{{ url('/api/v2/country') }}/' + CountryIDCreateApply + '/state';--}}
        {{--    $.ajax({--}}
        {{--        method: "get",--}}
        {{--        url: url,--}}
        {{--        data: '',--}}
        {{--        dataType: "json",--}}

        {{--        success: function (response) {--}}
        {{--            let row = '<option selected value="NULL"> Not define yet</option>';--}}
        {{--            $.each(response.data, function (key, value) {--}}
        {{--                row += '<option value="' + value.id + '">' + value.full_name + '</option>';--}}
        {{--            })--}}
        {{--            parentCreateApplyFormSection.find(".state_id").html(row);--}}
        {{--            parentCreateApplyFormSection.find(".city_id").html('<option hidden> choose item</option>');--}}
        {{--        },--}}

        {{--    });--}}
        {{--}--}}

        {{--function getCityListCreateApply(object) {--}}
        {{--    StateIDCreateApply = $(object).val();--}}
        {{--    let url = '{{ url('/api/v2/country') }}/' + CountryIDCreateApply + '/state/' + StateIDCreateApply + '/city';--}}
        {{--    $.ajax({--}}
        {{--        method: "get",--}}
        {{--        url: url,--}}
        {{--        data: '',--}}
        {{--        dataType: "json",--}}

        {{--        success: function (response) {--}}
        {{--            let row = '<option selected value="NULL"> Not define yet</option>';--}}
        {{--            $.each(response.data, function (key, value) {--}}
        {{--                row += '<option value="' + value.id + '">' + value.full_name + '</option>';--}}
        {{--            })--}}
        {{--            parentCreateApplyFormSection.find(".city_id").html(row);--}}
        {{--        },--}}

        {{--    });--}}
        {{--}--}}

        let CountryList = null;
        let StateList = null;
        let CityList = null;

        $(document).ready(function () {
            GetLocationList();

            let visaId = $('#visa_id').val()
            visaChange(visaId)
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

        // function runLocationChanges(countryId, stateId, cityId, countryElement, stateElement, cityElement) {
        //     if (countryId) {
        //         let LocationObject = $(countryElement).closest('.form_location_information')[0];
        //         generateCountry(countryId, false, LocationObject, false, CountryList);
        //         loading(1);
        //         // let LocationObjectState = $(stateElement).closest('.form_location_information')[0];
        //         let url = '/api/panel/v1/country/' + countryId + '/state';
        //         ajaxSender(url, 'get', 'get', '', function (res) {
        //             StateList = res.data;
        //             generateState(countryId, stateId, false, LocationObject, res.data);
        //             if (stateId) {
        //                 loading(1);
        //                 // let LocationObjectCity = $(cityElement).closest('.form_location_information')[0];
        //                 let url = '/api/panel/v1/state/' + stateId + '/city';
        //                 ajaxSender(url, 'get', 'get', '', function (res) {
        //                     CityList = res.data;
        //                     generateCity(stateId, cityId, false, LocationObject, res.data);
        //                     loading(-1);
        //                 })
        //             }
        //             loading(-1);
        //         })
        //     }else{
        //         let LocationObjectCountry = $(countryElement).closest('.form_location_information')[0];
        //         generateCountry(0, false, LocationObjectCountry, false, CountryList);
        //     }
        // }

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

        function reloadSelect2() {
            $('select.select2').select2();
            $('select.select2-multiple').select2();
        }

        // change visa
        $('#visa_id').change(function () {
            visaChange(this.value)
        })

        function visaChange(visaId) {
            let url = '/api/panel/v1/contract-packages?visa_id=' + visaId;
            ajaxSender(url, 'get', 'get', '', function (res) {

                // Empty select
                $('#contract_package_id').empty().trigger("change");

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

    </script>

@endpush
