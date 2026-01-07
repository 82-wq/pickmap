<div class="card" id="UserWorkExperiences">
    <div class="card-body">
        <div class="d-flex align-items-center pt-1 justify-content-start gap-2">
            <h3 class="fw-bold">
                {{ __("Initial work experience") }}
            </h3>
            <div class="ms-auto d-flex align-items-center gap-1">
                <button class="btn btn-primary" data-id="0" id="0" data-bs-target="#workExperiencesEditModal"
                        data-bs-toggle="modal">
                    <i class="fe-plus"></i>
                    {{ __("Add") }}
                </button>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row mb-3 mt-2 row px-0" id="work-experiences-list"></div>
    </div>
</div>
@include('panel.apply.edit.work-experiences.workExperiencesEditModal')
@push('js')
    <script>
        let UserWorkExperiencesParent = $("#UserWorkExperiences");
        let UserWorkExperiencesList = $("#work-experiences-list");
        let UserId = getUrlParameter('user_id');
        let ApplyId = getUrlParameter('apply_id');
        let VisaId = getUrlParameter('visa_id');
        $(document).ready(function () {
            getWorkExperienceData();
        });

        function getWorkExperienceData() {
            let element = '';
            let GetDataUrl = `/api/panel/v1/user/${UserId}/work-experiences?visa_id=${VisaId}&apply_id=${ApplyId}`;
            ajaxSender(GetDataUrl, 'get', 'get', '', function (res) {
                let workExperienceData = res.data.work_experiences;
                if (workExperienceData.length === 0) {
                    element += emptyList('{{__("List is empty!")}}');
                }
                workExperienceData.forEach((item) => {
                    let deleteURL = "{{url('/')}}/api/panel/v1/user/" + UserId + "/work-experiences/" + item.id;
                    element += `
                    <div class="mb-2 cursor-pointer" id="work-experience-${item.id}">
                        <div class="border rounded-3 p-3 bg-light shadow-hover work-exp-box-${item.id}" style="min-height:143px">
                            <div class="mb-2 d-flex align-items-center justify-content-between">
                                <div class="fw-semibold text-dark my-0 py-1 text-truncate w-100 text-nowrap d-flex align-items-center gap-1" style="font-size:18px">
                                    <div>${item.title}</div>
                                    <div>-</div>
                                    <div class="fw-normal fs-5">${item.company}</div>
                                  </div>

                                <div data-id="${item.id}" id="${item.id}" data-job-name="${item.title}" data-section="work_experience" onclick="MoveToFinalWorkEx(this);" class="fw-normal fs-6 badge badge-soft-primary  rounded-pill px-2 py-1 mx-1"
                               >{{ __("Move to final work experience") }}</div>
                            </div>
                            <div class="d-flex justify-content-between align-items-end">
                                <div class="d-flex align-items-start flex-wrap justify-content-start" style="gap: 20px 30px; min-height:40px">
                                    <div>
                                        <div class="text-muted text-nowrap" style="font-size:12px">{{__("Type of Activity")}}</div>
                                        <div class="text-dark text-nowrap" style="font-size:16px">
                                            ${item.type ? item.type === "full_time" ? "{{__("Full time")}}" : "{{__("Part time")}}" : ''}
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
                                        <div class="text-dark text-nowrap" style="font-size:16px">${item.from_date || ''}</div>
                                        <div class="text-dark text-nowrap" style="font-size:13px">${item.from_date_jalali || ''}</div>
                                    </div>
                                    <div>
                                        <div class="text-muted text-nowrap" style="font-size:12px">{{__("End date")}}</div>
                                        <div class="text-dark text-nowrap" style="font-size:16px">${item.is_until_now ? "{{__("Busy with activity")}}" : item.to_date || ''}</div>
                                        <div class="text-dark text-nowrap" style="font-size:13px">${item.is_until_now ? "" : item.to_date_jalali || ''}</div>
                                    </div>
                                </div>
                    <div class="d-flex gap-1">


                        <div data-id="${item.id}" id="${item.id}" data-bs-target="#workExperiencesEditModal" data-bs-toggle="modal"><img src="/assets/images/icon/pen.svg"></div><div class="d-flex"></div>

                       <div class="dropdown">
                            <i class="fe-more-vertical" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown"
                               aria-haspopup="true" onclick="event.stopPropagation()" aria-expanded="false"></i>
                           <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                               <button type="button" class="dropdown-item" data-section="work_experience" data-href="${deleteURL}" data-id="${item.id}" onclick="DeleteRowItem(this)">
                                                {{__("Delete")}}
                    </button>
                </div>
            </div>
         </div>
     </div>
 </div>
</div>`
                });
                UserWorkExperiencesList.html(element);
            })
        }


        function MoveToFinalWorkEx(object) {
            $.confirm({
                draggable: true,
                content: `{{__("Are you sure to copy the information to the final employment records?")}}`,
                title: "",
                animationBounce: 1.5,
                animation: 'zoom',
                closeAnimation: 'scale',
                buttons: {
                    confirm: {
                        text: '{{__("Yes")}}',
                        btnClass: "btn btn-primary",
                        action: function () {
                            let id = $(object).attr('data-id');
                            let Url = '/api/panel/v1/user/' + UserId + '/work-experiences/move-to-final-work-experience';
                            let data = new FormData;
                            data.append('_token', '{{ csrf_token() }}');
                            data.append("_method", "POST");
                            data.append("id", id);
                            data.append("is_scenario", 1);
                            $.ajax({
                                url: Url,
                                type: 'post',
                                data: data,
                                contentType: false,
                                processData: false,
                                success: function (response) {
                                    $(object).closest('#work-experience-' + id).remove();
                                    flash(response.message, 'success');
                                },
                                error: function (data) {
                                    $.each(data.responseJSON.errors, function (key, value) {
                                        flash(value[0], 'error');
                                    });
                                },
                            });
                        }
                    },
                    cancel: {
                        text: '{{ __("No") }}',
                        action: function () {
                        }
                    }
                }
            });

        }

    </script>
@endpush
