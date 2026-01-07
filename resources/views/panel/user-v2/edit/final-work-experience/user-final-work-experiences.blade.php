<div class="card" id="UserFinalWorkExperiences">
    <div class="card-body">
        <div class="d-flex align-items-center pt-1 justify-content-start gap-2">
            <h3 class="fw-bold">
                {{ __("Final work experience") }}
            </h3>
            <div class="form-check form-switch d-flex align-items-center gap-1">
                <input class="form-check-input bg-green-color" onchange="finalWorkExperienceForceChange(this)"
                       name="is_final_work_experience_force_check"
                       id="is_final_work_experience_force_check"
                       style="width: 40px;height:20px"
                       type="checkbox">
                <label class="form-check-label mb-0"
                       for="flexSwitchCheckDefault">{{ __("Be mandatory") }}</label>

                <span class="loading d-none"><x-spinner-15px color="text-primary"/></span>
            </div>


            <div class="ms-auto d-flex align-items-center gap-1">
                <div class="work_experiences_archive_count d-none">
                    <button class="btn btn-light btn-sm text-primary border" data-bs-target="#archiveWorkExpModal" data-bs-toggle="modal">
                        <i class="fas fa-list-ol"></i>
                        <span>{{__("Show archive")}}</span>
                    </button>
                </div>
                <div>
                    <button class="btn btn-light btn-sm text-primary border" onclick="archiveWorkExp();">
                        <i class="far fa-file-archive"></i>
                        <span>{{__("Move to archive")}}</span>
                    </button>
                </div>
{{--                <div>--}}
{{--                    <button class="btn btn-light btn-sm  text-primary border"   data-bs-target="#moveToFinalWorkExperienceModal" data-bs-toggle="modal" >--}}
{{--                        <img src="/assets/images/icon/directboxreceive.svg">--}}
{{--                        <span>{{__("Receive primary records")}}</span>--}}
{{--                    </button>--}}
{{--                </div>--}}
                <div class="ms-auto d-flex align-items-center gap-1">
                    <button class="btn btn-primary" data-id="0" id="0" data-bs-target="#finalWorkExperiencesEditModal"
                            data-bs-toggle="modal">
                        <i class="fe-plus"></i>
                        {{ __("Add") }}
                    </button>
                    <div class="btn-group" id="final-work-status-items"></div>
                </div>
            </div>


        </div>
    </div>
    <div class="card-body">
        <div class="row mb-3 mt-2 row px-0" id="final-work-experiences-list"></div>
    </div>
</div>


@include('panel.user-v2.edit.final-work-experience.archiveWorkExpModal')
{{--@include('panel.user-v2.edit.final-work-experience.moveToFinalWorkExperienceModal')--}}
@include('panel.user-v2.edit.final-work-experience.finalWorkExperiencesEditModal')

