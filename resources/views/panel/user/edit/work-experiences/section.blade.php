@push('js')
    <script type="text/template" id="work-experience">

        <div class="modal fade" id="work-del-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
             aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h5 class="modal-title" id="exampleModalLabel">{{__("Delete")}}</h5>
                    </div>
                    <div class="modal-body">{{__("Are you sure?")}}</div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-dark" onclick="$('#work-del-modal').modal('hide')"
                                data-dismiss="modal">{{__("Close")}}</button>
                        <button type="button" class="btn btn-danger "
                                onclick="deleteWorkExperience()">{{__("Yes")}}</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="work-del-media-modal" tabindex="-1" role="dialog"
             aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h5 class="modal-title" id="exampleModalLabel">{{__("Delete")}}</h5>
                    </div>
                    <div class="modal-body">{{__("Are you sure?")}}</div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-dark"
                                onclick="$('#work-del-media-modal').modal('hide')"
                                data-dismiss="modal">{{__("Close")}}</button>
                        <button type="button" class="btn btn-danger"
                                onclick="deleteMediaWorkExp()">{{__("Yes")}}</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id='work-del-temp-modal' tabindex="-1" role="dialog"
             aria-labelledby="exampleModalLabelTemp" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h5 class="modal-title" id="exampleModalLabelTemp">{{__("Delete")}}</h5>
                    </div>
                    <div class="modal-body">{{__("Are you sure?")}}</div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-dark"
                                onclick="$('#work-del-temp-modal').modal('hide')"
                                data-dismiss="modal">{{__("Close")}}</button>
                        <button type="button" class="btn btn-danger"
                                onclick="deleteTempWorkExp()">{{__("Yes")}}</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
             aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h5 class="modal-title" id="exampleModalLabel">{{__("Delete")}}</h5>
                    </div>
                    <div class="modal-body">{{__("Are you sure?")}}</div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-dark" onclick="$('#myModal').modal('hide')"
                                data-dismiss="modal">{{__("Close")}}</button>
                        <button type="button" class="btn btn-danger"
                                onclick="deleteWorkExperience()">{{__("Yes")}}</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="tab-pane work-experience show active">
            <div class="d-flex align-items-center pt-3 pb-4 justify-content-start">
                <h3 class="fw-bold">{{ __("Initial work experience") }}</h3>
                <div class="ms-auto d-flex align-items-center gap-1">
                    <button class="btn btn-primary" onclick='openWorkExperienceForm()'>
                        <i class="fe-plus"></i>
                        {{ __("Add") }}
                    </button>
                </div>
            </div>
            <div class="row">
                <div class="col-12 mb-3 d-none" id="has_work_experience">
                    <div class="bg-soft-primary rounded-3 px-3 py-2">
                        <h4 class="d-flex align-items-center gap-1">
                            <i class="fe-check-square text-primary"></i>
                            <small>{{ __("The user has declared that he has a work history") }}</small>
                        </h4>
                    </div>
                </div>
                <div class="row mx-0 px-0">
                    <div id="work-experience-container" class="ms-0 mb-3"></div>
                    <form id="form-work-experience" class="d-none" autocomplete="off">
                        <div id="new-work-experience-form" class="col-12 form_location_information">
                            <div class="border rounded-3 p-3 mb-3">
                                <div class="row">
                                    <div class="col-12 d-flex align-items-center justify-content-between mb-3">
                                        <a href="javascript:void(0);" onclick="closeWorkExperienceForm()"
                                           class="d-flex bg-light p-2 rounded-3"><i class="fe-x"></i></a>
                                        <div class="dropdown">
                                            <i class="fe-more-vertical" type="button" id="dropdownMenuButton"
                                               data-bs-toggle="dropdown" aria-haspopup="true"
                                               aria-expanded="false"></i>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                <button type="button" class="dropdown-item"
                                                        onclick="deleteFromFormWorkExperience()">{{__("Delete")}}</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 mb-4 d-flex align-items-end">
                                        <label>{{__('Has the user been insured?')}}</label>
                                        <div class="d-flex px-1">
                                            <div>
                                                <label class="btn btn-soft-primary" style="padding: 5px 20px">
                                                    <input type="radio" onchange="changeYesNoButtonWorkExp()"
                                                           name="has-insurance" id="work-has-insurance-yes"
                                                           class="work-has-insurance form-check-input d-none">{{__('Yes')}}
                                                </label>
                                            </div>
                                            <div>
                                                <label class="btn btn-soft-primary" style="padding: 5px 20px">
                                                    <input type="radio" onchange="changeYesNoButtonWorkExp()"
                                                           name="has-insurance" id="work-has-insurance-no"
                                                           class="work-has-insurance form-check-input d-none">{{__('No')}}
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-lg-6">
                                        @component('components.form.input',[
                                            'object' => NULL,
                                            'name' => 'work-title',
                                            'label'=>'Job title',
                                            'id'=>'work-title',
                                            'required'=>'required'
                                        ])@endcomponent
                                    </div>
                                    <div class="col-12 col-lg-3">
                                        @component('components.form.input',[
                                            'object' => NULL,
                                            'name' => 'work-name',
                                            'label'=>'The name of the place of activity',
                                            'id'=>'work-name',
                                            'required'=>'required'
                                        ])@endcomponent
                                    </div>
                                    <div class="col-12 col-lg-3">
                                        <label class="form-label">{{ __("Type of Activity") }}</label>
                                        <select class="form-control select2-multiple" id="work-type"
                                                data-width="100%"
                                                data-placeholder="{{__("Choose item")}}">
                                            <option value="">{{__("Choose item")}}</option>
                                            <option value="full_time">{{__("Full time")}}</option>
                                            <option value="part_time">{{__("Part-time")}}</option>
                                        </select>
                                    </div>
                                    <div class="row px-0 mx-0">
                                        <div class="col-12 col-lg-6 col-xl-4">
                                            @component('components.form.select',[
                                                'name'=>'country',
                                                'label'=> 'Country of operation',
                                                'class'=>'country_id',
                                                'id'=>'work-country',
                                                'onchange'=> "changeCountry(this)"
                                            ])@endcomponent
                                        </div>
                                        <div class="col-12 col-lg-6 col-xl-4">
                                            @component('components.form.select',[
                                                'name'=>'state',
                                                'label'=> 'Province/state of operation',
                                                'class' =>'state_id',
                                                'id'=>'work-state',
                                                'onchange'=> "changeState(this)"
                                            ])@endcomponent
                                        </div>
                                        <div class="col-12 col-lg-6 col-xl-4">
                                            @component('components.form.select',[
                                                'name'=>'city',
                                                'label'=> 'City of operation',
                                                'class' =>'city_id',
                                                'id'=>'work-city',
                                            ])@endcomponent
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        @component('components.form.input',[
                                            'object' => NULL,
                                            'name' => 'work-address',
                                            'label'=>'The address of the place of activity',
                                            'id'=>'work-address',
                                        ])@endcomponent
                                    </div>
                                    <div class="col-12 col-lg-3">
                                        <label class="form-label">{{ __("Activity start date") }}<span class="more-info-text font-11 " id="work-from-date-alert-text"></span></label>
                                        <input type="text" class="form-control datepicker mb-4"
                                               data-provide="datepicker" name="work-from-date" id="work-from-date"
                                               dir="ltr">
                                    </div>
                                    <div class="col-12 col-lg-3">
                                        <div class="end-date-work-exp">
                                            <label class="form-label">{{ __("End date of activity") }}<span class="more-info-text font-11 " id="work-to-date-alert-text"></span></label>
                                            <input type="text" class="form-control datepicker mb-4"
                                                   data-provide="datepicker" name="work-to-date" id="work-to-date"
                                                   dir="ltr">
                                        </div>
                                    </div>
                                    <div class="col-12 col-lg-3">
                                        <label class="fw-normal"
                                               for="phone">{{__("Working hours at seven")}}</label>
                                        <input type="number" class="form-control" id="work-hours" name="work-hours">
                                    </div>
                                    <div class="col-12 col-lg-3 d-flex d-flex justify-content-center">
                                        <div class="d-flex align-items-center form-check form-switch ">
                                            <input type="checkbox" id="activity" onchange="changeActivity()"
                                                   class="form-check-input mb-1 bg-green-color"
                                                   style="width: 40px;height:20px;">
                                            <label class="form-check-label" for="activity">{{__("Busy with activity")}}</label>
                                        </div>
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="fw-normal">{{__("Standard job description in Australia")}}</label>
                                        <textarea rows="5" type="text" class="form-control" id="work-desc"
                                                  name="work-desc"></textarea>
                                    </div>

                                    <div class="row px-0 mx-0">
                                        <div class="col-12 col-md-9">
                                            <div class="work-exp-reason-reject d-none work-exp-hide">
                                                <label class="fw-normal text-danger" for="address">
                                                    <i class="fa fa-exclamation"></i>
                                                    {{__("Reason for rejection")}}
                                                </label>
                                                <i class="text-danger">*</i>
                                                <textarea rows="4" class="form-control" id="reject_note"
                                                          name="reject_note"></textarea>
                                            </div>
                                        </div>
                                        <div
                                            class="col-12 col-md-3 d-flex align-items-end flex-wrap justify-content-end gap-2">
                                            <div class="dropdown d-none">
                                                <button type="button"
                                                        class="btn btn-secondary dropdown-toggle my-1 work-exp-button-status work-exp-hide d-none"
                                                        data-bs-toggle="dropdown">{{ __("Unknown") }}
                                                    <i class="mdi mdi-chevron-down"></i>
                                                </button>
                                                <div class="dropdown-menu rounded-3">
                                                    <a class="dropdown-item rounded-3 text-warning"
                                                       id="statusPendingItem"
                                                       onclick="changeButtonStatus('pending')"
                                                       href="javascript: void(0);">{{ __("Pending") }}</a>
                                                    <a class="dropdown-item rounded-3 text-success"
                                                       id="statusAcceptedItem"
                                                       onclick="changeButtonStatus('accepted')"
                                                       href="javascript: void(0);">{{ __("Accepted") }}</a>
                                                    <a class="dropdown-item rounded-3 text-danger"
                                                       id="statusRejectedItem"
                                                       onclick="changeButtonStatus('rejected')"
                                                       href="javascript: void(0);">{{ __("Rejected") }}</a>
                                                </div>
                                            </div>
                                            <div class="d-inline-block pb-1 pt-3">
                                                <button type="button" onclick="saveWorkExperienceForm()"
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
        </div>
    </script>

    <script>

        let workExperienceMode = "add";
        let workExperienceID = 0;
        let workExperienceButtonStatus = "";
        let workExperienceButtonStatusTemp = "";
        let mediaId = 0;
        let tempId = 0;

        function changeActivity() {
            if ($("#activity").is(':checked')) {
                $('.end-date-work-exp input').attr('disabled','disabled')
                $('.end-date-work-exp input').val('');
            } else {
                $('.end-date-work-exp input').removeAttr('disabled')
            }
        }

        function changeYesNoButtonWorkExp() {
            if ($('#work-has-insurance-yes').is(':checked')) {
                $('#work-has-insurance-yes').parent().addClass('btn-primary');
                $('#work-has-insurance-yes').parent().removeClass('btn-soft-primary');
                $('#work-has-insurance-no').parent().removeClass('btn-primary');
                $('#work-has-insurance-no').parent().addClass('btn-soft-primary');
            } else if ($('#work-has-insurance-no').is(':checked')) {
                $('#work-has-insurance-no').parent().addClass('btn-primary');
                $('#work-has-insurance-no').parent().removeClass('btn-soft-primary');
                $('#work-has-insurance-yes').parent().removeClass('btn-primary');
                $('#work-has-insurance-yes').parent().addClass('btn-soft-primary');
            } else {
                $('#work-has-insurance-yes').parent().removeClass('btn-primary');
                $('#work-has-insurance-yes').parent().addClass('btn-soft-primary');
                $('#work-has-insurance-no').parent().removeClass('btn-primary');
                $('#work-has-insurance-no').parent().addClass('btn-soft-primary');
            }
        }

        function filterTemplate() {
            getListTemplateWorkExp($('#search-temp').val(), $('#count-temp').val())
        }

        function changeButtonStatus(status) {
            if (status == "accepted") {
                $("#form-work-experience").find('.work-exp-button-status').removeClass('btn-secondary');
                $("#form-work-experience").find('.work-exp-button-status').removeClass('btn-soft-warning');
                $("#form-work-experience").find('.work-exp-button-status').removeClass('btn-soft-danger');
                $("#form-work-experience").find('.work-exp-button-status').addClass('btn-soft-success');
                $("#form-work-experience").find('.work-exp-reason-reject').addClass('d-none');
                $("#form-work-experience").find('#reject_note').val('');
                $("#form-work-experience").find('.work-exp-button-status').html(`
                {{ __("Accepted") }}
                <i class="mdi mdi-chevron-down"></i>`)
                workExperienceButtonStatus = "accepted";
            } else if (status == "rejected") {
                $("#form-work-experience").find('.work-exp-button-status').removeClass('btn-secondary');
                $("#form-work-experience").find('.work-exp-button-status').removeClass('btn-soft-warning');
                $("#form-work-experience").find('.work-exp-button-status').removeClass('btn-soft-success');
                $("#form-work-experience").find('.work-exp-button-status').addClass('btn-soft-danger');
                $("#form-work-experience").find('.work-exp-reason-reject').removeClass('d-none');
                $("#form-work-experience").find('.work-exp-button-status').html(`
                {{ __("Rejected") }}
                <i class="mdi mdi-chevron-down"></i>`)
                workExperienceButtonStatus = "rejected";
            } else if (status == "pending") {
                $("#form-work-experience").find('.work-exp-button-status').removeClass('btn-secondary');
                $("#form-work-experience").find('.work-exp-button-status').removeClass('btn-soft-success');
                $("#form-work-experience").find('.work-exp-button-status').removeClass('btn-soft-danger');
                $("#form-work-experience").find('.work-exp-button-status').addClass('btn-soft-warning');
                $("#form-work-experience").find('.work-exp-reason-reject').addClass('d-none');
                $("#form-work-experience").find('#reject_note').val('');
                $("#form-work-experience").find('.work-exp-button-status').html(`
                {{ __("Pending") }}
                <i class="mdi mdi-chevron-down"></i>`)
                workExperienceButtonStatus = "pending";
            }
        }

        function changeButtonStatusTemp(status) {
            if (status == "accepted") {
                $("#form-work-experience").find('.work-exp-button-status-temp').removeClass('btn-secondary');
                $("#form-work-experience").find('.work-exp-button-status-temp').removeClass('btn-soft-warning');
                $("#form-work-experience").find('.work-exp-button-status-temp').removeClass('btn-soft-danger');
                $("#form-work-experience").find('.work-exp-button-status-temp').addClass('btn-soft-success');
                $("#form-work-experience").find('.work-exp-reason-reject-temp').addClass('d-none');
                $("#form-work-experience").find('#reject_note-temp').val('');
                $("#form-work-experience").find('.work-exp-button-status-temp').html(`
                {{ __("Accepted") }}
                <i class="mdi mdi-chevron-down"></i>`)
                workExperienceButtonStatusTemp = "accepted";
            } else if (status == "rejected") {
                $("#form-work-experience").find('.work-exp-button-status-temp').removeClass('btn-secondary');
                $("#form-work-experience").find('.work-exp-button-status-temp').removeClass('btn-soft-warning');
                $("#form-work-experience").find('.work-exp-button-status-temp').removeClass('btn-soft-success');
                $("#form-work-experience").find('.work-exp-button-status-temp').addClass('btn-soft-danger');
                $("#form-work-experience").find('.work-exp-reason-reject-temp').removeClass('d-none');
                $("#form-work-experience").find('.work-exp-button-status-temp').html(`
                {{ __("Rejected") }}
                <i class="mdi mdi-chevron-down"></i>`)
                workExperienceButtonStatusTemp = "rejected";
            } else if (status == "pending") {
                $("#form-work-experience").find('.work-exp-button-status-temp').removeClass('btn-secondary');
                $("#form-work-experience").find('.work-exp-button-status-temp').removeClass('btn-soft-success');
                $("#form-work-experience").find('.work-exp-button-status-temp').removeClass('btn-soft-danger');
                $("#form-work-experience").find('.work-exp-button-status-temp').addClass('btn-soft-warning');
                $("#form-work-experience").find('.work-exp-reason-reject-temp').addClass('d-none');
                $("#form-work-experience").find('#reject_note-temp').val('');
                $("#form-work-experience").find('.work-exp-button-status-temp').html(`
                {{ __("Pending") }}
                <i class="mdi mdi-chevron-down"></i>`)
                workExperienceButtonStatusTemp = "pending";
            }
        }

        function saveWorkExperienceForm() {
            loading(1);
            let Url = ""
            if (workExperienceMode === "update") {
                Url = '/api/panel/v1/user/' + UserId + '/work-experiences/' + workExperienceID
            } else if (workExperienceMode === "add") {
                Url = '/api/panel/v1/user/' + UserId + '/work-experiences';
            }
            let data = new FormData;
            if ($("#form-work-experience").find('#work-has-insurance-yes').is(':checked')) {
                data.append("has_insurance", "1");
            } else if ($("#form-work-experience").find('#work-has-insurance-no').is(':checked')) {
                data.append("has_insurance", "0");
            } else {
                data.append("has_insurance", "");
            }
            data.append("title", $("#form-work-experience").find('#work-title').val());
            data.append("company", $("#form-work-experience").find('#work-name').val());

            if ($("#form-work-experience").find('#work-country').val()) {
                data.append("country_id", $("#form-work-experience").find('#work-country').val());
            } else {
                data.append("country_id", '');
            }
            if ($("#form-work-experience").find('#work-state').val()) {
                data.append("state_id", $("#form-work-experience").find('#work-state').val());
            } else {
                data.append("state_id", '');
            }
            if ($("#form-work-experience").find('#work-city').val()) {
                data.append("city_id", $("#form-work-experience").find('#work-city').val());
            } else {
                data.append("city_id", '');
            }
            data.append("address", $("#form-work-experience").find('#work-address').val());
            data.append("from_date", $("#form-work-experience").find('#work-from-date').val());
            data.append("to_date", $("#activity").is(':checked') ? "" : $("#form-work-experience").find('#work-to-date').val());
            data.append("type", $("#form-work-experience").find('#work-type').val());
            data.append("hours", $("#form-work-experience").find('#work-hours').val());
            data.append("description", $("#form-work-experience").find('#work-desc').val());
            data.append('is_until_now', $("#activity").is(':checked') ? 1 : 0);
            data.append('_token', '{{ csrf_token() }}');

            if (workExperienceMode === "update") {
                data.append("_method", "PUT");
                data.append("status", workExperienceButtonStatus);
            }

            $.ajax({
                url: Url,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    $("#form-work-experience").addClass('d-none');
                    getWorkExperienceData();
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

        function resetFormWorkExperience() {
            $("#form-work-experience").find('#work-country').val("").change();
            $("#form-work-experience").find('#work-state').html('')
            $("#form-work-experience").find('#work-city').html('')
            $("#form-work-experience").find('#work-type').val("").change();
            $("#form-work-experience")[0].reset();
            changeActivity();
        }

        function deleteWorkExperience() {
            loading(1);
            let url = "/api/panel/v1/user/" + UserId + "/work-experiences/" + workExperienceID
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
                    $('#work-del-modal').modal('hide');
                    $("#form-work-experience").addClass('d-none');
                    getWorkExperienceData();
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

        function deleteFromFormWorkExperience() {
            event.stopPropagation();
            if (workExperienceMode === "add") {
                $("#form-work-experience").addClass('d-none');
                return;
            }
            $('#work-del-modal').modal('show');
        }

        function deleteFromListWorkExp(id) {
            event.stopPropagation();
            workExperienceID = id
            $('#work-del-modal').modal('show');
        }

        function getWorkExperienceData() {
            loading(1);
            let element = '';
            let GetDataUrl = '/api/panel/v1/user/' + UserId + '/work-experiences';
            ajaxSender(GetDataUrl, 'get', 'get', '', function (res) {
                let workExperienceData = res.data.work_experiences;
                let workExperienceStatusList = res.data.status;
                let workExperienceStatus = res.data.work_experience_status;
                let ele = '';
                workExperienceData.forEach((item) => {
                    element += `
                    <div class="mb-2 cursor-pointer" onclick="editWorkExperience(${item.id})">
                        <div class="border rounded-3 p-3 bg-light shadow-hover work-exp-box-${item.id}" style="min-height:143px">
                            <div class="mb-2 d-flex align-items-center justify-content-between">
                                <div class="fw-semibold text-dark my-0 py-1 text-truncate w-100 text-nowrap d-flex align-items-center gap-1" style="font-size:18px">
                                <div>${item.title}</div>
                                <div>-</div>
                                <div class="fw-normal fs-5">${item.company}</div>
                                </div>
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
                       <div><img src="/assets/images/icon/pen.svg"></div><div class="d-flex"></div>
                       <div class="dropdown">
                            <i class="fe-more-vertical" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown"
                               aria-haspopup="true" onclick="event.stopPropagation()" aria-expanded="false"></i>
                           <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                               <button type="button" class="dropdown-item" onclick="deleteFromListWorkExp(${item.id})">
                                                {{__("Delete")}}
                    </button>
                </div>
            </div>
         </div>
     </div>
 </div>
</div>`
                })
                $("#work-experience-container").html(element);
                switch (workExperienceStatus) {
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

                workExperienceStatusList.forEach(function (item) {
                    if (item == "pending") {
                        ele += `<a class="dropdown-item rounded-3 text-warning"
                                 onclick="changeUserStatus('work_experience_status','pending' ,'WorkExperience' )"
                                 href="javascript: void(0);">
                            {{ __("Pending") }}
                        </a>`
                    } else if (item == "accepted") {
                        ele += `<a class="dropdown-item rounded-3 text-success"
                                 onclick="changeUserStatus('work_experience_status','accepted' ,'WorkExperience' )"
                                 href="javascript: void(0);">
                            {{ __("Accepted") }}
                        </a>`
                    } else if (item == "more_docs") {
                        ele += `<a class="dropdown-item rounded-3 text-info"
                                onclick="changeUserStatus('work_experience_status','more_docs' ,'WorkExperience' )"
                                href="javascript: void(0);">
                            {{ __("more_docs") }}
                        </a>`
                    } else if (item == "rejected") {
                        ele += `<a class="dropdown-item rounded-3 text-danger"
                                onclick="changeUserStatus('work_experience_status','rejected' ,'WorkExperience' )"
                                href="javascript: void(0);">
                            {{ __("Rejected") }}
                        </a>`
                    }
                })
                ele += `</div>`
                $("#work-experience-status").html(ele);
                if (res.data.is_work_experience_force) {
                    $('#is_work_experience_force').removeClass('d-none');
                    $('#is_work_experience_force_check').prop('checked', true);
                } else {
                    $('#is_work_experience_force').addClass('d-none');
                    $('#is_work_experience_force_check').prop('checked', false);
                }
                loading(-1);
            })
        }

        function workExperienceForceChange(object) {
            loading(1);
            let formSubmitUrl = '{{ url('/') }}/api/panel/v1/user/' + UserId;
            let fd = new FormData();
            fd.append('_method', "PATCH");
            fd.append('_token', '{{ csrf_token() }}');
            fd.append('is_work_experience_force', ($(object).is(':checked') ? 1 : 0));
            $.ajax({
                url: formSubmitUrl,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    getWorkExperienceData();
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

        function openWorkExperienceForm() {
            workExperienceMode = "add";
            $("#work-experience-container").find("[class*=work-exp-box-]").removeClass('shadow border-dark');
            resetFormWorkExperience();
            $("#form-work-experience").find('.work-exp-hide').addClass('d-none');
            $("#form-work-experience").removeClass('d-none');
            window.scrollTo(0, $("#form-work-experience").offset().top - 140);
            changeYesNoButtonWorkExp();
            runLocationChanges();
        }

        function closeWorkExperienceForm() {
            $("#work-experience-container").find("[class*=work-exp-box-]").removeClass('shadow border-dark');
            resetFormWorkExperience();
            $("#form-work-experience").addClass('d-none');
        }

        function editWorkExperience(id) {
            loading(1);
            workExperienceMode = "update";
            workExperienceID = id;
            $("#work-experience-container").find("[class*=work-exp-box-]").removeClass('shadow border-dark');
            $("#work-experience-container").find(`.work-exp-box-${id}`).addClass('shadow border-dark');
            $("#form-work-experience").find('.work-exp-hide').removeClass('d-none');
            resetFormWorkExperience();
            let Url = '/api/panel/v1/user/' + UserId + '/work-experiences';
            ajaxSender(Url, 'get', 'get', '', function (res) {
                $("#form-work-experience").removeClass('d-none');
                window.scrollTo(0, $("#form-work-experience").offset().top - 140);
                res.data.work_experiences.forEach(function (item) {
                    if (item.id == id) {
                        if (item.has_insurance) {
                            $("#form-work-experience").find('#work-has-insurance-yes').prop("checked", true);
                        } else {
                            $("#form-work-experience").find('#work-has-insurance-no').prop("checked", true);
                        }
                        changeYesNoButtonWorkExp();
                        $("#form-work-experience").find('#work-title').val(item.title);
                        $("#form-work-experience").find('#work-name').val(item.company);
                        runLocationChanges(item.country?.id, item.state?.id, item.city?.id, $("#form-work-experience").find('#work-country'), $("#form-work-experience").find('#work-state'), $("#form-work-experience").find('#work-city'));
                        $("#form-work-experience").find('#work-address').val(item.address);
                        $("#form-work-experience").find('#work-from-date').val(item.from_date);
                        $("#form-work-experience").find('#work-from-date-alert-text').text(item.from_date_jalali);
                        $("#form-work-experience").find('#work-to-date').val(item.to_date);
                        $("#form-work-experience").find('#work-to-date-alert-text').text(item.to_date_jalali);
                        $("#form-work-experience").find('#work-code').val(item.code);
                        $("#form-work-experience").find('#work-type').val(item.type);
                        $("#form-work-experience").find('#work-type').trigger('change');
                        $("#form-work-experience").find('#work-hours').val(item.hours);
                        $("#form-work-experience").find('#work-desc').val(item.description);
                        $("#form-work-experience").find('#reject_note').val(item.reject_note);
                        $("#form-work-experience").find('#reject_note-temp').val(item.user_draft_reject_note);
                        $("#form-work-experience").find('#work-exp-desc-temp').val(item.user_draft_task);
                        $("#form-work-experience").find('#work-exp-draft').val(item.user_draft);
                        if (item.is_until_now) {
                            $("#form-work-experience").find('#activity').prop('checked', true);
                        } else {
                            $("#form-work-experience").find('#activity').prop('checked', false);
                        }


                        if (item.status === "pending") {
                            $("#form-work-experience").find('#statusPendingItem').trigger('click');
                        } else if (item.status === "accepted") {
                            $("#form-work-experience").find('#statusAcceptedItem').trigger('click');
                        } else if (item.status === "rejected") {
                            $("#form-work-experience").find('#statusRejectedItem').trigger('click');
                        }

                        if (item.user_draft_status === "pending") {
                            $("#form-work-experience").find('#statusPendingItemTemp').trigger('click');
                        } else if (item.user_draft_status === "accepted") {
                            $("#form-work-experience").find('#statusAcceptedItemTemp').trigger('click');
                        } else if (item.user_draft_status === "rejected") {
                            $("#form-work-experience").find('#statusRejectedItemTemp').trigger('click');
                        } else {
                            $("#form-work-experience").find('#work-exp-button-status-temp').removeClass('btn-soft-warning');
                            $("#form-work-experience").find('#work-exp-button-status-temp').removeClass('btn-soft-danger');
                            $("#form-work-experience").find('#work-exp-button-status-temp').removeClass('btn-soft-success');
                            $("#form-work-experience").find('#work-exp-button-status-temp').addClass('btn-secondary');
                            $("#form-work-experience").find('#work-exp-button-status-temp').html('{{__('Unknown')}} <i class="mdi mdi-chevron-down"></i>');
                        }

                        if (item.status === "rejected") {
                            $("#form-work-experience").find('.work-exp-reason-reject').removeClass('d-none');
                        } else {
                            $("#form-work-experience").find('.work-exp-reason-reject').addClass('d-none');
                            $("#form-work-experience").find('#reject_note').val('');
                        }
                        if (item.user_draft_status === "rejected") {
                            $("#form-work-experience").find('.work-exp-reason-reject-temp').removeClass('d-none');
                        } else {
                            $("#form-work-experience").find('.work-exp-reason-reject-temp').addClass('d-none');
                            $("#form-work-experience").find('#reject_note-temp').val('');
                        }
                        $("#workExperienceMedia").html(generateWorkExperienceMedia(item.medias));
                        $("#work-exp-doc-list-temp").html(generateWorkExperienceTemp(item.templates));
                    }
                    loading(-1);
                })
                changeActivity();
            });
            loading(1);
            let docUrl = '/api/panel/v1/documents?category=work_experience';
            ajaxSender(docUrl, 'get', 'get', '', function (res) {
                let row = "<div class='mb-2 mx-1 mt-1'><input onclick='this.select()' onkeyup='filterItemWorkExp(this)' id='filter-item-work-exp' class='form-control form-control-sm p-1 w-100' placeholder='{{__("Filter")}}...' type='text'></input></div>";
                row += '<div style="max-height: 200px;overflow-y: auto">';
                if (res.data.length === 0) {
                    row = "<div class='text-center py-2'>{{__("Nothing found")}}</div>";
                } else {
                    res.data.forEach(function (item) {
                        row += `<a class="dropdown-item dropdown-item-work-exp" onclick="selectWorkExpDocument(${item.id})" href="javascript: void(0);">${item.name}</a>`
                    })
                }
                row += '</div>';
                $("#work-exp-doc").html(row);
                loading(-1);
            })
        }

        function filterItemWorkExp(object) {
            let value = $(object).val().toLowerCase();
            $(".dropdown-item-work-exp").filter(function () {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        }

        function getListTemplateWorkExp(search = "", limit = "1000") {
            let row = "";
            row = `<div class="p-1 d-flex justify-content-center"><div class="loading-spinner"></div></div>`;
            $("#work-exp-temp-list").html(row);
            let docUrl = '/api/panel/v1/template?page=1&search=' + search + '&limit=' + limit;
            ajaxSender(docUrl, 'get', 'get', '', function (res) {
                if (res.data.length === 0) {
                    row = "<div class='text-center py-2'>{{__("Nothing found")}}</div>";
                } else {
                    row = "";
                    res.data.forEach(function (item) {
                        row += `<a class="dropdown-item" onclick="addWorkExpTemp(${item.id})" href="javascript: void(0);">${item.title}</a>`
                    })
                }
                $("#work-exp-temp-list").html(row);
            })
        }

        function addWorkExpTemp(id) {
            let Url = "/api/panel/v1/user/" + UserId + "/work-experiences/" + workExperienceID + "/templates";
            let fd = new FormData();
            fd.append('_token', '{{ csrf_token() }}');
            fd.append('template_id', id);
            $.ajax({
                url: Url,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    flash('{{__("update successfully")}}', 'success');
                    $("#count-temp").val("");
                    $("#search-temp").val("");
                    editWorkExperience(workExperienceID);
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function generateWorkExperienceMedia(data) {
            let mediaStatus = ['pending', 'accepted', 'rejected','accepted_send_translation']
            let row = '<div class="col-12 mb-3" >';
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
                        }else if (v.status == 'accepted_send_translation') {
                            row += '<button type="button" class="btn btn-soft-info rounded-pill dropdown-toggle my-1" data-bs-toggle="dropdown">{{ __("Accepted and send to translation") }}<i class="mdi mdi-chevron-down"></i></button>';
                        }
                    } else {
                        row += '<div type="button" class="bg-light py-1 px-2 rounded-pill my-1">{{ __("No media") }}</div>';
                    }
                    row += '<div class="dropdown-menu rounded-3">';

                    $.each(mediaStatus, function (key2, value2) {
                        if (value2 == "pending") {
                            row += '<a class="dropdown-item rounded-3 text-warning" onClick="changeMediaStatus(this)" data-category="work_experience" data-row-id="' + workExperienceID + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Pending") }}</a>';
                        }
                        if (value2 == "accepted") {
                            row += '<a class="dropdown-item rounded-3 text-success" onClick="changeMediaStatus(this)" data-category="work_experience" data-row-id="' + workExperienceID + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Accepted") }}</a>';
                        }
                        if (value2 == "rejected") {
                            row += '<a class="dropdown-item rounded-3 text-danger" onClick="changeMediaStatus(this);showHistory('+v.id+')" data-category="work_experience" data-row-id="' + workExperienceID + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Rejected") }}</a>';
                        }
                        if (value2 == "accepted_send_translation") {
                            row += '<a class="dropdown-item rounded-3 text-info" onClick="changeMediaStatus(this);showHistory(' + v.id + ')" data-category="work_experience" data-row-id="' + workExperienceID + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Accepted and send to translation") }}</a>';
                        }
                    })
                    row += '</div>';
                    row += '</div>';

                    //end status
                    row += '<div class="d-flex px-1 align-items-center justify-content-start reject_note ' + (v.reject_note == null ? "d-none" : "") + '">';
                    row += '<a href="javascript:void(0)" class="m-2 editable editable-click editable-unsaved media-file-editable me-auto" style="background-color: rgba(0, 0, 0, 0);min-height:15px;font-size:14px;color:red;font-weight:300;border-bottom-color:red !important" data-type="text" data-pk="1"  data-category="work_experience" data-row-id="' + workExperienceID + '" data-user-id="' + UserId + '" data-status="rejected" data-media-id="' + v.id + '" data-emptytext="{{ __("Click to enter the text (reason for rejection)") }}" data-title="{{ __('Reject note') }}">' + (
                                v.status !== "accepted"
                                    ? v.status !== "accepted_send_translation"
                                        ? v.reject_note
                                        : "" : "") + '</a>';
                    row += '</div>';

                    row += '<div class="d-flex align-items-center justify-content-end gap-2">';
                    if (v.file_url) {
                        row += '<a href="javascript:void(0)" onclick=openWindow("' + v.file_url + '") class="text-secondary font-22 h-color-red ' + (v.file_url != null ? '' : 'disabled') + '" ' + (v.file_url != null ? '' : 'disabled') + '><i class="fe-eye"></i></a>';
                    }
                    row += '<label class="border px-2 py-1 bg-light cursor-pointer text-nowrap" style="border-radius:10px"><i class="fa fa-upload"></i>  {{__('Upload file')}} '
                    row += '<input onchange="mediaUpload(this)" data-icon="true" data-category="work_experience" data-row-id="' + workExperienceID + '" data-user-id="' + UserId + '" data-status="pending" data-media-id="' + v.id + '" type="file" id="file_' + v.id + '" name="file_' + v.id + '" class="form-control border d-none" style="width: 110px;">';
                    row += '</label>'
                    row += `<i class="mdi mdi-trash-can-outline text-danger fs-3 cursor-pointer" onclick="openDelMediaWorkExpModal(${v.id})"></i>`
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

        function generateWorkExperienceTemp(data) {
            let row = '<div class="col-12 mb-3">';
            row += '<table class="table table-centered mb-0">';
            row += '<tbody>';
            if (data.length === 0) {
                row += "<tr>";
                row += "<td style='border-bottom-width:0' colspan='2'><div class='text-center py-2'>{{__("Nothing found")}}</div></td>";
                row += "<tr>";
            } else {
                $.each(data, function (k, v) {
                    row += "<tr>";
                    row += '<td style="width: 200px; max-width: 200px;"><h5 class="d-flex align-items-center gap-2 my-0"><i class="far fa-file-pdf fs-3"></i>' + v.title + '</h5></td>';

                    row += '<td class="d-flex justify-content-end align-items-center">';


                    row += '<div class="d-flex align-items-center justify-content-start gap-2">';
                    row += '<a href="javascript:void(0)" onclick=openWindow("' + v.template_file + '") class="text-secondary font-22 h-color-red"><i class="fe-eye"></i></a>';
                    row += `<i class="mdi mdi-trash-can-outline text-danger fs-3 cursor-pointer" onclick="openDelTempWorkExpModal(${v.id})"></i>`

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

        function selectWorkExpDocument(id) {
            loading(1);
            let Url = '/api/panel/v1/user/' + UserId + '/user-medias';
            let data = new FormData;
            data.append('category', 'work_experience');
            data.append('mediaable_id', workExperienceID);
            data.append('document_id', id)
            $.ajax({
                url: Url,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    editWorkExperience(workExperienceID);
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

        function deleteMediaWorkExp() {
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
                    editWorkExperience(workExperienceID);
                    $('#work-del-media-modal').modal('hide');
                    loading(-1);
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        $('#work-del-media-modal').modal('hide');
                        loading(-1);
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function deleteTempWorkExp() {
            loading(1);
            let url = "/api/panel/v1/user/" + UserId + "/work-experiences/" + workExperienceID + "/templates/" + tempId
            let data = new FormData;
            data.append('_token', '{{ csrf_token() }}');
            $.ajax({
                url: url,
                type: 'delete',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    editWorkExperience(workExperienceID);
                    $('#work-del-temp-modal').modal('hide');
                    loading(-1);
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        $('#work-del-temp-modal').modal('hide');
                        loading(-1);
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function openDelMediaWorkExpModal(id) {
            mediaId = id;
            $('#work-del-media-modal').modal('show');
        }

        function openDelTempWorkExpModal(id) {
            tempId = id;
            $('#work-del-temp-modal').modal('show');
        }

    </script>
@endpush
