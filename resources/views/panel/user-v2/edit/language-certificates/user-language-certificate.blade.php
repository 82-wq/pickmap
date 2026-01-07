<div class="card" id="UserLanguageCertificate">
    <div class="card-body">
        <div class="d-flex align-items-center pt-1 justify-content-start gap-2">
            <h3 class="fw-bold">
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
                <span class="loading d-none"><x-spinner-15px color="text-primary"/></span>
            </div>
            <div class="ms-auto d-flex align-items-center gap-1">
                <button class="btn btn-primary" data-id="0" id="0" data-bs-target="#languageEditModal"
                        data-bs-toggle="modal">
                    <i class="fe-plus"></i>
                    {{ __("Add") }}
                </button>
                <div class="btn-group" id="language-status-items"></div>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-12 col-lg-6 last-certificates mb-0">
                <div class="d-block bg-light border-secondary pt-3 rounded-3 px-3">
                    <div class="d-flex align-items-center justify-content-start gap-2">
                        <div class="form-group">
                            <label>
                                تاریخ تعیین سطح
                            </label>
                            <input type="text" class="form-control datepicker date"
                                   data-provide="datepicker"
                                   name="language_check_level_date" id="language_check_level_date">
                        </div>
                        <div class="form-group w-50">
                            <label>
                                سطح تعیین‌شده
                            </label>
                            <select class="form-control select2 w-50" name="language_check_level"
                                    id="language_check_level">
                                @foreach(\App\Constants\LanguageCertificateConstant::LEVELS as $level)
                                    <option value="{{$level}}">{{ __($level) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <button class="btn btn-soft-primary mt-3" type="button"
                                    onclick="languageCertificateTestCheckLevel()">
                                <span class="loading d-none"><x-spinner-15px color="text-primary"/></span>
                                دخیره
                            </button>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card-body">
        <div class="row mb-3 mt-2 row px-0" id="lang-certification-status-list"></div>
    </div>
</div>


@include('panel.user-v2.edit.language-certificates.languageEditModal')

@push('js')
    <script>
        let UserLanguageCertificateParent = $("#UserLanguageCertificate");
        let langCertificationStatusList = $("#lang-certification-status-list");

        $(document).ready(function () {
            GetLanguageCertificateData();
        });

        function GetLanguageCertificateData() {
            langCertificationStatusList.html(loadingHtml());
            let Url = '/api/panel/v1/user/' + UserId + '/language-certificates';
            let listItem = ``;
            ajaxSender(Url, 'get', 'get', '', function (res) {
                let data = res.data;
                let langStatus = res.data.language_certificate_status;
                let langStatusList = res.data.status;
                $("#language_check_level_date").val(res?.data?.user?.show_language_check_level_date);
                $("#language_check_level").val(res?.data?.user?.language_check_level).change();
                GenerateSectionStatus('language_certificate_status', res.data.status, res.data.language_certificate_status, '#language-status-items');
                let ele = '';
                $.each(data.language_certificates, function (key, value) {
                    let DELETEURL = '{{ url('/') }}/api/panel/v1/user/' + UserId + '/language-certificates/' + value.id;
                    let doc = "";
                    if (value?.medias) {
                        value?.medias?.forEach((ele) => {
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
                   <div class="mb-2 cursor-pointer">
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
                                    <div>
                                        <div class="text-muted text-nowrap" style="font-size:12px">Reading</div>
                                        <div class="text-dark text-nowrap" style="font-size:16px">${value.reading || ''}</div>
                                    </div>
                                    <div>
                                        <div class="text-muted text-nowrap" style="font-size:12px">Writing</div>
                                        <div class="text-dark text-nowrap" style="font-size:16px">${value.writing || ''}</div>
                                    </div>
                                    <div>
                                        <div class="text-muted text-nowrap" style="font-size:12px">Listening</div>
                                        <div class="text-dark text-nowrap" style="font-size:16px">${value.listening || ''}</div>
                                    </div>
                                    <div>
                                        <div class="text-muted text-nowrap" style="font-size:12px">Speaking</div>
                                        <div class="text-dark text-nowrap" style="font-size:16px">${value.speaking || ''}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-end mt-2">
                                <div>
                                    ${doc && (`<div class="d-flex gap-1 flex-wrap">${doc}</div>`)}
                               </div>
                               <div class="d-flex gap-1 align-items-center" onclick="event.stopPropagation()" >
                                   <div data-id="${value.id}" id="${value.id}" data-bs-target="#languageEditModal"
                        data-bs-toggle="modal" oncontextmenu="showRightClickMenu(event)"><img src="/assets/images/icon/pen.svg"></div><div class="d-flex"></div>
                                   <div class="dropdown" >
                                       <i class="fe-more-vertical p-1" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown"
                                           aria-haspopup="true" onclick="event.stopPropagation()" aria-expanded="false">
                                       </i>
                                       <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                           <button type="button" class="dropdown-item" data-href="${DELETEURL}" data-section="language" class="dropdown-item" onclick="DeleteRowItem(this)">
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
            })
        }

        function languageCertificateForceChange(object) {
            let Url = '{{ url('/') }}/api/panel/v1/user/' + UserId;
            let fd = new FormData();
            fd.append('_method', "PATCH");
            fd.append('_token', '{{ csrf_token() }}');
            fd.append('is_language_certificate_force', ($(object).is(':checked') ? 1 : 0));
            openLoading(true);
            $.ajax({
                url: Url,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    flash('{{__("update successfully")}}', 'success');
                    openLoading(false);
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function languageCertificateTestCheckLevel() {
            let Url = '{{ url('/') }}/api/panel/v1/user/' + UserId;
            let fd = new FormData();
            fd.append('_method', "PATCH");
            fd.append('_token', '{{ csrf_token() }}');
            fd.append('language_check_level_date', $("#language_check_level_date").val());
            fd.append('language_check_level', $("#language_check_level").val());
            openLoading(true);
            $.ajax({
                url: Url,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    flash('{{__("update successfully")}}', 'success');
                    openLoading(false);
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

