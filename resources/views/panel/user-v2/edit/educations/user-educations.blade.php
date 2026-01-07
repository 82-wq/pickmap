<div class="card" id="UserEducation">
    <div class="card-body">
        <div class="d-flex align-items-center pt-1 justify-content-start gap-2">
            <h3 class="fw-bold">
                {{ __("Educational status") }}
            </h3>
            <div class="form-check me-3 form-switch">
                <label class="form-check-label m-0 mx-1" for="is_education_force_check">
                    {{ __("Be mandatory") }}
                </label>
                <input onchange="educationForceChange(this)"
                       type="checkbox"
                       name="is_education_force_check"
                       class="form-check-input bg-green-color"
                       id="is_education_force_check"
                       style="width: 40px;height:20px"
                >
                <span class="loading d-none"><x-spinner-15px color="text-primary"/></span>
            </div>
            <div class="ms-auto d-flex align-items-center gap-1">
                <button class="btn btn-primary" data-id="0" id="0" data-bs-target="#educationEditModal"
                        data-bs-toggle="modal">
                    <i class="fe-plus"></i>
                    {{ __("Add") }}
                </button>
                <div class="btn-group" id="educational-status-items"></div>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-12 col-lg-5 last-certificates mb-0">
                <div class="d-flex gap-2 align-content-center align-items-center">
                    <label class="m-0 form-label fw-bold" style="min-width: 25%;">{{ __("Last educational certificate") }}</label>
                    <select class="form-control select2" name="changeUserEducationLast"
                            id="changeUserEducationLast" onchange="changeUserEducationLast(this)">
                        @foreach(\App\Constants\EducationConstant::CERTIFICATES as $certificate)
                            <option value="{{$certificate}}">{{ __($certificate) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row mb-3 mt-2 row px-0" id="education-list"></div>
    </div>
</div>

@include('panel.user-v2.edit.educations.educationEditModal')

@push('js')
    <script>
        let UserEducation = $("#UserEducation");
        let UserEducationList = $("#education-list");

        $(document).ready(function () {
            GetEducationData();
        });

        function GetEducationData() {
            UserEducationList.html(loadingHtml());

            let Url = '/api/panel/v1/user/' + UserId + '/educations';
            let listItem = '';
            ajaxSender(Url, 'get', 'get', '', function (res) {
                let data = res.data;
                let educationStatus = res.data.education_status;
                let educationStatusList = res.data.status;
                $("#changeUserEducationLast").val(data.education_last_certificate).change();
                if (res.data.is_education_force) {
                    $('#is_education_force').removeClass('d-none');
                    $('#is_education_force_check').prop('checked', true);
                } else {
                    $('#is_education_force').addClass('d-none');
                    $('#is_education_force_check').prop('checked', false);
                }

                $.each(data.educations, function (key, value) {
                    let DELETEURL = '{{ url('/') }}/api/panel/v1/user/' + UserId + '/educations/'+value.id;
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
                                   <div class="cursor-pointer" data-id="${value.id}" id="${value.id}" data-bs-target="#educationEditModal"
                        data-bs-toggle="modal"><img src="/assets/images/icon/pen.svg"></div><div class="d-flex"></div>
                                   <div class="dropdown">
                                        <i class="fe-more-vertical p-1" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown"
                                           aria-haspopup="true" onclick="event.stopPropagation()" aria-expanded="false">
                                        </i>
                                       <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                           <button type="button" data-href="${DELETEURL}" data-section="education" class="dropdown-item" onclick="DeleteRowItem(this)">
                                                {{__("Delete")}}
                    </button>
                </div>
            </div>
        </div>
      </div>
  </div>
</div>`

                });
                UserEducationList.html(listItem);
                GenerateSectionStatus('education_status', res.data.status, res.data.education_status, '#educational-status-items');

                reloadSelect2();
            })

        }

        function educationForceChange(object) {
            let Url = '{{ url('/') }}/api/panel/v1/user/' + UserId;
            let fd = new FormData();
            fd.append('_method', "PATCH");
            fd.append('_token', '{{ csrf_token() }}');
            fd.append('is_education_force', ($(object).is(':checked') ? 1 : 0));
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

        function changeUserEducationLast(object) {
            let url = '{{ url('/') }}/api/panel/v1/user/' + UserId;
            let val = $(object).val();
            let data = 'education_last_certificate=' + val;
            openLoading(true);
            ajaxSender(url, 'post', 'PATCH', data, function (res) {
                //GetEducationData();
                openLoading(false);
                flash('{{__("update successfully")}}', 'success');
            });
        }
    </script>

@endpush
