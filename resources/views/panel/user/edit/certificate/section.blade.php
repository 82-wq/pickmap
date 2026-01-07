@push('js')
    <script type="text/template" id="certificate">

        <div class="modal fade" id="uploadCertificateMediaModal" tabindex="-1" role="dialog"
             aria-labelledby="exampleModalLabel"
             aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h5 class="modal-title">{{__("Upload file")}}</h5>
                    </div>
                    <div class="modal-body">
                        <div class="col-12 col-lg-12">
                            @component('components.form.input',[
                               'object' => NULL,
                               'name' => 'certificate_media_title',
                               'label' => 'Title',
                               'attributes' => 'dir=ltr  '
                           ])@endcomponent
                        </div>
                        <div class="col-12 col-lg-12">
                            @component('components.form.input',[
                               'object' => NULL,
                               'name' => 'certificate_media_file',
                               'label' => 'Upload Media',
                               'type' => 'file',
                               'attributes' => 'dir=ltr  ',
                               'styleFormGroup' => 'margin-bottom:3px!important; '
                           ])@endcomponent
                            <span id="certificate_media_show_file_name"></span>
                        </div>
                        <div class="col-12 d-flex align-items-end flex-wrap justify-content-end gap-2">
                            <div></div>
                            <div class="d-inline-block pb-1 pt-3">
                                <button type="button" onclick="saveCertificateMediaForm();"
                                        class="btn btn-primary waves-effect waves-light text-nowrap">{{__('Save changes')}}</button>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>


        <div class="tab-pane certificate show active">
            <div class="d-flex align-items-center pt-3 pb-4 justify-content-start gap-2">
                <h3 class="fw-bold">{{ __("Certificate") }}</h3>

                <div class="ms-auto d-flex align-items-center gap-1">
                    <button class="btn btn-primary" onclick="addButtonClickCertificate()">
                        <i class="fe-plus"></i>
                        {{ __("Add") }}
                    </button>
                </div>
            </div>
            <div class="row">
                <div class="row mx-0 px-0">
                    <div id="certificate-container" class="ms-0 mb-3"></div>
                    <form id="form-certificate" class="d-none" autocomplete="off">
                        <div id="new-certificate-form" class="col-12 form_location_information">
                            <div class="border rounded-3 p-3 mb-3">
                                <div class="row">
                                    <div class="col-12 d-flex align-items-center justify-content-between mb-3">
                                        <a href="javascript:void(0);"
                                           onclick="closeCertificateForm()"
                                           class="d-flex bg-light p-2 rounded-3">
                                            <i class="fe-x"></i>
                                        </a>
                                    </div>
                                    <div class="col-12 col-lg-8">
                                        @component('components.form.input',[
                                            'object' => NULL,
                                            'name' => 'title',
                                            'label'=>'certificate title',
                                            'required'=>'required'
                                        ])@endcomponent
                                    </div>
                                    <div class="col-12 col-lg-4">
                                        @component('components.form.input',[
                                            'object' => NULL,
                                            'name' => 'company_name',
                                            'label'=>'Provider organization',
                                            'required'=>'required'
                                        ])@endcomponent
                                    </div>
                                    <div class="col-12 col-lg-6">
                                        @component('components.form.input',[
                                           'object' => NULL,
                                           'name' => 'start_date',
                                           'type' => 'date',
                                           'class' => '',
                                           'label'=>'Date of receiving the certificate',
                                           'attributes' => 'dir=ltr  '
                                       ])@endcomponent
                                    </div>
                                    <div class="col-12 col-lg-6">
                                        @component('components.form.input',[
                                            'object' => NULL,
                                            'name' => 'end_date',
                                            'type' => 'date',
                                            'class' => '',
                                            'label'=>'Certificate expiration date',
                                            'attributes' => 'dir=ltr '
                                        ])@endcomponent
                                    </div>
                                    <div class="col-12">
                                        @component('components.form.input',[
                                            'object' => NULL,
                                            'name' => 'link',
                                            'label'=>'The certificate link',
                                        ])@endcomponent
                                    </div>
                                    <div class="col-12 col-lg-6 ">
                                        <label class="form-label">{{ __("Use this certificate in") }}</label>
                                        <select class="form-control select2-multiple" multiple="multiple"
                                                id="certificate-visa-id"
                                                name="certificate-visa-id"
                                                data-width="100%" data-placeholder="{{__("Choose item")}}">
                                        </select>
                                    </div>

                                    <div class="col-12 col-lg-6 ">
                                        <label class="form-label">{{ __("Type of communication") }}</label>
                                        <select class="form-control select2-multiple" id="communication"
                                                data-width="100%"
                                                name="communication"
                                                data-placeholder="{{__("Choose item")}}">
                                            <option value="">{{__("Choose item")}}</option>
                                            <option value="relevent">{{__("relevent")}}</option>
                                            <option value="not_relevent">{{__("not relevent")}}</option>
                                        </select>
                                    </div>

                                    <div class="row px-0 mx-0 hidden-add-mode">
                                        <div class="col-12 my-2">
                                            <div class="d-flex justify-content-between py-2 px-1 align-content-center">
                                                <div class="align-self-end">
                                                    <label
                                                        class="fs-5 fw-bold">{{__('Documents uploaded by the client')}}</label>
                                                </div>
                                                <div>
                                                    <div class="dropdown dropdown-menu-end">
                                                        <button class="btn btn-light dropdown-toggle" type="button"
                                                                id="certificate-docButton" data-bs-toggle="dropdown"
                                                                aria-haspopup="true"
                                                                aria-expanded="false">
                                                            + {{__("Add document")}}</button>
                                                        <div
                                                            class="dropdown-menu align-left-dropdown-menu-document rounded-3"
                                                            onclick="event.stopPropagation()"
                                                            id="certificate-doc"
                                                        ></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row mediaBox certificateMedia"
                                                 style="margin: 0 3px 0 3px"
                                                 id="certificateMedia"></div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div
                                            id="certificate-reason-reject"
                                            class="certificate-reason-reject mt-2 d-none certificate-hide hidden-add-mode">
                                            <label class="fw-normal text-danger"
                                                   for="certificate-reject-note">
                                                <i class="fa fa-exclamation"></i>
                                                {{__("Reason for rejection")}}
                                            </label>
                                            <i class="text-danger">*</i>
                                            <textarea rows="5" class="form-control"
                                                      id="certificate-reject-note"
                                                      name="certificate-reject-note"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-12 d-flex align-items-end flex-wrap justify-content-end gap-2">
                                        <div class="dropdown hidden-add-mode">
                                            <button type="button"
                                                    class="btn btn-secondary dropdown-toggle my-1"
                                                    id="certificate-button-status"
                                                    data-bs-toggle="dropdown">{{ __("Unknown") }}
                                                <i class="mdi mdi-chevron-down"></i>
                                            </button>
                                            <div class="dropdown-menu rounded-3">
                                                <a class="dropdown-item rounded-3 text-warning"
                                                   id="statusPendingItemCertificate"
                                                   onclick="changeButtonStatusCertificate('pending')"
                                                   href="javascript: void(0);">{{ __("Pending") }}</a>
                                                <a class="dropdown-item rounded-3 text-success"
                                                   id="statusAcceptedItemCertificate"
                                                   onclick="changeButtonStatusCertificate('accepted')"
                                                   href="javascript: void(0);">{{ __("Accepted") }}</a>
                                                <a class="dropdown-item rounded-3 text-danger"
                                                   id="statusRejectedItemCertificate"
                                                   onclick="changeButtonStatusCertificate('rejected')"
                                                   href="javascript: void(0);">{{ __("Rejected") }}</a>
                                            </div>
                                        </div>
                                        <div class="d-inline-block pb-1 pt-3">
                                            <button type="button" onclick="saveCertificateForm();"
                                                    class="btn btn-primary waves-effect waves-light text-nowrap">{{__('Save changes')}}</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>


        <div class="modal fade" style="z-index: 99999999999999999999999" id="reject-certificate-media-modal" role="dialog"
             aria-labelledby="scrollableModalTitle" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable " role="document">
                <div class="modal-content rounded-3 border border-danger">
                    <div class="modal-header d-flex justify-content-between">
                        <div class="d-flex text-danger fs-5 gap-1">
                            <div><i class="fa fa-exclamation"></i></div>
                            <div>{{__("Reason for rejection")}}</div>
                        </div>

                        <div>
                            <button class="btn btn-primary"
                                    onclick="rejectCertificateMedia($('#rejectedCertificateMediaText').val())">
                                {{__("Save")}}
                            </button>
                        </div>
                    </div>
                    <div class="modal-body">
                        @component('components.form.textarea',[
                                   'name' => 'rejectedCertificateMediaText',
                                   'label' => 'Enter the rejection reason text...',
                                   'class' => 'text-editor',
                                   'attributes'=>'rows=8 '
                              ])@endcomponent
                    </div>
                </div>
            </div>
        </div>
    </script>

    <script>

        let certificateMode = "add";
        let certificateID = 0;
        let certificateButtonStatus = "";
        let certificateButtonStatusTemp = "";
        let certificateMediaId = 0;
        let certificateTempId = 0;
        let certificateMediaSelectedId = [];
        let OpenRow2 = 0;
        let rejectedCertificateMediaId = 0;

        window.onload = function() {
            document.getElementById('certificate_media_file').addEventListener('change', certificateMediaShowFileName);
        }

        const certificateMediaShowFileName = (event) => {
            const files = event.target.files;
            const fileName = files[0].name;
            $("#uploadCertificateMediaModal").find("#certificate_media_show_file_name").html(fileName);

        }


        function addButtonClickCertificate() {
            $("#form-certificate").removeClass("d-none");
            $("#form-certificate").find('.alert-text-input').text('');
            window.scrollTo(0, $("#form-certificate").offset().top - 140);
            openCertificateForm()
        }

        function openCertificateForm() {
            certificateMode = "add";
            $('.hidden-add-mode').addClass('d-none');
            $("#certificate-container").find("[class*=certificate-box-]").removeClass('shadow border-dark');
            resetFormCertificate();
            $("#form-certificate").find('.certificate-hide').addClass('d-none');
            $("#form-certificate").removeClass('d-none');
        }

        function getCertificateData() {
            let element = '';
            let GetDataUrl = '/api/panel/v1/user/' + UserId + '/certificate';
            $("#certificate-container").html(loadingHtml());
            ajaxSender(GetDataUrl, 'get', 'get', '', function (res) {
                let certificatesData = res.data.certificates;
                let certificatesStatusList = res.data.status;


                let visa_opt = '<option value="" hidden>{{ __("Please choose") }}</option><option value="0">{{ __("unknown") }}</option>';
                $.each(res.data.userVisa, function (k, v) {
                    visa_opt += `<option value="${v.id}" >${v.full_name}</option>`;
                });
                $("#form-certificate").find('#certificate-visa-id').html(visa_opt);

                if (certificatesData.length > 0) {
                    let ele = '';
                    certificatesData.forEach((item) => {
                        let doc = "";
                        if (item?.medias) {
                            item?.medias?.forEach((ele) => {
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

                        element += `
                    <div class="mb-2 cursor-pointer" onclick="cardClickCertificate(${item.id})">
                        <div class="border d-flex flex-column justify-content-between rounded-3 p-3 bg-light shadow-hover certificate-box-${item.id}" style="min-height:143px">
                            <div class="mb-2 d-flex align-items-center justify-content-between">
                                <div class="fw-semibold text-dark my-0 py-1 text-truncate w-100 text-nowrap d-flex gap-1 align-items-center" style="font-size:18px">
                                    <div>${item.title}</div>
                                </div>
                                <div style="text-align:left" class="d-flex">
                                    <div class="fw-normal">${generateCommunicationStatus(item.communication)}</div>
                                   <div class="dropdown">
                                  <div class="fw-normal fs-6 badge badge-soft-primary  rounded-pill px-2 py-1 mx-1"
                                  id="dropdownVisaMenuButton" data-bs-toggle="dropdown" aria-haspopup="true" onclick="event.stopPropagation()" aria-expanded="false" onclick="event.stopPropagation()" aria-expanded="false">${generateVisaList(item.visas)}</div>
                                  <div class="dropdown-menu rounded-3 overfollow-hidden" aria-labelledby="dropdownMenuButton" onclick="event.stopPropagation();">
                                           <select id="changeVisaIdInCertificateRowItem-${item.id}" multiple="multiple" data-item-id="${item.id}" class="form-control select2-multiple" onclick="event.stopPropagation()">${visa_opt}</select>
                                           <button class="d-block my-1 rounded-pill w-100 btn btn-soft-primary" onclick="changeVisaIdInCertificateRowItem(${item.id})">{{ __("Save and update") }}</button>
                                        </div>
                                  </div>

                                  <div class=" mx-1 ">
                                                         ${
                            item.status == "pending" ? "<span class='text-warning fw-semibold bg-white px-1 py-1 text-nowrap rounded-pill text-nowrap' style='font-size:12px'>{{__('Pending')}}</span>"
                                : item.status == "accepted" ? "<span class='text-success fw-semibold bg-white px-1 py-1 text-nowrap rounded-pill text-nowrap' style='font-size:12px'>{{__('Accepted')}}</span>"
                                    : item.status == "rejected" ? "<span class='text-danger fw-semibold bg-white px-1 py-1 text-nowrap rounded-pill text-nowrap' style='font-size:12px'>{{__('Rejected')}}</span>" : ""
                        }
                                    </div>

                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-end">
                                <div class="d-flex align-items-start flex-wrap justify-content-start" style="gap: 20px 30px; min-height:40px">
                                    <div>
                                        <div class="text-muted text-nowrap" style="font-size:12px">{{__("Provider organization")}}</div>
                                        <div class="text-dark text-nowrap" style="font-size:16px">
                                            ${item.company_name ? item.company_name : ''}
                                        </div>
                                    </div>
                                    <div>
                                        <div class="text-muted text-nowrap" style="font-size:12px">{{__("Date of receiving the certificate")}}</div>
                                        <div class="text-dark text-nowrap" style="font-size:16px">
                                            ${item.start_date ? item.show_start_date : '--'}
                                            <span style="font-size:13px" class="d-block text-center text-muted">
                                            ${item.start_date ? ("(" + item.start_date_jalali + ")") : ''}
                                            </span>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="text-muted text-nowrap" style="font-size:12px">{{__("Certificate expiration date")}}</div>
                                        <div class="text-dark text-nowrap" style="font-size:16px">
                                            ${item.end_date ? item.show_end_date : '--'}
                                            <span style="font-size:13px" class="d-block text-center text-muted">
                                            ${item.end_date ? ("(" + item.end_date_jalali + ")") : ''}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-end mt-2">
                                <div>
                                    ${doc && (`<div class="d-flex gap-1 flex-wrap">${doc}</div>`)}
                                </div>
                                <div class="d-flex gap-1">
                                   <div><img src="/assets/images/icon/pen.svg"></div><div class="d-flex"></div>
                                   <div class="dropdown">
                                       <i class="fe-more-vertical" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown"
                                           aria-haspopup="true" onclick="event.stopPropagation()" aria-expanded="false"></i>
                                       <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                           <button type="button" class="dropdown-item" onclick="deleteCertificate(${item.id})">
                                                {{__("Delete")}}
                        </button>
                    </div>
                </div>
             </div>
         </div>
     </div>
    </div>`;

                        $(`#changeVisaIdInCertificateRowItem-${item.id}`).val(returnVisaSelected(item.visas)).change();
                        $(`#changeVisaIdInCertificateRowItem-${item.id}`).trigger('change');
                        reloadSelect2();
                    })
                }else{
                    element = emptyList("{{ __("Empty") }}");
                }
                $("#certificate-container").html(element);
            })

            function generateCommunicationStatus(Communication = null) {
                let row = '';
                if (Communication == "relevent") {
                    row = `<div class="fw-normal fs-6 badge rounded-pill px-2 py-1 mx-1 bg-white badge-soft-success rounded-3  ">مرتبط</div>`;
                } else if (Communication == "not_relevent") {
                    row = `<div class="fw-normal fs-6 badge rounded-pill px-2 py-1 mx-1 bg-white badge-soft-danger rounded-3    ">غیر مرتبط</div>`;
                }
                return row;
            }

            function generateVisaList(visas = []) {
                let row = '';
                if (visas.length != 0) {
                    let length = visas.length;
                    $.each(visas, function (key, value) {
                        row += value?.visa?.full_name;
                        row += (key + 1 == length ? '' : ' , ');
                    })
                }
                return row;
            }


            loading(-1);
        }

        function returnVisaSelected(visas = []) {
            let array = [];
            if (visas.length != 0) {
                $.each(visas, function (key, value) {
                    if(value.visa != null && value.visa.id != null)
                        array.push(value.visa.id);
                })
            }
            return array;
        }

        function addButtonClickCertificate() {
            $("#form-certificate").removeClass("d-none");
            $("#form-certificate").find('.alert-text-input').text('');
            window.scrollTo(0, $("#form-certificate").offset().top - 140);
            openCertificateForm()
        }

        function openCertificateForm() {
            certificateMode = "add";
            $('.hidden-add-mode').addClass('d-none');
            $("#final-work-experience-container").find("[class*=certificate-box-]").removeClass('shadow border-dark');
            resetFormCertificate();
            $("#form-certificate").find('.certificate-hide').addClass('d-none');
            $("#form-certificate").removeClass('d-none');
        }

        function resetFormCertificate() {
            $("#form-certificate").find('#final-work-type').val('').change();
            $("#form-certificate").find('#certificate-visa-id').val('').change();
            $("#certificate-used-for").val('').change();
            $("#form-certificate")[0].reset();
        }

        function cardClickCertificate(id) {
            $("#form-certificate").removeClass('d-none');
            window.scrollTo(0, $("#form-certificate").offset().top - 140);
            editCertificate(id)
        }

        function changeButtonStatusCertificate(status) {
            if (status == "accepted" || status == "accepted_send_translation") {
                $('#certificate-button-status').removeClass('btn-secondary');
                $('#certificate-button-status').removeClass('btn-soft-warning');
                $('#certificate-button-status').removeClass('btn-soft-danger');
                $('#certificate-button-status').addClass('btn-soft-success');
                $('#certificate-reason-reject').addClass('d-none');
                $('#certificate-reject-note').val('');
                $('#certificate-button-status').html(`{{ __("Accepted") }}<i class="mdi mdi-chevron-down"></i>`)
                certificateButtonStatus = "accepted";
            } else if (status == "rejected") {
                $('#certificate-button-status').removeClass('btn-secondary');
                $('#certificate-button-status').removeClass('btn-soft-warning');
                $('#certificate-button-status').removeClass('btn-soft-success');
                $('#certificate-button-status').addClass('btn-soft-danger');
                $('#certificate-reason-reject').removeClass('d-none');
                $('#certificate-button-status').html(`{{ __("Rejected") }}<i class="mdi mdi-chevron-down"></i>`)
                certificateButtonStatus = "rejected";
            } else if (status == "pending") {
                $('#certificate-button-status').removeClass('btn-secondary');
                $('#certificate-button-status').removeClass('btn-soft-success');
                $('#certificate-button-status').removeClass('btn-soft-danger');
                $('#certificate-button-status').addClass('btn-soft-warning');
                $('#certificate-reason-reject').addClass('d-none');
                $('#certificate-reject-note').val('');
                $('#certificate-button-status').html(`{{ __("Pending") }}<i class="mdi mdi-chevron-down"></i>`)
                certificateButtonStatus = "pending";
            }
        }

        function editCertificate(id) {
            loading(1);
            certificateMediaSelectedId = [];
            certificateMode = "update";
            certificateID = id;
            let CertificateVisaID = [];
            $('.hidden-add-mode').removeClass('d-none');
            $("#certificate-container").find("[class*=certificate-box-]").removeClass('shadow border-dark');
            $("#certificate-container").find(`.certificate-box-${id}`).addClass('shadow border-dark');
            $("#form-certificate").find('.certificate-hide').removeClass('d-none');
            resetFormCertificate();
            let GetDataUrl = '/api/panel/v1/user/' + UserId + '/certificate';

            ajaxSender(GetDataUrl, 'get', 'get', '', function (res) {
                $("#form-certificate").removeClass('d-none');
                let visasList = res?.data?.userVisa ?? [];
                res.data.certificates.forEach(function (item) {
                    // definde this function in /user/edit/identity-information/section.blade.php
                    // for note history

                    if (item.id == id) {

                        let visa_opt = '<option value="0">{{ __("unknown") }}</option>';
                        $.each(visasList, function (k, v) {
                            visa_opt += `<option value="${v.id}" ${v.id == item?.visa_id ? 'selected' : ''}>${v.full_name}</option>`;
                        });
                        CertificateVisaID = returnVisaSelected(item.visas);
                        $("#form-certificate").find('#certificate-visa-id').html(visa_opt).val(CertificateVisaID).change();

                        // $("#form-certificate").find('#final-work-visa-id'));
                        if (item.visa_id == 0) {
                            $('.hidden-add-mode').addClass('d-none');
                        } else {
                            $('.hidden-add-mode').removeClass('d-none');
                        }


                        $("#form-certificate").find('#title').val(item.title);
                        $("#form-certificate").find('#company_name').val(item.company_name);
                        $("#form-certificate").find('#start_date').val(item.start_date);
                        $("#form-certificate").find('#end_date').val(item.end_date);
                        $("#form-certificate").find('#link').val(item.link);
                        $("#form-certificate").find('#communication').val(item.communication).change();
                        $("#form-certificate").find('#certificate-reject-note').val(item.reject_note).change();
                        reloadSelect2();


                        changeButtonStatusCertificate(item.status);

                        $("#certificateMedia").html(generateCertificateMedia(item.medias, res.data.user));
                    }
                    loading(-1);
                })
                $('select.select2').select2();
            });



            let docUrl = '/api/panel/v1/categories?category=certificate&with_documents=1';
            ajaxSender(docUrl, 'get', 'get', '', function (res) {
                let row = `<div class='mb-2 mx-1 mt-1' style="calc(100% - 10px);overflow:auto">
                    <input
                      onclick='this.select()'
                      onkeyup='filterItemFinalWorkExp(this)' id='filter-item-final-work-exp'
                      class='form-control form-control-sm w-100 bg-light rounded-3 ${document.dir === "rtl" ? "rtl" : "ltr"}'
                      style="font-size:13px !important;padding:7px 10px !important"
                      placeholder='{{__("Search in list")}}...' type='text'>
                    </input>
                    </div>`;
                row += '<div style="height: 300px;width:500px;overflow: auto">';
                if (res.data.length === 0) {
                    row = "<div class='text-center py-2'>{{__("Nothing found")}}</div>";
                } else {
                    res.data.forEach(function (item, index) {
                        let sub = "";
                        // onclick="selectFinalWorkExpDocument(${subEle.id})"
                        // console.log(finalWorkExperienceMediaSelectedId)
                        item.documents && item.documents?.forEach(function (subEle) {
                            // console.log(finalWorkExperienceMediaSelectedId, subEle)
                            sub += `
                                <a href="javascript: void(0);" for="item${subEle.id}" class="dropdown-item rounded-2 mb-1" >
                                    <input type="checkbox"
                                        onclick="certificateReloadMediaListOnlyInEdit(${subEle.id})"
                                        name="media"
                                        value="${subEle.id}"
                                        id="item${subEle.id}"
                                        ${certificateMediaSelectedId.includes(subEle.id) ? 'checked="checked"' : ("")}>
                                    ${subEle.name}
                                </a>
                            `
                        })
                        row += `  <div id="accordion">
                                    <div class="dropdown-item-work-exp">
                                      <div>
                                        <div class="dropdown-item rounded-2 justify-content-between cursor-pointer fw-bold bg-light mb-1" style="display: flex;padding: 15px !important;" data-bs-toggle="collapse" href="#certificate${index}">
                                            <div>
                                                ${item.name}
                                            </div>
                                            <div>
                                                <i class="fa fa-caret-down"></i>
                                            </div>
                                        </div>
                                      </div>
                                      <div class="px-1 collapse" data-bs-parent="#accordion" id="certificate${index}" >
                                        ${sub}
                                      </div>
                                    </div>`
                    })
                }
                row += '</div>';
                $("#certificate-doc").html(row);
                loading(-1);
            })
        }

        function certificateReloadMediaListOnlyInEdit(selectedID) {
            let Url = '/api/panel/v1/user/' + UserId + '/user-medias';
            let data = new FormData;
            data.append('category', 'certificate');
            data.append('mediaable_id', certificateID);
            data.append('document_id', selectedID)
            $.ajax({
                url: Url,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        loading(-1);
                        flash(value[0], 'error');
                    });
                },
            });

            ajaxSender(
                '{{ url('/') }}/api/panel/v1/user/' + UserId + '/certificate',
                'get',
                'get',
                '',
                function (res) {
                    res.data.certificates.forEach(function (item) {
                        if (item.id == certificateID) {
                            $("#certificateMedia").html(generateCertificateMedia(item.medias));
                        }
                    });
                });
        }

        function saveCertificateForm() {
            // loading(1);
            let method = "POST";
            let Url = ""
            if (certificateMode == "update") {
                Url = '/api/panel/v1/user/' + UserId + '/certificate/' + certificateID;
            } else if (certificateMode == "add") {
                Url = '/api/panel/v1/user/' + UserId + '/certificate';
            }
            let data = new FormData;

            data.append("id", certificateID);
            data.append("title", $("#form-certificate").find('#title').val());
            data.append("company_name", $("#form-certificate").find('#company_name').val());
            data.append("communication", $("#form-certificate").find('#communication').val());

            if ($("#form-certificate").find('#certificate-visa-id').val()) {
                data.append("visa_id", $("#form-certificate").find('#certificate-visa-id').val());
            } else {
                data.append("visa_id", '');
            }

            data.append("link", $("#form-certificate").find('#link').val());
            data.append("start_date", $("#form-certificate").find('#start_date').val());
            data.append("end_date", $("#form-certificate").find('#end_date').val());
            data.append('_token', '{{ csrf_token() }}');

            if (certificateMode == "update") {
                data.append("_method", "PUT");
                method = 'PUT';
                data.append("status", certificateButtonStatus);
                data.append("reject_note", $("#form-certificate").find('#certificate-reject-note').val());
            }  else if (certificateMode == "add")  {
                // data.append("_method", "POST");
                // method = 'POST';
            }

            $.ajax({
                url: Url,
                type: "post",
                _method: method,
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    $("#form-certificate").addClass('d-none');
                    getCertificateData();
                    // loading(-1);
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        // loading(-1);
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function deleteCertificate(id) {
            event.stopPropagation();
            certificateID = id;
            $.confirm({
                title: 'Delete this item?', content: '', buttons: {
                    confirm: {
                        btnClass: 'btn-danger', action: function () {
                            loading(1);
                            let url = "/api/panel/v1/user/" + UserId + "/certificate/" + certificateID;
                            let data = new FormData;
                            data.append('_token', '{{ csrf_token() }}');
                            data.append('_method', "DELETE");
                            data.append('id', certificateID);
                            $.ajax({
                                url: url,
                                type: 'delete',
                                data: data,
                                contentType: false,
                                processData: false,
                                success: function (response) {
                                    $("#form-certificate").addClass('d-none');
                                    getCertificateData();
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
                    }, cancel: function () {
                    },
                }
            });
        }

        function closeCertificateForm() {
            $("#certificate-container").find("[class*=certificate-box-]").removeClass('shadow border-dark');
            resetFormCertificate();
            $("#form-certificate").addClass('d-none');
        }

        function generateCertificateMedia(data, mainData) {
            let mediaStatus = ['pending', 'accepted', 'rejected','accepted_send_translation']
            let row = '<div class="col-12 mb-3" >';
            row += '<table class="table table-centered mb-0">';
            row += '<thead><tr><th>{{ __("File name") }}</th><th class="text-start">{{ __("Action") }}</th></tr></thead>';
            row += '<tbody>';
            if (data.length == 0) {
                row += "<tr>";
                row += "<td colspan='2'><div class='text-center py-2'>{{__("Nothing found")}}</div></td>";
                row += "<tr>";
            } else {
                $.each(data, function (k, v) {
                    certificateMediaSelectedId.push(v.document_id);
                    row += "<tr>";
                    row += '<td style="width: 200px; max-width: 200px;"><h5 class="d-flex align-items-center gap-2 my-0"><i class="far fa-file-pdf fs-3"></i>' + v.full_name + '</h5><span style="font-size: 11px">' + v.updated_at + ' <span> (' + v.updated_at_jalali + ')</span></span></td>';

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
                            row += '<a class="dropdown-item rounded-3 text-warning" onClick="changeMediaStatus(this)" data-category="certificate" data-row-id="' + certificateID + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Pending") }}</a>';
                        }
                        if (value2 == "accepted") {
                            row += '<a class="dropdown-item rounded-3 text-success" onClick="changeMediaStatus(this)" data-category="certificate" data-row-id="' + certificateID + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Accepted") }}</a>';
                        }
                        if (value2 == "rejected") {
                            row += '<a class="dropdown-item rounded-3 text-danger" onClick="changeMediaStatus(this);showHistory(' + v.id + ')" data-category="certificate" data-row-id="' + certificateID + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Rejected") }}</a>';
                        }
                        if (value2 == "accepted_send_translation") {
                            row += '<a class="dropdown-item rounded-3 text-info" onClick="changeMediaStatus(this);showHistory(' + v.id + ')" data-category="certificate" data-row-id="' + certificateID + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Accepted and send to translation") }}</a>';
                        }
                    })
                    row += '</div>';
                    row += '</div>';

                    //end status
                    row += '<div class="d-flex px-1 align-items-center justify-content-start reject_note ' + (v.reject_note == null ? "d-none" : "") + '">';
                    {{--row += '<a href="javascript:void(0)" class="m-2 editable editable-click editable-unsaved media-file-editable me-auto" style="background-color: rgba(0, 0, 0, 0);min-height:15px;font-size:14px;color:red;font-weight:300;border-bottom-color:red !important" data-type="text" data-pk="1"  data-category="final_work_experience" data-row-id="' + finalWorkExperienceID + '" data-user-id="' + UserId + '" data-status="rejected" data-media-id="' + v.id + '" data-emptytext="{{ __("Click to enter the text (reason for rejection)") }}" data-title="{{ __('Reject note') }}">' + (v.reject_note != null ? v.reject_note : "") + '</a>';--}}
                        row += `<div class="text-danger">${
                        v.status !== "accepted"
                            ? v.status !== "accepted_send_translation"
                                ? v.reject_note
                                : "" : ""}</div>`
                    row += '</div>';

                    row += '<div class="d-flex align-items-center justify-content-end gap-2">';
                    if (v.file_url) {
                        row += `<a href="${v.file_url}" download="${(v?.en_name + '-' + mainData?.en_first_name + mainData?.en_last_name + '.' + v?.mimes)}" class="text-secondary font-18 h-color-red"><i class="fa fa-download"></i></a>`;

                        row += '<a href="javascript:void(0)" onclick=openWindow("' + v.file_url + '") class="text-secondary font-22 h-color-red ' + (v.file_url != null ? '' : 'disabled') + '" ' + (v.file_url != null ? '' : 'disabled') + '><i class="fe-eye"></i></a>';
                    }
                    row += '<label class="border px-2 py-1 bg-light cursor-pointer text-nowrap" style="border-radius:10px"><i class="fa fa-upload"></i>  {{__('Upload file')}} '
                    row += '<input onchange="mediaUpload(this)" data-icon="true" data-category="certificate" data-row-id="' + certificateID + '" data-user-id="' + UserId + '" data-status="pending" data-media-id="' + v.id + '" type="file" id="file_' + v.id + '" name="file_' + v.id + '" class="form-control border d-none" style="width: 110px;">';
                    row += '</label>'
                    row += `<i class="mdi mdi-trash-can-outline text-danger fs-3 cursor-pointer" onclick="openDelMediaCertificateModal(${v.id})"></i>`
                    //row += '<a href="javascript:void(0);" data-href="/api/panel/v1/user/' + UserId + '/user-medias/' + v.id + '" title="delete" id="btn_row_' + v.id + '" onclick="deleteLanguageMediaRow(this)" data-function-name="getLanguageStatusData" data-id="2" class="btn btn-link text-danger fs-4 p-1"><i class="mdi mdi-trash-can-outline"></i></a>';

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

        function selectFinalWorkExpDocument(id) {
            loading(1);
            let Url = '/api/panel/v1/user/' + UserId + '/user-medias';
            let data = new FormData;
            data.append('category', 'work_experience');
            data.append('mediaable_id', finalWorkExperienceID);
            data.append('document_id', id)
            $.ajax({
                url: Url,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    getFinalWorkExperienceData();
                    editFinalWorkExperience(finalWorkExperienceID);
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

        function openDelMediaCertificateModal(id) {
            certificateMediaId = id;
            $.confirm({
                title: 'Delete this item?', content: '', buttons: {
                    confirm: {
                        btnClass: 'btn-danger', action: function () {
                            loading(1);
                            let url = "/api/panel/v1/user/" + UserId + "/user-medias/" + id;
                            let data = new FormData;
                            data.append('_token', '{{ csrf_token() }}');
                            data.append('_method', "DELETE");
                            data.append('id', id);
                            data.append('certificate_id', certificateID);
                            $.ajax({
                                url: url,
                                type: 'delete',
                                data: data,
                                contentType: false,
                                processData: false,
                                success: function (response) {
                                    editCertificate(certificateID);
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
                    }, cancel: function () {
                    },
                }
            });
        }

        function changeVisaIdInCertificateRowItem(id) {
            let work_id = $("#changeVisaIdInCertificateRowItem-" + id).attr('data-item-id');
            let visa_id = $("#changeVisaIdInCertificateRowItem-" + id).val();

            let Url = '/api/panel/v1/user/' + UserId + '/certificate/' + work_id;
            let data = new FormData;
            data.append('_token', '{{ csrf_token() }}');
            data.append("_method", 'PATCH');
            data.append("id", work_id);
            data.append("visa_id", visa_id);
            data.append("only_change", 'visa_id');

            $.ajax({
                url: Url,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    $("#form-certificate").addClass('d-none');
                    getCertificateData();
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function saveCertificateMediaForm(){
            let parent = $("#uploadCertificateMediaModal");
            let title = $(parent).find("input#certificate_media_title").val();
            let file = $(parent).find("input#certificate_media_file")[0].files[0];
            if(title == null || file == null){
                alert("{{ __('Choose file') }}");
                return false;
            }
            loading(1);
            let formSubmitUrl = '{{ url('/') }}/api/panel/v1/user/' + UserId + '/certificate-media';
            let fd = new FormData();
            fd.append('certificate_id', certificateID);
            fd.append('title', title);
            fd.append('file', file);
            fd.append('_method', "post");
            fd.append('_token', '{{ csrf_token() }}');
            $.ajax({
                url: formSubmitUrl,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    getCertificateData()
                    editCertificate(certificateID)
                    $("#uploadCertificateMediaModal").modal("hide");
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

        function changeCertificateMediaStatus(object){
            let category = $(object).attr('data-category');
            let mediaCategory = $(object).attr('data-category');
            let user_id = $(object).attr('data-user-id');
            let status = $(object).attr('data-status');
            let media_id = $(object).attr('data-media-id');
            rejectedCertificateMediaId = $(object).attr('data-media-id');
            let mediaable_id = $(object).attr('data-row-id');
            let rejectedMediaableId = $(object).attr('data-row-id');

            OpenRow2 = $(object).attr('data-row-id');

            if (status == "rejected") {
                $("#reject-certificate-media-modal").modal('show');
            } else {
                UpdateCertificateMediaStatus(category, status, media_id, "");
            }
        }

        function rejectCertificateMedia(text) {
            UpdateCertificateMediaStatus('certificate', "rejected", rejectedCertificateMediaId, text);
            $("#reject-certificate-media-modal").modal('hide');
            tinymce.activeEditor.setContent('');
            $('#rejectedCertificateMediaText').val('');
        }

        function UpdateCertificateMediaStatus(category, status, media_id, reject_note = '') {
            loading(+1)
            let fd = new FormData();
            fd.append('_method', "PATCH");
            fd.append('_token', '{{ csrf_token() }}');
            fd.append('id', media_id);
            fd.append('status', status);
            fd.append('category', category);
            if(status == "accepted"){
                fd.append('reject_note', "");
            }else if (status == "rejected" && reject_note != '' && reject_note != null) {
                fd.append('reject_note', reject_note);
            }
            let formSubmitUrl = "{{ url('/') }}/api/panel/v1/user/" + UserId + "/certificate-media/" + media_id;
            $.ajax({
                url: formSubmitUrl,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    flash('{{__("update successfully")}}', 'success');
                    loading(-1)
                    // for note history
                    if (response.data)
                    {
                        addToGlobalUserMedia([response.data],true);
                    }
                    getCertificateData();
                    editCertificate(certificateID);
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        loading(-1)
                        flash(value[0], 'error');
                    });
                },
            });
        }
    </script>
@endpush
