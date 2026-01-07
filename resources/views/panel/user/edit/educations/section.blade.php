@include('panel.user.edit.educations.addEducationModal')

@push('js')
    <script type="text/template" id="educational-status">

        <div class="modal fade" id="education-del-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
             aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h5 class="modal-title" id="exampleModalLabel">{{__("Delete")}}</h5>
                    </div>
                    <div class="modal-body">{{__("Are you sure?")}}</div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-dark"
                                onclick="$('#education-del-modal').modal('hide')"
                                data-dismiss="modal">{{__("Close")}}</button>
                        <button type="button" class="btn btn-danger " onclick="deleteEducation()">{{__("Yes")}}</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="education-del-media-modal" tabindex="-1" role="dialog"
             aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h5 class="modal-title" id="exampleModalLabel">{{__("Delete")}}</h5>
                    </div>
                    <div class="modal-body">{{__("Are you sure?")}}</div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-dark"
                                onclick="$('#education-del-media-modal').modal('hide')"
                                data-dismiss="modal">{{__("Close")}}</button>
                        <button type="button" class="btn btn-danger"
                                onclick="deleteMediaEducation()">{{__("Yes")}}</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="tab-pane educational-status show active">
            <div class="d-flex align-items-center py-3 justify-content-start gap-2 flex-wrap">
                <h3 class="fw-bold">
                    {{ __("Educational status") }}
                </h3>
                <div class="form-check form-switch d-flex align-items-center gap-1">
                    <input onchange="educationForceChange(this)"
                           type="checkbox"
                           name="is_education_force_check"
                           class="form-check-input bg-green-color"
                           id="is_education_force_check"
                           style="width: 40px;height:20px"
                    >
                    <label class="form-check-label mb-0">
                        {{ __("Be mandatory") }}
                    </label>
                </div>
                <div class="flex-fill d-flex align-items-center gap-1 justify-content-end">
                    <button class="btn btn-primary" onclick="openEducationForm();window.scrollTo(0, $('#form-education').offset().top - 140);">
                        <i class="fe-plus"></i>
                        {{ __("Add") }}
                    </button>
                    <div class="btn-group" id="educational-status-items"></div>
                </div>
            </div>
            <div class="row">
                <div class="col-12 last-certificates mb-3">
                    <div class="last-certificates-items"></div>
                </div>
                <div class="educational-status-list mb-3 mt-2 row mx-0 px-0"></div>
                <div id="scroll-target"></div>
                <form id="form-education" class="d-none form_location_information" autocomplete="off">
                    <div id="education-form" class="col-12">
                        <div class="border rounded-3 p-3 mb-3">
                            <div class="row">
                                <div class="col-12 d-flex align-items-center justify-content-between mb-3">
                                    <a href="javascript:void(0);" onclick="closeEducationForm()"
                                       class="d-flex bg-light p-2 rounded-3"><i class="fe-x"></i></a>
                                    <div class="dropdown">
                                        <i class="fe-more-vertical" type="button" id="dropdownMenuButton"
                                           data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"></i>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                            <button type="button" class="dropdown-item"
                                                    onclick="deleteFromFormEducation()">{{__("Delete")}}</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="row px-0 mx-0">
                                    <div class="col-12 col-xl-4 mb-4">
                                        <label class="form-label">{{ __("Grade") }}</label>
                                        <i class="text-danger">*</i>
                                        <select onchange="educationTypeChange()" class="form-control select2-multiple"
                                                id="education-type" data-width="100%"
                                                data-placeholder="{{__("Choose item")}}">
                                            <option value="">{{__("Choose item")}}</option>
                                            <option value="primary_school">{{ __("primary_school") }}</option>
                                            <option value="first_high_school">{{ __("first_high_school") }}</option>
                                            <option value="type10">{{ __("type10") }}</option>
                                            <option value="type11">{{ __("type11") }}</option>
                                            <option value="type12">{{ __("type12") }}</option>
                                            <option value="diploma">{{ __("diploma") }}</option>
                                            <option value="pre-college">{{ __("pre-college") }}</option>
                                            <option value="associate">{{ __("associate") }}</option>
                                            <option value="bachelor">{{ __("bachelor") }}</option>
                                            <option value="master">{{ __("master") }}</option>
                                            <option value="phd">{{ __("phd") }}</option>
                                            <option value="other_certificates">{{ __("other_certificates") }}</option>
                                            <option value="specialization_course">{{ __("specialization_course") }}</option>
                                        </select>
                                    </div>
                                    <div class="col-12 col-xl-8 mb-4">
                                        <label class="fw-normal" for="phone">{{__("Name of Institution")}}</label>
                                        <input type="text" class="form-control" id="education-name"
                                               name="education-name">
                                    </div>
                                </div>
                                <div class="row px-0 mx-0">
                                    <div class="col-12 col-xl-4 mb-4">
                                        <label class="form-label">{{ __("Document type") }}</label>
                                        <select onchange="" class="form-control select2-multiple"
                                                id="degrees" data-width="100%">
                                        </select>
                                    </div>
                                    <div class="col-12 col-xl-4 mb-4">
                                        <label class="form-label">{{ __("University section") }}</label>
                                        <input type="text" class="form-control" id="university-section"
                                               name="education-address">
                                        </select>
                                    </div>
                                </div>
                                <div class="row px-0 mx-0">
                                    <div class="col-12 col-lg-6 col-xl-4 mb-4">
                                        <label class="fw-normal" for="phone">{{__("Campus name")}}</label>
                                        <input type="text" class="form-control" id="campus-name"
                                               name="education-address">
                                    </div>
                                    <div class="col-12 col-lg-4 mb-4">
                                        <div class="hide-for-education-type">
                                            <label class="fw-normal"
                                                   for="education-field">{{__("Field of Study")}}</label>
                                            <input type="text" class="form-control" id="education-field"
                                                   name="education-field">
                                        </div>
                                    </div>
                                    <div class="col-12 col-lg-4 mb-4">
                                        <div class="hide-for-education-type">
                                            <label class="fw-normal " for="phone">{{__("Average")}}</label>
                                            <input type="number" class="form-control" id="education-average"
                                                   name="education-average">
                                        </div>
                                    </div>
                                </div>
                                <div class="row mx-0 px-0">
                                    <div class="col-12 col-lg-6 col-xl-4">
                                        @component('components.form.select',[
                                            'name'=>'country',
                                            'label'=> 'Country of study',
                                            'class'=>'country_id',
                                            'id'=>'education-country',
                                            'onchange'=> "changeCountry(this)"
                                        ])@endcomponent
                                    </div>
                                    <div class="col-12 col-lg-6 col-xl-4">
                                        @component('components.form.select',[
                                            'name'=>'state',
                                            'label'=> 'Province/state of study',
                                            'class' =>'state_id',
                                            'id'=>'education-state',
                                            'onchange'=> "changeState(this)"
                                        ])@endcomponent
                                    </div>
                                    <div class="col-12 col-lg-6 col-xl-4">
                                        @component('components.form.select',[
                                            'name'=>'city',
                                            'label'=> 'City of study',
                                            'class' =>'city_id',
                                            'id'=>'education-city',
                                        ])@endcomponent
                                    </div>
                                </div>
                                <div class="col-12 mb-4">
                                    <label class="fw-normal" for="phone">{{__("School address")}}</label>
                                    <input type="text" class="form-control" id="education-address"
                                           name="education-address">
                                </div>
                                <div class="row px-0 mx-0">
                                    <div class="col-12 col-lg-4">
                                        <label class="form-label">{{ __("Start date of study") }}
                                            <span class="more-info-text font-11 alert-text-input" id="education-from-date-alert-text"></span>
                                        </label>
                                        <input type="text" class="form-control datepicker date mb-4"
                                               data-provide="datepicker"
                                               name="education-from-date" id="education-from-date"
                                               dir="ltr">
                                    </div>
                                    <div class="col-12 col-lg-4">
                                        <div>
                                            <label class="form-label">{{ __("Graduation date") }} <span class="more-info-text font-11 alert-text-input" id="education-to-date-alert-text"></span></label>
                                            <input type="text" class="form-control datepicker mb-4"
                                                   data-provide="datepicker"
                                                   name="education-to-date" id="education-to-date"
                                                   dir="ltr">
                                        </div>
                                    </div>
                                    <div
                                        class="col-12 col-lg-4 d-flex align-items-center justify-content-center form-switch">
                                        <input type="checkbox" id="is-until-now"
                                               onchange="changeIsUntilNow(this)"
                                               class="form-check-input mb-1 bg-green-color"
                                               style="width: 40px;height:20px;">
                                        <label class="form-check-label" for="final-work-exp-activity">
                                            {{__("Studying")}}
                                        </label>
                                    </div>
                                </div>
                                <div class="col-12 my-2 education-hidden-item d-none">
                                    <div class="d-flex justify-content-between py-2 px-1 align-content-center">
                                        <div class="align-self-end">
                                            <label class="fs-5">{{__('Attached files')}}</label>
                                        </div>
                                        <div>
                                            <div class="dropdown dropdown-menu-end">
                                                <button class="btn btn-light dropdown-toggle" type="button"
                                                        id="work-exp-docButton" data-bs-toggle="dropdown"
                                                        aria-haspopup="true" aria-expanded="false">
                                                    + {{__("Add document")}}</button>
                                                <div class="dropdown-menu align-left-dropdown-menu-document rounded-3"
                                                    id="education-doc"
                                                     onclick="event.stopPropagation()"
                                                     aria-labelledby="education-docButton">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mediaBox education-media" style="margin: 0 3px 0 3px"
                                         id="education-media"></div>
                                </div>
                                <div class="row px-0 mx-0">
                                    <div class="col-12 col-md-6">
                                        <div class="education-reason-reject d-none education-hidden-item">
                                            <label class="fw-normal text-danger" for="address">
                                                <i class="fa fa-exclamation"></i>
                                                {{__("Reason for rejection")}}
                                            </label>
                                            <i class="text-danger">*</i>
                                            <input type="text" class="form-control" id="education-reject-note">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6 d-flex align-items-end justify-content-end gap-2">
                                        <div class="dropdown d-none education-hidden-item">
                                            <button type="button"
                                                    class="btn btn-secondary dropdown-toggle my-1 Education-button-status "
                                                    data-bs-toggle="dropdown">{{ __("Unknown") }}
                                                <i class="mdi mdi-chevron-down"></i>
                                            </button>
                                            <div class="dropdown-menu rounded-3">
                                                <a class="dropdown-item rounded-3 text-warning"
                                                   id="education-status-pending"
                                                   onclick="changeButtonStatusEducation('pending')"
                                                   href="javascript: void(0);">{{ __("Pending") }}</a>
                                                <a class="dropdown-item rounded-3 text-success"
                                                   id="education-status-accepted"
                                                   onclick="changeButtonStatusEducation('accepted')"
                                                   href="javascript: void(0);">{{ __("Accepted") }}</a>
                                                <a class="dropdown-item rounded-3 text-danger"
                                                   id="education-status-rejected"
                                                   onclick="changeButtonStatusEducation('rejected')"
                                                   href="javascript: void(0);">{{ __("Rejected") }}</a>
                                            </div>
                                        </div>
                                        <div class="d-inline-block pb-1">
                                            <button type="button" onclick="saveEducationForm()"
                                                    class="btn btn-primary waves-effect waves-light text-nowrap">{{__('Save changes')}}</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </script>
    <script>
        // ----------------------------
        // --------Educational---------
        // ----------------------------
        let educationButtonStatus = "";
        let educationMode = "";
        let educationID = 0;
        let educationMediaId = 0;

        function changeUserEducationLast(object){
            changeUserStatus('education_last_certificate',$(object).val(),'Educational')
        }
        function getEducationalStatusData() {
            loading(1);
            let Url = '/api/panel/v1/user/' + UserId + '/educations';
            let listItem = '';
            ajaxSender(Url, 'get', 'get', '', function (res) {
                let data = res.data;
                let educationStatus = res.data.education_status;
                let educationStatusList = res.data.status;
                let ele = '';
                $.each(data.educations, function (key, value) {
                    let doc = "";
                    if(value?.medias){

                        // definde this function in /user/edit/identity-information/section.blade.php
                        // for note history
                        addToGlobalUserMedia(value.medias);

                        value?.medias?.forEach((ele)=> {
                            doc += `<div class="text-white fw-light ${
                                ele.status === "accepted"
                                    ? "bg-success"
                                    : ele.status === "rejected"
                                        ? "bg-danger"
                                        : ele.status === "pending"
                                            ? "bg-warning"
                                            : ele.status === "accepted_send_translation"
                                                ? "bg-info"
                                                : "bg-secondary"
                            } px-1 rounded-pill">${ele.full_name}</div>`
                        })
                    }
                    listItem += `
                     <div class="mb-2 cursor-pointer" onclick="editEducation(${value.id});window.scrollTo(0, $('#form-education').offset().top - 140)">
                        <div class="border d-flex flex-column justify-content-between rounded-3 p-3 bg-light shadow-hover education-box-${value.id}" style="min-height:143px">
                            <div class="mb-2 d-flex align-items-center justify-content-between">
                                <div class="fw-semibold text-dark my-0 py-1 text-truncate w-100 text-nowrap d-flex gap-1 align-items-center" style="font-size:18px">
                                    <div>${value.type.label}</div>
                                    <div>${value.name ? '-' : ''}</div>
                                    <div class="fw-normal fs-5">${value.name ? value.name : ''}</div>
                                    <div>${value.field ? '-' : ''}</div>
                                    <div class="fw-normal fs-5">${value.field ? value.field : ''}</div>
                                </div>
                                <div style="text-align:left">
                                    ${
                                        value.status == "pending" ? "<span class='text-warning fw-semibold bg-white px-1 text-nowrap rounded-pill text-nowrap' style='font-size:12px'>{{__('Pending')}}</span>"
                                            : value.status == "accepted" ? "<span class='text-success fw-semibold bg-white px-1 text-nowrap rounded-pill text-nowrap' style='font-size:12px'>{{__('Accepted')}}</span>"
                                                : value.status == "rejected" ? "<span class='text-danger fw-semibold bg-white px-1 text-nowrap rounded-pill text-nowrap' style='font-size:12px'>{{__('Rejected')}}</span>" : ""
                                    }
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-end">
                                <div class="d-flex align-items-start flex-wrap justify-content-start" style="gap: 20px 30px; min-height:40px">
                                    <div>
                                        <div class="text-muted text-nowrap" style="font-size:12px">{{__("Province/state")}}</div>
                                        <div class="text-dark text-nowrap" style="font-size:16px">${value.state?.full_name || ''}</div>
                                    </div>
                                    <div>
                                        <div class="text-muted text-nowrap" style="font-size:12px">{{__("City")}}</div>
                                        <div class="text-dark text-nowrap" style="font-size:16px">${value.city?.full_name || ''}</div>
                                    </div>
                                    <div>
                                        <div class="text-muted text-nowrap" style="font-size:12px">{{__("Document type")}}</div>
                                        <div class="text-dark text-nowrap" style="font-size:16px">
                                            ${value.degree_type ? value.degree_type.label : ''}
                                        </div>
                                    </div>
                                      <div>
                                        <div class="text-muted text-nowrap" style="font-size:12px">{{__("Average")}}</div>
                                        <div class="text-dark text-nowrap" style="font-size:16px">
                                            ${value.average}
                                        </div>
                                    </div>
                                    <div>
                                        <div class="text-muted text-nowrap" style="font-size:12px">{{__("Start date")}}</div>
                                        <div class="text-dark text-nowrap" style="font-size:16px">${value.from_date || ''}</div>
                                        <div class="d-block text-center text-nowrap text-muted" style="font-size:13px">${value.from_date_jalali || ''}</div>
                                    </div>
                                    <div>
                                        <div class="text-muted text-nowrap" style="font-size:12px">{{__("End date")}}</div>
                                        <div class="text-dark text-nowrap" style="font-size:16px">${value.is_until_now ? "{{__("Busy with activity")}}" : value.to_date || ''}</div>
                                        <div class="d-block text-center text-nowrap text-muted" style="font-size:13px">${value.is_until_now ? "" : value.to_date_jalali || ''}</div>
                                    </div>

                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-end mt-2">
                               <div>
                                    ${doc && (`<div class="d-flex gap-1 flex-wrap">${doc}</div>`)}
                               </div>
                               <div class="d-flex gap-1 align-items-center">
                                   <div><img src="/assets/images/icon/pen.svg"></div><div class="d-flex"></div>
                                   <div class="dropdown">
                                        <i class="fe-more-vertical p-1" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown"
                                           aria-haspopup="true" onclick="event.stopPropagation()" aria-expanded="false">
                                        </i>
                                       <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                           <button type="button" class="dropdown-item" onclick="deleteFromListEducation(${value.id})">
                                                {{__("Delete")}}
                                           </button>
                                       </div>
                                   </div>
                               </div>
                             </div>
                         </div>
                     </div>`

                });
                $('.educational-status-list').html(listItem);
                $('.last-certificates-items').html(generateCertificates(data.certificates, data.education_last_certificate))
                switch (educationStatus) {
                    case "accepted":
                        ele += `
                                <button type="button" class="btn btn-soft-success dropdown-toggle my-1" data-bs-toggle="dropdown">
                                    {{ __("Accepted") }}
                        <i class="mdi mdi-chevron-down"></i>
                    </button>
                    <div class="dropdown-menu rounded-3">`
                        break;
                    case "pending":
                        ele += `
                                <button type="button" class="btn btn-soft-warning dropdown-toggle my-1" data-bs-toggle="dropdown">
                                    {{ __("Pending") }}
                        <i class="mdi mdi-chevron-down"></i>
                   </button>
                   <div class="dropdown-menu rounded-3">`
                        break;
                    case "rejected":
                        ele += `
                                <button type="button" class="btn btn-soft-danger dropdown-toggle my-1" data-bs-toggle="dropdown">
                                    {{ __("Rejected") }}
                        <i class="mdi mdi-chevron-down"></i>
                    </button>
                    <div class="dropdown-menu rounded-3">`
                        break;
                    case "more_docs":
                        ele += `
                                <button type="button" class="btn btn-soft-info dropdown-toggle my-1" data-bs-toggle="dropdown">
                                    {{ __("more_docs") }}
                        <i class="mdi mdi-chevron-down"></i>
                    </button>
                    <div class="dropdown-menu rounded-3">`
                        break;
                    case "not_send":
                        ele += `
                                <button type="button" class="btn btn-soft-secondary dropdown-toggle my-1" data-bs-toggle="dropdown">
                                    {{ __("not_send") }}
                        <i class="mdi mdi-chevron-down"></i>
                    </button>
                    <div class="dropdown-menu rounded-3">`
                        break;
                    default:
                        ele += `
                                <button type="button" class="btn btn-soft-secondary dropdown-toggle my-1" data-bs-toggle="dropdown">
                                    {{ __("not_send") }}
                        <i class="mdi mdi-chevron-down"></i>
                    </button>
                    <div class="dropdown-menu rounded-3">`
                        break;
                }
                educationStatusList.forEach(function (item) {
                    if (item == "pending") {
                        ele += `<a class="dropdown-item rounded-3 text-warning"
                                 onclick="changeUserStatus('education_status','pending' ,'Educational' )"
                                 href="javascript: void(0);">
                            {{ __("Pending") }}
                        </a>`
                    } else if (item == "accepted") {
                        ele += `<a class="dropdown-item rounded-3 text-success"
                                 onclick="changeUserStatus('education_status','accepted' ,'Educational' )"
                                 href="javascript: void(0);">
                            {{ __("Accepted") }}
                        </a>`
                    } else if (item == "more_docs") {
                        ele += `<a class="dropdown-item rounded-3 text-info"
                                onclick="changeUserStatus('education_status','more_docs' ,'Educational' )"
                                href="javascript: void(0);">
                            {{ __("more_docs") }}
                        </a>`
                    } else if (item == "rejected") {
                        ele += `<a class="dropdown-item rounded-3 text-danger"
                                onclick="changeUserStatus('education_status','rejected' ,'Educational' )"
                                href="javascript: void(0);">
                            {{ __("Rejected") }}
                        </a>`
                    }
                })
                ele += `</div>`
                $("#educational-status-items").html(ele);
                if (res.data.is_education_force) {
                    $('#is_education_force').removeClass('d-none');
                    $('#is_education_force_check').prop('checked', true);
                } else {
                    $('#is_education_force').addClass('d-none');
                    $('#is_education_force_check').prop('checked', false);
                }
                loading(-1);
                reloadXEditable();
                reloadSelect2();
            })

            function generateCertificates(data, selected) {

                let item = '<div class="d-flex gap-2 align-content-center align-items-center">'
                 item += '<label class="form-label fw-bold">{{ __("Last educational certificate") }}</label>';
                {{--item += '<div class="border rounded-3 p-2 d-flex flex-wrap mx-0">'--}}
                {{--if (data.length > 0) {--}}
                {{--    $.each(data, function (key, value) {--}}
                {{--        item += generateCertificatesItem(value, selected);--}}
                {{--    })--}}
                {{--} else {--}}
                {{--    item += emptyList('{{ __("Empty") }}');--}}
                {{--}--}}
                {{--item += '</div></div>';--}}

                if (data.length > 0) {
                    item += `<select class="form-control select2 w-50" name="changeUserEducationLast" id="changeUserEducationLast" onchange="changeUserEducationLast(this)">`;
                    $.each(data, function (key, value) {
                        item += `<option value="${value}" ${value==selected?"selected":""}>`;
                        if (value === 'dont_have') item += "{{ __("dont_have") }}";
                        if (value === 'primary_school') item += "{{ __("primary_school") }}";
                        if (value === 'first_high_school') item += "{{ __("first_high_school") }}";
                        if (value === 'type10') item += "{{ __("type10") }}";
                        if (value === 'type11') item += "{{ __("type11") }}";
                        if (value === 'type12') item += "{{ __("type12") }}";
                        if (value === 'diploma') item += "{{ __("diploma") }}";
                        if (value === 'pre-college') item += "{{ __("pre-college") }}";
                        if (value === 'associate') item += "{{ __("associate") }}";
                        if (value === 'bachelor') item += "{{ __("bachelor") }}";
                        if (value === 'master') item += "{{ __("master") }}";
                        if (value === 'phd') item += "{{ __("phd") }}";
                        if (value === 'other_certificates') item += "{{ __("other_certificates") }}";
                        if (value === 'specialization_course') item += "{{ __("specialization_course") }}";
                        item += `</option>`;
                        // item += generateCertificatesItem(value, selected);
                    })
                    item += `</select>`;
                } else {
                    item += emptyList('{{ __("Empty") }}');
                }
                item += '</div>';
                return item;

                function generateCertificatesItem(value, selected) {
                    let item = '';
                    let onclick = "changeUserStatus('education_last_certificate','" + value + "','Educational')";
                    item += '<div class="form-check form-check-inline flex-1 d-flex align-items-center text-nowrap mx-0">';
                    item += '<input class="form-check-input" style="margin:0 4px" onchange=' + onclick + ' type="radio"  name="certificates" id="' + value + '"' + (value == selected ? "checked=checked" : "") + '>';
                    item += '<label class="form-check-label m-0 p-0" for="' + value + '">';
                    if (value === 'dont_have') item += "{{ __("dont_have") }}";
                    if (value === 'primary_school') item += "{{ __("primary_school") }}";
                    if (value === 'first_high_school') item += "{{ __("first_high_school") }}";
                    if (value === 'type10') item += "{{ __("type10") }}";
                    if (value === 'type11') item += "{{ __("type11") }}";
                    if (value === 'type12') item += "{{ __("type12") }}";
                    if (value === 'diploma') item += "{{ __("diploma") }}";
                    if (value === 'pre-college') item += "{{ __("pre-college") }}";
                    if (value === 'associate') item += "{{ __("associate") }}";
                    if (value === 'bachelor') item += "{{ __("bachelor") }}";
                    if (value === 'master') item += "{{ __("master") }}";
                    if (value === 'phd') item += "{{ __("phd") }}";
                    if (value === 'other_certificates') item += "{{ __("other_certificates") }}";
                    if (value === 'specialization_course') item += "{{ __("specialization_course") }}";
                    item += '</label>';
                    item += '</div>';
                    return item;
                }
            }
        }

        function openEducationForm() {
            educationMode = "ADD";
            resetEducationForm();
            let Url = '/api/panel/v1/user/' + UserId + '/educations';
            ajaxSender(Url, 'get', 'get', '', function (res) {
                let degree = '<option value="">{{__("Choose item")}}</option>';
                res.data.degrees.forEach((item) => {
                    degree += `<option value="${item.key}">${item.label}</option>`
                })
                $("#degrees").html(degree).select2()
            })
            $("#form-education").find('.education-hidden-item').addClass('d-none');
            $(".educational-status-list").find("[class*=education-box-]").removeClass('shadow border-dark');
            $("#form-education").removeClass('d-none');
            $("#form-education").find('.alert-text-input').text('');
            runLocationChanges();
        }

        function closeEducationForm() {
            $(".educational-status-list").find("[class*=education-box-]").removeClass('shadow border-dark');
            $("#form-education").addClass('d-none');
        }

        function deleteFromFormEducation() {
            event.stopPropagation();
            if (educationMode === "ADD") {
                $("#form-education").addClass('d-none');
                return;
            }
            $('#education-del-modal').modal('show');
        }

        function resetEducationForm() {
            $('#education-country').val("").change();
            $('#education-state').html("")
            $('#education-city').html("");
            $('#education-type').val("").change();
            $("form#form-education")[0].reset();
        }

        function changeButtonStatusEducation(status) {
            if (status == "accepted") {
                $("#form-education").find('.Education-button-status').removeClass('btn-secondary');
                $("#form-education").find('.Education-button-status').removeClass('btn-soft-warning');
                $("#form-education").find('.Education-button-status').removeClass('btn-soft-danger');
                $("#form-education").find('.Education-button-status').addClass('btn-soft-success');
                $("#form-education").find('.education-reason-reject').addClass('d-none');
                $("#form-education").find('#education-reject-note').val('');
                $("#form-education").find('.Education-button-status').html(`
                {{ __("Accepted") }}
                <i class="mdi mdi-chevron-down"></i>`)
                educationButtonStatus = "accepted";
            } else if (status == "rejected") {
                $("#form-education").find('.Education-button-status').removeClass('btn-secondary');
                $("#form-education").find('.Education-button-status').removeClass('btn-soft-warning');
                $("#form-education").find('.Education-button-status').removeClass('btn-soft-success');
                $("#form-education").find('.Education-button-status').addClass('btn-soft-danger');
                $("#form-education").find('.education-reason-reject').removeClass('d-none');
                $("#form-education").find('.Education-button-status').html(`
                {{ __("Rejected") }}
                <i class="mdi mdi-chevron-down"></i>`)
                educationButtonStatus = "rejected";
            } else if (status == "pending") {
                $("#form-education").find('.Education-button-status').removeClass('btn-secondary');
                $("#form-education").find('.Education-button-status').removeClass('btn-soft-success');
                $("#form-education").find('.Education-button-status').removeClass('btn-soft-danger');
                $("#form-education").find('.Education-button-status').addClass('btn-soft-warning');
                $("#form-education").find('.education-reason-reject').addClass('d-none');
                $("#form-education").find('#education-reject-note').val('');
                $("#form-education").find('.Education-button-status').html(`
                {{ __("Pending") }}
                <i class="mdi mdi-chevron-down"></i>`)
                educationButtonStatus = "pending";
            } else {
                $("#form-education").find('.education-reason-reject').addClass('d-none');
                $("#form-education").find('#education-reject-note').val('');
            }
        }

        function saveEducationForm() {
            loading(1);
            let Url = '';
            if (educationMode === "UPDATE") {
                Url = '/api/panel/v1/user/' + UserId + '/educations/' + educationID
            } else if (educationMode === "ADD") {
                Url = '/api/panel/v1/user/' + UserId + '/educations';
            }
            let data = new FormData;
            data.append("type", $("#form-education").find('#education-type').val());
            data.append("name", $("#form-education").find('#education-name').val());
            if ($("#form-education").find('#education-country').val()) {
                data.append("country_id", $("#form-education").find('#education-country').val());
            } else {
                data.append("country_id", '');
            }
            if ($("#form-education").find('#education-state').val()) {
                data.append("state_id", $("#form-education").find('#education-state').val());
            } else {
                data.append("state_id", '');
            }
            if ($("#form-education").find('#education-city').val()) {
                data.append("city_id", $("#form-education").find('#education-city').val());
            } else {
                data.append("city_id", '');
            }
            data.append("address", $("#form-education").find('#education-address').val());
            data.append("degree_type", $("#form-education").find('#degrees').val());
            data.append("university_section", $("#form-education").find('#university-section').val());
            data.append("from_date", $("#form-education").find('#education-from-date').val());
            data.append("to_date", $("#form-education").find('#education-to-date').val());
            data.append("campus_name", $("#form-education").find('#campus-name').val());
            if ($("#is-until-now").is(':checked')) {
                data.append("is_until_now", 1);
            } else {
                data.append("is_until_now", 0);
            }

            if (($("#form-education").find('#education-type').val() === "primary_school") || ($("#form-education").find('#education-type').val() === "first_high_school")) {
            } else {
                data.append("average", $("#form-education").find('#education-average').val());
                data.append("field", $("#form-education").find('#education-field').val());
            }
            data.append('_token', '{{ csrf_token() }}');
            if (educationMode === "UPDATE") {
                data.append("_method", "PUT");
                data.append("status", educationButtonStatus);
                data.append("reject_note", $("#form-education").find('#education-reject-note').val());
            }
            $.ajax({
                url: Url,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    closeEducationForm();
                    getEducationalStatusData();
                    loading(-1);
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        loading(-1);
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function educationTypeChange() {
            if ($('#education-type').val() === "primary_school" || $('#education-type').val() === "first_high_school") {
                $(".hide-for-education-type input").attr('disabled','disabled');
                $(".hide-for-education-type input").val('');
            } else {
                $(".hide-for-education-type input").removeAttr('disabled');
            }
        }

        function editEducation(id) {
            loading(1);
            educationMode = "UPDATE";
            educationID = id;
            $(".educational-status-list").find("[class*=education-box-]").removeClass('shadow border-dark');
            $(".educational-status-list").find(`.education-box-${id}`).addClass('shadow border-dark');
            $("#form-education").removeClass('d-none');
            $("#form-education").find('.education-hidden-item').removeClass('d-none');
            changeButtonStatusEducation();
            let Url = '/api/panel/v1/user/' + UserId + '/educations';
            ajaxSender(Url, 'get', 'get', '', function (res) {
                let degree = '<option value="">{{__("Choose item")}}</option>';
                res.data.degrees.forEach((item) => {
                    degree += `<option value="${item.key}">${item.label}</option>`
                })
                $("#degrees").html(degree).select2();
                res.data.educations.forEach(function (item) {
                    if (item.id == id) {
                        changeButtonStatusEducation();
                        $("#form-education").find('#education-type').val(item.type.key).change();
                        $("#form-education").find('#education-name').val(item.name);
                        $("#form-education").find('#education-average').val(item.average);
                        $("#form-education").find('#education-field').val(item.field);
                        $("#form-education").find('#campus-name').val(item.campus_name);
                        $("#form-education").find('#university-section').val(item.university_section);
                        runLocationChanges(item.country?.id, item.state?.id, item.city?.id, $("#form-education").find('#education-country'), $("#form-education").find('#education-state'), $("#form-education").find('#education-city'));
                        $("#form-education").find('#education-address').val(item.address);
                        $("#form-education").find('#education-from-date').val(item.from_date);
                        $("#form-education").find('#education-from-date-alert-text').text(item.from_date_jalali);
                        $("#form-education").find('#education-to-date').val(item.to_date);
                        $("#form-education").find('#education-to-date-alert-text').text(item.to_date_jalali);
                        $("#form-education").find('#degrees').val(item.degree_type?.key).change();
                        if (item.is_until_now) {
                            $("#form-education").find('#is-until-now').attr('checked', 'checked');
                        } else {
                            $("#form-education").find('#is-until-now').removeAttr('checked');
                        }
                        $("#form-education").find('#education-reject-note').val(item.reject_note);
                        if (item.status === "pending") {
                            $("#form-education").find('#education-status-pending').trigger('click');
                        } else if (item.status === "accepted") {
                            $("#form-education").find('#education-status-accepted').trigger('click');
                        } else if (item.status === "rejected") {
                            $("#form-education").find('#education-status-rejected').trigger('click');
                        }
                        $("#education-media").html(generateEducationMedia(item.medias,res.data.user));
                    }
                })
                loading(-1);
            })
            loading(1);
            let docUrl = '/api/panel/v1/categories?category=education&with_documents=1';
            ajaxSender(docUrl, 'get', 'get', '', function (res) {
                let row = `<div class='mb-2 mx-1 mt-1' style="width:calc(100% - 10px);overflow:auto">
                    <input onclick='this.select()'
                    onkeyup='filterItemEducation(this)'
                    style="font-size: 13px !important;padding:7px 10px !important";
                    class='form-control form-control-sm p-1 w-100 bg-light rounded-3 ${document.dir === "rtl" ? "rtl" : "ltr"}'
                    placeholder='{{__("Search in list")}}...' type='text'>
                    </input>
                </div>`;
                row += '<div style="height: 300px;width:500px;overflow: auto">';
                if (res.data.length === 0) {
                    row = "<div class='text-center py-2'>{{__("Nothing found")}}</div>";
                } else {
                    res.data.forEach(function (item,index) {
                        let sub ="";
                        item.documents && item.documents?.forEach(function (subEle){
                            sub+= `
                                <a onclick="selectEducationDocument(${subEle.id})" href="javascript: void(0);" class="dropdown-item rounded-2 mb-1" >
                                    ${subEle.name}
                                </a>
                            `
                        })
                        row += `  <div id="accordion">
                                    <div class="dropdown-item-education">
                                      <div>
                                        <div class="dropdown-item rounded-2 justify-content-between cursor-pointer fw-bold bg-light mb-1" style="display: flex;padding: 15px !important;" data-bs-toggle="collapse" href="#education${index}">
                                            <div>
                                                ${item.name}
                                            </div>
                                            <div>
                                                <i class="fa fa-caret-down"></i>
                                            </div>
                                        </div>
                                      </div>
                                      <div class="px-2 collapse" id="education${index}" data-bs-parent="#accordion">
                                        ${sub}
                                      </div>
                                    </div>`
                    })
                }
                row += '</div>';
                $("#education-doc").html(row);
                loading(-1);
            })
        }

        function filterItemEducation(object) {
            let value = $(object).val().toLowerCase();
            $(".dropdown-item-education").filter(function () {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        }

        function generateEducationMedia(data,mainData) {
            let mediaStatus = ['pending', 'accepted', 'rejected','accepted_send_translation']
            let row = '<div class="col-12 mb-3">';
            row += '<table class="table table-centered mb-0">';
            row += '<thead><tr><th>{{ __("File name") }}</th><th class="text-start">{{ __("Action") }}</th></tr></thead>';
            row += '<tbody>';
            if (data.length === 0) {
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
                            row += '<a class="dropdown-item rounded-3 text-warning" onClick="changeMediaStatus(this)" data-category="education" data-row-id="' + educationID + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Pending") }}</a>';
                        }
                        if (value2 == "accepted") {
                            row += '<a class="dropdown-item rounded-3 text-success" onClick="changeMediaStatus(this)" data-category="education" data-row-id="' + educationID + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Accepted") }}</a>';
                        }
                        if (value2 == "rejected") {
                            row += '<a class="dropdown-item rounded-3 text-danger" onClick="changeMediaStatus(this);showHistory('+v.id+')" data-category="education" data-row-id="' + educationID + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Rejected") }}</a>';
                        }
                        if (value2 == "accepted_send_translation") {
                            row += '<a class="dropdown-item rounded-3 text-info" onClick="changeMediaStatus(this);showHistory(' + v.id + ')" data-category="education" data-row-id="' + educationID + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Accepted and send to translation") }}</a>';
                        }
                    })
                    row += '</div>';
                    row += '</div>';

                    //end status
                    row += '<div class="d-flex align-items-center justify-content-start reject_note ' + (v.reject_note == null ? "d-none" : "") + '">';
                    {{--row += '<a href="javascript:void(0)" class="m-2 editable editable-click editable-unsaved media-file-editable me-auto" style="background-color: rgba(0, 0, 0, 0);min-height:15px;font-size:14px;color:red;font-weight:300;border-bottom-color:red !important" data-type="text" data-pk="1"  data-category="education" data-row-id="' + educationID + '" data-user-id="' + UserId + '" data-status="rejected" data-media-id="' + v.id + '" data-emptytext="{{ __("Click to enter the text (reason for rejection)") }}" data-title="{{ __('Reject note') }}">' + (v.reject_note != null ? v.reject_note : "") + '</a>';--}}
                    row+=`<div class="text-danger">${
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
                    row += '<input onchange="mediaUpload(this)" data-icon="true" data-category="education" data-row-id="' + educationID + '" data-user-id="' + UserId + '" data-status="pending" data-media-id="' + v.id + '" type="file" id="file_' + v.id + '" name="file_' + v.id + '" class="form-control border d-none" style="width: 110px;">';
                    row += '</label>'
                    row += `<i class="mdi mdi-trash-can-outline text-danger fs-3 cursor-pointer" onclick="openDelMediaEducationModal(${v.id})"></i>`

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

        function deleteMediaEducation() {
            loading(1);
            let url = "/api/panel/v1/user/" + UserId + "/user-medias/" + mediaId;
            let data = new FormData;
            data.append('_token', '{{ csrf_token() }}');
            data.append('_method', "DELETE");
            $.ajax({
                url: url,
                type: 'delete',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    getEducationalStatusData();
                    editEducation(educationID);
                    $('#education-del-media-modal').modal('hide');
                    loading(-1);
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        $('#education-del-media-modal').modal('hide');
                        loading(-1);
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function openDelMediaEducationModal(id) {
            mediaId = id;
            $('#education-del-media-modal').modal('show');
        }

        function selectEducationDocument(id) {
            loading(1);
            let Url = '/api/panel/v1/user/' + UserId + '/user-medias';
            let data = new FormData;
            data.append('category', 'education');
            data.append('mediaable_id', educationID);
            data.append('document_id', id)
            $.ajax({
                url: Url,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    getEducationalStatusData();
                    editEducation(educationID);
                    loading(-1);
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        loading(-1);
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function deleteEducation() {
            loading(1);
            let url = "/api/panel/v1/user/" + UserId + "/educations/" + educationID
            let data = new FormData;
            data.append('_token', '{{ csrf_token() }}');
            data.append('_method', "DELETE");
            $.ajax({
                url: url,
                type: 'delete',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    $('#education-del-modal').modal('hide');
                    $("#form-education").addClass('d-none');
                    getEducationalStatusData();
                    loading(-1);
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        $('#work-del-modal').modal('hide');
                        loading(-1);
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function deleteFromListEducation(id) {
            event.stopPropagation();
            educationID = id
            $('#education-del-modal').modal('show');
        }

        function educationForceChange(object) {
            loading(1);
            let Url = '{{ url('/') }}/api/panel/v1/user/' + UserId;
            let fd = new FormData();
            fd.append('_method', "PATCH");
            fd.append('_token', '{{ csrf_token() }}');
            fd.append('is_education_force', ($(object).is(':checked') ? 1 : 0));
            $.ajax({
                url: Url,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    getEducationalStatusData();
                    loading(-1);
                    flash('{{__("update successfully")}}', 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        loading(-1);
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function changeIsUntilNow(element) {
            if ($(element).is(':checked')) {
                $('#education-to-date').attr('disabled','disabled');
                $('#education-to-date').val('');
            } else {
                $('#education-to-date').removeAttr('disabled');
            }
        }

    </script>
@endpush
