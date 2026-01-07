<!-- Modal create user-->
<div class="modal fade"
     id="createUserModal"
     aria-hidden="true"
     aria-labelledby="exampleModalToggleLabel2">
    <div class="modal-dialog modal-lg modal-dialog-centered identity-information">
        <div class="modal-content">
            <div class="modal-body">
                <h3 class="page-title text-secondary">{{ __("Create new user") }}</h3>
                <hr class="bg-light">
                <form action="{{ url('/api/panel/v1/user') }}"
                      class="formAjax"
                      data-close-modal-after="true"
                      data-modal-id="createUserModal"
                      data-reload-function="true"
                      data-disableBtn="true"
                      method="post"
                      data-method="post">
                    <div class="row">
                        <div class="col-md-6">
                            @component('components.form.input',[
                                'name' => 'first_name',
                                'label' => 'Name (Persian)',
                                'required' => 'required',
                            ])@endcomponent
                        </div>
                        <div class="col-md-6">
                            @component('components.form.input',[
                               'name' => 'last_name',
                               'label' => 'Family Name (Persian)',
                               'required' => 'required',
                           ])@endcomponent
                        </div>
                        <div class="col-md-6">
                            @component('components.form.input',[
                                'name' => 'en_first_name',
                                'label' => 'Name (English)',
                                'required' => 'required',
                            ])@endcomponent
                        </div>
                        <div class="col-md-6">
                            @component('components.form.input',[
                               'name' => 'en_last_name',
                               'label' => 'Family Name (English)',
                               'required' => 'required',
                           ])@endcomponent
                        </div>

                    </div>
                    <div class="row mb-3">
                        <div class="col-12 col-md-6 email_address">
                            <label for="email" class="mb-1">
                                {{ __("Email") }}
                                <i class="text-danger"></i>
                                <span class="text-danger"></span>
                            </label>
                            <div class="d-flex justify-content-center" dir="ltr">
                                <input class="form-control"
                                       name="email" onchange="CheckEmailAddress(this);"
                                       id="email" type="text">
                            </div>
                        </div>
                        <div class="col-12 col-md-6 mobile_number">
                            <label for="mobile" class="mb-1">
                                {{ __("Mobile") }}
                                <i class="text-danger">*</i>
                                <span class="text-danger"></span>
                            </label>
                            <div class="d-flex justify-content-center country-code-mobile" dir="ltr">
                                <div class="dropdown dropdown-menu-right ">
                                    <button class="btn btn-white dropdown-toggle border border-2 border-light"
                                            type="button" data-bs-toggle="dropdown"
                                            aria-haspopup="true" aria-expanded="false"
                                            style="height: 52px;border-radius: 10px 0 0 10px;padding: 0 4px">
                                        <div class="d-flex">
                                            <div style="padding: 0 5px"><i class="fa fa-caret-down"></i></div>
                                            <div class="flag-container_modal"></div>
                                        </div>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-start country_code_modal"
                                         aria-labelledby="country_code_modal"></div>
                                </div>
                                <input class="form-control mobile-number-side-code text-left ltr flex-fill"
                                       style="border-left:none;border-radius: 0px 10px 10px 0px" name="mobile"
                                       id="mobile" type="text" onchange="CheckMobileNumber(this);">
                            </div>

                        </div>

                    </div>
                    <div class="row">

                        <div class="col-12 col-lg-6">
                            <label class="form-label">{{ __("Gender") }}<i class="text-danger">*</i></label>
                            <div class="border border-2 border-light rounded-3 p-2 pb-1 mb-3">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input"
                                           type="radio"
                                           value="male"
                                           name="gender"
                                           required
                                           id="gender-man">
                                    <label class="form-check-label"
                                           for="gender-man">{{ __("Man") }}</label>
                                </div>
                                <div class="form-check form-check-inline form-check-pink">
                                    <input class="form-check-input"
                                           type="radio"
                                           value="female"
                                           name="gender"
                                           required
                                           id="gender-women">
                                    <label class="form-check-label"
                                           for="gender-women">{{ __("Woman") }}</label>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-lg-4 national_code">
                            @component("components.form.input",[
                               'name' => 'national_code',
                               'label' => 'National Code',
                               'type'=>'text',
                               'class' => 'text-left ltr',
                               'attributes' => "oninput=CheckNationalCode(this); max=10 maxlength=10  onKeyPress=(this.value.length<=10)?true:false  "
                           ])@endcomponent
                        </div>
                        <div class="col-12 col-lg-2 d-grid align-items-center">
                            <div class="form-check form-switch">
                                <input class="form-check-input"
                                       type="checkbox"
                                       role="switch"
                                       onchange="$(this).is(':checked') ? $('.identity-information').find('input#national_code').val('').prop('readonly',false) :  $('.identity-information').find('input#national_code').val('9999999999').prop('readonly',true)"
                                       id="isNationalCodeActive"
                                       name="isNationalCodeActive"
                                       checked="checked"
                                />
                                <label class="form-check-label" for="isNationalCodeActive">

                                </label>
                            </div>
                        </div>
                    </div>


                    <div class="border-top border-2 border-light p-1 pt-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <a href="javascript:void(0);"
                               data-bs-target="#createUserModal"
                               data-bs-toggle="modal">
                                {{ __("Back") }}
                            </a>
                            <button type="submit" class="btn btn-primary waves-effect waves-light"
                                    href="javascript:void(0);">
                                {{ __("Add") }}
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

        loadCountryCode();

        function CheckNationalCode(object) {
            let parent = $(object).closest('div.national_code');
            let value = $(object).val();
            parent.find('span.text-danger').html("")
            if (value.length == 10) {
                //send req to check national code
                let url = '{{ url('users/check-national-code') }}?national_code=' + value;
                parent.find('span.text-danger').html(loadingSpinner())
                ajaxSender(url, 'get', 'get', '', function (res) {
                    if (res.data == true) {
                        parent.find('span.text-danger').html(" ({{__("National code is exists!") }})")
                    } else {
                        parent.find('span.text-danger').html('<i class="fas fa-check text-success"></i>')
                    }
                });
            } else if (value.length > 10) {
                parent.find('span.text-danger').html("({{__("National code entered not true")}})")
            }
        }

        function CheckMobileNumber(object) {
            let parent = $(object).closest('div.mobile_number');
            let value = $(object).val();
            parent.find('span.text-danger').html("")
            //send req to check national code
            let url = '{{ url('users/check-mobile-number') }}?mobile=' + value;
            parent.find('span.text-danger').html(loadingSpinner())
            ajaxSender(url, 'get', 'get', '', function (res) {
                if (res.data == true) {
                    parent.find('span.text-danger').html(" ({{__("mobile number is exists!") }})")
                } else {
                    parent.find('span.text-danger').html('<i class="fas fa-check text-success"></i>')
                }
            });

        }

        function CheckEmailAddress(object) {
            let parent = $(object).closest('div.email_address');
            let value = $(object).val();
            parent.find('span.text-danger').html("")
            //send req to check national code
            let url = '{{ url('users/check-email-address') }}?email=' + value;
            parent.find('span.text-danger').html(loadingSpinner())
            ajaxSender(url, 'get', 'get', '', function (res) {
                if (res.data == true) {
                    parent.find('span.text-danger').html("({{__("Email address is exists!") }})")
                } else {
                    parent.find('span.text-danger').html('<i class="fas fa-check text-success"></i>')
                }
            });
        }


        function isNationalCodeActive(Cobject) {
            let object = $(Cobject).closest('form')[0];
            let form = $(object);
            if ($(Cobject).is(":checked")) {
                $(form).find('input#national_code').val('9999999999')
            } else {
                $(form).find('input#national_code').val('')
            }
        }

        if (document.dir === "ltr") {
            $(".country_code_modal").addClass('dropdown-menu-start');
            $(".country_code_modal").removeClass('dropdown-menu-end');
        } else {
            $(".country_code_modal").removeClass('dropdown-menu-start');
            $(".country_code_modal").addClass('dropdown-menu-end');
        }

        function loadCountryCode() {
            loading(1);
            let url = '/api/panel/v1/country';
            ajaxSender(url, 'get', 'get', '', function (res) {
                CountryList = res.data;
                let row = "";
                if (($(document).attr('dir') === "ltr")) {
                    row += "<div class='mb-2 mx-1 mt-1'><input onclick='this.select()' onkeyup='filterItemFlag(this)' class='form-control form-control-sm p-1 w-100' placeholder='{{__("Filter")}}...' type='text'></input></div>";
                } else {
                    row += "<div class='mb-2 mx-1 mt-1 rtl'><input onclick='this.select()' onkeyup='filterItemFlag(this)' class='form-control form-control-sm p-1 w-100' placeholder='{{__("Filter")}}...' type='text'></input></div>";
                }
                row += "<div class='ltr text-left align-left-dropdown-menu' style='max-height: 200px;overflow-y: auto;min-width: 200px'>"
                CountryList.forEach(function (value) {
                    row += `<a class="dropdown-item dropdown-item-flag" onclick="setFlagModal('${value.iso2}','${value.phone}')" href="javascript: void(0);">
                                    <img style="width:20px;height:20px " src='/assets/panel/images/flags/new/${value.iso2.toLowerCase()}.svg'>
                                       (${value.phone})
                                            ${value.full_name}
                                </a>`
                })
                row += "</div>"
                $(".country_code_modal").html(row);
                let ele = `<img style="width:20px;height:20px " src='/assets/panel/images/flags/new/ir.svg'> <input style="width: 40px;background-color: transparent;cursor: pointer;border:none" disabled name="country_code" value="+98">`
                $(".flag-container_modal").html(ele)
            })
            loading(-1);
        }

        function setFlagModal(iso2, phone) {
            // countryCodeModal = phone;
            let ele = `<img style="width:20px;height:20px " src='/assets/panel/images/flags/new/${iso2.toLowerCase()}.svg'> <input style="width: 40px;background-color: transparent;cursor: pointer;border:none" disabled name="country_code" value="${phone}">`
            $(".flag-container_modal").html(ele)
        }

        $('#createUserModal').on('shown.bs.modal', function (event) {
            $(".identity-information").find('form')[0].reset();

            //---------------------------------------
            //--------------location-----------------
            //---------------------------------------
            let LocationList = GetLocationList2();

            function GetLocationList2() {
                let url = '/api/panel/v1/country';
                ajaxSender(url, 'get', 'get', '', function (res) {
                    localStorage.setItem('location', JSON.stringify(res.data));
                });
            }

            let createUserModal = $("#createUserModal");
            createUserModal.find('.country_code').html(generateCountryCode())
            // ContentSectionMoreInformation.find('#country_code').change();
            $("select.country_code").select2({
                placeholder: '{{ __("Please Choose") }}',
                templateResult: formatCountyCode2,//inselect
                templateSelection: formatCountyCode, //show
                selectOnClose: true,
                escapeMarkup: function (m) {
                    return m;
                }
            });

            // delayToRun(function (){reloadSelect2()},500)

            function formatCountyCode(code) {
                if (!code.id) {
                    return code.text;
                }
                let $code = $(
                    '<span class="d-flex align-items-center"><img src="' + code.element.getAttribute('data-iso') + '" class="img-flag d-inline-block" style="margin-left: 8px" width="15px" height="15px"  /><span class="mx-1 d-inline-block flex-fill">' + code.element.getAttribute('data-phone') + '</span></span>'
                );
                return $code;
            };

            function formatCountyCode2(code) {
                if (!code.id) {
                    return code.text;
                }
                let $code = $(
                    '<span class="d-flex align-items-center py-1"><img src="' + code.element.getAttribute('data-iso') + '" class="img-flag d-inline-block" width="15px" height="15px"  /><span class="mx-2 d-inline-block flex-fill text-left">' + code.element.getAttribute('data-full-name') + ' (' + code.element.getAttribute('data-phone') + ') ' + '</span></span>'
                );
                return $code;
            };

            function generateCountryCode(selected = '') {
                let location = JSON.parse(localStorage.getItem('location'));
                let row = '';
                $.each(location, function (key, value) {
                    row += '<option value="' + value.phone + '" ' + (value.phone == selected ? "selected" : "") + ' data-phone="' + value.phone + '"  data-iso="{{ url('/') }}/assets/panel/images/flags/' + value.iso2.toLowerCase() + '.svg" data-full-name="' + value.full_name.toLowerCase() + '">' + value.phone + '</option>';
                })
                return row;
            }
        });
    </script>
@endpush
