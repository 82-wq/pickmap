<div class="modal fade" id="CertificateEditModal" tabindex="-1" role="dialog"
     aria-labelledby="exampleModalLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <span class="loadingModal d-none"><x-spinner-15px color="text-primary"/></span>
                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form class="form pb-3" method="post" enctype="multipart/form-data" id="CertificateEditFormModal">
                    <input type="hidden" name="id" id="id">
                    @csrf
                    <div class="row form_location_information">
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
                                <button type="button" onclick="saveCertificateForm(this);" class="btn btn-primary waves-effect waves-light text-nowrap">
                                    <span class="loadingModal d-none"><x-spinner-15px color="text-white"/></span>
                                    {{__('Save changes')}}</button>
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
        let CertificateEditModalParent = $('#CertificateEditModal');
        let certificateMediaSelectedId = [];
        let certificateID = 0;
        let LoadMediaBox = true;
        let certificateMode = 'ADD';
        {{--let UserId = '{{ request()->get('user_id') }}';--}}
        $('#CertificateEditModal').on('show.bs.modal', function (event) {
            let certificateID = $(event.relatedTarget).data('id');
            resetFormById('CertificateEditFormModal');
            LoadMediaBox=true;
            CertificateEditModalParent.find('select').val('').change();
            if (certificateID != 0) {
                // GetMediaList('certificate', '#certificate-doc', certificateID);
                CertificateEditModalParent.find('.hidden-add-mode').removeClass('d-none');
                certificateMode = "UPDATE"
                EditCertificateData(certificateID);

            } else {
                certificateMode = 'ADD'
                CertificateEditModalParent.find('.hidden-add-mode').addClass('d-none');
                CertificateEditModalParent.find('#id').val('0');
            }
        });

        function EditCertificateData(id) {
            let CertificateVisaID = [];
            let GetDataUrl = '/api/panel/v1/user/' + UserId + '/certificate';
            openLoading(true, 'loadingModal');
            ajaxSender(GetDataUrl, 'get', 'get', '', function (res) {
                let visasList = res?.data?.userVisa ?? [];
                let item = res?.data?.certificates?.filter((ii) => ii.id === id)[0];


                let MediaSelectedIds = [];
                item?.medias?.map((i) => MediaSelectedIds.push(i?.document_id))
                localStorage.setItem('MediaSelectedIds',JSON.stringify(MediaSelectedIds));
                if (LoadMediaBox) {
                    LoadMediaBox = false;
                    GetMediaList('certificate', '#certificate-doc', item.id);
                }

                let visa_opt = '<option value="0">{{ __("unknown") }}</option>';
                $.each(visasList, function (k, v) {
                    visa_opt += `<option value="${v.id}" ${v.id == item?.visa_id ? 'selected' : ''}>${v.full_name}</option>`;
                });
                CertificateVisaID = returnVisaSelected(item?.visas??[]);
                CertificateEditModalParent.find('#certificate-visa-id').html(visa_opt);
                CertificateEditModalParent.find('#certificate-visa-id').val(CertificateVisaID).change();

                // $("#form-certificate").find('#final-work-visa-id'));
                if (item.visa_id == 0) {
                    $('.hidden-add-mode').addClass('d-none');
                } else {
                    $('.hidden-add-mode').removeClass('d-none');
                }


                CertificateEditModalParent.find('#id').val(item?.id);
                CertificateEditModalParent.find('#title').val(item.title);
                CertificateEditModalParent.find('#company_name').val(item.company_name);
                CertificateEditModalParent.find('#start_date').val(item.start_date);
                CertificateEditModalParent.find('#end_date').val(item.end_date);
                CertificateEditModalParent.find('#link').val(item.link);
                CertificateEditModalParent.find('#communication').val(item.communication).change();
                CertificateEditModalParent.find('#certificate-reject-note').val(item.reject_note).change();
                reloadSelect2();


                changeButtonStatusCertificate(item.status);

                // $("#certificateMedia").html(generateCertificateMedia(item.medias, res.data.user));
                CertificateEditModalParent.find("#certificateMedia").html(
                    generateMediaRowsMain(
                        item.medias,
                        'certificate',
                        certificateID,
                        res.data.user
                    )
                );
                openLoading(false, 'loadingModal');
                reloadSelect2()
            });
        }

        {{--function FetchMedia(id) {--}}
        {{--    let docUrl = '/api/panel/v1/categories?category=certificate&with_documents=1';--}}
        {{--    ajaxSender(docUrl, 'get', 'get', '', function (res) {--}}
        {{--        let row = `<div class='mb-2 mx-1 mt-1' style="calc(100% - 10px);overflow:auto">--}}
        {{--            <input--}}
        {{--              onclick='this.select()'--}}
        {{--              onkeyup='filterItemFinalWorkExp(this)' id='filter-item-final-work-exp'--}}
        {{--              class='form-control form-control-sm w-100 bg-light rounded-3 ${document.dir === "rtl" ? "rtl" : "ltr"}'--}}
        {{--              style="font-size:13px !important;padding:7px 10px !important"--}}
        {{--              placeholder='{{__("Search in list")}}...' type='text'>--}}
        {{--            </input>--}}
        {{--            </div>`;--}}
        {{--        row += '<div style="height: 300px;width:500px;overflow: auto">';--}}
        {{--        if (res.data.length == 0) {--}}
        {{--            row = "<div class='text-center py-2'>{{__("Nothing found")}}</div>";--}}
        {{--        } else {--}}
        {{--            res.data.forEach(function (item, index) {--}}
        {{--                let sub = "";--}}
        {{--                // onclick="selectFinalWorkExpDocument(${subEle.id})"--}}
        {{--                // console.log(finalWorkExperienceMediaSelectedId)--}}
        {{--                item.documents && item.documents?.forEach(function (subEle) {--}}
        {{--                    // console.log(finalWorkExperienceMediaSelectedId, subEle)--}}
        {{--                    sub += `--}}
        {{--                        <a href="javascript: void(0);" for="item${subEle.id}" class="dropdown-item rounded-2 mb-1" >--}}
        {{--                            <input type="checkbox"--}}
        {{--                                onclick="certificateReloadMediaListOnlyInEdit(${subEle.id})"--}}
        {{--                                name="media"--}}
        {{--                                value="${subEle.id}"--}}
        {{--                                id="item${subEle.id}"--}}
        {{--                                ${certificateMediaSelectedId.includes(subEle.id) ? 'checked="checked"' : ("")}>--}}
        {{--                            ${subEle.name}--}}
        {{--                        </a>--}}
        {{--                    `--}}
        {{--                })--}}
        {{--                row += `  <div id="accordion">--}}
        {{--                            <div class="dropdown-item-work-exp">--}}
        {{--                              <div>--}}
        {{--                                <div class="dropdown-item rounded-2 justify-content-between cursor-pointer fw-bold bg-light mb-1" style="display: flex;padding: 15px !important;" data-bs-toggle="collapse" href="#certificate${index}">--}}
        {{--                                    <div>--}}
        {{--                                        ${item.name}--}}
        {{--                                    </div>--}}
        {{--                                    <div>--}}
        {{--                                        <i class="fa fa-caret-down"></i>--}}
        {{--                                    </div>--}}
        {{--                                </div>--}}
        {{--                              </div>--}}
        {{--                              <div class="px-1 collapse" data-bs-parent="#accordion" id="certificate${index}" >--}}
        {{--                                ${sub}--}}
        {{--                              </div>--}}
        {{--                            </div>`--}}
        {{--            })--}}
        {{--        }--}}
        {{--        row += '</div>';--}}
        {{--        $("#certificate-doc").html(row);--}}
        {{--        loading(-1);--}}
        {{--    })--}}
        {{--}--}}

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


        {{--function generateCertificateMedia(data, mainData) {--}}
        {{--    let mediaStatus = ['pending', 'accepted', 'rejected', 'accepted_send_translation']--}}
        {{--    let row = '<div class="col-12 mb-3" >';--}}
        {{--    row += '<table class="table table-centered mb-0">';--}}
        {{--    row += '<thead><tr><th>{{ __("File name") }}</th><th class="text-start">{{ __("Action") }}</th></tr></thead>';--}}
        {{--    row += '<tbody>';--}}
        {{--    if (data.length == 0) {--}}
        {{--        row += "<tr>";--}}
        {{--        row += "<td colspan='2'><div class='text-center py-2'>{{__("Nothing found")}}</div></td>";--}}
        {{--        row += "<tr>";--}}
        {{--    } else {--}}
        {{--        $.each(data, function (k, v) {--}}
        {{--            certificateMediaSelectedId.push(v.document_id);--}}
        {{--            row += "<tr>";--}}
        {{--            row += '<td style="width: 200px; max-width: 200px;"><h5 class="d-flex align-items-center gap-2 my-0"><i class="far fa-file-pdf fs-3"></i>' + v.full_name + '</h5><span style="font-size: 11px">' + v.updated_at + ' <span> (' + v.updated_at_jalali + ')</span></span></td>';--}}

        {{--            row += '<td style="min-width: 150px" class="d-flex justify-content-between align-items-center flex-wrap">';--}}

        {{--            //start status--}}
        {{--            row += '<div class="btn-group btn-group-sm">';--}}
        {{--            if (mediaStatus.includes(v.status)) {--}}
        {{--                if (v.status == 'pending') {--}}
        {{--                    row += '<button type="button" class="btn btn-soft-warning rounded-pill  dropdown-toggle my-1" data-bs-toggle="dropdown">{{ __("Pending") }}<i class="mdi mdi-chevron-down"></i></button>';--}}
        {{--                } else if (v.status == 'accepted') {--}}
        {{--                    row += '<button type="button" class="btn btn-soft-success rounded-pill dropdown-toggle my-1" data-bs-toggle="dropdown">{{ __("Accepted") }}<i class="mdi mdi-chevron-down"></i></button>';--}}
        {{--                } else if (v.status == 'rejected') {--}}
        {{--                    row += '<button type="button" class="btn btn-soft-danger rounded-pill dropdown-toggle my-1" data-bs-toggle="dropdown">{{ __("Rejected") }}<i class="mdi mdi-chevron-down"></i></button>';--}}
        {{--                } else if (v.status == 'accepted_send_translation') {--}}
        {{--                    row += '<button type="button" class="btn btn-soft-info rounded-pill dropdown-toggle my-1" data-bs-toggle="dropdown">{{ __("Accepted and send to translation") }}<i class="mdi mdi-chevron-down"></i></button>';--}}
        {{--                }--}}
        {{--            } else {--}}
        {{--                row += '<div type="button" class="bg-light py-1 px-2 rounded-pill my-1">{{ __("No media") }}</div>';--}}
        {{--            }--}}
        {{--            row += '<div class="dropdown-menu rounded-3">';--}}

        {{--            $.each(mediaStatus, function (key2, value2) {--}}
        {{--                if (value2 == "pending") {--}}
        {{--                    row += '<a class="dropdown-item rounded-3 text-warning" onClick="changeMediaStatus(this)" data-category="certificate" data-row-id="' + certificateID + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Pending") }}</a>';--}}
        {{--                }--}}
        {{--                if (value2 == "accepted") {--}}
        {{--                    row += '<a class="dropdown-item rounded-3 text-success" onClick="changeMediaStatus(this)" data-category="certificate" data-row-id="' + certificateID + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Accepted") }}</a>';--}}
        {{--                }--}}
        {{--                if (value2 == "rejected") {--}}
        {{--                    row += '<a class="dropdown-item rounded-3 text-danger" onClick="changeMediaStatus(this);showHistory(' + v.id + ')" data-category="certificate" data-row-id="' + certificateID + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Rejected") }}</a>';--}}
        {{--                }--}}
        {{--                if (value2 == "accepted_send_translation") {--}}
        {{--                    row += '<a class="dropdown-item rounded-3 text-info" onClick="changeMediaStatus(this);showHistory(' + v.id + ')" data-category="certificate" data-row-id="' + certificateID + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Accepted and send to translation") }}</a>';--}}
        {{--                }--}}
        {{--            })--}}
        {{--            row += '</div>';--}}
        {{--            row += '</div>';--}}

        {{--            //end status--}}
        {{--            row += '<div class="d-flex px-1 align-items-center justify-content-start reject_note ' + (v.reject_note == null ? "d-none" : "") + '">';--}}
        {{--            --}}{{--row += '<a href="javascript:void(0)" class="m-2 editable editable-click editable-unsaved media-file-editable me-auto" style="background-color: rgba(0, 0, 0, 0);min-height:15px;font-size:14px;color:red;font-weight:300;border-bottom-color:red !important" data-type="text" data-pk="1"  data-category="final_work_experience" data-row-id="' + finalWorkExperienceID + '" data-user-id="' + UserId + '" data-status="rejected" data-media-id="' + v.id + '" data-emptytext="{{ __("Click to enter the text (reason for rejection)") }}" data-title="{{ __('Reject note') }}">' + (v.reject_note != null ? v.reject_note : "") + '</a>';--}}
        {{--                row += `<div class="text-danger">${v.status !== "accepted" ? v.reject_note : ""}</div>`--}}
        {{--            row += '</div>';--}}

        {{--            row += '<div class="d-flex align-items-center justify-content-end gap-2">';--}}
        {{--            if (v.file_url) {--}}
        {{--                row += `<a href="${v.file_url}" download="${(v?.en_name + '-' + mainData?.en_first_name + mainData?.en_last_name + '.' + v?.mimes)}" class="text-secondary font-18 h-color-red"><i class="fa fa-download"></i></a>`;--}}

        {{--                row += '<a href="javascript:void(0)" onclick=openWindow("' + v.file_url + '") class="text-secondary font-22 h-color-red ' + (v.file_url != null ? '' : 'disabled') + '" ' + (v.file_url != null ? '' : 'disabled') + '><i class="fe-eye"></i></a>';--}}
        {{--            }--}}
        {{--            row += '<label class="border px-2 py-1 bg-light cursor-pointer text-nowrap" style="border-radius:10px"><i class="fa fa-upload"></i>  {{__('Upload file')}} '--}}
        {{--            row += '<input onchange="mediaUpload(this)" data-icon="true" data-category="certificate" data-row-id="' + certificateID + '" data-user-id="' + UserId + '" data-status="pending" data-media-id="' + v.id + '" type="file" id="file_' + v.id + '" name="file_' + v.id + '" class="form-control border d-none" style="width: 110px;">';--}}
        {{--            row += '</label>'--}}
        {{--            row += `<i class="mdi mdi-trash-can-outline text-danger fs-3 cursor-pointer" onclick="openDelMediaCertificateModal(${v.id})"></i>`--}}
        {{--            //row += '<a href="javascript:void(0);" data-href="/api/panel/v1/user/' + UserId + '/user-medias/' + v.id + '" title="delete" id="btn_row_' + v.id + '" onclick="deleteLanguageMediaRow(this)" data-function-name="getLanguageStatusData" data-id="2" class="btn btn-link text-danger fs-4 p-1"><i class="mdi mdi-trash-can-outline"></i></a>';--}}

        {{--            row += '</div>';--}}

        {{--            row += '</td>';--}}

        {{--            row += "</tr>";--}}
        {{--        })--}}
        {{--    }--}}
        {{--    row += '</tbody>';--}}
        {{--    row += '</table>';--}}
        {{--    row += '</div>';--}}

        {{--    return row;--}}
        {{--}--}}

        function returnVisaSelected(visas = []) {
            let array = [];
            if (visas.length != 0) {
                $.each(visas, function (key, value) {
                    if (value.visa != null && value.visa.id != null)
                        array.push(value.visa.id);
                })
            }
            return array;
        }


        function saveCertificateForm() {
            openLoading(true, 'loadingModal');
            let method = "POST";
            let data = new FormData;
            let Url = ""
            if (certificateMode == "UPDATE") {
                Url = '/api/panel/v1/user/' + UserId + '/certificate/' + CertificateEditModalParent.find('#id').val();
            } else if (certificateMode == "ADD") {
                Url = '/api/panel/v1/user/' + UserId + '/certificate';
            }



            data.append("title", CertificateEditModalParent.find('#title').val());
            data.append("company_name", CertificateEditModalParent.find('#company_name').val());
            data.append("communication", CertificateEditModalParent.find('#communication').val());

            if (CertificateEditModalParent.find('#certificate-visa-id').val()) {
                data.append("visa_id", CertificateEditModalParent.find('#certificate-visa-id').val());
            } else {
                // data.append("visa_id", '');
            }

            data.append("link", CertificateEditModalParent.find('#link').val());
            data.append("start_date", CertificateEditModalParent.find('#start_date').val());
            data.append("end_date", CertificateEditModalParent.find('#end_date').val());
            data.append('_token', '{{ csrf_token() }}');

            if (certificateMode == "UPDATE") {
                data.append("_method", "PUT");
                method = 'PUT';
                data.append("status", certificateButtonStatus);
                data.append("id", CertificateEditModalParent.find('#id').val());
                data.append("reject_note", $("#form-certificate").find('#certificate-reject-note').val());
            }  else if (certificateMode == "ADD")  {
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
                    GetCertificateData();
                    $('#CertificateEditModal').modal('hide')
                    openLoading(false, 'loadingModal');
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        openLoading(false, 'loadingModal');
                        flash(value[0], 'error');
                    });
                },
            });
        }
    </script>
@endpush
