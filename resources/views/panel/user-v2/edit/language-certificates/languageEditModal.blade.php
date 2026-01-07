<div class="modal fade"
     id="languageEditModal"
     role="dialog">
    <div class="modal-dialog modal-xl modal-dialog-centered"
         role="document">

        <div class="modal-content rounded-3"
             id="modal_body">
            <div class="modal-header">
                <span class="loadingModal d-none"><x-spinner-15px color="text-primary"/></span>
                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 pt-0"
                 id="languageEditModal-body">
                <form class="row" id="form-lang" autocomplete="off">
                    <div class="col-12">
                        <div class="row">
                            <div class="col-12 col-md-2 mb-4">
                                @component('components.form.select',[
                                    'name' => 'type',
                                    'items' => \App\Constants\LanguageCertificateConstant::CERTIFICATES,
                                    'pleasechoose' => true,
                                    'label' => "Choose document type",
                                    'onchange' => 'chaneOrderLang(this)',
                                    'required' => true,
                                ])@endcomponent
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
                                    class="form-label">{{ __("Estimated time to receive in the future") }}<span
                                        class="more-info-text font-11 alert-text-input"
                                        id="lang-get-certificate-at-2-alert-text"></span></label>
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
                                <label class="form-label">{{ __("Date of obtaining degree") }}<span
                                        class="more-info-text font-11 alert-text-input"
                                        id="lang-get-certificate-at-1-alert-text"></span></label>
                                <input type="text" class="form-control datepicker date mb-4"
                                       data-provide="datepicker"
                                       name="lang-get-certificate-at-1" id="lang-get-certificate-at-1"
                                       dir="ltr">
                            </div>
                            <div class="col-12 col-md-3 active-lang d-none">
                                <label class="form-label">
                                    {{ __("Certificate expiration date") }}
                                    <span class="more-info-text font-11 alert-text-input"
                                          id="lang-certificate-expired-at-alert-text"></span>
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

                        <div class="col-12 my-2 mb-2 lang-media-box">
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
                                    <button type="button" onclick="saveLanguageCertificate(this)"
                                            class="btn btn-primary waves-effect waves-light text-nowrap">
                                        <span class="loadingModal d-none"><x-spinner-15px color="text-primary"/></span>
                                        {{__('Save changes')}}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        let languageEditModalParent = $("#languageEditModal");
        let loadingModal = 'loadingModal';
        let langID = 0;
        let langMode = 'ADD';
        let LoadMediaBox = true;

        $('#languageEditModal').on('shown.bs.modal', function (event) {
            let id = $(event.relatedTarget).data('id');
            langID = id;
            LoadMediaBox = true;
            EditLanguageData(langID);
        });

        function EditLanguageData(langID) {
            languageEditModalParent.find("form#form-lang")[0].reset();
            languageEditModalParent.find("#lang-status").val('').change();
            languageEditModalParent.find("#type").val('').change();
            languageEditModalParent.find("#lang-date-receive").val('').change();
            if (langID != 0) {
                langMode = "UPDATE";
                FetchData(langID);
                languageEditModalParent.find(".lang-media-box").removeClass('d-none');
            } else {
                langMode = "ADD";
                languageEditModalParent.find("#lang-media").html('');
                languageEditModalParent.find(".lang-media-box").addClass('d-none');
            }

            function FetchData(id) {
                openLoading(true, loadingModal);
                let Url = '/api/panel/v1/user/' + UserId + '/language-certificates';
                ajaxSender(Url, 'get', 'get', '', function (res) {
                    {{--let ele = `<option value="" disabled>{{__("Choose item")}}</option>`;--}}
                    {{--res.data.certificates.forEach((item) => {--}}
                    {{--    ele += `<option value='${item}'>${item.toUpperCase()}</option>`;--}}
                    {{--})--}}
                    // languageEditModalParent.find("#type").html(ele);
                    let item = res.data.language_certificates.filter((ii) => ii.id == id)[0];
                    let MediaSelectedIds = [];
                    item?.medias?.map((i) => MediaSelectedIds.push(i?.document_id))
                    localStorage.setItem('MediaSelectedIds',JSON.stringify(MediaSelectedIds));
                    if (LoadMediaBox) {
                        LoadMediaBox = false;
                        GetMediaList('language_certificate', '#lang-doc', item.id);
                    }
                    changeButtonStatusLang(item.status);
                    $("#form-lang").find('#type').val(item.type?.key).change();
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
                    $("#lang-media").html(generateMediaRowsMain(item?.medias,'language_certificate',item.id,item));

                    openLoading(false, loadingModal);
                })
            }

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
                $(".overall-order input").attr('tabindex', "7")

                $(".reading-order").removeClass('order-1 order-2 order-3 order-4');
                $(".reading-order").addClass('order-2');
                $(".reading-order input").attr('tabindex', "9")
                ;
                $(".listening-order").removeClass('order-1 order-2 order-3 order-4');
                $(".listening-order").addClass('order-1');
                $(".listening-order input").attr('tabindex', "8");

                $(".speaking-order").removeClass('order-1 order-2 order-3 order-4');
                $(".speaking-order").addClass('order-4');
                $(".speaking-order input").attr('tabindex', "11");

                $(".writing-order").removeClass('order-1 order-2 order-3 order-4');
                $(".writing-order").addClass('order-3');
                $(".writing-order input").attr('tabindex', "10");
            }
            if (element.value === "pte") {
                $(".overall-order").addClass('order-0');
                $(".overall-order input").attr('tabindex', "7")

                $(".reading-order").removeClass('order-1 order-2 order-3 order-4');
                $(".reading-order").addClass('order-2');
                $(".reading-order input").attr('tabindex', "9")
                ;
                $(".listening-order").removeClass('order-1 order-2 order-3 order-4');
                $(".listening-order").addClass('order-1');
                $(".listening-order input").attr('tabindex', "8");

                $(".speaking-order").removeClass('order-1 order-2 order-3 order-4');
                $(".speaking-order").addClass('order-3');
                $(".speaking-order input").attr('tabindex', "10");

                $(".writing-order").removeClass('order-1 order-2 order-3 order-4');
                $(".writing-order").addClass('order-4');
                $(".writing-order input").attr('tabindex', "11");
            }
            if (element.value === "toefl") {
                $(".overall-order").addClass('order-0');
                $(".overall-order input").attr('tabindex', "7")

                $(".reading-order").removeClass('order-1 order-2 order-3 order-4');
                $(".reading-order").addClass('order-1');
                $(".reading-order input").attr('tabindex', "8")
                ;
                $(".listening-order").removeClass('order-1 order-2 order-3 order-4');
                $(".listening-order").addClass('order-2');
                $(".listening-order input").attr('tabindex', "9");

                $(".speaking-order").removeClass('order-1 order-2 order-3 order-4');
                $(".speaking-order").addClass('order-3');
                $(".speaking-order input").attr('tabindex', "10");

                $(".writing-order").removeClass('order-1 order-2 order-3 order-4');
                $(".writing-order").addClass('order-4');
                $(".writing-order input").attr('tabindex', "11");
            }
            if (element.value === "cambridge") {
                $(".overall-order").addClass('order-0');
                $(".overall-order input").attr('tabindex', "7")

                $(".reading-order").removeClass('order-1 order-2 order-3 order-4');
                $(".reading-order").addClass('order-1');
                $(".reading-order input").attr('tabindex', "8")
                ;
                $(".listening-order").removeClass('order-1 order-2 order-3 order-4');
                $(".listening-order").addClass('order-3');
                $(".listening-order input").attr('tabindex', "10");

                $(".speaking-order").removeClass('order-1 order-2 order-3 order-4');
                $(".speaking-order").addClass('order-4');
                $(".speaking-order input").attr('tabindex', "11");

                $(".writing-order").removeClass('order-1 order-2 order-3 order-4');
                $(".writing-order").addClass('order-2');
                $(".writing-order input").attr('tabindex', "10");
            }
        }

        function selectLangDocument(id) {
            openLoading(true, loadingModal);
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
                    GetLanguageCertificateData();
                    EditLanguageData(langID);
                    openLoading(false, loadingModal);
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        openLoading(false, loadingModal);
                        flash(value[0], 'error');
                    });
                },
            });
        }


        function saveLanguageCertificate(Cobject) {
            openLoading(true, loadingModal);
            let Url = '';
            if (langMode === "UPDATE") {
                Url = '/api/panel/v1/user/' + UserId + '/language-certificates/' + langID;
            } else if (langMode === "ADD") {
                Url = '/api/panel/v1/user/' + UserId + '/language-certificates';
            }
            let data = new FormData;
            data.append("type", $("#form-lang").find('#type').val());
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
                    GetLanguageCertificateData();
                    $('#languageEditModal').modal('hide');
                    openLoading(false, loadingModal);
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        openLoading(false, loadingModal);
                        flash(value[0], 'error');
                    });
                },
            });
        }

    </script>
@endpush

