@push('js')
    <script type="text/template"
            id="identity-information">
        <div class="modal fade"
             id="user-del-media-modal"
             tabindex="-1"
             role="dialog"
             aria-labelledby="exampleModalLabel"
             aria-hidden="true">
            <div class="modal-dialog"
                 role="document">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h5 class="modal-title"
                            id="exampleModalLabel">{{__("Delete")}}</h5>
                    </div>
                    <div class="modal-body">{{__("Are you sure?")}}</div>
                    <div class="modal-footer">
                        <button type="button"
                                class="btn btn-outline-dark"
                                onclick="$('#user-del-media-modal').modal('hide')"
                                data-dismiss="modal">{{__("Close")}}</button>
                        <button type="button"
                                class="btn btn-danger"
                                onclick="deleteMediaUser()">{{__("Yes")}}</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade"
             id="military-del-media-modal"
             tabindex="-1"
             role="dialog"
             aria-labelledby="exampleModalLabel"
             aria-hidden="true">
            <div class="modal-dialog"
                 role="document">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h5 class="modal-title"
                            id="exampleModalLabel">{{__("Delete")}}</h5>
                    </div>
                    <div class="modal-body">{{__("Are you sure?")}}</div>
                    <div class="modal-footer">
                        <button type="button"
                                class="btn btn-outline-dark"
                                onclick="$('#military-del-media-modal').modal('hide')"
                                data-dismiss="modal">{{__("Close")}}</button>
                        <button type="button"
                                class="btn btn-danger submit"
                                onclick="deleteMediaMilitary()">{{__("Yes")}}</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="tab-pane identity-information show active urlAddParameterInUserEditTab" data-name="identity-information">
            <form class="mb-3"
                  autocomplete="off">
                <input type="hidden"
                       name="reject_note"
                       id="reject_note">
                <div class="mt-5 px-3 border rounded-3 border-2 border-light " style="margin-top: 60px!important;">
                    <h5 class="d-inline-block bg-white fw-semibold rounded-pill px-1 py-2 mt-0 ms-3 mb-0 font-18"
                        style="transform: translateY(-22px);">{{__("Identity information")}}</h5>
                    <div class="bg-soft-warning text-dark py-2 px-3 mb-2 rounded-3 w-100 d-none"
                         id="system_note">
                        <h5 class="mb-2 fw-semibold">{{ __("Client change report") }}:</h5>
                        <ol id="system_note_list"></ol>
                    </div>
                    <div class="p-3">
                        <div class="row">
                            <div class="col-12 mb-3 d-none"
                                 id="operator_note"></div>
                            <div class="col-12 mb-4">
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
                                          'type'=>'email',
                                          'class' => 'text-left ltr'
                                      ])@endcomponent
                                    </div>
                                    <div class="col-12 col-lg-3">
                                        @component("components.form.input",[
                                          'name' => 'second-email',
                                          'label' => 'Secondary email address',
                                          'type'=>'email',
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
                                            <div>
                                                <input type="number"
                                                       name="national_code"
                                                       id="national_code"
                                                       autocomplete="off"
                                                       class="form-control text-left ltr"
                                                       value="{{ old('national_code') }}"
                                                       required="required"
                                                       dir="ltr" >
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
                                          'type'=>'text',
                                          'class' => 'text-left ltr',
                                          'attributes' => 'data-provide=datepicker dir=ltr'
                                      ])@endcomponent
                                    </div>
                                    <div class="col-12 col-lg-3">
                                        @component("components.form.select",[
                                            'items' => \App\Constants\UserConstant::RELATION_STATES_KEY,
                                            'name' => 'relation-state',
                                            'label' => 'Relation state',
                                            'onchange' => 'disableDivorcedDate(this)'
                                      ])@endcomponent
                                    </div>
                                    <div class="col-12 col-lg-3">
                                        @component("components.form.input",[
                                            'name' => 'birth_date',
                                            'label' => 'Date of birth',
                                            'type'=>'text',
                                            'class' => 'text-left ltr',
                                            'attributes' => "data-provide=datepicker dir=ltr"
                                        ])@endcomponent
                                    </div>
                                    <div class="col-12 col-lg-3">
                                        @component("components.form.input",[
                                           'name' => 'married_at',
                                           'label' => 'Date of marriage',
                                           'type'=>'text',
                                           'class' => 'text-left ltr',
                                           'attributes' => 'data-provide=datepicker dir=ltr'
                                       ])@endcomponent
                                    </div>
                                    <div class="col-12 col-lg-3">
                                        @component("components.form.input",[
                                           'name' => 'divorced_at',
                                           'label' => 'Divorced date',
                                           'type'=>'text',
                                           'class' => 'text-left ltr',
                                           'attributes' => 'data-provide=datepicker dir=ltr disabled=disabled'
                                       ])@endcomponent
                                    </div>
                                    <div class="col-12 col-lg-3">
                                        @component("components.form.input",[
                                           'name' => 'death-date',
                                           'label' => 'Date of death',
                                           'type'=>'text',
                                           'class' => 'text-left ltr',
                                           'attributes' => 'data-provide=datepicker dir=ltr'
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
                                                               onclick="showMilitaryByGender('male');"
                                                               id="gender-man">
                                                        <label class="form-check-label fw-semibold fs-6"
                                                               for="gender-man">{{ __("Man") }}</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input"
                                                               type="radio"
                                                               value="female"
                                                               onclick="showMilitaryByGender('female');"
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
                                                           name="is-death"
                                                           onchange="if($(this).is(':checked')){$('#death-date').val('').attr('disabled','disabled')}"
                                                           id="is-death-false">
                                                    <label class="form-check-label fw-semibold fs-6"
                                                           for="is-death-false">{{ __("alive") }}</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input"
                                                           type="radio"
                                                           name="is-death"
                                                           onchange="if($(this).is(':checked')){$('#death-date').removeAttr('disabled')}"
                                                           id="is-death-true">
                                                    <label class="form-check-label fw-semibold fs-6"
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
                                                   type="number"
                                                   required>
                                        </div>
                                    </div>
                                    <div class="col-12 col-lg-3">
                                        <label for="second-mobile">
                                            {{ __("Second mobile number") }}
                                        </label>
                                        <input class="form-control"
                                               name="second-mobile"
                                               id="second-mobile"
                                               type="number">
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
                                            'onchange'=>'changeCountry(this)'
                                        ])@endcomponent
                                    </div>
                                    <div class="col-12 col-lg-3">
                                        @component("components.form.select",[
                                            'name' => 'state',
                                            'label' => 'Province/state of birth',
                                            'class'=>'state_id',
                                            'onchange'=>'changeState(this)'
                                        ])@endcomponent
                                    </div>
                                    <div class="col-12 col-lg-3">
                                        @component("components.form.select",[
                                            'name' => 'city',
                                            'label' => 'City of birth',
                                            'class' => 'city_id',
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
                                           'dir' => 'rtl',
                                           'attributes' => 'rows=2'
                                       ])@endcomponent
                                    </div>
                                </div>
                            </div>
                        </div>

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
                                <div class="lang-edit-show user-reason-reject">
                                    <label class="fw-normal text-danger"
                                           for="">
                                        <i class="fa fa-exclamation"></i>
                                        {{__("Reason for rejection")}}
                                    </label>
                                    <i class="text-danger">*</i>
                                    <textarea rows="5"
                                              type="text"
                                              class="form-control"
                                              id="user-reject-note"></textarea>
                                </div>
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
                                            class="btn btn-primary waves-effect waves-light text-nowrap">{{__('Save changes')}}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </form>

            <form autocomplete="off" id="oldPassportFormSection">
                <div class="row mt-5">
                    <div class="col-12">
                        <div class="border rounded-3 border-2 border-light oldPassport">
                            <h5 class="d-inline-block bg-white fw-semibold rounded-pill px-1 py-2 mt-0 ms-3 font-18"
                                style="transform: translateY(-22px);">{{ __("Old passport information") }}</h5>
                            <div class="p-3 oldPassportBox">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="form-check me-3 mb-4 form-switch">
                                            <label class="form-check-label m-0 mx-1"
                                                   for="is-lang-certificate-force-check">
                                                {{ __("Old passport is active?") }}
                                            </label>
                                            <input type="checkbox"
                                                   name="old_passport_is_active"
                                                   onchange="oldPassportCheckIsActive(this)"
                                                   style="height:20px"
                                                   class="form-check-input bg-green-color"
                                                   id="old_passport_is_active">
                                        </div>
                                    </div>
                                </div>
                                <div class="row oldPassportFormData">
                                    <div class="col-4 ">
                                        @component('components.form.input',[
                                           'name' => 'old_passport_number',
                                           'label' => 'Old passport number',
                                           'required' => 'required',
                                            'class' => 'text-left ltr',
                                        ])@endcomponent
                                    </div>
                                    <div class="col-4 ">
                                        @component('components.form.input',[
                                           'name' => 'old_passport_first_name',
                                           'label' => 'Old passport first name',
                                           'required' => 'required',
                                            'class' => 'text-left ltr',
                                        ])@endcomponent
                                    </div>
                                    <div class="col-4 ">
                                        @component('components.form.input',[
                                           'name' => 'old_passport_last_name',
                                           'label' => 'Old passport last name',
                                           'required' => 'required',
                                           'class' => 'text-left ltr',
                                        ])@endcomponent
                                    </div>
                                    <div class="col-4 ">
                                        @component('components.form.input',[
                                           'name' => 'old_passport_created_at',
                                           'label' => 'Old passport created at',
                                           'type' => 'date',
                                           'required' => 'required',
                                           'class' => 'text-left ltr',
                                            'attributes' => " dir=ltr"
                                        ])@endcomponent
                                    </div>
                                    <div class="col-4 ">
                                        @component('components.form.input',[
                                           'name' => 'old_passport_expired_at',
                                           'label' => 'Old passport expired at',
                                           'required' => 'required',
                                           'type' => 'date',
                                           'class' => 'text-left ltr',
                                           'attributes' => "dir=ltr"
                                        ])@endcomponent
                                    </div>
                                    <div class="col-4 form_location_information">
                                        @component('components.form.select',[
                                           'name' => 'old_passport_country_id',
                                           'label' => 'Old passport country',
                                           'class' => 'country_id',
                                           'id'=>'countryOldPassport',
                                           'onchange'=>'changeCountry3(this)',
                                        ])@endcomponent
                                    </div>

                                </div>
                                <div class="row pb-3">
                                    <div class="col-12 d-flex align-items-end gap-1 justify-content-end flex-wrap">
                                        <div class="updateBtn pb-1">
                                            <button type="button"
                                                    onclick="updateOldPassportInformationData(this)"
                                                    class="btn btn-primary waves-effect waves-light text-nowrap">{{__('Save changes')}}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>


            <form autocomplete="off" id="militaryFormSection">
                <div class="row mt-5">
                    <div class="col-12">
                        <div class="border rounded-3 border-2 border-light militaryBox">
                            <h5 class="d-inline-block bg-white fw-semibold rounded-pill px-1 py-2 mt-0 ms-3 font-18"
                                style="transform: translateY(-22px);">{{ __("Latest military status") }}</h5>
                            <div class="p-3">
                                <div class="row">
                                    <div class="col-12 militaryBox">
                                        <div class="p-2 pb-1">
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input"
                                                       onclick="showMilitaryItems('dont_have')"
                                                       type="radio"
                                                       name="military_status"
                                                       value="dont_have"
                                                       id="dont_have">
                                                <label class="form-check-label mb-0 fs-6 fw-semibold"
                                                       for="dont_have">{{ __("No military service card") }}</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input"
                                                       type="radio"
                                                       onclick="showMilitaryItems('finished')"
                                                       name="military_status"
                                                       id="finished"
                                                       value="finished">
                                                <label class="form-check-label fs-6 fw-semibold"
                                                       for="finished">{{ __("Has a military end card") }}</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input"
                                                       type="radio"
                                                       onclick="showMilitaryItems('non-medical')"
                                                       name="military_status"
                                                       id="non-medical"
                                                       value="non-medical">
                                                <label class="form-check-label fs-6 fw-semibold"
                                                       for="non-medical">{{ __("Non-medical exemption") }}</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input"
                                                       type="radio"
                                                       onclick="showMilitaryItems('medical')"
                                                       name="military_status"
                                                       id="medical"
                                                       value="medical">
                                                <label class="form-check-label fs-6 fw-semibold"
                                                       for="medical">{{ __("medical Exemption") }}</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-4 military finished">
                                    <div class="row training form_location_information">
                                        <div class="col-12 col-lg-3">
                                            @component("components.form.select",[
                                                'name' => 'countryTrainingMilitary',
                                                'label' => 'The country of training military',
                                                'class'=>'country_id',
                                                'id'=>'countryTrainingMilitary',
                                                'onchange'=>'changeCountry2(this)'
                                            ])@endcomponent
                                        </div>
                                        <div class="col-12 col-lg-3">
                                            @component("components.form.select",[
                                                'name' => 'stateTrainingMilitary',
                                                'label' => 'The state of training military',
                                                'class'=>'state_id',
                                                'id'=>'stateTrainingMilitary',
                                                'onchange'=>'changeState2(this)'
                                            ])@endcomponent
                                        </div>
                                        <div class="col-12 col-lg-3">
                                            @component("components.form.select",[
                                                'name' => 'cityTrainingMilitary',
                                                'label' => 'The city of training military',
                                                'class' => 'city_id',
                                                'id'=>'cityTrainingMilitary',
                                            ])@endcomponent
                                        </div>
                                        <div class="col-12 col-lg-3">
                                            @component("components.form.input",[
                                               'name' => 'training_from_date',
                                               'label' => 'Start date of training military',
                                               'type'=>'text',
                                               'class' => 'text-left ltr',
                                               'attributes' => 'data-provide=datepicker dir=ltr'
                                           ])@endcomponent
                                        </div>
                                        <div class="col-12 col-lg-3">
                                            @component("components.form.input",[
                                               'name' => 'training_to_date',
                                               'label' => 'End date of training military',
                                               'type'=>'text',
                                               'class' => 'text-left ltr',
                                               'attributes' => 'data-provide=datepicker dir=ltr'
                                           ])@endcomponent
                                        </div>
                                    </div>

                                    <div class="row form_location_information">
                                        <div class="col-12 col-lg-3">
                                            @component("components.form.select",[
                                                'name' => 'countryMilitary',
                                                'label' => 'The country of military',
                                                'class'=>'country_id',
                                                'id'=>'countryMilitary',
                                                'onchange'=>'changeCountry3(this)'
                                            ])@endcomponent
                                        </div>
                                        <div class="col-12 col-lg-3">
                                            @component("components.form.select",[
                                                'name' => 'stateMilitary',
                                                'label' => 'Province of military service',
                                                'class'=>'state_id',
                                                'id'=>'stateMilitary',
                                                'onchange'=>'changeState3(this)'
                                            ])@endcomponent
                                        </div>
                                        <div class="col-12 col-lg-3">
                                            @component("components.form.select",[
                                                'name' => 'cityMilitary',
                                                'label' => 'City of military service',
                                                'class' => 'city_id',
                                                'id'=>'cityMilitary',
                                            ])@endcomponent
                                        </div>
                                        <div class="col-12 col-lg-3">
                                            @component("components.form.input",[
                                               'name' => 'military-start-date',
                                               'label' => 'Date of starting military service',
                                               'type'=>'text',
                                               'id'=>'military-start-date',
                                               'class' => 'text-left ltr',
                                               'attributes' => 'data-provide=datepicker dir=ltr'
                                           ])@endcomponent
                                        </div>
                                        <div class="col-12 col-lg-3">
                                            @component("components.form.input",[
                                               'name' => 'military-end-date',
                                               'label' => 'Date of end of military service',
                                               'type'=>'text',
                                               'class' => 'text-left ltr',
                                               'id'=>'military-end-date',
                                               'attributes' => 'data-provide=datepicker dir=ltr'
                                           ])@endcomponent
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-12 col-lg-6">
                                            @component("components.form.input",[
                                               'name' => 'military_body',
                                               'label' => 'Military rank',
                                           ])@endcomponent
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            @component("components.form.input",[
                                               'name' => 'service_body',
                                               'label' => 'Military organ',
                                           ])@endcomponent
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-4 military medical">
                                    <div class="col-12 col-lg-3">
                                        @component("components.form.input",[
                                           'name' => 'militaryEnd',
                                           'label' => 'The date of receiving the end of military service card',
                                           'type'=>'text',
                                           'class' => 'text-left ltr',
                                           'id'=>'militaryEnd',
                                           'attributes' => 'data-provide=datepicker dir=ltr'
                                       ])@endcomponent
                                    </div>
                                </div>
                                <div class="col-12 mt-2">
                                    @component("components.form.textarea",[
                                       'name' => 'military_note',
                                       'label' => 'Military note',
                                       'dir' => 'rtl',
                                       'attributes' => 'rows=3'
                                   ])@endcomponent
                                </div>
                            </div>
                            <div class="px-3 d-flex mb-2 justify-content-between mx-1">
                                <div class="d-flex align-items-center fs-5">
                                    {{__("Attached files")}}
                                </div>
                                <div class="dropdown">
                                    <button class="btn btn-light dropdown-toggle"
                                            type="button"
                                            data-bs-toggle="dropdown"
                                            aria-haspopup="true"
                                            aria-expanded="false">+ {{__("Add document")}}</button>
                                    <div
                                        class="dropdown-menu dropdown-menu-end rounded-3"
                                        onclick="event.stopPropagation()"
                                        id="military-doc"
                                        data-popper-placement="bottom-end"
                                        aria-labelledby="military-doc">
                                    </div>
                                </div>
                            </div>
                            <div class="mx-3 row border-top border-1 border-light MilitaryMedia"
                                 id="MilitaryMedia"></div>

                            <div class="row p-3">
                                <div class="col-12 d-flex align-items-end gap-1 justify-content-end flex-wrap">
                                    <div class="updateBtn pb-1">
                                        <button type="button"
                                                onclick="updateMilitaryInformationData(this)"
                                                class="btn btn-primary waves-effect waves-light text-nowrap">{{__('Save changes')}}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </script>

    <script>
        let userMediaID = 0;
        let userStatus = "";
        let countryCode = "";

        function isNationalCodeActive(Cobject){
            let object =$(Cobject).closest('form')[0];
            let form = $(object);
            if($(Cobject).is(":checked")){
                $(form).find('input#national_code').val('9999999999')
            }else{
                $(form).find('input#national_code').val('')
            }
        }
        function addToGlobalUserMedia(originalListOfMedias = [], override = false) {
            if (!originalListOfMedias || originalListOfMedias == []) {
                return false;
            }

            var listOfMedias = $.extend(true, [], originalListOfMedias);


            if (window._userMedia) {

                // remove object of already exists in _userMedia
                for (userMediaItem in window._userMedia) {
                    listOfMedias.map((item, index) => {
                        if (item.id == window._userMedia[userMediaItem].id) {

                            if (override) {
                                window._userMedia.splice(userMediaItem, 1)
                            } else {
                                listOfMedias.splice(index, 1);
                            }
                        }
                    });
                }

                window._userMedia = [...window._userMedia, ...listOfMedias];
            } else {
                window._userMedia = listOfMedias;
            }
        }


        function showHistory(e) {
            let _history = '';
            let currentHistory = window._userMedia.filter(
                function name(params) {
                    return params.id == e;
                });

            if (currentHistory[0].note_history) {
                _history += ``;

                for (item of currentHistory[0].note_history)
                {
                    _date = new Date(item.created_at);
                    _dateFormat = `${_date.getFullYear()}-${_date.getMonth()}-${_date.getDay()}`
                    _history += `<li class="mt-1 mb-1" style='word-wrap: break-word;'>
                                    <span class="span-list d-block">${_dateFormat}</span>
                                    ${item.description}
                                </li>
                                <br />`;
                }
            }

            $("#modalDetails ul").html(_history)

        }


        $(document).ready(function () {
            countryCodeAlign();
        })

        function countryCodeAlign() {
            if (document.dir === "rtl") {
                $('#country_code').addClass('dropdown-menu-end')
            } else {
                $('#country_code').removeClass('dropdown-menu-end')
            }
        }

        function filterItemFlag(object) {
            let value = $(object).val().toLowerCase();
            $(".dropdown-item-flag").filter(function () {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        }

        function disableDivorcedDate(ele) {
            if ($(ele).val() === 'divorce') {
                $("#divorced_at-form-group label").html('{{ __("Divorced date") }}');
                $('#divorced_at').removeAttr('disabled');
                $('#divorced_at').prop('disabled',false);
            } else if ($(ele).val() === "deceased_spouse") {
                $("#divorced_at-form-group label").html('{{ __("Date of death of spouse") }}');
                $('#divorced_at').removeAttr('disabled');
                $('#divorced_at').prop('disabled',false);
            } else {
                $("#divorced_at-form-group label").html('{{ __("Divorced date") }}');
                $('#divorced_at').val('').attr('disabled', 'disabled');
                $('#divorced_at').val('').prop("disabled",true);
            }
        }

        function getIdentityInformationData() {
            countryCodeAlign();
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
            loading(1);
            let docUrl = '/api/panel/v1/categories?category=user&with_documents=1';
            ajaxSender(docUrl, 'get', 'get', '', function (res) {
                let row = `
                <div class='mb-2 mx-1 mt-1' style="width:calc(100% - 10px);overflow:auto">
                    <input
                      onclick='this.select()'
                      onkeyup='filterItemUser(this)' id='search-user-field'
                      class='form-control form-control-sm w-100 bg-light rounded-3 ${document.dir === "rtl" ? "rtl" : "ltr"}'
                      style="font-size:13px !important;padding:7px 10px !important"
                      placeholder='{{__("Search in list")}}...' type='text'>
                    </input>
                    </div>`
                row += '<div style="height: 300px;width:500px;overflow: auto">';
                if (res.data?.length === 0) {
                    row = "<div class='text-center py-2'>{{__("Nothing found")}}</div>";
                } else {
                    res.data?.forEach(function (item, index) {
                        let sub = "";
                        item.documents && item.documents?.forEach(function (subEle) {
                            sub += `
                                <a onclick="selectUserDocument(${subEle.id})" href="javascript: void(0);" class="dropdown-item rounded-2 mb-1" >
                                    ${subEle.name}
                                </a>
                            `
                        })
                        row += `  <div id="accordion">
                                    <div class="dropdown-item-user">
                                      <div>
                                        <div class="dropdown-item rounded-2 justify-content-between cursor-pointer fw-bold bg-light mb-1" style="display: flex;padding: 15px !important;" data-bs-toggle="collapse" href="#user${index}">
                                            <div>
                                                ${item.name}
                                            </div>
                                            <div>
                                                <i class="fa fa-caret-down"></i>
                                            </div>
                                        </div>
                                      </div>
                                      <div class="px-2 collapse" id="user${index}" data-bs-parent="#accordion">
                                        ${sub}
                                      </div>
                                    </div>`
                    })
                }
                row += '</div>';
                $("#user-doc").html(row);
                loading(-1);
            })

            loading(1);

            //ContentSectionPersonalInformation.find('#full_name').html(loadingHtml('150px'));
            //ContentSectionPersonalInformation.find('#user_avatar').attr('src', 'assets/panel/images/avatar-null.png');
            // get user media data and note_history
            let GetDataUrl = '/api/panel/v1/user/' + UserId;
            ajaxSender(GetDataUrl, 'get', 'get', '', function (res) {
                // >>> tabs status -------
                TabStatus('identity-information-status-container', res.data?.user?.auth_status)
                TabStatus('language-status-container', res.data?.user?.language_certificate_status)
                TabStatus('educational-status-container', res.data?.user?.education_status)
                TabStatus('work-experience-status-container', res.data?.user?.work_experience_status)
                TabStatus('gap-status-container', res.data?.user?.gap_status)

                // <<< tabs status ----------
                let data = res.data?.user;

                // system note
                if (data?.system_note) {
                    let row = "";
                    ContentSectionMoreInformation.find('#system_note').removeClass('d-none');
                    data?.system_note.forEach((item) => {
                        row += `<li>${item.value}</li>`;
                    })
                    ContentSectionMoreInformation.find('#system_note').find("#system_note_list").html(row);
                }


                //user information section
                ContentSectionPersonalInformation.find('#user_avatar').attr('src', data?.avatar_url ?? 'assets/panel/images/avatar-null.png');
                ContentSectionPersonalInformation.find('#full_name').html(data?.full_name);
                ContentSectionPersonalInformation.find('#full_partner_name').html(data?.full_partner_name);
                ContentSectionPersonalInformation.find('#children_names').html(data?.children_names);

                //status section
                changeButtonStatusUser(data?.auth_status);

                ContentSectionMoreInformation.find('#operator_note').html(data?.operator_note ?? '');
                //base information
                @can('user_show_password')
                ContentSectionMoreInformation.find('#uph').val(data?.uph);
                @endcan
                ContentSectionMoreInformation.find('#first_name').val(data?.first_name);
                ContentSectionMoreInformation.find('#en_first_name').val(data?.en_first_name);
                ContentSectionMoreInformation.find('#last_name').val(data?.last_name);
                ContentSectionMoreInformation.find('#en_last_name').val(data?.en_last_name);
                ContentSectionMoreInformation.find('#email').val(data?.email);
                ContentSectionMoreInformation.find('#second-email').val(data?.email_two);
                ContentSectionMoreInformation.find('#mobile').val(data?.mobile);
                ContentSectionMoreInformation.find('#second-mobile').val(data?.mobile_two);
                if(data?.national_code && data?.national_code == '9999999999'){
                    ContentSectionMoreInformation.find('#isNationalCodeActive').prop('checked',false)
                }else{
                    ContentSectionMoreInformation.find('#isNationalCodeActive').prop('checked',true)
                }
                ContentSectionMoreInformation.find('#national_code').val(data?.national_code);
                ContentSectionMoreInformation.find('#passport_number').val(data?.passport_number);
                ContentSectionMoreInformation.find('#status').val(data?.status).change();
                ContentSectionMoreInformation.find('#lang').val(data?.lang ?? 'fa').change();
                ContentSectionMoreInformation.find('#residence_status').val(data?.residence_status ?? 0).change();
                if(data?.residence_status == 'offshore'){
                    $("#residence_status_box").html(`<span class="badge badge-soft-success rounded-3  py-1 px-2"><i class="fa fa-home"></i> {{ __("offshore") }}</span>`);

                }else if(data?.residence_status == 'onshore'){
                    $("#residence_status_box").html(`<span class="badge badge-soft-primary rounded-3  py-1 px-2"><i class="fa fa-home"></i> {{ __("onshore") }}</span>`);
                }else{
                    $("#residence_status_box").html("");
                }


                ContentSectionMoreInformation.find('#birth_date').val(data?.birth_date);
                ContentSectionMoreInformation.find('#birth_date-alert-text').text(data?.birth_date_jalali);


                //gender
                ContentSectionMoreInformation.find('#gender-man').prop('checked', false);
                ContentSectionMoreInformation.find('#gender-women').prop('checked', false);
                if (data?.gender == 'male') {
                    ContentSectionMoreInformation.find('#gender-man').prop('checked', true);
                    showMilitaryByGender('male')
                }
                if (data?.gender == 'female') {
                    ContentSectionMoreInformation.find('#gender-women').prop('checked', true);
                    showMilitaryByGender('female')
                }


                //passport information
                ContentSectionMoreInformation.find('#passport_expired_at').val(data?.passport_expired_at);
                ContentSectionMoreInformation.find('#passport_expired_at-alert-text').text(data?.passport_expired_at_jalali);

                //military information
                // ContentSectionMoreInformation.find('#military_start_date').val(data?.military_start_date);
                // ContentSectionMoreInformation.find('#military_end_date').val(data?.military_end_date);

                if (data?.military_status == 'dont_have')
                    ContentSectionMoreInformation.find('div.militaryInp').addClass('d-none')

                // ContentSectionMoreInformation.find('input[name="military_status"]').prop('checked', false)
                // ContentSectionMoreInformation.find('input[name="military_status"][id="' + data?.military_status + '"]').prop('checked', true)


                //married information
                ContentSectionMoreInformation.find('#married_at').val(data?.married_at);
                ContentSectionMoreInformation.find('#married_at-alert-text').text(data?.married_at_jalali);

                ContentSectionMoreInformation.find('#children_number').val(parseInt(data?.children_number));

                ContentSectionMoreInformation.find('#death-date').val(data?.death_date);
                ContentSectionMoreInformation.find('#death-date-alert-text').text(data?.death_date_jalali);

                ContentSectionMoreInformation.find('#divorced_at').val(data?.divorced_at);

                ContentSectionMoreInformation.find('#divorced_at-alert-text').text(data?.divorced_at_jalali);

                if (data?.is_death) {
                    ContentSectionMoreInformation.find('#is-death-true').attr("checked", "checked");
                    ContentSectionMoreInformation.find('#death-date').removeAttr("disabled");
                } else {
                    ContentSectionMoreInformation.find('#is-death-false').attr("checked", "checked");
                    ContentSectionMoreInformation.find('#death-date').attr("disabled", "disabled").val('');
                }

                if (data?.relation_state?.key) {
                    ContentSectionMoreInformation.find('#relation-state').val(data?.relation_state?.key).change();
                }

                // description
                if (data?.description) {
                    ContentSectionMoreInformation.find('#description').val(data?.description);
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

                // window._userMedia used from showHistory function in this page
                // <<<<<<< for note history
                window._userMedia = data?.medias;
                if (data.military && data.military.medias) {
                    addToGlobalUserMedia(data.military.medias);
                }

                if (data.educations && data.educations.length > 0) {
                    for (const item of data.educations) {
                        if (item.medias) {
                            addToGlobalUserMedia(item.medias);
                        }
                    }

                }
                // >>>>>>> for note history

                ContentSectionMoreInformation.find("#IdentityInformationMedia").html(generateIdentityInformationMedia(data?.medias,data))

                $("#user-reject-note").val(data?.client_note);

                CountryList.forEach((item) => {
                    if (item.phone === data?.country_code) {
                        setFlag(item.iso2, item.phone);
                    }
                })
                // reloadXEditable();

                runLocationChanges(data?.country?.id, data?.state?.id, data?.city?.id, ContentSectionMoreInformation.find('#country'),
                    ContentSectionMoreInformation.find('#state'), ContentSectionMoreInformation.find('#city'));


                renderMilitary(data);
                renderOldPassport(data);
                loading(-1);
            })

            reloadSelect2();


            function renderOldPassport(data) {
                let old_passport_section = ContentSectionMoreInformation.find("div.oldPassportBox");
                old_passport_section.find('#old_passport_is_active').prop('checked', data.old_passport_is_active ? true : false);
                old_passport_section.find('#old_passport_number').val(data.old_passport_number);
                old_passport_section.find('#old_passport_first_name').val(data.old_passport_first_name);
                old_passport_section.find('#old_passport_last_name').val(data.old_passport_last_name);
                old_passport_section.find('#old_passport_created_at').val(data.old_passport_created_at);
                old_passport_section.find('#old_passport_expired_at').val(data.old_passport_expired_at);
                old_passport_section.find('#countryOldPassport').val(data.old_passport_country_id ?? 0).change();
                oldPassportCheckIsActive();

            }

            function renderMilitary(data) {
                let military = data?.military;
                // militaryFormSection
                let militaryFormSection = ContentSectionMoreInformation.find('#militaryFormSection');
                showMilitaryItems(military?.status);
                militaryFormSection.find('input[name="military_status"][id="' + military?.status + '"]').trigger('click');
                militaryFormSection.find('#training_from_date').val(military?.training_from_date);
                militaryFormSection.find('#training_from_date-alert-text').text(military?.training_from_date_jalali);

                militaryFormSection.find('#training_to_date').val(military?.training_to_date);
                militaryFormSection.find('#training_to_date-alert-text').text(military?.training_to_date_jalali);

                militaryFormSection.find('#military-start-date').val(military?.from_date);
                militaryFormSection.find('#military-start-date-alert-text').text(military?.from_date_jalali);

                militaryFormSection.find('#military-end-date').val(military?.to_date);
                militaryFormSection.find('#military-end-date-alert-text').text(military?.to_date);
                militaryFormSection.find('#military-end-date-alert-text').text(military?.to_date_jalali);

                militaryFormSection.find('#militaryEnd').val(military?.to_date);
                militaryFormSection.find('#military_note').val(military?.description);
                militaryFormSection.find('#military-body').val(military?.military_body);
                militaryFormSection.find('#service_body').val(military?.service_body);

                militaryFormSection.find('#MilitaryMedia').html(generateMilitaryMedia(military?.medias, military?.id,data))

                runLocationChanges2(military?.country?.id, military?.state?.id, military?.city?.id,
                    $('#countryMilitary'), $('#stateMilitary'), $('#cityMilitary'));
                runLocationChanges3(military?.training_country?.id, military?.training_state?.id, military?.training_city?.id,
                    $('#countryTrainingMilitary'), $('#stateTrainingMilitary'), $('#cityTrainingMilitary'));

                ajaxSender('/api/panel/v1/categories?category=military&with_documents=1', 'get', 'get', '', function (res) {
                    let row = `
                         <div class='mb-2 mx-1 mt-1' style="width:calc(100% - 10px);overflow:auto">
                            <input
                              onclick='this.select()'
                              onkeyup='filterItemMilitary(this)' id='search-user-field'
                              class='form-control form-control-sm w-100 bg-light rounded-3 ${document.dir === "rtl" ? "rtl" : "ltr"}'
                              style="font-size:13px !important;padding:7px 10px !important"
                              placeholder='{{__("Search in list")}}...' type='text'>
                            </input>
                         </div>`
                    row += '<div style="height: 300px;width:500px;overflow: auto">';
                    if (res.data?.length === 0) {
                        row = "<div class='text-center py-2'>{{__("Nothing found")}}</div>";
                    } else {
                        res.data?.forEach(function (item, index) {
                            let sub = "";
                            item.documents && item.documents?.forEach(function (subEle) {
                                sub += `
                                <a onclick="selectMilitaryDocument(${subEle.id},${military?.id})" href="javascript: void(0);" class="dropdown-item rounded-2 mb-1" >
                                    ${subEle.name}
                                </a>
                            `
                            })
                            row += `  <div id="accordion">
                                    <div class="dropdown-item-military">
                                      <div>
                                        <div class="dropdown-item rounded-2 justify-content-between cursor-pointer fw-bold bg-light mb-1" style="display: flex;padding: 15px !important;" data-bs-toggle="collapse" href="#military${index}">
                                            <div>
                                                ${item.name}
                                            </div>
                                            <div>
                                                <i class="fa fa-caret-down"></i>
                                            </div>
                                        </div>
                                      </div>
                                      <div class="px-2 collapse" id="military${index}" data-bs-parent="#accordion" >
                                        ${sub}
                                      </div>
                                    </div>`
                        })
                    }
                    row += '</div>';
                    $("#military-doc").html(row);
                    loading(-1);
                });

                function generateMilitaryMedia(data, military_id,mainData) {
                    let mediaStatus = ['pending', 'accepted', 'rejected','accepted_send_translation']
                    let row = '<div class="col-12 mb-3 p-0">';
                    row += '<table class="table table-centered mb-0">';
                    {{--row += '<thead><tr><th>{{ __("File name") }}</th><th class="text-start">{{ __("Action") }}</th></tr></thead>';--}}
                        row += '<tbody>';
                    if (!data || data?.length === 0) {
                        // console.log("dsfsdfsdf")
                        row += "<tr>";
                        row += "<td colspan='2'><div class='text-center py-2'>{{__("Nothing found")}}</div></td>";
                        row += "<tr>";
                    } else {
                        $.each(data, function (k, v) {
                            row += "<tr>";
                            row += '<td style="width: 200px; max-width: 200px;"><h5 class="d-flex align-items-center gap-2 my-0"><i class="far fa-file-pdf fs-3"></i>' + v.full_name + '</h5><span style="font-size: 11px">'+v.updated_at+' <span>('+v.updated_at_jalali +')</span></span></td>';
                            row += '<td style="min-width: 150px" class="d-flex justify-content-between align-items-center flex-wrap">';
                            //start status
                            row += '<div class="btn-group btn-group-sm">';
                            if (mediaStatus?.includes(v.status)) {
                                if (v.status == 'pending') {
                                    row += '<button type="button" class="btn btn-soft-warning rounded-pill  dropdown-toggle my-1" data-bs-toggle="dropdown">{{ __("Pending") }}<i class="mdi mdi-chevron-down"></i></button>';
                                } else if (v.status == 'accepted') {
                                    row += '<button type="button" class="btn btn-soft-success rounded-pill dropdown-toggle my-1" data-bs-toggle="dropdown">{{ __("Accepted") }}<i class="mdi mdi-chevron-down"></i></button>';
                                } else if (v.status == 'rejected') {
                                    row += '<button type="button" class="btn btn-soft-danger rounded-pill dropdown-toggle my-1" data-bs-toggle="dropdown">{{ __("Rejected") }}<i class="mdi mdi-chevron-down"></i></button>';
                                }
                                else if (v.status == 'accepted_send_translation') {
                                    row += '<button type="button" class="btn btn-soft-info rounded-pill dropdown-toggle my-1" data-bs-toggle="dropdown">{{ __("Accepted and send to translation") }}<i class="mdi mdi-chevron-down"></i></button>';
                                }
                            } else {
                                row += '<div type="button" class="bg-light py-1 px-2 rounded-pill my-1">{{ __("No media") }}</div>';
                            }
                            row += '<div class="dropdown-menu rounded-3">';

                            $.each(mediaStatus, function (key2, value2) {
                                if (value2 == "pending") {
                                    row += '<a class="dropdown-item rounded-3 text-warning" onClick="changeMediaStatus(this)" data-category="military" data-row-id="' + military_id + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Pending") }}</a>';
                                }
                                if (value2 == "accepted") {
                                    row += '<a class="dropdown-item rounded-3 text-success" onClick="changeMediaStatus(this)" data-category="military" data-row-id="' + military_id + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Accepted") }}</a>';
                                }
                                if (value2 == "rejected") {
                                    row += '<a class="dropdown-item rounded-3 text-danger" onClick="changeMediaStatus(this);showHistory(' + v.id + ')" data-category="military" data-row-id="' + military_id + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Rejected") }}</a>';
                                }
                                if (value2 == "accepted_send_translation") {
                                    row += '<a class="dropdown-item rounded-3 text-info" onClick="changeMediaStatus(this);showHistory(' + v.id + ')" data-category="military" data-row-id="' + military_id + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Accepted and send to translation") }}</a>';
                                }
                            })
                            row += '</div>';
                            row += '</div>';

                            //end status
                            row += '<div class="d-flex align-items-center justify-content-start reject_note ' + (v.reject_note == null ? "d-none" : "") + '">';
                            {{--row += '<a href="javascript:void(0)" class="editable editable-click editable-unsaved media-file-editable me-auto m-2" style="background-color: rgba(0, 0, 0, 0);min-height:15px;font-size:14px;color:red;font-weight:300;border-bottom-color:red !important" data-type="text" data-pk="1"  data-category="user" data-row-id="' + UserId + '" data-user-id="' + UserId + '" data-status="rejected" data-media-id="' + v.id + '" data-emptytext="{{ __("Click to enter the text (reason for rejection)") }}" data-title="{{ __('Reject note') }}">' + (v.reject_note != null ? v.reject_note : "") + '</a>';--}}
                                row += `<div class="text-danger">${
                                v.status !== "accepted"
                                    ? v.status !== "accepted_send_translation"
                                        ? v.reject_note
                                        : "" : ""}</div>`
                            row += '</div>';

                            row += '<div class="d-flex align-items-center justify-content-end gap-2">';
                            if (v.file_url) {
                                row += `<a href="${v.file_url}" download="${(v?.en_name + '-' + mainData?.en_first_name + mainData?.en_last_name+'.'+v?.mimes)}" class="text-secondary font-18 h-color-red"><i class="fa fa-download"></i></a>`;

                                row += '<a href="javascript:void(0)" onclick=openWindow("' + v.file_url + '") class="text-secondary font-22 h-color-red ' + (v.file_url != null ? '' : 'disabled') + '" ' + (v.file_url != null ? '' : 'disabled') + '><i class="fe-eye"></i></a>';
                            }
                            row += '<label class="border px-2 py-1 bg-light cursor-pointer text-nowrap" style="border-radius:10px"><i class="fa fa-upload"></i>  {{__('Upload file')}} '
                            row += '<input onchange="mediaUpload(this)" data-icon="true" data-category="military" data-row-id="' + military_id + '" data-user-id="' + UserId + '" data-status="pending" data-media-id="' + v.id + '" type="file" id="file_' + v.id + '" name="file_' + v.id + '" class="form-control border d-none" style="width: 110px;">';
                            row += '</label>'
                            row += `<i class="mdi mdi-trash-can-outline text-danger fs-3 cursor-pointer" onclick="openDelMediaMilitary(${v.id},${military_id})"></i>`

                            row += '</div>';

                            row += '</td>';

                            row += "</tr>";
                        })
                    }
                    row += '</tbody>';
                    row += '</table>';
                    row += '</div>';

                    return row;
                }
            }

            function generateIdentityInformationMedia(data,mainData) {
                let mediaStatus = ['pending', 'accepted', 'rejected','accepted_send_translation']
                let row = '<div class="col-12 mb-3 p-0">';
                row += '<table class="table table-centered mb-0">';
                {{--row += '<thead><tr><th>{{ __("File name") }}</th><th class="text-start">{{ __("Action") }}</th></tr></thead>';--}}
                    row += '<tbody>';
                if (data?.length === 0) {
                    row += "<tr>";
                    row += "<td colspan='2'><div class='text-center py-2'>{{__("Nothing found")}}</div></td>";
                    row += "<tr>";
                } else {
                    $.each(data, function (k, v) {
                        row += "<tr>";
                        row += '<td style="width: 200px; max-width: 200px;"><h5 class="d-flex align-items-center gap-2 my-0"><i class="far fa-file-pdf fs-3"></i>' + v.full_name + '</h5><span style="font-size: 11px">'+v.updated_at+' <span>('+v.updated_at_jalali +')</span></span></td>';
                        row += '<td style="min-width: 150px" class="d-flex justify-content-between align-items-center flex-wrap">';
                        //start status
                        row += '<div class="btn-group btn-group-sm">';
                        if (mediaStatus.includes(v.status)) {
                            if (v.status == 'pending') {
                                row += '<button type="button" class="btn btn-soft-warning rounded-pill  dropdown-toggle my-1" data-bs-toggle="dropdown">{{ __("Pending") }}<i class="mdi mdi-chevron-down"></i></button>';
                            } else if (v.status == 'accepted') {
                                row += '<button type="button" class="btn btn-soft-success rounded-pill dropdown-toggle my-1" data-bs-toggle="dropdown">{{ __("Accepted") }}<i class="mdi mdi-chevron-down"></i></button>';
                            } else if (v.status == 'rejected') {
                                row += '<button type="button" class="btn btn-soft-danger rounded-pill dropdown-toggle my-1" data-bs-toggle="dropdown">{{ __("Rejected") }}<i class="mdi mdi-chevron-down"></i></button>';
                            } else if (v.status == 'accepted_send_translation') {
                                row += '<button type="button" class="btn btn-soft-info rounded-pill dropdown-toggle my-1" data-bs-toggle="dropdown">{{ __("Accepted and send to translation") }}<i class="mdi mdi-chevron-down"></i></button>';
                            }
                        } else {
                            row += '<div type="button" class="bg-light py-1 px-2 rounded-pill my-1">{{ __("No media") }}</div>';
                        }
                        row += '<div class="dropdown-menu rounded-3">';

                        $.each(mediaStatus, function (key2, value2) {
                            if (value2 == "pending") {
                                row += '<a class="dropdown-item rounded-3 text-warning" onClick="changeMediaStatus(this)" data-category="user" data-row-id="' + UserId + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Pending") }}</a>';
                            }
                            if (value2 == "accepted") {
                                row += '<a class="dropdown-item rounded-3 text-success" onClick="changeMediaStatus(this)" data-category="user" data-row-id="' + UserId + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Accepted") }}</a>';
                            }
                            if (value2 == "rejected") {
                                // use this button for showHistory() note
                                row += '<a class="dropdown-item rounded-3 text-danger" onClick="changeMediaStatus(this);showHistory(' + v.id + ')" data-category="user" data-row-id="' + UserId + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Rejected") }}</a>';
                            }
                            if (value2 == "accepted_send_translation") {
                                row += '<a class="dropdown-item rounded-3 text-info" onClick="changeMediaStatus(this);showHistory(' + v.id + ')" data-category="user" data-row-id="' + UserId + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Accepted and send to translation") }}</a>';
                            }
                        })
                        row += '</div>';
                        row += '</div>';

                        //end status
                        row += '<div class="d-flex align-items-center justify-content-start reject_note ' + (v.reject_note == null ? "d-none" : "") + '">';
                        {{--row += '<a href="javascript:void(0)" class="editable editable-click editable-unsaved media-file-editable me-auto m-2" style="background-color: rgba(0, 0, 0, 0);min-height:15px;font-size:14px;color:red;font-weight:300;border-bottom-color:red !important" data-type="text" data-pk="1"  data-category="user" data-row-id="' + UserId + '" data-user-id="' + UserId + '" data-status="rejected" data-media-id="' + v.id + '" data-emptytext="{{ __("Click to enter the text (reason for rejection)") }}" data-title="{{ __('Reject note') }}">' + (v.reject_note != null ? v.reject_note : "") + '</a>';--}}
                            row += `<div class="text-danger">${
                                v.status !== "accepted"
                                    ? v.status !== "accepted_send_translation"
                                        ? v.reject_note
                                        : "" : ""}</div>`
                        row += '</div>';

                        row += '<div class="d-flex align-items-center justify-content-end gap-2">';
                        if (v.file_url) {
                            row += `<a href="${v.file_url}" download="${(v.en_name + '-' + mainData.en_first_name + mainData.en_last_name+'.'+v.mimes)}" class="text-secondary font-18 h-color-red"><i class="fa fa-download"></i></a>`;

                            row += '<a href="javascript:void(0)" onclick=openWindow("' + v.file_url + '") class="text-secondary font-22 h-color-red ' + (v.file_url != null ? '' : 'disabled') + '" ' + (v.file_url != null ? '' : 'disabled') + '><i class="fe-eye"></i></a>';
                        }
                        row += '<label class="border px-2 py-1 bg-light cursor-pointer text-nowrap" style="border-radius:10px"><i class="fa fa-upload"></i>  {{__('Upload file')}} '
                        row += '<input onchange="mediaUpload(this)" data-icon="true" data-category="user" data-row-id="' + UserId + '" data-user-id="' + UserId + '" data-status="pending" data-media-id="' + v.id + '" type="file" id="file_' + v.id + '" name="file_' + v.id + '" class="form-control border d-none" style="width: 110px;">';
                        row += '</label>'
                        row += `<i class="mdi mdi-trash-can-outline text-danger fs-3 cursor-pointer" onclick="openDelMediaUser(${v.id})"></i>`

                        row += '</div>';

                        row += '</td>';

                        row += "</tr>";
                    })
                }
                row += '</tbody>';
                row += '</table>';
                row += '</div>';

                return row;
            }
        }

        function oldPassportCheckIsActive() {
            $old_passport_is_active = ContentSectionMoreInformation.find("#old_passport_is_active");
            if ($($old_passport_is_active).is(":checked")) {
                ContentSectionMoreInformation.find('div.oldPassportFormData').removeClass('d-none');
            } else {
                ContentSectionMoreInformation.find('div.oldPassportFormData').addClass('d-none');
            }
        }

        function setFlag(iso2, phone) {
            countryCode = phone;
            let ele = `<img style="width:20px;height:15px " src='/assets/panel/images/flags/new/${iso2.toLowerCase()}.svg'> <span>${phone}</span>`
            $("#flag-container").html(ele)
        }


        function updateIdentityInformationData(Cobject) {
            loading(1);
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
            fd.append('email_two', $(form).find('#second-email').val());
            fd.append('mobile', $(form).find('#mobile').val());
            fd.append('mobile_two', $(form).find('#second-mobile').val());
            fd.append('country_code', countryCode);
            fd.append('gender', $(form).find('input[name="gender"]').filter(':checked').val());
            fd.append('status', $(form).find('select#status').val());
            fd.append('reject_note', $(form).find('#reject_note').val());
            fd.append('lang', $(form).find('#lang').val());
            fd.append('residence_status', $(form).find('#residence_status').val());
            fd.append('auth_status', userStatus);
            if ($(form).find('#country').val()) {
                fd.append('country_id', $(form).find('#country').val());
            } else {
                fd.append('country_id', "");
            }
            if ($(form).find('#state').val()) {
                fd.append('state_id', $(form).find('#state').val());
            } else {
                fd.append('state_id', "");
            }
            if ($(form).find('#city').val()) {
                fd.append('city_id', $(form).find('#city').val());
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
            fd.append('relation_state', $(form).find('select#relation-state').val());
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
                fd.append('death_date', $(form).find('#death-date').val());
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
            $.ajax({
                url: formSubmitUrl,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    getSidebarUser();
                    getIdentityInformationData();
                    delayToRun(function () {
                        $("#sidebarFamily").find('.sw-user-list[data-id="' + UserId + '"]').addClass('active');
                    }, 500)
                    loading(-1);
                    flash('{{__("update successfully")}}', 'success');
                },
                error: function (data) {
                    $.each(data?.responseJSON.errors, function (key, value) {
                        loading(-1);
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function updateOldPassportInformationData(Cobject) {
            loading(1);
            let object = $(Cobject).closest('form')[0];
            let formSubmitUrl = '{{ url('/') }}/api/panel/v1/user/' + UserId;
            let form = $(object);
            let fd = new FormData();
            fd.append('_method', "put");
            fd.append('_token', '{{ csrf_token() }}');
            fd.append('old_passport_is_active', $(form).find('#old_passport_is_active').is(":checked") ? 1 : 0);
            fd.append('old_passport_number', $(form).find('#old_passport_number').val());
            fd.append('old_passport_first_name', $(form).find('#old_passport_first_name').val());
            fd.append('old_passport_last_name', $(form).find('#old_passport_last_name').val());
            fd.append('old_passport_created_at', $(form).find('#old_passport_created_at').val());
            fd.append('old_passport_expired_at', $(form).find('#old_passport_expired_at').val());
            if ($(form).find('#countryOldPassport').val()) {
                fd.append('old_passport_country_id', $(form).find('#countryOldPassport').val());
            } else {
                fd.append('old_passport_country_id', "");
            }

            $.ajax({
                url: formSubmitUrl,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    getIdentityInformationData();
                    delayToRun(function () {
                        $("#sidebarFamily").find('.sw-user-list[data-id="' + UserId + '"]').addClass('active');
                    }, 500)
                    loading(-1);
                    flash('{{__("update successfully")}}', 'success');
                },
                error: function (data) {
                    $.each(data?.responseJSON.errors, function (key, value) {
                        loading(-1);
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function updateMilitaryInformationData(Cobject) {
            loading(1);
            let object = $(Cobject).closest('form')[0];
            let formSubmitUrl = '{{ url('/') }}/api/panel/v1/user/' + UserId + '/user-militaries';
            let form = $(object);
            let fd = new FormData();
            fd.append('_method', "post");
            fd.append('_token', '{{ csrf_token() }}');
            if ($(form).find('input[name="military_status"]').filter(':checked').val() != null)
                fd.append('status', $(form).find('input[name="military_status"]').filter(':checked').val());
            if ($(form).find('input[name="military_status"]').filter(':checked').val() === "finished") {
                if ($(form).find('#training_from_date').val()) ;
                fd.append('training_from_date', $(form).find('#training_from_date').val());
                if ($(form).find('#training_to_date').val())
                    fd.append('training_to_date', $(form).find('#training_to_date').val());
                if ($(form).find('#military-start-date').val())
                    fd.append('from_date', $(form).find('#military-start-date').val());
                if ($(form).find('#military-end-date').val())
                    fd.append('to_date', $(form).find('#military-end-date').val());
                //----------------------------
                if ($(form).find('#countryTrainingMilitary').val())
                    fd.append('training_country_id', $(form).find('#countryTrainingMilitary').val());
                if ($(form).find('#stateTrainingMilitary').val())
                    fd.append('training_state_id', $(form).find('#stateTrainingMilitary').val());
                if ($(form).find('#cityTrainingMilitary').val())
                    fd.append('training_city_id', $(form).find('#cityTrainingMilitary').val());
                if ($(form).find('#countryMilitary').val())
                    fd.append('country_id', $(form).find('#countryMilitary').val());
                if ($(form).find('#stateMilitary').val())
                    fd.append('state_id', $(form).find('#stateMilitary').val());
                if ($(form).find('#cityMilitary').val())
                    fd.append('city_id', $(form).find('#cityMilitary').val());
                if ($(form).find('#military_body').val())
                    fd.append('military_body', $(form).find('#military_body').val());
                if ($(form).find('#service_body').val())
                    fd.append('service_body', $(form).find('#service_body').val());
                //----------------------------
            }
            if ($(form).find('input[name="military_status"]').filter(':checked').val() === "non-medical") {
                if ($(form).find('#militaryEnd').val())
                    fd.append('military_end_date', $(form).find('#militaryEnd').val());
            }
            if ($(form).find('input[name="military_status"]').filter(':checked').val() === "medical") {
                if ($(form).find('#militaryEnd').val())
                    fd.append('military_end_date', $(form).find('#militaryEnd').val());
            }
            fd.append('description', $(form).find('#military_note').val());

            $.ajax({
                url: formSubmitUrl,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    getIdentityInformationData();
                    loading(-1);
                    flash('{{__("update successfully")}}', 'success');
                },
                error: function (data) {
                    $.each(data?.responseJSON.errors, function (key, value) {
                        loading(-1);
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function showMilitaryByGender(type) {
            type == 'female'
                ? ContentSectionMoreInformation.find('div.militaryBox').addClass('d-none')
                : ContentSectionMoreInformation.find('div.militaryBox').removeClass('d-none')
            showMilitaryItems("dont_have");
            ContentSectionMoreInformation.find('input[name="military_status"][value="dont_have"]').trigger('click');
        }

        function showMilitaryItems(type) {
            ContentSectionMoreInformation.find('div.military').addClass('d-none');
            if (type == 'finished') {
                ContentSectionMoreInformation.find('div.finished').removeClass('d-none');
            }
            if (type == 'non-medical') {
                ContentSectionMoreInformation.find('div.medical').removeClass('d-none');
            }
            if (type == 'medical') {
                ContentSectionMoreInformation.find('div.medical').removeClass('d-none');
            }
        }

        function selectUserDocument(id) {
            loading(1);
            let Url = '/api/panel/v1/user/' + UserId + '/user-medias';
            let data = new FormData;
            data?.append('category', 'user');
            data?.append('mediaable_id', UserId);
            data?.append('document_id', id)
            $.ajax({
                url: Url,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    getIdentityInformationData();
                    loading(-1);
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data?.responseJSON.errors, function (key, value) {
                        loading(-1);
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function selectMilitaryDocument(id, mediaableId) {
            loading(1);
            let Url = '/api/panel/v1/user/' + UserId + '/user-medias';
            let data = new FormData;
            data?.append('category', 'military');
            data?.append('mediaable_id', mediaableId);
            data?.append('document_id', id)
            $.ajax({
                url: Url,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    getIdentityInformationData();
                    loading(-1);
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data?.responseJSON.errors, function (key, value) {
                        loading(-1);
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function filterItemUser(object) {
            let value = $(object).val().toLowerCase();
            $(".dropdown-item-user").filter(function () {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        }

        function filterItemMilitary(object) {
            let value = $(object).val().toLowerCase();
            $(".dropdown-item-military").filter(function () {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        }

        function deleteMediaUser() {
            loading(1);
            let url = "/api/panel/v1/user/" + UserId + "/user-medias/" + userMediaID;
            let data = new FormData;
            data?.append('_token', '{{ csrf_token() }}');
            data?.append('_method', "DELETE");
            $.ajax({
                url: url,
                type: 'delete',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    getIdentityInformationData();
                    $('#user-del-media-modal').modal('hide');
                    loading(-1);
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data?.responseJSON.errors, function (key, value) {
                        $('#user-del-media-modal').modal('hide');
                        loading(-1);
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function deleteMediaMilitary() {
            loading(1);
            let mediaId = $('#military-del-media-modal').find('button.submit').attr('data-media-id');
            let militaryId = $('#military-del-media-modal').find('button.submit').attr('data-media-id');
            let url = "/api/panel/v1/user/" + UserId + "/user-medias/" + mediaId;
            let data = new FormData;
            data?.append('_token', '{{ csrf_token() }}');
            data?.append('_method', "DELETE");
            $.ajax({
                url: url,
                type: 'delete',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    getIdentityInformationData();
                    $('#military-del-media-modal').modal('hide');
                    loading(-1);
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data?.responseJSON.errors, function (key, value) {
                        $('#military-del-media-modal').modal('hide');
                        loading(-1);
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function openDelMediaUser(id) {
            userMediaID = id;
            $('#user-del-media-modal').modal('show');
        }

        function openDelMediaMilitary(MediaId, MilitaryId) {
            $('#military-del-media-modal').find('button.submit').attr('data-media-id', MediaId)
            $('#military-del-media-modal').find('button.submit').attr('data-military-id', MilitaryId)
            $('#military-del-media-modal').modal('show');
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

    </script>
@endpush