@push('js')
    <script>
        let UserFinalWorkExperiencesParent = $("#UserFinalWorkExperiences");
        let FinalWorkExperiencesStatusList = $("#final-work-experiences-list");
        let FinalWorkExperienceVisaIDArray = [];
        let FinalWorkExperienceUseForItemArray = [];
        $(document).ready(function () {
            getFinalWorkExperienceData();
        });
        function getFinalWorkExperienceData(){
            FinalWorkExperiencesStatusList.html(loadingHtml());
            let element = '';
            let GetDataUrl = '/api/panel/v1/user/' + UserId + '/work-experiences?type=scenario';
            ajaxSender(GetDataUrl, 'get', 'get', '', function (res) {
                let workExperienceData = res.data.work_experiences;
                let work_experiences_archive_count = res.data.work_experiences_archive_count;
                FinalWorkExperienceVisaID = res.data.userVisa;
                FinalWorkExperienceUseForItemArray = res.data.used_for_list;

                let visa_opt = '<option value="" hidden>{{ __("Please choose") }}</option><option value="0">{{ __("unknown") }}</option>';
                $.each(res.data.userVisa, function (k, v) {
                    visa_opt += `<option value="${v.id}">${v.full_name}</option>`;
                });
                // $("#form-final-work-experience").find('#final-work-visa-id').html(visa_opt);

                if (work_experiences_archive_count == 0) {
                    $(".work_experiences_archive_count").addClass('d-none');
                } else {
                    $(".work_experiences_archive_count").removeClass('d-none');
                }

                let ele = '';
                workExperienceData.forEach((item) => {
                    let DELETEURL = '{{ url('/') }}/api/panel/v1/user/' + UserId + '/work-experiences/'+item.id;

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
                        <div class="border d-flex flex-column justify-content-between rounded-3 p-3 bg-light shadow-hover final-work-exp-box-${item.id}" style="min-height:143px">
                            <div class="mb-2 d-flex align-items-center justify-content-between">
                                <div class="fw-semibold text-dark my-0 py-1 text-truncate w-100 text-nowrap d-flex gap-1 align-items-center" style="font-size:18px">
                                    <div>${item.title}</div>
                                    <div>-</div>
                                    <div class="fw-normal fs-5">${item.company}</div>
                                    <div class="fw-normal fs-6 text-muted">${item.code ? item.code : ''}</div>
                                </div>
                                <div style="text-align:left" class="d-flex">
                                <div class="fw-normal fs-6 badge btn-soft-success  rounded-pill px-2 py-1 mx-1"
                                data-id="${item.id}"
                                onclick="event.stopPropagation();duplicateFinalWorkExperience(this)"><i class="fas fa-copy mx-1"></i>{{__("Duplicate")}}</div>

                                   <div class="dropdown">
                                  <div class="fw-normal fs-6 badge badge-soft-primary  rounded-pill px-2 py-1 mx-1"
                                  id="dropdownVisaMenuButton" data-bs-toggle="dropdown" aria-haspopup="true" onclick="event.stopPropagation()" aria-expanded="false" onclick="event.stopPropagation()" aria-expanded="false">${item.visa_id == 0 ? "{{ __('unknown') }}" : item?.visa?.full_name ?? ''}</div>
                                  <div class="dropdown-menu rounded-3 overfollow-hidden" aria-labelledby="dropdownMenuButton" onclick="event.stopPropagation()">
                                           <select id="changeVisaIdInFinalWorkExpRowItem" data-item-id="${item.id}" class="select2 form-control" onclick="event.stopPropagation()" onchange="changeVisaIdInFinalWorkExpRowItem(this)">${visa_opt}</select>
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
                                        <div class="text-muted text-nowrap" style="font-size:12px">{{__("Type of Activity")}}</div>
                                        <div class="text-dark text-nowrap" style="font-size:16px">
                                            ${item.type ? item.type === "full_time" ? '{{__("Full time")}}' : '{{__("Part time")}}' : ''}
                                        </div>
                                    </div>
                                    <div>
                                        <div class="text-muted text-nowrap" style="font-size:12px">{{__("Used for")}}</div>
                                        <div class="text-dark text-nowrap" style="font-size:16px">
                                            ${item.used_for.length ? item.used_for?.map((item) => '<span>' + item.title + '</span>') : ''}
                                        </div>
                                    </div>
                                    <div>
                                        <div class="text-muted text-nowrap" style="font-size:12px">{{__("Province/state")}}</div>
                                        <div class="text-dark text-nowrap" style="font-size:16px">${item.state?.full_name || ''}</div>
                                    </div>
                                    <div>
                                        <div class="text-muted text-nowrap" style="font-size:12px">{{__("City")}}</div>
                                        <div class="text-dark text-nowrap" style="font-size:16px">${item.city?.full_name || ''}</div>
                                    </div>
                                    <div>
                                        <div class="text-muted text-nowrap" style="font-size:12px">{{__("Start date")}}</div>
                                        <div class="text-dark text-nowrap" style="font-size:16px">${item.from_date || ''}
                                            <span style="font-size:13px" class="d-block text-center text-muted">${item.from_date_jalali}</span>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="text-muted text-nowrap" style="font-size:12px">{{__("End date")}}</div>
                                        <div class="text-dark text-nowrap" style="font-size:16px">${item.is_until_now ? '{{__("Busy with activity")}}' : item.to_date || ''}<span style="font-size:13px" class="d-block text-center text-muted">${item.is_until_now ? '' : item.to_date_jalali}</span></div>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-end mt-2">
                                <div>
                                    ${doc && (`<div class="d-flex gap-1 flex-wrap">${doc}</div>`)}
                                </div>
                                <div class="d-flex gap-1">
                                   <div data-id="${item.id}" id="${item.id}" data-bs-target="#finalWorkExperiencesEditModal" data-bs-toggle="modal"><img src="/assets/images/icon/pen.svg"></div><div class="d-flex"></div>
                                   <div class="dropdown">
                                       <i class="fe-more-vertical" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown"
                                           aria-haspopup="true" onclick="event.stopPropagation()" aria-expanded="false"></i>
                                       <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                           <button type="button" class="dropdown-item"
                                           data-href="${DELETEURL}" data-section="final_work_experience" onclick="DeleteRowItem(this)">
                                                {{__("Delete")}}
                    </button>
                </div>
            </div>
         </div>
     </div>
 </div>
</div>`
                })
                FinalWorkExperiencesStatusList.html(element);

                if (res.data.is_work_experience_force) {
                    $('#is_final_work_experience_force').removeClass('d-none');
                    $('#is_final_work_experience_force_check').prop('checked', true);
                } else {
                    $('#is_final_work_experience_force').addClass('d-none');
                    $('#is_final_work_experience_force_check').prop('checked', false);
                }
                GenerateSectionStatus('work_experience_status', res.data.status, res.data.work_experience_status, '#final-work-status-items');

            })
        }

        function finalWorkExperienceForceChange(object) {
            let formSubmitUrl = '{{ url('/') }}/api/panel/v1/user/' + UserId;
            let fd = new FormData();
            fd.append('_method', "PATCH");
            fd.append('_token', '{{ csrf_token() }}');
            fd.append('is_work_experience_force', ($(object).is(':checked') ? 1 : 0));
            openLoading(true);
            $.ajax({
                url: formSubmitUrl,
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

        function archiveWorkExp() {
            $.confirm({
                title: '{{ __("Move to archive?") }}',
                content: '' +
                    '<span class="d-block mb-1">{{ __("For moving work experience to archive enter archive name and submit!") }}</span>' +
                    '<form action="" class="formName">' +
                    '<div class="form-group">' +
                    '<input type="text" placeholder="{{__("Archive name")}}" class="name form-control" required />' +
                    '</div>' +
                    '</form>',
                buttons: {
                    confirm: {
                        text: '{{ __("Yes add to archive") }}',
                        btnClass: 'btn-soft-primary',
                        action: function () {
                            let archive_name = this.$content.find('.name').val();
                            let url = '/api/panel/v1/user/' + UserId + '/work-experiences-archive?type=store&&user_id=' + UserId + '&archive_name=' + archive_name;
                            ajaxSender(url, 'get', 'get', '', function (res) {
                                flash('{{__("Add to archive")}}', 'success');
                            });
                            getFinalWorkExperienceData();
                        },
                        ok: function () {
                            flash('{{__("Add to archive")}}', 'success');
                        }

                    },
                    cancel: {
                        text: '{{ __("Cancel") }}',
                    },
                }
            });

        }

        function changeVisaIdInFinalWorkExpRowItem(object){
            let work_id = $(object).attr('data-item-id');
            let visa_id = $(object).val();

            let Url = '/api/panel/v1/user/' + UserId + '/work-experiences/' + work_id;
            let data = new FormData;3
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
                    getFinalWorkExperienceData();
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function duplicateFinalWorkExperience(object){
            let workExperienceID = $(object).attr('data-id');
            $.confirm({
                title: '{{ __("Are you sure to duplicate this item?") }}',
                content: ' ',
                type: 'red',
                // typeAnimated: true,
                buttons: {
                    confirm: {
                        text: '{{ __("Yes") }}',
                        btnClass: 'btn-red',
                        action: function(){
                            let para = `work_experience_id=${workExperienceID}`;
                            let GetDataUrl = '/api/panel/v1/user/' + UserId + '/work-experiences?type=scenario&duplicate=1&work_experience_id='+workExperienceID;
                            ajaxSender(GetDataUrl, 'get', 'get', para, function (res) {
                                getFinalWorkExperienceData();
                            });
                        }
                    },
                    close: {
                        text: "{{__("No")}}",
                        action: function(){}
                    }
                }
            });
        }
    </script>
@endpush
