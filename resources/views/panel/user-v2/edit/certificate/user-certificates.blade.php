<div class="card">
    <div class="card-body">
        <div class="d-flex align-items-center pt-1 justify-content-start gap-2">
            <h3 class="fw-bold">
                <span class="loading d-none"><x-spinner-15px color="text-primary"/></span>
                {{ __("Certificate") }}
            </h3>
            <div class="ms-auto d-flex align-items-center gap-1">
                <button class="btn btn-primary" data-id="0" id="0"  data-bs-target="#CertificateEditModal" data-bs-toggle="modal">
                    <i class="fe-plus"></i>
                    {{ __("Add") }}
                </button>
            </div>
        </div>
    </div>

    <div class="card-body" id="CertificateBody">
    </div>
</div>

@include('panel.user-v2.edit.certificate.CertificateEditModal')

@push('js')
    <script>
        let CertificateParent = $("#UserFinalWorkExperiences");
        let CertificateBody = $("#CertificateBody");
        let FinalWorkExperienceVisaIDArray = [];
        $(document).ready(function () {

            setTimeout(function() {
                GetCertificateData();
            }, 1000);
        });

        function GetCertificateData() {
            openLoading(true)
            let element = '';
            let GetDataUrl = '/api/panel/v1/user/' + UserId + '/certificate';
            CertificateBody.html(loadingHtml());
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
                        let DELETEURL = '{{ url('/') }}/api/panel/v1/user/' + UserId + '/certificate/'+item.id;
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
                    <div class="mb-2 cursor-pointer">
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
                                   <div  data-id="${item.id}" id="${item.id}" data-bs-target="#CertificateEditModal" data-bs-toggle="modal"><img src="/assets/images/icon/pen.svg"></div><div class="d-flex"></div>
                                   <div class="dropdown">
                                       <i class="fe-more-vertical" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown"
                                           aria-haspopup="true" onclick="event.stopPropagation()" aria-expanded="false"></i>
                                       <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                           <button type="button" data-href="${DELETEURL}" data-section="certificate" class="dropdown-item" onclick="DeleteRowItem(this)">
                                                {{__("Delete")}}
                        </button>
                    </div>
                </div>
             </div>
         </div>
     </div>
    </div>`;

                        // $(`#changeVisaIdInCertificateRowItem-${item.id}`).val(returnVisaSelected(item.visas)).change();
                        // $(`#changeVisaIdInCertificateRowItem-${item.id}`).trigger('change');
                        reloadSelect2();
                    })
                }else{
                    element = emptyList("{{ __("Empty") }}");
                }
                CertificateBody.html(element);
                openLoading(false)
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
                    GetCertificateData();
                    flash(response.message, 'success');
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
