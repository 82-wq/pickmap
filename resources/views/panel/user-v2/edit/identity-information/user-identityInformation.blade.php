<div class="card" id="UserIdentityInformation">
    <div class="card-body">
        <form class="form pb-3" method="post" enctype="multipart/form-data">
            <div class="d-flex align-items-center pt-1 pb-4 justify-content-start gap-2">
                <h3 class="fw-bold">
                    {{ __("Identity information") }}
                </h3>
            </div>


            <div class="" id="system_note">
                <div id="accordionOne" class="mb-3">
                    <div class="bg-soft-warning text-dark mb-4 rounded-3 w-100">
                        <div class="" id="headingOne">
                            <a class="text-dark d-flex justify-content-between px-3 py-2 font-14"
                               data-bs-toggle="collapse" href="#collapseOne" aria-expanded="false">
                                <span>{{ __("Client change report") }}:</span>
                                <span><i class="fas fa-angle-up"></i></span>
                            </a>
                        </div>

                        <div id="collapseOne" class="collapse show" aria-labelledby="headingOne"
                             data-bs-parent="#accordionOne">
                            <div class="card-body">
                                <ol id="system_note_list"></ol>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <input type="hidden" name="id" id="id" value="">
            <div class="row form_location_information">
                <div class="col-12 col-lg-3">
                    @component('components.form.input',[
                        'name' => 'first_name',
                        'label' => 'Name (Persian)',
                        'required' => 'required',
                    ])@endcomponent
                </div>
                <div class="col-12 col-lg-3">
                    @component('components.form.input',[
                       'name' => 'last_name',
                       'label' => 'Family Name (Persian)',
                       'required' => 'required',
                   ])@endcomponent
                </div>
                <div class="col-12 col-lg-3">
                    @component('components.form.input',[
                        'name' => 'en_first_name',
                        'label' => 'Name (English)',
                    ])@endcomponent
                </div>
                <div class="col-12 col-lg-3">
                    @component('components.form.input',[
                       'name' => 'en_last_name',
                       'label' => 'Family Name (English)',
                   ])@endcomponent
                </div>
                <div class="col-12 col-lg-3">
                    @component("components.form.input",[
                      'name' => 'email',
                      'label' => 'Email',
                      'class' => 'text-left ltr'
                  ])@endcomponent
                </div>
                <div class="col-12 col-lg-3">
                    @component("components.form.input",[
                      'name' => 'email_two',
                      'label' => 'Secondary email address',
                      'class' => 'text-left ltr'
                  ])@endcomponent
                </div>
                <div class="col-12 col-lg-3 national_code">
                    <div class="form-group ">
                        <div class="d-flex justify-content-between">
                            <label for="national_code"
                                   class="mb-1">
                                {{ __("National Code") }}
                            </label>
                            <div class="col-12 col-lg-3 d-grid align-items-center">
                                <div class="form-check form-switch">
                                    <input class="form-check-input"
                                           type="checkbox" role="switch"
                                           onchange="$(this).is(':checked') ? $('.identity-information').find('input#national_code').val('') :  $('.identity-information').find('input#national_code').val('9999999999')"
                                           id="isNationalCodeActive"
                                           name="isNationalCodeActive"
                                    />
                                    <label class="form-check-label m-0" for="isNationalCodeActive">
                                        دارد
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div>
                                <input type="text" name="national_code"
                                       id="national_code"
                                       autocomplete="off"
                                       class="form-control text-left ltr inputNumberEn"
                                       required="required"
                                       onkeyup=""
                                       dir="ltr">
                            </div>

                        </div>
                    </div>
                </div>
                @can('user_show_password')
                    <div class="col-12 col-lg-3">
                        @component("components.form.input",[
                         'name' => 'uph',
                         'label' => 'User current password',
                         'type'=>'text',
                         'class' => 'text-left ltr',
                         'attributes' => 'readonly '
                     ])@endcomponent
                    </div>
                @endcan
                <div class="col-12 col-lg-3">
                    @component("components.form.input",[
                     'name' => 'password',
                     'label' => 'New password (if changed)',
                     'type'=>'text',
                     'class' => 'text-left ltr',
                     'autocomplete' => 'new-password'
                 ])@endcomponent
                </div>
                <div class="col-12 col-lg-3">
                    @component("components.form.input",[
                        'name' => 'passport_number',
                        'label' => 'Passport Number',
                        'type'=>'text',
                        'class' => 'text-left ltr',
                        'attributes' => 'dir=ltr'
                    ])@endcomponent
                </div>
                <div class="col-12 col-lg-3">
                    @component("components.form.input",[
                      'name' => 'passport_expired_at',
                      'label' => 'Expiry date of passport',
                      'class' => 'text-left ltr',
                      'attributes' => "data-provide=datepicker dir=ltr"
                  ])@endcomponent
                </div>
                <div class="col-12 col-lg-3">
                    @component("components.form.select",[
                        'items' => \App\Constants\UserConstant::RELATION_STATES_KEY,
                        'name' => 'relation_state',
                        'label' => 'Relation state',
                        'onchange' => 'disableDivorcedDate(this)'
                  ])@endcomponent
                </div>
                <div class="col-12 col-lg-3">
                    @component("components.form.input",[
                        'name' => 'birth_date',
                        'label' => 'Date of birth',
                        'class' => 'text-left ',
                         'attributes' => "data-provide=datepicker dir=ltr"
                    ])@endcomponent
                </div>
                <div class="col-12 col-lg-3">
                    @component("components.form.input",[
                       'name' => 'married_at',
                       'label' => 'Date of marriage',
                       'class' => 'text-left ',
                        'attributes' => "data-provide=datepicker dir=ltr"
                   ])@endcomponent
                </div>
                <div class="col-12 col-lg-3">
                    @component("components.form.input",[
                       'name' => 'divorced_at',
                       'label' => 'Divorced date',
                       'class' => 'text-left ltr',
                       'attributes' => 'disabled=disabled data-provide=datepicker dir=ltr'

                   ])@endcomponent
                </div>
                <div class="col-12 col-lg-3">
                    @component("components.form.input",[
                       'name' => 'death_date',
                       'label' => 'Date of death',
                       'class' => 'text-left ltr',
                       'attributes' => "data-provide=datepicker dir=ltr"
                   ])@endcomponent
                </div>
                <div class="col-12 col-lg-3">
                    @component("components.form.input",[
                       'name' => 'children_number',
                       'label' => 'Number of children',
                       'type'=>'number',
                       'class' => 'text-left ltr',
                       'attributes' => 'dir=ltr'
                   ])@endcomponent
                </div>
                <div class="col-12 col-lg-3">
                    <div class="w-100">
                        <div>
                            <label class="form-label">{{ __("Gender") }}</label>
                            <div style="padding:10px">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input"
                                           type="radio"
                                           value="male"
                                           name="gender"
                                           id="gender-man">
                                    <label class="form-check-label fw-semibold fs-6"
                                           for="gender-man">{{ __("Man") }}</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input"
                                           type="radio"
                                           value="female"
                                           name="gender"
                                           id="gender-women">
                                    <label class="form-check-label fw-semibold fs-6"
                                           for="gender-women">{{ __("Woman") }}</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-4 pb-3">
                    <div class="w-100">
                        <label class="form-label">{{ __("life situation") }}</label>
                        <div style="padding:10px"
                             class="d-flex align-items-center">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input"
                                       type="radio"
                                       name="is_death"
                                       value="0"
                                       onchange="if($(this).is(':checked')){$('#death_date').val('').attr('disabled','disabled')}"
                                       id="is-death-false">
                                <label class="form-check-label fw-semibold fs-6"
                                       for="is-death-false">{{ __("alive") }}</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input"
                                       type="radio"
                                       name="is_death"
                                       value="1"
                                       onchange="if($(this).is(':checked')){$('#death_date').removeAttr('disabled')}"
                                       id="is-death-true">
                                <label class="form-check-label fw-semi-bold fs-6"
                                       for="is-death-true">{{ __("Deceased") }}</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-3">
                    <label for="mobile"
                           class="mb-1">
                        {{ __("Mobile") }}
                    </label>
                    <div class="d-flex justify-content-center country-code-mobile" dir="ltr">
                        <div class="dropdown" id="phone-number">
                            <button
                                class="btn btn-white bg-light fw-semibold fs-5 dropdown-toggle border border-2 border-light"
                                type="button"
                                data-bs-toggle="dropdown"
                                aria-haspopup="true"
                                aria-expanded="false"
                                style="height: 52px;border-radius: 10px 0 0 10px;padding: 0 4px">
                                <div class="d-flex">
                                    <div style="padding: 0 5px"><i class="fa fa-caret-down"></i>
                                    </div>
                                    <div id="flag-container"></div>
                                </div>
                            </button>
                            <div class="dropdown-menu country_code rounded-3"
                                 id="country_code"
                                 aria-labelledby="country_code"></div>
                        </div>
                        <input class="form-control mobile-number-side-code text-left ltr flex-fill"
                               name="mobile"
                               id="mobile"
                        >
                    </div>
                </div>
                <div class="col-12 col-lg-3">
                    @component("components.form.input",[
                         'name' => 'mobile_two',
                         'label' => 'Second mobile number',
                         'class' => 'text-left ltr',
                         'attributes' => 'dir=ltr'
                     ])@endcomponent
                </div>


                <div class="col-12 col-lg-3">
                    @component("components.form.select",[
                        'items' => ['offshore','onshore'],
                        'pleasechoose'=> true,
                        'name' => 'residence_status',
                        'label' => 'Residence status',
                    ])@endcomponent
                </div>
                <div class="col-12 col-lg-3">
                    @component("components.form.select",[
                        'name' => 'country',
                        'label' => 'birth country',
                        'class'=>'country_id',
                        'id'=>'country_id',
                        'onchange'=>'changeCountry(this)'
                    ])@endcomponent
                </div>
                <div class="col-12 col-lg-3">
                    @component("components.form.select",[
                        'name' => 'state',
                        'label' => 'Province/state of birth',
                        'class'=>'state_id',
                        'id'=>'state_id',
                        'onchange'=>'changeState(this)'
                    ])@endcomponent
                </div>
                <div class="col-12 col-lg-3">
                    @component("components.form.select",[
                        'name' => 'city',
                        'label' => 'City of birth',
                        'class' => 'city_id',
                        'id' => 'city_id',
                    ])@endcomponent
                </div>

                <div class="col-12 col-lg-3">
                    @component("components.form.select",[
                        'items' => ['fa'=>'Persian','en'=>'English'],
                        'itemsKeyValue'=>true,
                        'name' => 'lang',
                        'label' => 'System languages',
                    ])@endcomponent
                </div>
                <div class="col-12 col-lg-3">
                    @component("components.form.select",[
                        'items' => ['active','suspend','fake','pending'],
                        'name' => 'status',
                        'label' => 'Status',
                    ])@endcomponent
                </div>

                <div class="col-12 col-lg-12 mx-0 px-0">
                    @component("components.form.textarea",[
                       'name' => 'description',
                       'label' => 'Operator description',
                       'dir' => 'auto',
                       'rows' => 5,
                   ])@endcomponent
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="d-flex mb-2 justify-content-between mx-1">
                        <div class="d-flex align-items-center fs-5">
                            {{__("Attached files")}}
                        </div>
                        <div class="dropdown">
                            <button class="btn btn-light dropdown-toggle"
                                    type="button"
                                    data-bs-toggle="dropdown">+ {{__("Add document")}}</button>
                            <div class="dropdown-menu dropdown-menu-end rounded-3"
                                 onclick="event.stopPropagation()"
                                 id="user-doc">
                            </div>
                        </div>
                    </div>
                    <div class="row IdentityInformationMedia  border-top border-1 border-light mx-1"
                         id="IdentityInformationMedia"></div>


                    <div class="row">
                        <div class="col-12 my-3">
                            @component('components.form.textarea',[
                                'classFormGroup' => ' lang-edit-show user-reason-reject ',
                                'name' => 'user-reject-note',
                                'label' => 'Reason for rejection',
                                'dir' => 'auto',
                                'rows' => 5,
                            ])@endcomponent
                        </div>
                        <div class="col-12 d-flex align-items-end gap-1 justify-content-end flex-wrap">
                            <div class="dropdown">
                                <button type="button"
                                        class="btn btn-secondary dropdown-toggle my-1 user-button-status"
                                        data-bs-toggle="dropdown">{{ __("Unknown") }}
                                    <i class="mdi mdi-chevron-down"></i>
                                </button>
                                <div class="dropdown-menu rounded-3">
                                    <a class="dropdown-item rounded-3 text-warning"
                                       id="user-status-pending"
                                       onclick="changeButtonStatusUser('pending')"
                                       href="javascript: void(0);">{{ __("Pending") }}</a>
                                    <a class="dropdown-item rounded-3 text-success"
                                       id="user-status-accepted"
                                       onclick="changeButtonStatusUser('accepted')"
                                       href="javascript: void(0);">{{ __("Accepted") }}</a>
                                    <a class="dropdown-item rounded-3 text-danger"
                                       id="user-status-rejected"
                                       onclick="changeButtonStatusUser('rejected')"
                                       href="javascript: void(0);">{{ __("Rejected") }}</a>
                                </div>
                            </div>
                            <div class="updateBtn pb-1">
                                <button type="button"
                                        onclick="updateIdentityInformationData(this)"
                                        class="btn btn-primary waves-effect waves-light text-nowrap">
                                    <span class="loading d-none"><x-spinner-15px/></span>
                                    {{__('Save And Update')}}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>


