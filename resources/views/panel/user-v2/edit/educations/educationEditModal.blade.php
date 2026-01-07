<div class="modal fade"
     id="educationEditModal"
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
                 id="educationEditModal-body">
                <form id="form-education" class="form_location_information" autocomplete="off">
                    <div id="education-form" class="col-12">
                        <div class="row">
                            <div class="row px-0 mx-0">
                                <div class="col-12 col-xl-4">
                                    <label class="form-label">{{ __("Grade") }}</label>
                                    <i class="text-danger">*</i>
                                    <select onchange="educationTypeChange()" class="form-control select2-multiple"
                                            id="education-type" data-width="100%"
                                            data-placeholder="{{__("Choose item")}}">
                                        <option value="">{{__("Choose item")}}</option>
                                        <option value="primary_school">{{ __("primary_school") }}</option>
                                        <option value="first_high_school">{{ __("first_high_school") }}</option>
                                        <option value="type10">{{ __("type10") }}</option>
                                        <option value="type11">{{ __("type11") }}</option>
                                        <option value="type12">{{ __("type12") }}</option>
                                        <option value="diploma">{{ __("diploma") }}</option>
                                        <option value="pre-college">{{ __("pre-college") }}</option>
                                        <option value="associate">{{ __("associate") }}</option>
                                        <option value="bachelor">{{ __("bachelor") }}</option>
                                        <option value="master">{{ __("master") }}</option>
                                        <option value="phd">{{ __("phd") }}</option>
                                        <option value="other_certificates">{{ __("other_certificates") }}</option>
                                    </select>
                                </div>
                                <div class="col-12 col-xl-8">
                                    @component('components.form.input',[
                                        'name' => 'name',
                                        'required' => true,
                                        'label' => 'Name of Institution'
                                    ])@endcomponent
                                </div>
                            </div>
                            <div class="row px-0 mx-0">
                                <div class="col-12 col-xl-4 mb-4">
                                    <label class="form-label">{{ __("Document type") }}</label>
                                    <select onchange="" class="form-control select2-multiple"
                                            id="degrees" data-width="100%">
                                    </select>
                                </div>
                                <div class="col-12 col-xl-4 mb-4">
                                    <label class="form-label">{{ __("University section") }}</label>
                                    <input type="text" class="form-control" id="university-section"
                                           name="university-section">
                                </div>
                            </div>
                            <div class="row px-0 mx-0">
                                <div class="col-12 col-lg-6 col-xl-4 mb-4">
                                    <label class="fw-normal" for="phone">{{__("Campus name")}}</label>
                                    <input type="text" class="form-control" id="campus-name"
                                           name="education-address">
                                </div>
                                <div class="col-12 col-lg-4 mb-4">
                                    <div class="hide-for-education-type">
                                        <label class="fw-normal"
                                               for="education-field">{{__("Field of Study")}}</label>
                                        <input type="text" class="form-control" id="education-field"
                                               name="education-field">
                                    </div>
                                </div>
                                <div class="col-12 col-lg-4 mb-4">
                                    <div class="hide-for-education-type">
                                        <label class="fw-normal " for="phone">{{__("Average")}}</label>
                                        <input type="number" class="form-control" id="education-average"
                                               name="education-average">
                                    </div>
                                </div>
                            </div>
                            <div class="row mx-0 px-0">
                                <div class="col-12 col-lg-6 col-xl-4">
                                    @component('components.form.select',[
                                        'name'=>'country',
                                        'label'=> 'Country of study',
                                        'class'=>'country_id',
                                        'id'=>'education-country',
                                        'onchange'=> "changeCountry(this)"
                                    ])@endcomponent
                                </div>
                                <div class="col-12 col-lg-6 col-xl-4">
                                    @component('components.form.select',[
                                        'name'=>'state',
                                        'label'=> 'Province/state of study',
                                        'class' =>'state_id',
                                        'id'=>'education-state',
                                        'onchange'=> "changeState(this)"
                                    ])@endcomponent
                                </div>
                                <div class="col-12 col-lg-6 col-xl-4">
                                    @component('components.form.select',[
                                        'name'=>'city',
                                        'label'=> 'City of study',
                                        'class' =>'city_id',
                                        'id'=>'education-city',
                                    ])@endcomponent
                                </div>
                            </div>
                            <div class="col-12 mb-4">
                                <label class="fw-normal" for="phone">{{__("School address")}}</label>
                                <input type="text" class="form-control" id="education-address"
                                       name="education-address">
                            </div>
                            <div class="row px-0 mx-0">
                                <div class="col-12 col-lg-4">
                                    <label class="form-label">{{ __("Start date of study") }}
                                        <span class="more-info-text font-11 alert-text-input"
                                              id="education-from-date-alert-text"></span>
                                    </label>
                                    <input type="text" class="form-control datepicker date mb-4"
                                           data-provide="datepicker"
                                           name="education-from-date" id="education-from-date"
                                           dir="ltr">
                                </div>
                                <div class="col-12 col-lg-4">
                                    <div>
                                        <label class="form-label">{{ __("Graduation date") }} <span
                                                class="more-info-text font-11 alert-text-input"
                                                id="education-to-date-alert-text"></span></label>
                                        <input type="text" class="form-control datepicker mb-4"
                                               data-provide="datepicker"
                                               name="education-to-date" id="education-to-date"
                                               dir="ltr">
                                    </div>
                                </div>
                                <div
                                    class="col-12 col-lg-4 d-flex align-items-center justify-content-center form-switch">
                                    <input type="checkbox" id="is-until-now"
                                           onchange="changeIsUntilNow(this)"
                                           class="form-check-input mb-1 bg-green-color"
                                           style="width: 40px;height:20px;">
                                    <label class="form-check-label" for="final-work-exp-activity">
                                        {{__("Studying")}}
                                    </label>
                                </div>
                            </div>
                            <div class="col-12 my-2 education-media-box d-none">
                                <div class="d-flex justify-content-between py-2 px-1 align-content-center">
                                    <div class="align-self-end">
                                        <label class="fs-5">{{__('Attached files')}}</label>
                                    </div>
                                    <div>
                                        <div class="dropdown dropdown-menu-end">
                                            <button class="btn btn-light dropdown-toggle" type="button"
                                                    id="work-exp-docButton" data-bs-toggle="dropdown"
                                                    aria-haspopup="true" aria-expanded="false">
                                                + {{__("Add document")}}</button>
                                            <div class="dropdown-menu align-left-dropdown-menu-document rounded-3"
                                                 id="education-doc"
                                                 onclick="event.stopPropagation()"
                                                 aria-labelledby="education-docButton">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mediaBox education-media" style="margin: 0 3px 0 3px"
                                     id="education-media"></div>
                            </div>
                            <div class="row px-0 mx-0">
                                <div class="col-12 col-md-6">
                                    <div class="education-reason-reject d-none education-hidden-item">
                                        <label class="fw-normal text-danger" for="address">
                                            <i class="fa fa-exclamation"></i>
                                            {{__("Reason for rejection")}}
                                        </label>
                                        <i class="text-danger">*</i>
                                        <input type="text" class="form-control" id="education-reject-note">
                                    </div>
                                </div>
                                <div class="col-12 col-md-6 d-flex align-items-end justify-content-end gap-2">
                                    <div class="dropdown d-none education-hidden-item">
                                        <button type="button"
                                                class="btn btn-secondary dropdown-toggle my-1 Education-button-status "
                                                data-bs-toggle="dropdown">{{ __("Unknown") }}
                                            <i class="mdi mdi-chevron-down"></i>
                                        </button>
                                        <div class="dropdown-menu rounded-3">
                                            <a class="dropdown-item rounded-3 text-warning"
                                               id="education-status-pending"
                                               onclick="changeButtonStatusEducation('pending')"
                                               href="javascript: void(0);">{{ __("Pending") }}</a>
                                            <a class="dropdown-item rounded-3 text-success"
                                               id="education-status-accepted"
                                               onclick="changeButtonStatusEducation('accepted')"
                                               href="javascript: void(0);">{{ __("Accepted") }}</a>
                                            <a class="dropdown-item rounded-3 text-danger"
                                               id="education-status-rejected"
                                               onclick="changeButtonStatusEducation('rejected')"
                                               href="javascript: void(0);">{{ __("Rejected") }}</a>
                                        </div>
                                    </div>
                                    <div class="d-inline-block pb-1">
                                        <button type="button" onclick="saveEducationForm()"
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
</div>

