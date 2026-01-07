@include('panel.user.edit.language-certificates.addLanguageModal')

@push('js')
    <script type="text/template" id="language-status">

        <div class="modal fade" id="lang-del-media-modal" role="dialog"
             aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h5 class="modal-title" id="exampleModalLabel">{{__("Delete")}}</h5>
                    </div>
                    <div class="modal-body">{{__("Are you sure?")}}</div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-dark"
                                onclick="$('#lang-del-media-modal').modal('hide')"
                                data-dismiss="modal">{{__("Close")}}</button>
                        <button type="button" class="btn btn-danger"
                                onclick="deleteMediaLang()">{{__("Yes")}}</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="lang-del-modal" role="dialog" aria-labelledby="exampleModalLabel"
             aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h5 class="modal-title" id="exampleModalLabel">{{__("Delete")}}</h5>
                    </div>
                    <div class="modal-body">{{__("Are you sure?")}}</div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-dark"
                                onclick="$('#lang-del-modal').modal('hide')"
                                data-dismiss="modal">{{__("Close")}}</button>
                        <button type="button" class="btn btn-danger " onclick="deleteLang()">{{__("Yes")}}</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="tab-pane language-status show active">
            <div class="d-flex align-items-center justify-content-between pt-3 pb-4">
                <div class="d-flex align-items-center gap-1">
                    <h3 class="fw-bold flex-fill">
                        {{ __("Languages status") }}
                    </h3>
                    <div class="form-check me-3 form-switch">
                        <label class="form-check-label m-0 mx-1" for="is-lang-certificate-force-check">
                            {{ __("Be mandatory") }}
                        </label>
                        <input onchange="languageCertificateForceChange(this)" type="checkbox"
                               name="is-lang-certificate-force-check" style="width: 40px;height:20px"
                               class="form-check-input bg-green-color"
                               id="is-lang-certificate-force-check">
                    </div>
                </div>
                <div class="d-flex align-items-center gap-1">
                    <button class="btn btn-primary" onclick="openLangForm()">
                        <i class="fe-plus"></i>
                        {{ __("Add") }}
                    </button>
                    <div class="btn-group" id="lang-status-items"></div>
                </div>
            </div>
            <div class="row mb-3 mt-2 row px-0" id="lang-certification-status-list"></div>
        </div>
        <div class="row">
            <form id="form-lang" class="d-none" autocomplete="off">
                <div class="col-12">
                    <div class="border rounded-3 p-3 mb-3">
                        <div class="col-12 d-flex align-items-center justify-content-between mb-3">
                            <a href="javascript:void(0);" onclick="closeLangForm()"
                               class="d-flex bg-light p-2 rounded-3"><i class="fe-x"></i></a>
                            <div class="dropdown">
                                <i class="fe-more-vertical" type="button" id="dropdownMenuButton"
                                   data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"></i>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                    <button type="button" class="dropdown-item"
                                            onclick="deleteFromFormLang()">{{__("Delete")}}</button>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 col-md-2 mb-4">
                                <label class="form-label" for="lang-type">{{ __("Choose document type") }}</label>
                                <i class="text-danger">*</i>
                                <select class="form-control select2" id="lang-type"
                                        onchange="chaneOrderLang(this)"></select>
                            </div>
                            <div class="col-12 col-md-2 mb-4">
                                <label class="form-label" for="lang-status">{{ __("Document status") }}</label>
                                <select onchange="changeLangStatus(this)" class="form-control select2"
                                        id="lang-status" data-width="100%">
                                    <option value="" disabled>{{__("Choose")}}</option>
                                    <option value="0">{{__("Accredited degree")}}</option>
                                    <option value="1">{{ __("Getting a degree") }}</option>
                                    <option value="2">{{ __("Expired certificate") }}</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-3 mb-4 receiving-lang d-none">
                                <label
                                    class="form-label">{{ __("Estimated time to receive in the future") }}</label>
                                <select class="form-control select2-multiple" id="lang-date-receive"
                                        data-width="100%">
                                    <option value="">{{__("Choose item")}}</option>
                                    <option value="1">{{ __("1 month later") }}</option>
                                    <option value="2">{{ __("2 months later") }}</option>
                                    <option value="3">{{ __("3 months later") }}</option>
                                    <option value="4">{{ __("4 months later") }}</option>
                                    <option value="5">{{ __("5 months later") }}</option>
                                    <option value="6">{{ __("6 months later") }}</option>
                                    <option value="7">{{ __("7 months later") }}</option>
                                    <option value="8">{{ __("8 months later") }}</option>
                                    <option value="9">{{ __("9 months later") }}</option>
                                    <option value="10">{{ __("10 months later") }}</option>
                                    <option value="11">{{ __("11 months later") }}</option>
                                    <option value="12">{{ __("12 months later") }}</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-3 mb-4 receiving-lang d-none">
                                <label
                                    class="form-label">{{ __("Estimated time to receive in the future") }}<span class="more-info-text font-11 alert-text-input" id="lang-get-certificate-at-2-alert-text"></span></label>
                                <input type="text" disabled class="form-control datepicker date"
                                       data-provide="datepicker"
                                       name="lang-get-certificate-at-2" id="lang-get-certificate-at-2"
                                       dir="ltr">
                            </div>
                            <div class="col-12 col-md-2 mb-4 receiving-lang d-none">
                                <label class="fw-normal" for="lang-overall">{{__("Overall")}}</label>
                                <input type="number" class="form-control" id="lang-overall-estimate"
                                       name="lang-overall-estimate">
                            </div>
                            <div class="col-12 col-md-2 mb-4 active-lang d-none">
                                <label
                                    class="form-label">{{ __("Test reference number") }}</label>
                                <input type="text" class="form-control"
                                       name="exam-reference-number" id="exam-reference-number">
                            </div>
                            <div class="col-12 col-md-3 active-lang d-none">
                                <label class="form-label">{{ __("Date of obtaining degree") }}<span class="more-info-text font-11 alert-text-input" id="lang-get-certificate-at-1-alert-text"></span></label>
                                <input type="text" class="form-control datepicker date mb-4"
                                       data-provide="datepicker"
                                       name="lang-get-certificate-at-1" id="lang-get-certificate-at-1"
                                       dir="ltr">
                            </div>
                            <div class="col-12 col-md-3 active-lang d-none">
                                <label class="form-label">
                                    {{ __("Certificate expiration date") }}
                                    <span class="more-info-text font-11 alert-text-input" id="lang-certificate-expired-at-alert-text"></span>
                                </label>
                                <input type="text" class="form-control datepicker date mb-4"
                                       data-provide="datepicker"
                                       name="lang-certificate-expired-at" id="lang-certificate-expired-at"
                                       dir="ltr">
                            </div>
                        </div>
                        <div dir="ltr" class="row m-0 mb-3 my-1 p-0 pt-2 pb-3 bg-light rounded-3 active-lang d-none">
                            <div class="col-12 col-md-2 overall-order" dir="ltr">
                                <label class="fw-normal" for="phone">{{__("Overall")}}</label>
                                <input type="number" class="form-control" id="lang-overall" name="lang-overall">
                            </div>
                            <div class="col-12 col-md-2 writing-order " dir="ltr">
                                <label class="fw-normal" for="phone">{{__("Writing")}}</label>
                                <input type="number" class="form-control" id="lang-writing" name="lang-writing">
                            </div>
                            <div class="col-12 col-md-2 reading-order" dir="ltr">
                                <label class="fw-normal" for="phone">{{__("Reading")}}</label>
                                <input type="number" class="form-control" id="lang-reading" name="lang-reading">
                            </div>
                            <div class="col-12 col-md-2 speaking-order" dir="ltr">
                                <label class="fw-normal" for="phone">{{__("Speaking")}}</label>
                                <input type="number" class="form-control" id="lang-speaking"
                                       name="lang-speaking">
                            </div>
                            <div class="col-12 col-md-2 listening-order" dir="ltr">
                                <label class="fw-normal" for="phone">{{__("Listening")}}</label>
                                <input type="number" class="form-control" id="lang-listening"
                                       name="lang-listening">
                            </div>
                        </div>

                        <div class="col-12 my-2 mb-4 d-none lang-edit-show">
                            <div class="d-flex justify-content-between py-2 px-1 align-content-center">
                                <div class="align-self-end">
                                    <label class="fs-5">{{__('Attached files')}}</label>
                                </div>
                                <div>
                                    <div class="dropdown dropdown-menu-end">
                                        <button class="btn btn-light dropdown-toggle" type="button"
                                                data-bs-toggle="dropdown"
                                                aria-haspopup="true" aria-expanded="false">
                                            + {{__("Add document")}}</button>
                                        <div class="dropdown-menu align-left-dropdown-menu-document rounded-3"
                                            id="lang-doc"
                                             onclick="event.stopPropagation()"
                                             aria-labelledby="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mediaBox lang-media" style="margin: 0 3px 0 3px" id="lang-media"></div>
                        </div>
                        <div class="row px-0 mx-0">
                            <div class="col-12">
                                <div class="lang-edit-show d-none lang-reason-reject">
                                    <label class="fw-normal text-danger" for="">
                                        <i class="fa fa-exclamation"></i>
                                        {{__("Reason for rejection")}}
                                    </label>
                                    <i class="text-danger">*</i>
                                    <textarea rows="5" type="text" class="form-control"
                                              id="lang-reject-note"></textarea>
                                </div>
                            </div>
                            <div class="col-12 d-flex align-items-end justify-content-end gap-2 mt-2">
                                <div class="dropdown d-none lang-edit-show">
                                    <button type="button"
                                            class="btn btn-secondary dropdown-toggle my-1 lang-button-status"
                                            data-bs-toggle="dropdown">{{ __("Unknown") }}
                                        <i class="mdi mdi-chevron-down"></i>
                                    </button>
                                    <div class="dropdown-menu rounded-3">
                                        <a class="dropdown-item rounded-3 text-warning"
                                           id="education-status-pending"
                                           onclick="changeButtonStatusLang('pending')"
                                           href="javascript: void(0);">{{ __("Pending") }}</a>
                                        <a class="dropdown-item rounded-3 text-success"
                                           id="education-status-accepted"
                                           onclick="changeButtonStatusLang('accepted')"
                                           href="javascript: void(0);">{{ __("Accepted") }}</a>
                                        <a class="dropdown-item rounded-3 text-danger"
                                           id="education-status-rejected"
                                           onclick="changeButtonStatusLang('rejected')"
                                           href="javascript: void(0);">{{ __("Rejected") }}</a>
                                    </div>
                                </div>
                                <div class="d-inline-block pb-1">
                                    <button type="button" onclick="saveLangForm()"
                                            class="btn btn-primary waves-effect waves-light text-nowrap">{{__('Save changes')}}</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </script>

    <script>
        let langStatus = "";
        let langMode = "";
        let langID = 0;
        let langMediaId = 0;
        let langButtonStatus = "";

        function getLanguageStatusData() {
            loading(1);
            let Url = '/api/panel/v1/user/' + UserId + '/language-certificates';
            let listItem = ``;
            ajaxSender(Url, 'get', 'get', '', function (res) {
                let data = res.data;
                let langStatus = res.data.language_certificate_status;
                let langStatusList = res.data.status;
                let ele = '';
                $.each(data.language_certificates, function (key, value) {
                    let doc = "";

                    // definde this function in /user/edit/identity-information/section.blade.php
                    // for note history
                    addToGlobalUserMedia(value?.medias);

                    if(value?.medias){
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
                   <div class="mb-2 cursor-pointer" onclick="editLang(${value.id})">
                       <div class="border d-flex flex-column justify-content-between rounded-3 p-3 bg-light shadow-hover lang-box-${value.id}" style="min-height:143px">
                            <div class="mb-2 d-flex align-items-center justify-content-between">
                                <div class="fw-semibold text-dark my-0 py-1 text-truncate w-100 text-nowrap d-flex gap-1 align-items-center" style="font-size:18px">
                                    <div>${value.type?.label}</div>
                                    <div>${' '}</div>
                                    <div class="fw-normal fs-5">
                                    ${
                                        value.state?.key === "active" ?
                                            `<div class="rounded-pill text-white px-1 bg-success" style="font-size: 12px;padding: 2px 15px">${value.state?.label}</div>` :
                                            value.state?.key === "expired" ?
                                                `<div class="rounded-pill text-white px-1 bg-danger" style="font-size: 12px;padding: 2px 15px">${value.state?.label}</div>` :
                                                value.state?.key === "future" ?
                                                    `<div class="rounded-pill text-white px-1 bg-warning" style="font-size: 12px;padding: 2px 15px">${value.state?.label}</div>` : ''
                                     }
                                    </div>
                                </div>
                                <div style="text-align:left">
                                    ${
                                        value.status == "pending" ? "<span class='text-warning fw-semibold bg-white px-1 text-nowrap rounded-pill text-nowrap' style='font-size:12px'>{{__('Pending')}}</span>"
                                            : value.status == "accepted" ? "<span class='text-success fw-semibold bg-white px-1 text-nowrap rounded-pill text-nowrap' style='font-size:12px'>{{__('Accepted')}}</span>"
                                                : value.status == "rejected" ? "<span class='text-danger fw-semibold bg-white px-1 text-nowrap rounded-pill text-nowrap' style='font-size:12px'>{{__('Rejected')}}</span>"
                                                    : ""
                                      }
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-end">
                                <div class="d-flex align-items-start flex-wrap justify-content-start" style="gap: 20px 30px; min-height:40px">
                                    <div>
                                        <div class="text-muted text-nowrap" style="font-size:12px">Overall</div>
                                        <div class="text-dark text-nowrap" style="font-size:16px">${value.overall || ''}</div>
                                    </div>
                                    <div>
                                        <div class="text-muted text-nowrap" style="font-size:12px">{{__("Date of receiving the degree")}}</div>
                                        <div class="text-dark text-nowrap" style="font-size:16px">${value.get_certificate_at || ''}</div>
                                        <div class="text-dark text-nowrap" style="font-size:13px">${value.get_certificate_at_jalali || ''}</div>
                                    </div>
                                    <div>
                                        <div class="text-muted text-nowrap" style="font-size:12px">{{__("Certificate expiration date")}}</div>
                                        <div class="text-dark text-nowrap" style="font-size:16px">${value.certificate_expired_at || ''}</div>
                                        <div class="text-dark text-nowrap" style="font-size:13px">${value.certificate_expired_at_jalali || ''}</div>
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
                                           <button type="button" class="dropdown-item" onclick="deleteFromListLang(${value.id})">
                                                {{__("Delete")}}
                                           </button>
                                       </div>
                                   </div>
                               </div>
                            </div>
                       </div>
                   </div>
                </div>`
                });
                $('#lang-certification-status-list').html(listItem);
                switch (langStatus) {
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
                    case "naati":
                        ele += `
                                <button type="button" class="btn btn-soft-secondary dropdown-toggle my-1" data-bs-toggle="dropdown">
                                    {{ __("NAATI") }}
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
                langStatusList.forEach(function (item) {
                    if (item == "pending") {
                        ele += `<a class="dropdown-item rounded-3 text-warning"
                                 onclick="changeUserStatus('language_certificate_status','pending' ,'Language' )"
                                 href="javascript: void(0);">
                            {{ __("Pending") }}
                        </a>`
                    } else if (item == "accepted") {
                        ele += `<a class="dropdown-item rounded-3 text-success"
                                 onclick="changeUserStatus('language_certificate_status','accepted' ,'Language' )"
                                 href="javascript: void(0);">
                            {{ __("Accepted") }}
                        </a>`
                    } else if (item == "more_docs") {
                        ele += `<a class="dropdown-item rounded-3 text-info"
                                onclick="changeUserStatus('language_certificate_status','more_docs' ,'Language' )"
                                href="javascript: void(0);">
                            {{ __("more_docs") }}
                        </a>`
                    } else if (item == "rejected") {
                        ele += `<a class="dropdown-item rounded-3 text-danger"
                                onclick="changeUserStatus('language_certificate_status','rejected' ,'Language' )"
                                href="javascript: void(0);">
                            {{ __("Rejected") }}
                        </a>`
                    } else if (item == "naati") {
                        ele += `<a class="dropdown-item rounded-3 text-danger"
                                onclick="changeUserStatus('language_certificate_status','naati' ,'Language' )"
                                href="javascript: void(0);">
                            {{ __("NAATI") }}
                        </a>`
                    }
                })
                ele += `</div>`
                $("#lang-status-items").html(ele);
                if (res.data.is_language_certificate_force) {
                    $('#is-lang-certification-force').removeClass('d-none');
                    $('#is-lang-certificate-force-check').prop('checked', true);
                } else {
                    $('#is-lang-certification-force').addClass('d-none');
                    $('#is-lang-certificate-force-check').prop('checked', false);
                }
                loading(-1);
                reloadXEditable();
            })
        }

        function generateLangMedia(data,mainData) {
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
                    row += '<td style="width: 200px; max-width: 200px;"><h5 class="d-flex align-items-center gap-2 my-0"><i class="far fa-file-pdf fs-3"></i>' + v.full_name + '</h5></td>';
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
                            row += '<a class="dropdown-item rounded-3 text-warning" onClick="changeMediaStatus(this)" data-category="language_certificate" data-row-id="' + langID + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Pending") }}</a>';
                        }
                        if (value2 == "accepted") {
                            row += '<a class="dropdown-item rounded-3 text-success" onClick="changeMediaStatus(this)" data-category="language_certificate" data-row-id="' + langID + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Accepted") }}</a>';
                        }
                        if (value2 == "rejected") {
                            row += '<a class="dropdown-item rounded-3 text-danger" onClick="changeMediaStatus(this);showHistory('+v.id+')" data-category="language_certificate" data-row-id="' + langID + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Rejected") }}</a>';
                        }
                        if (value2 == "accepted_send_translation") {
                            row += '<a class="dropdown-item rounded-3 text-info" onClick="changeMediaStatus(this);showHistory(' + v.id + ')" data-category="language_certificate" data-row-id="' + langID + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Accepted and send to translation") }}</a>';
                        }
                    })
                    row += '</div>';
                    row += '</div>';

                    //end status
                    row += '<div class="d-flex align-items-center justify-content-start reject_note ' + (v.reject_note == null ? "d-none" : "") + '">';
                    {{--row += '<a href="javascript:void(0)" class="editable editable-click editable-unsaved media-file-editable me-auto m-2" style="background-color: rgba(0, 0, 0, 0);min-height:15px;font-size:14px;color:red;font-weight:300;border-bottom-color:red !important" data-type="text" data-pk="1"  data-category="language_certificate" data-row-id="' + langID + '" data-user-id="' + UserId + '" data-status="rejected" data-media-id="' + v.id + '" data-emptytext="{{ __("Click to enter the text (reason for rejection)") }}" data-title="{{ __('Reject note') }}">' + (v.reject_note != null ? v.reject_note : "") + '</a>';--}}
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
                    row += '<input onchange="mediaUpload(this)" data-icon="true" data-category="language_certificate" data-row-id="' + langID + '" data-user-id="' + UserId + '" data-status="pending" data-media-id="' + v.id + '" type="file" id="file_' + v.id + '" name="file_' + v.id + '" class="form-control border d-none" style="width: 110px;">';
                    row += '</label>'
                    row += `<i class="mdi mdi-trash-can-outline text-danger fs-3 cursor-pointer" onclick="openDelMediaLang(${v.id})"></i>`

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

        function changeLangStatus(element) {
            if (element.value === "0" || element.value === "2") {
                $(".active-lang").removeClass("d-none");
                $(".receiving-lang").addClass("d-none");
            } else if (element.value === "1") {
                $(".active-lang").addClass("d-none");
                $(".receiving-lang").removeClass("d-none");
            } else {
                $(".active-lang").addClass("d-none");
                $(".receiving-lang").addClass("d-none");
            }
        }

        function chaneOrderLang(element) {
            if (element.value === "ielts") {
                $(".overall-order").addClass('order-0');
                $(".overall-order input").attr('tabindex',"7")

                $(".reading-order").removeClass('order-1 order-2 order-3 order-4');
                $(".reading-order").addClass('order-2');
                $(".reading-order input").attr('tabindex',"9")
                ;
                $(".listening-order").removeClass('order-1 order-2 order-3 order-4');
                $(".listening-order").addClass('order-1');
                $(".listening-order input").attr('tabindex',"8");

                $(".speaking-order").removeClass('order-1 order-2 order-3 order-4');
                $(".speaking-order").addClass('order-4');
                $(".speaking-order input").attr('tabindex',"11");

                $(".writing-order").removeClass('order-1 order-2 order-3 order-4');
                $(".writing-order").addClass('order-3');
                $(".writing-order input").attr('tabindex',"10");
            }
            if (element.value === "pte") {
                $(".overall-order").addClass('order-0');
                $(".overall-order input").attr('tabindex',"7")

                $(".reading-order").removeClass('order-1 order-2 order-3 order-4');
                $(".reading-order").addClass('order-2');
                $(".reading-order input").attr('tabindex',"9")
                ;
                $(".listening-order").removeClass('order-1 order-2 order-3 order-4');
                $(".listening-order").addClass('order-1');
                $(".listening-order input").attr('tabindex',"8");

                $(".speaking-order").removeClass('order-1 order-2 order-3 order-4');
                $(".speaking-order").addClass('order-3');
                $(".speaking-order input").attr('tabindex',"10");

                $(".writing-order").removeClass('order-1 order-2 order-3 order-4');
                $(".writing-order").addClass('order-4');
                $(".writing-order input").attr('tabindex',"11");
            }
            if (element.value === "toefl") {
                $(".overall-order").addClass('order-0');
                $(".overall-order input").attr('tabindex',"7")

                $(".reading-order").removeClass('order-1 order-2 order-3 order-4');
                $(".reading-order").addClass('order-1');
                $(".reading-order input").attr('tabindex',"8")
                ;
                $(".listening-order").removeClass('order-1 order-2 order-3 order-4');
                $(".listening-order").addClass('order-2');
                $(".listening-order input").attr('tabindex',"9");

                $(".speaking-order").removeClass('order-1 order-2 order-3 order-4');
                $(".speaking-order").addClass('order-3');
                $(".speaking-order input").attr('tabindex',"10");

                $(".writing-order").removeClass('order-1 order-2 order-3 order-4');
                $(".writing-order").addClass('order-4');
                $(".writing-order input").attr('tabindex',"11");
            }
            if (element.value === "cambridge") {
                $(".overall-order").addClass('order-0');
                $(".overall-order input").attr('tabindex',"7")

                $(".reading-order").removeClass('order-1 order-2 order-3 order-4');
                $(".reading-order").addClass('order-1');
                $(".reading-order input").attr('tabindex',"8")
                ;
                $(".listening-order").removeClass('order-1 order-2 order-3 order-4');
                $(".listening-order").addClass('order-3');
                $(".listening-order input").attr('tabindex',"10");

                $(".speaking-order").removeClass('order-1 order-2 order-3 order-4');
                $(".speaking-order").addClass('order-4');
                $(".speaking-order input").attr('tabindex',"11");

                $(".writing-order").removeClass('order-1 order-2 order-3 order-4');
                $(".writing-order").addClass('order-2');
                $(".writing-order input").attr('tabindex',"10");
            }
        }

        function closeLangForm() {
            $("#lang-certification-status-list").find("[class*=lang-box-]").removeClass('shadow border-dark');
            $("#form-lang").addClass('d-none');
        }

        function openLangForm() {
            loading(1);
            langMode = "ADD";
            $("#form-lang").removeClass('d-none');
            $("#form-lang").find('.alert-text-input').text('');
            $('.lang-edit-show').addClass('d-none')
            window.scrollTo(0, $("#form-lang").offset().top - 140);
            $("#lang-certification-status-list").find("[class*=lang-box-]").removeClass('shadow border-dark');
            let Url = '/api/panel/v1/user/' + UserId + '/language-certificates';
            ajaxSender(Url, 'get', 'get', '', function (res) {
                let ele = `<option value="" disabled>{{__("Choose item")}}</option>`;
                res.data.certificates.forEach((item) => {
                    ele += `<option value='${item}'>${item.toUpperCase()}</option>`;
                })
                $("#lang-type").html(ele);
                loading(-1);
                resetLangForm();
            })
        }

        function resetLangForm() {
            $("form#form-lang")[0].reset();
            $("#lang-status").val('').change();
            $("#lang-type").val('').change();
            $("#lang-date-receive").val('').change();
        }

        function editLang(id) {
            loading(1);
            resetLangForm();
            langMode = "UPDATE";
            langID = id;
            $("#lang-certification-status-list").find("[class*=lang-box-]").removeClass('shadow border-dark');
            $("#lang-certification-status-list").find(`.lang-box-${id}`).addClass('shadow border-dark');
            $("#form-lang").removeClass('d-none');
            $("#form-lang").find('.lang-edit-show').removeClass('d-none');
            $(".date-receipt").removeClass('d-none');
            window.scrollTo(0, $("#form-lang").offset().top - 140);
            $("#lang-date-receive").val("");
            $("#lang-date-receive").trigger("change");
            changeButtonStatusLang();
            let Url = '/api/panel/v1/user/' + UserId + '/language-certificates';
            ajaxSender(Url, 'get', 'get', '', function (res) {
                let ele = `<option value="" disabled>{{__("Choose item")}}</option>`;
                res.data.certificates.forEach((item) => {
                    ele += `<option value='${item}'>${item.toUpperCase()}</option>`;
                })
                $("#lang-type").html(ele);
                res.data.language_certificates.forEach(function (item) {
                    if (item.id == id) {
                        changeButtonStatusLang(item.status);
                        $("#form-lang").find('#lang-type').val(item.type?.key).change();
                        let statusLang;
                        if (item.state?.key === "active") {
                            statusLang = "0";
                        }
                        if (item.state?.key === "future") {
                            statusLang = "1";
                        }
                        if (item.state?.key === "expired") {
                            statusLang = "2";
                        }
                        $("#form-lang").find('#lang-status').val(statusLang).change();

                        if (item.state?.key === "active" || item.state?.key === "expired") {
                            $("#form-lang").find('#exam-reference-number').val(item.exam_reference_number);
                            $("#form-lang").find('#lang-overall').val(item.overall);
                            $("#form-lang").find('#lang-writing').val(item.writing);
                            $("#form-lang").find('#lang-reading').val(item.reading);
                            $("#form-lang").find('#lang-listening').val(item.listening);
                            $("#form-lang").find('#lang-speaking').val(item.speaking);
                            $("#form-lang").find('#lang-get-certificate-at-1').val(item.get_certificate_at);
                            $("#form-lang").find('#lang-get-certificate-at-1-alert-text').text(item.get_certificate_at_jalali);
                            $("#form-lang").find('#lang-certificate-expired-at').val(item.certificate_expired_at);
                            $("#form-lang").find('#lang-certificate-expired-at-alert-text').text(item.certificate_expired_at_jalali);
                        }
                        if (item.state?.key === "future") {
                            $("#form-lang").find('#lang-get-certificate-at-2').val(item.get_certificate_at);
                            $("#form-lang").find('#lang-get-certificate-at-2-alert-text').text(item.get_certificate_at_jalali);
                            $("#form-lang").find('#lang-overall-estimate').val(item.overall);
                        }

                        $("#form-lang").find('#lang-reject-note').val(item.reject_note);
                        $("#lang-media").html(generateLangMedia(item.medias,res.data.user));
                    }
                })
                loading(-1);
            })
            loading(1);
            let docUrl = '/api/panel/v1/categories?category=language_certificate&with_documents=1';
            ajaxSender(docUrl, 'get', 'get', '', function (res) {
                let row =`<div class='mb-2 mx-1 mt-1' style="width:calc(100% - 10px);overflow:auto">
                    <input onclick='this.select()'
                    onkeyup='filterItemLang(this)'
                    style="font-size: 13px !important;padding:7px 10px !important";
                    class='form-control form-control-sm p-1 w-100 bg-light rounded-3 ${document.dir === "rtl" ? "rtl" : "ltr"}'
                    placeholder='{{__("Search in list")}}...' type='text'>
                    </input>
                </div>`
                row += '<div style="height: 300px;width:500px;overflow: auto">';
                if (res.data.length === 0) {
                    row = "<div class='text-center py-2'>{{__("Nothing found")}}</div>";
                } else {
                    res.data.forEach(function (item,index) {
                        let sub ="";
                        item.documents && item.documents?.forEach(function (subEle){
                            sub+= `
                                <a onclick="selectLangDocument(${subEle.id})" href="javascript: void(0);" class="dropdown-item rounded-2 mb-1" >
                                    ${subEle.name}
                                </a>
                            `
                        })
                        row += `  <div id="accordion">
                                    <div class="dropdown-item-lang">
                                      <div>
                                        <div class="dropdown-item rounded-2 justify-content-between cursor-pointer fw-bold bg-light mb-1" style="display: flex;padding: 15px !important;" data-bs-toggle="collapse" href="#lang${index}">
                                            <div>
                                                ${item.name}
                                            </div>
                                            <div>
                                                <i class="fa fa-caret-down"></i>
                                            </div>
                                        </div>
                                      </div>
                                      <div class="px-2 collapse" id="lang${index}" data-bs-parent="#accordion">
                                        ${sub}
                                      </div>
                                    </div>`
                    })
                }
                row += '</div>';
                $("#lang-doc").html(row);
                loading(-1);
            })
        }

        function changeButtonStatusLang(status) {
            if (status == "accepted") {
                $("#form-lang").find('.lang-button-status').removeClass('btn-secondary');
                $("#form-lang").find('.lang-button-status').removeClass('btn-soft-warning');
                $("#form-lang").find('.lang-button-status').removeClass('btn-soft-danger');
                $("#form-lang").find('.lang-button-status').addClass('btn-soft-success');
                $("#form-lang").find('.lang-reason-reject').addClass('d-none');
                $("#form-lang").find('#lang-reject-note').val('');
                $("#form-lang").find('.lang-button-status').html(`
                {{ __("Accepted") }}
                <i class="mdi mdi-chevron-down"></i>`)
                langStatus = "accepted";
            } else if (status == "naati") {
                $("#form-lang").find('.lang-button-status').removeClass('btn-secondary');
                $("#form-lang").find('.lang-button-status').removeClass('btn-soft-warning');
                $("#form-lang").find('.lang-button-status').removeClass('btn-soft-danger');
                $("#form-lang").find('.lang-button-status').addClass('btn-soft-info');
                $("#form-lang").find('.lang-reason-reject').addClass('d-none');
                $("#form-lang").find('#lang-reject-note').val('');
                $("#form-lang").find('.lang-button-status').html(`
                {{ __("NAATI") }}
                <i class="mdi mdi-chevron-down"></i>`)
                langStatus = "naati";
            } else if (status == "rejected") {
                $("#form-lang").find('.lang-button-status').removeClass('btn-secondary');
                $("#form-lang").find('.lang-button-status').removeClass('btn-soft-warning');
                $("#form-lang").find('.lang-button-status').removeClass('btn-soft-success');
                $("#form-lang").find('.lang-button-status').addClass('btn-soft-danger');
                $("#form-lang").find('.lang-reason-reject').removeClass('d-none');
                $("#form-lang").find('.lang-button-status').html(`
                {{ __("Rejected") }}
                <i class="mdi mdi-chevron-down"></i>`)
                langStatus = "rejected";
            } else if (status == "pending") {
                $("#form-lang").find('.lang-button-status').removeClass('btn-secondary');
                $("#form-lang").find('.lang-button-status').removeClass('btn-soft-success');
                $("#form-lang").find('.lang-button-status').removeClass('btn-soft-danger');
                $("#form-lang").find('.lang-button-status').addClass('btn-soft-warning');
                $("#form-lang").find('.lang-reason-reject').addClass('d-none');
                $("#form-lang").find('#lang-reject-note').val('');
                $("#form-lang").find('.lang-button-status').html(`
                {{ __("Pending") }}
                <i class="mdi mdi-chevron-down"></i>`)
                langStatus = "pending";
            } else {
                $("#form-lang").find('.lang-reason-reject').addClass('d-none');
                $("#form-lang").find('#lang-reject-note').val('');
            }
        }

        function saveLangForm() {
            loading(1);
            let Url = '';
            if (langMode === "UPDATE") {
                Url = '/api/panel/v1/user/' + UserId + '/language-certificates/' + langID;
            } else if (langMode === "ADD") {
                Url = '/api/panel/v1/user/' + UserId + '/language-certificates';
            }
            let data = new FormData;
            data.append("type", $("#form-lang").find('#lang-type').val());
            if ($('#lang-status').val() === "0" || $('#lang-status').val() === "2") {
                data.append("overall", $("#form-lang").find('#lang-overall').val());
                data.append("reading", $("#form-lang").find('#lang-reading').val());
                data.append("writing", $("#form-lang").find('#lang-writing').val());
                data.append("listening", $("#form-lang").find('#lang-listening').val());
                data.append("speaking", $("#form-lang").find('#lang-speaking').val());
                data.append("exam_reference_number", $("#form-lang").find('#exam-reference-number').val());
                data.append("get_certificate_at", $("#form-lang").find('#lang-get-certificate-at-1').val());
                data.append("certificate_expired_at", $("#form-lang").find('#lang-certificate-expired-at').val());
            }
            if ($('#lang-status').val() === "1") {
                data.append("get_month", $("#form-lang").find('#lang-date-receive').val());
                data.append("overall", $("#form-lang").find('#lang-overall-estimate').val());
            }
            data.append('_token', '{{ csrf_token() }}');

            if (langMode === "UPDATE") {
                data.append("_method", "PUT");
                data.append("status", langStatus);
                data.append("reject_note", $("#form-lang").find('#lang-reject-note').val());
            }

            $.ajax({
                url: Url,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    getLanguageStatusData();
                    closeLangForm();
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

        function selectLangDocument(id) {
            loading(1);
            let Url = '/api/panel/v1/user/' + UserId + '/user-medias';
            let data = new FormData;
            data.append('category', 'language_certificate');
            data.append('mediaable_id', langID);
            data.append('document_id', id)
            $.ajax({
                url: Url,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    getLanguageStatusData();
                    editLang(langID);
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

        function deleteMediaLang() {
            loading(1);
            let url = "/api/panel/v1/user/" + UserId + "/user-medias/" + langMediaId;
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
                    getLanguageStatusData();
                    editLang(langID);
                    $('#lang-del-media-modal').modal('hide');
                    loading(-1);
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        $('#lang-del-media-modal').modal('hide');
                        loading(-1);
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function openDelMediaLang(id) {
            langMediaId = id;
            $('#lang-del-media-modal').modal('show');
        }

        function filterItemLang(object) {
            let value = $(object).val().toLowerCase();
            $(".dropdown-item-lang").filter(function () {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        }

        function deleteLang() {
            loading(1);
            let url = "/api/panel/v1/user/" + UserId + "/language-certificates/" + langID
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
                    $('#lang-del-modal').modal('hide');
                    $("#form-lang").addClass('d-none');
                    getLanguageStatusData();
                    loading(-1);
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        $('#lang-del-modal').modal('hide');
                        loading(-1);
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function deleteFromListLang(id) {
            event.stopPropagation();
            langID = id;
            $('#lang-del-modal').modal('show');
        }

        function deleteFromFormLang() {
            event.stopPropagation();
            if (langMode === "ADD") {
                $("#form-lang").addClass('d-none');
                return;
            }
            $('#lang-del-modal').modal('show');
        }

        function languageCertificateForceChange(object) {
            let Url = '{{ url('/') }}/api/panel/v1/user/' + UserId;
            let fd = new FormData();
            fd.append('_method', "PATCH");
            fd.append('_token', '{{ csrf_token() }}');
            fd.append('is_language_certificate_force', ($(object).is(':checked') ? 1 : 0));
            $.ajax({
                url: Url,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    flash('{{__("update successfully")}}', 'success');
                    getLanguageStatusData();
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