@push('js')
    <script>
        // global var
        // 1- UserId
        let UserIdentityInformationParent = $("#UserIdentityInformation");
        let countryCode = "";
        let CountryList = null;
        let StateList = null;
        let CityList = null;
        let userStatus = "";
        let LoadMediaBox = true;
        $(document).ready(function () {
            GetUserIdentityInformationData();
        });

        function GetUserIdentityInformationData() {

            // FetchMedia();
            countryCodeAlign();
            FetchCountryCode();
            FetchUserData();

            function FetchUserData() {
                let GetDataUrl = '/api/panel/v1/user/' + UserId;
                ajaxSender(GetDataUrl, 'get', 'get', '', function (res) {
                    let data = res.data?.user;
                    let MediaSelectedIds = [];
                    data?.medias?.map((i) => MediaSelectedIds.push(i?.document_id))
                    localStorage.setItem('MediaSelectedIds',JSON.stringify(MediaSelectedIds));
                    if(LoadMediaBox){
                        LoadMediaBox=false
                        GetMediaList('user', '#user-doc', data.id);
                    }
                    // system note
                    if (data?.system_note) {
                        let row = "";
                        UserIdentityInformationParent.find('#system_note').removeClass('d-none');
                        data?.system_note.forEach((item) => {
                            row += `<li>${item.value}</li>`;
                        })
                        UserIdentityInformationParent.find('#system_note').find("#system_note_list").html(row);
                    }


                    //user information section
                    // UserTopBarMenu.find('#user_avatar').attr('src', data?.avatar_url ?? 'assets/panel/images/avatar-null.png');
                    UserIdentityInformationParent.find('#full_name').html(data?.full_name);
                    UserIdentityInformationParent.find('#full_partner_name').html(data?.full_partner_name);
                    UserIdentityInformationParent.find('#children_names').html(data?.children_names);


                    UserIdentityInformationParent.find('#operator_note').html(data?.operator_note ?? '');
                    //base information
                    @can('user_show_password')
                    UserIdentityInformationParent.find('#uph').val(data?.uph);
                    @endcan
                    UserIdentityInformationParent.find('#first_name').val(data?.first_name);
                    UserIdentityInformationParent.find('#en_first_name').val(data?.en_first_name);
                    UserIdentityInformationParent.find('#last_name').val(data?.last_name);
                    UserIdentityInformationParent.find('#en_last_name').val(data?.en_last_name);
                    UserIdentityInformationParent.find('#email').val(data?.email);
                    UserIdentityInformationParent.find('#email_two').val(data?.email_two);
                    UserIdentityInformationParent.find('#mobile').val(data?.mobile);
                    UserIdentityInformationParent.find('#mobile_two').val(data?.mobile_two);
                    if (data?.national_code && data?.national_code == '9999999999') {
                        UserIdentityInformationParent.find('#isNationalCodeActive').prop('checked', false)
                    } else {
                        UserIdentityInformationParent.find('#isNationalCodeActive').prop('checked', true)
                    }
                    UserIdentityInformationParent.find('#national_code').val(data?.national_code);
                    UserIdentityInformationParent.find('#passport_number').val(data?.passport_number);
                    UserIdentityInformationParent.find('#status').val(data?.status).change();
                    UserIdentityInformationParent.find('#lang').val(data?.lang ?? 'fa').change();
                    UserIdentityInformationParent.find('#residence_status').val(data?.residence_status ?? 0).change();
                    if (data?.residence_status == 'offshore') {
                        $("#residence_status_box").html(`<span class="badge badge-soft-success rounded-3  py-1 px-2"><i class="fa fa-home"></i> {{ __("offshore") }}</span>`);

                    } else if (data?.residence_status == 'onshore') {
                        $("#residence_status_box").html(`<span class="badge badge-soft-primary rounded-3  py-1 px-2"><i class="fa fa-home"></i> {{ __("onshore") }}</span>`);
                    } else {
                        $("#residence_status_box").html("");
                    }


                    UserIdentityInformationParent.find('#birth_date').val(data?.birth_date);
                    UserIdentityInformationParent.find('#birth_date-alert-text').text(data?.birth_date_jalali);


                    //gender
                    UserIdentityInformationParent.find('#gender-man').prop('checked', false);
                    UserIdentityInformationParent.find('#gender-women').prop('checked', false);

                    if (data?.gender == 'male') {
                        UserIdentityInformationParent.find('#gender-man').prop('checked', true);
                    }
                    if (data?.gender == 'female') {
                        UserIdentityInformationParent.find('#gender-women').prop('checked', true);
                    }


                    //passport information
                    UserIdentityInformationParent.find('#passport_expired_at').val(data?.passport_expired_at);
                    UserIdentityInformationParent.find('#passport_expired_at-alert-text').text(data?.passport_expired_at_jalali);


                    //married information
                    UserIdentityInformationParent.find('#married_at').val(data?.married_at);
                    UserIdentityInformationParent.find('#married_at-alert-text').text(data?.married_at_jalali);

                    UserIdentityInformationParent.find('#children_number').val(parseInt(data?.children_number));

                    UserIdentityInformationParent.find('#death_date').val(data?.death_date);
                    UserIdentityInformationParent.find('#death_date-alert-text').text(data?.death_date_jalali);

                    UserIdentityInformationParent.find('#divorced_at').val(data?.divorced_at);
                    UserIdentityInformationParent.find('#divorced_at-alert-text').text(data?.divorced_at_jalali);

                    if (data?.is_death) {
                        UserIdentityInformationParent.find('#is-death-true').attr("checked", "checked");
                        UserIdentityInformationParent.find('#death_date').removeAttr("disabled");
                    } else {
                        UserIdentityInformationParent.find('#is-death-false').attr("checked", "checked");
                        UserIdentityInformationParent.find('#death_date').attr("disabled", "disabled").val('');
                    }

                    if (data?.relation_state?.key) {
                        UserIdentityInformationParent.find('#relation_state').val(data?.relation_state?.key).change();
                    }

                    // description
                    if (data?.description) {
                        UserIdentityInformationParent.find('#description').val(data?.description);
                    }
                    if (data?.australian_families_count > 0) {
                        $("#au-family-badg").html(`<span class="bg-danger text-white px-1 rounded-2">${data?.australian_families_count}</span>`);
                    } else {
                        $("#au-family-badg").html(``);
                    }

                    if (data?.user_changes_count > 0) {
                        $("#user-change-badg").html(`<span class="bg-danger text-white px-1 rounded-2">${data?.user_changes_count}</span>`);
                    } else {
                        $("#user-change-badg").html(``);
                    }


                    UserIdentityInformationParent.find("#IdentityInformationMedia").html(generateMediaRowsMain(data.medias, 'user', data.id, data))

                    $("#user-reject-note").val(data?.client_note);

                    CountryList.forEach((item) => {
                        if (item.phone === data?.country_code) {
                            setFlag(item.iso2, item.phone);
                        }
                    })
                    // let opt = `<option value="">لطفا انتخاب کنید</option>`
                    // CountryList.forEach((item) => {
                    //     opt+=`<option value="${item.id}">${item.full_name}</option>`;
                    // })
                    // UserIdentityInformationParent.find('select#country_id').html(opt).value(data?.country?.id).change();
                    // reloadXEditable();
                    delayToRun(function () {
                        runLocationChanges(
                            data?.country?.id,
                            data?.state?.id,
                            data?.city?.id,
                            UserIdentityInformationParent.find('select#country_id'),
                            UserIdentityInformationParent.find('select#state_id'),
                            UserIdentityInformationParent.find('select#city_id')
                        );
                    }, 800)

                    //status section
                    changeButtonStatusUser(data?.auth_status);
                    reloadSelect2();
                    function runLocationChanges(countryId, stateId, cityId, countryElement, stateElement, cityElement) {
                        if (countryId) {
                            let LocationObject = $(countryElement).closest('.form_location_information')[0];
                            generateCountry(countryId, false, LocationObject, false, CountryList);
                            // console.log(countryId,CountryList,LocationObject)
                            showLoading(true);
                            // let LocationObjectState = $(stateElement).closest('.form_location_information')[0];
                            let url = '/api/panel/v1/country/' + countryId + '/state';
                            ajaxSender(url, 'get', 'get', '', function (res) {
                                StateList = res.data;
                                generateState(countryId, stateId, false, LocationObject, StateList);
                                if (stateId) {
                                    // let LocationObjectCity = $(cityElement).closest('.form_location_information')[0];
                                    let url = '/api/panel/v1/state/' + stateId + '/city';
                                    ajaxSender(url, 'get', 'get', '', function (res) {
                                        CityList = res.data;
                                        generateCity(stateId, cityId, false, LocationObject, CityList);
                                        showLoading(false);
                                    })
                                }
                                showLoading(false);
                            })
                        }else{
                            let LocationObjectCountry = $(countryElement).closest('.form_location_information')[0];
                            generateCountry(0, false, LocationObjectCountry, false, CountryList);
                        }
                    }
                })
            }

            function countryCodeAlign() {
                if (document.dir === "rtl") {
                    $('#country_code').addClass('dropdown-menu-end')
                } else {
                    $('#country_code').removeClass('dropdown-menu-end')
                }
            }

            function FetchCountryCode() {
                let url = '/api/panel/v1/country';
                ajaxSender(url, 'get', 'get', '', function (res) {
                    CountryList = res.data;
                    let row = `
            <div class='mb-2 mx-1 mt-1' style="width:calc(100% - 10px);overflow:auto">
                    <input
                      onclick='this.select()'
                      onkeyup='filterItemFlag(this)'
                      class='form-control form-control-sm w-100 bg-light rounded-3 ${(document.dir === "ltr") ? "ltr" : "rtl"}'
                      style="font-size:13px !important;padding:7px 10px !important"
                      placeholder='{{__("Search in list")}}...' type='text'>
                    </input>
            </div>`;
                    row += "<div class='ltr text-left align-left-dropdown-menu' style='max-height: 200px;overflow: auto;width: 250px'>"
                    CountryList.forEach(function (value) {
                        row += `<a class="dropdown-item dropdown-item-flag" onclick="setFlag('${value.iso2}','${value.phone}')" href="javascript: void(0);">
                            <img style="width:20px;height:15px " src='/assets/panel/images/flags/new/${value.iso2.toLowerCase()}.svg'>
                               (${value.phone})
                                    ${value.full_name}
                       </a>`
                    })
                    row += "</div>"
                    $("#country_code").html(row);
                });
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
                $(parentTag).find('.country_id').html(text);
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
                $(parentTag).find('.state_id').html(text);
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
                $(parentTag).find('.city_id').html(text);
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
                    text += `<option value="${value['id']}" ${isSelected(value['id'], selected)}>${value['full_name']}</option>`;
                });
            }
            return text;
        }
        function setFlag(iso2, phone) {
            countryCode = phone;
            let ele = `<img style="width:20px;height:15px " src='/assets/panel/images/flags/new/${iso2.toLowerCase()}.svg'> <span>${phone}</span>`
            $("#flag-container").html(ele)
        }
        function filterItemFlag(object) {
            let value = $(object).val().toLowerCase();
            $(".dropdown-item-flag").filter(function () {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        }
        function selectUserDocument(id) {
            let Url = '/api/panel/v1/user/' + UserId + '/user-medias';
            let data = new FormData;
            data?.append('category', 'user');
            data?.append('mediaable_id', UserId);
            data?.append('document_id', id);
            openLoading(true);
            $.ajax({
                url: Url,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    GetUserIdentityInformationData();
                    openLoading(false);
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data?.responseJSON.errors, function (key, value) {
                        openLoading(false);
                        flash(value[0], 'error');
                    });
                },
            });
        }


        function updateIdentityInformationData(Cobject) {

            let object = $(Cobject).closest('form')[0];
            let formSubmitUrl = '{{ url('/') }}/api/panel/v1/user/' + UserId;
            let form = $(object);
            let fd = new FormData();
            // let avatar_files = $(form).find('input#avatar')[0].files ?? [];
            // if (avatar_files[0]) {
            //     fd.append('avatar', avatar_files[0]);
            // }
            fd.append('_method', "put");
            fd.append('_token', '{{ csrf_token() }}');
            fd.append('first_name', $(form).find('#first_name').val());
            fd.append('en_first_name', $(form).find('#en_first_name').val());
            fd.append('last_name', $(form).find('#last_name').val());
            fd.append('en_last_name', $(form).find('#en_last_name').val());
            fd.append('email', $(form).find('#email').val());
            fd.append('email_two', $(form).find('#email_two').val());
            fd.append('mobile', $(form).find('#mobile').val());
            fd.append('mobile_two', $(form).find('#mobile_two').val());
            fd.append('country_code', countryCode);
            fd.append('gender', $(form).find('input[name="gender"]').filter(':checked').val());
            fd.append('status', $(form).find('select#status').val());
            fd.append('reject_note', $(form).find('#reject_note').val());
            fd.append('lang', $(form).find('#lang').val());
            fd.append('residence_status', $(form).find('#residence_status').val());
            fd.append('auth_status', userStatus);
            if ($(form).find('#country_id').val()) {
                fd.append('country_id', $(form).find('#country_id').val());
            } else {
                fd.append('country_id', "");
            }
            if ($(form).find('#state_id').val()) {
                fd.append('state_id', $(form).find('#state_id').val());
            } else {
                fd.append('state_id', "");
            }
            if ($(form).find('#city_id').val()) {
                fd.append('city_id', $(form).find('#city_id').val());
            } else {
                fd.append('city_id', "");
            }
            if ($(form).find('#password').val() != null)
                fd.append('password', $(form).find('#password').val());
            fd.append('uph', $(form).find('#password').val());
            if ($(form).find('#national_code').val() != null)
                fd.append('is_national_code_active', ($(form).find('#isNationalCodeActive').is(":checked") ? 1 : 0));
            fd.append('national_code', $(form).find('#national_code').val());
            if ($(form).find('#passport_number').val() != null)
                fd.append('passport_number', $(form).find('#passport_number').val());
            if ($(form).find('#birth_date').val() != null)
                fd.append('birth_date', $(form).find('#birth_date').val());
            if ($(form).find('#passport_expired_at').val() != null)
                fd.append('passport_expired_at', $(form).find('#passport_expired_at').val());
            fd.append('relation_state', $(form).find('select#relation_state').val());
            if ($(form).find('#married_at').val() != null)
                fd.append('married_at', $(form).find('#married_at').val());
            if ($(form).find('#children_number').val() != null)
                fd.append('children_number', $(form).find('#children_number').val());
            if ($(form).find('#is-death-true').is(":checked")) {
                fd.append('is_death', 1);
            } else if ($(form).find('#is-death-false').is(":checked")) {
                fd.append('is_death', 0);
            }
            if ($(form).find('#death_date')) {
                fd.append('death_date', $(form).find('#death_date').val());
            }
            if ($(form).find('#divorced_at')) {
                fd.append('divorced_at', $(form).find('#divorced_at').val());
            }
            if ($(form).find('#description').val()) {
                fd.append('description', $(form).find('#description').val());
            }
            if (userStatus === "rejected") {
                fd.append('client_note', $("#user-reject-note").val())
            }
            openLoading(true);
            $.ajax({
                url: formSubmitUrl,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    // getSidebarUser();
                    GetUserIdentityInformationData();
                    // delayToRun(function () {
                    //     $("#sidebarFamily").find('.sw-user-list[data-id="' + UserId + '"]').addClass('active');
                    // }, 500)
                    openLoading(false);
                    flash('{{__("update successfully")}}', 'success');
                },
                error: function (data) {
                    $.each(data?.responseJSON.errors, function (key, value) {
                        openLoading(false);
                        flash(value[0], 'error');
                    });
                },
            });
        }


        function changeButtonStatusUser(status) {
            if (status == "accepted") {
                $('.user-button-status').removeClass('btn-secondary');
                $('.user-button-status').removeClass('btn-soft-warning');
                $('.user-button-status').removeClass('btn-soft-danger');
                $('.user-button-status').addClass('btn-soft-success');
                $('.user-reason-reject').addClass('d-none');
                $('#user-reject-note').val('');
                $('.user-button-status').html(`
                {{ __("Accepted") }}
                <i class="mdi mdi-chevron-down"></i>`)
                userStatus = "accepted";
            } else if (status == "rejected") {
                $('.user-button-status').removeClass('btn-secondary');
                $('.user-button-status').removeClass('btn-soft-warning');
                $('.user-button-status').removeClass('btn-soft-success');
                $('.user-button-status').addClass('btn-soft-danger');
                $('.user-reason-reject').removeClass('d-none');
                $('.user-button-status').html(`
                {{ __("Rejected") }}
                <i class="mdi mdi-chevron-down"></i>`)
                userStatus = "rejected";
            } else if (status == "pending") {
                $('.user-button-status').removeClass('btn-secondary');
                $('.user-button-status').removeClass('btn-soft-success');
                $('.user-button-status').removeClass('btn-soft-danger');
                $('.user-button-status').addClass('btn-soft-warning');
                $('.user-reason-reject').addClass('d-none');
                $('#user-reject-note').val('');
                $('.user-button-status').html(`
                {{ __("Pending") }}
                <i class="mdi mdi-chevron-down"></i>`)
                userStatus = "pending";
            } else {
                $('.user-reason-reject').addClass('d-none');
                $('#user-reject-note').val('');
            }
        }

        function disableDivorcedDate(ele) {
            if ($(ele).val() === "{{ \App\Constants\UserConstant::RELATION_STATE_DIVORCE }}") {
                $("#divorced_at-form-group label").html('{{ __("Divorced date") }}');
                $('#divorced_at').removeAttr('disabled');
                $('#divorced_at').prop('disabled', false);
            } else if ($(ele).val() === "{{ \App\Constants\UserConstant::RELATION_STATE_DECEASED_SPOUSE }}") {
                $("#divorced_at-form-group label").html('{{ __("Date of death of spouse") }}');
                $('#divorced_at').removeAttr('disabled');
                $('#divorced_at').prop('disabled', false);
            } else {
                $("#divorced_at-form-group label").html('{{ __("Divorced date") }}');
                $('#divorced_at').val('').attr('disabled', 'disabled');
                $('#divorced_at').val('').prop("disabled", true);
            }
        }

        function filterItemUser(object) {
            let value = $(object).val().toLowerCase();
            $(".dropdown-item-user").filter(function () {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        }
    </script>
@endpush