@push('js')
    <script>
        let educationEditModalParent = $("#educationEditModal");
        let loadingModal = 'loadingModal';
        let educationButtonStatus = "";
        let educationID = 0;
        let LoadMediaBox = true;
        let formMode = 'ADD';
        $('#educationEditModal').on('shown.bs.modal', function (event) {
            educationID = $(event.relatedTarget).data('id');
            LoadMediaBox = true;
            EditEducationData(educationID);
        });

        function EditEducationData(id) {
            educationEditModalParent.find("form#form-education")[0].reset();

            if (id != 0) {
                formMode = "UPDATE";

                educationEditModalParent.find(".education-media-box").removeClass('d-none');
                educationEditModalParent.find(".education-hidden-item").removeClass('d-none');
            } else {
                formMode = "ADD";
                educationEditModalParent.find("#education-media").html('');
                educationEditModalParent.find(".education-media-box").addClass('d-none');
                educationEditModalParent.find(".education-hidden-item").addClass('d-none');
            }
            FetchData(id);
            function FetchData(id) {
                openLoading(true, loadingModal);
                let Url = '/api/panel/v1/user/' + UserId + '/educations';
                ajaxSender(Url, 'get', 'get', '', function (res) {
                    let item = res?.data?.educations.filter((ii) => ii.id == id)[0];

                    let degree = '<option value="">{{__("Choose item")}}</option>';
                    res.data.degrees.forEach((item) => {
                        degree += `<option value="${item.key}">${item.label}</option>`
                    })
                    educationEditModalParent.find("#degrees").html(degree).select2();


                    if(item){
                        let MediaSelectedIds = [];
                        item?.medias?.map((i) => MediaSelectedIds.push(i?.document_id))
                        localStorage.setItem('MediaSelectedIds',JSON.stringify(MediaSelectedIds));
                        if (LoadMediaBox) {
                            LoadMediaBox = false;
                            GetMediaList('education', '#education-doc', item.id);
                        }
                        // changeButtonStatusLang(item.status);

                        changeButtonStatusEducation();
                        educationEditModalParent.find('#education-type').val(item.type.key).change();
                        educationEditModalParent.find('#name').val(item.name);
                        educationEditModalParent.find('#education-average').val(item.average);
                        educationEditModalParent.find('#education-field').val(item.field);
                        educationEditModalParent.find('#campus-name').val(item.campus_name);
                        educationEditModalParent.find('#university-section').val(item.university_section);
                        runLocationChanges(
                            item.country?.id,
                            item.state?.id,
                            item.city?.id,
                            educationEditModalParent.find('#education-country'),
                            educationEditModalParent.find('#education-state'),
                            educationEditModalParent.find('#education-city'))
                        educationEditModalParent.find('#education-address').val(item.address)
                        educationEditModalParent.find('#education-from-date').val(item.from_date)
                        educationEditModalParent.find('#education-from-date-alert-text').text(item.from_date_jalali)
                        educationEditModalParent.find('#education-to-date').val(item.to_date)
                        educationEditModalParent.find('#education-to-date-alert-text').text(item.to_date_jalali)
                        educationEditModalParent.find('#degrees').val(item.degree_type?.key).change();
                        if (item.is_until_now) {
                            educationEditModalParent.find('#is-until-now').attr('checked', 'checked');
                        } else {
                            educationEditModalParent.find('#is-until-now').removeAttr('checked');
                        }
                        educationEditModalParent.find('#education-reject-note').val(item.reject_note);
                        if (item.status === "pending") {
                            educationEditModalParent.find('#education-status-pending').trigger('click');
                        } else if (item.status === "accepted") {
                            educationEditModalParent.find('#education-status-accepted').trigger('click');
                        } else if (item.status === "rejected") {
                            educationEditModalParent.find('#education-status-rejected').trigger('click');
                        }
                        $("#education-media").html(generateMediaRowsMain(item.medias, 'education', item.id, item));
                    }

                    openLoading(false, loadingModal);
                })
            }

        }

        function changeButtonStatusEducation(status) {
            if (status == "accepted") {
                $("#form-education").find('.Education-button-status').removeClass('btn-secondary');
                $("#form-education").find('.Education-button-status').removeClass('btn-soft-warning');
                $("#form-education").find('.Education-button-status').removeClass('btn-soft-danger');
                $("#form-education").find('.Education-button-status').addClass('btn-soft-success');
                $("#form-education").find('.education-reason-reject').addClass('d-none');
                $("#form-education").find('#education-reject-note').val('');
                $("#form-education").find('.Education-button-status').html(`
                {{ __("Accepted") }}
                <i class="mdi mdi-chevron-down"></i>`)
                educationButtonStatus = "accepted";
            } else if (status == "rejected") {
                $("#form-education").find('.Education-button-status').removeClass('btn-secondary');
                $("#form-education").find('.Education-button-status').removeClass('btn-soft-warning');
                $("#form-education").find('.Education-button-status').removeClass('btn-soft-success');
                $("#form-education").find('.Education-button-status').addClass('btn-soft-danger');
                $("#form-education").find('.education-reason-reject').removeClass('d-none');
                $("#form-education").find('.Education-button-status').html(`
                {{ __("Rejected") }}
                <i class="mdi mdi-chevron-down"></i>`)
                educationButtonStatus = "rejected";
            } else if (status == "pending") {
                $("#form-education").find('.Education-button-status').removeClass('btn-secondary');
                $("#form-education").find('.Education-button-status').removeClass('btn-soft-success');
                $("#form-education").find('.Education-button-status').removeClass('btn-soft-danger');
                $("#form-education").find('.Education-button-status').addClass('btn-soft-warning');
                $("#form-education").find('.education-reason-reject').addClass('d-none');
                $("#form-education").find('#education-reject-note').val('');
                $("#form-education").find('.Education-button-status').html(`
                {{ __("Pending") }}
                <i class="mdi mdi-chevron-down"></i>`)
                educationButtonStatus = "pending";
            } else {
                $("#form-education").find('.education-reason-reject').addClass('d-none');
                $("#form-education").find('#education-reject-note').val('');
            }
        }

        function educationTypeChange() {
            if ($('#education-type').val() === "primary_school" || $('#education-type').val() === "first_high_school") {
                $(".hide-for-education-type input").attr('disabled','disabled');
                $(".hide-for-education-type input").val('');
            } else {
                $(".hide-for-education-type input").removeAttr('disabled');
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


        function saveEducationForm(Cobject) {
            openLoading(true, loadingModal);
            let Url = '';
            if (formMode === "UPDATE") {
                Url = '/api/panel/v1/user/' + UserId + '/educations/' + educationID
            } else if (formMode === "ADD") {
                Url = '/api/panel/v1/user/' + UserId + '/educations';
            }
            let data = new FormData;
            data.append("type", $("#form-education").find('#education-type').val());
            data.append("name", $("#form-education").find('#name').val());
            data.append("degree_type", $("#form-education").find('#degrees').val());
            data.append("university_section", $("#form-education").find('#university-section').val());

            data.append("address", $("#form-education").find('#education-address').val());

            if ($("#form-education").find('#education-country').val()) {
                data.append("country_id", $("#form-education").find('#education-country').val());
            } else {
                data.append("country_id", '');
            }
            if ($("#form-education").find('#education-state').val()) {
                data.append("state_id", $("#form-education").find('#education-state').val());
            } else {
                data.append("state_id", '');
            }
            if ($("#form-education").find('#education-city').val()) {
                data.append("city_id", $("#form-education").find('#education-city').val());
            } else {
                data.append("city_id", '');
            }


            data.append("from_date", $("#form-education").find('#education-from-date').val());
            data.append("to_date", $("#form-education").find('#education-to-date').val());
            data.append("campus_name", $("#form-education").find('#campus-name').val());
            if ($("#is-until-now").is(':checked')) {
                data.append("is_until_now", 1);
            } else {
                data.append("is_until_now", 0);
            }

            if (($("#form-education").find('#education-type').val() === "primary_school") || ($("#form-education").find('#education-type').val() === "first_high_school")) {
            } else {
                data.append("average", $("#form-education").find('#education-average').val());
                data.append("field", $("#form-education").find('#education-field').val());
            }
            data.append('_token', '{{ csrf_token() }}');
            if (formMode === "UPDATE") {
                data.append("_method", "PUT");
                data.append("status", educationButtonStatus);
                data.append("reject_note", $("#form-education").find('#education-reject-note').val());
            }

            $.ajax({
                url: Url,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    GetEducationData();
                    $('#educationEditModal').modal('hide');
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

