<div class="modal fade" id="admissionModal" role="dialog" aria-modal="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div id="loadingBox" class="d-inline-block" style="width: 50px;height: 50px"></div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-4" id="admissionModal-body">
                <form class="formAjax"
                      method="post"
                      data-close-modal-after="true"
                      id="admissionModal-form"
                      data-modal-id="admissionModal"
                      data-table-reload="true"
                      data-show-messgae="true"
                      data-method="post"
                      data-reload-function="true"
                      data-function-name="getAdmissionData"
                      action="{{ route('admission.store') }}">
                    @csrf
                    @method('POST')
                    <input type="hidden" name="visa_id" id="visa_id" value="0">
                    <input type="hidden" name="user_id" id="user_id" value="0">
                    <input type="hidden" name="apply_id" id="apply_id" value="0">
                    <input type="hidden" name="id" id="id" value="0">
                    <div class="row">
                        <div class="col-md-3">
                            @component('components.form.select',[
                                'name' => 'admission_for',
                                'required' => true,
                                'label' => 'Get admission for'
                            ])@endcomponent
                        </div>
                        <div class="col-md-3">
                            <x-country-select id="country_id_admissionModalBody"/>
                        </div>
                        <div class="col-md-3 position-relative" style="z-index: 9999;">
                            <span class="text-primary sample-institutes"></span>
                            @component('components.form.select',[
                                    'items'=> \App\Models\Institute::query()->get(['id','name'])->pluck('name','id'),
                                    'name' => 'institute',
                                    'placeholder' => 'Please Choose',
                                    'itemsKeyValue' =>  false,
                                    'label' => 'Name of university/school',
                                    'required' => true,
                                    'attributes' => 'onchange=getCampusList(this) '
                                ])@endcomponent

                            <div class="dropdown position-absolute" id="detailInstitute"
                                 style="top: 35px; left: 40px; z-index: 9;">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarDarkDropdownMenuLink"
                                   role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fa fa-info-circle fs-4"></i>
                                </a>
                                <ul class="dropdown-menu ltr text-end p-3 pb-2" style="min-width: 20rem;"
                                    aria-labelledby="navbarDarkDropdownMenuLink">
                                    <div class="d-flex align-items-center">
                                        <p class="text-muted fw-light mb-1 flex-fill">university</p>
                                        <p class="text-muted fs-6 fw-lighter mb-1">Updated: <span
                                                id="updatedAtInstitute"></span></p>
                                    </div>
                                    <h4 class="fw-bold mt-0">-----</h4>
                                    <hr class="my-2">
                                    <div class="d-flex">
                                        <div class="flex-fill">
                                            <p class="text-muted fw-light mb-1">Code</p>
                                            <h5 class="mt-0" id="instituteCode">-----</h5>
                                        </div>
                                        <div class="flex-fill">
                                            <p class="text-muted fw-light mb-1">World Rank</p>
                                            <h5 class="mt-0"><span id="worldRank">-----</span><a id="worldRankLink"
                                                                                                 href="#"><i
                                                        class="fa fa-external-link-alt fs-6"></i></a></h5>
                                        </div>
                                    </div>
                                    <p class="text-muted fw-light mb-1">Campus</p>
                                    <h5 class="mt-0" id="instituteCampus">-----</h5>
                                    <p class="text-muted fw-light mb-1">Facility</p>
                                    <div id="instituteFacility">
                                        -----
                                    </div>
                                    <hr class="my-2">
                                    <div class="d-flex justify-content-between">
                                        <a href="#" id="instituteSite" target="_blank">Visit Site</a>
                                        <a id="map" href="#" target="_blank">روی نقشه <i class="far fa-map"></i></a>
                                    </div>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-3">
                            @component('components.form.select',[
                                'name' => 'campus_id',
                                'label' => 'Campus name',
                                'required' => true,
                            ])@endcomponent
                        </div>


                        <div class="col-md-3">
                            @component('components.form.input',[
                                'name' => 'course',
                                'label' => 'Course',
                                'required' => true,
                            ])@endcomponent
                        </div>

                        <div class="col-md-3">
                            @component('components.form.select',[
                                'items'=> \App\Constants\AdmissionConstant::AdmissionTypes,
                                'translate' => false,
                                'name' => 'type',
                                'placeholder' => 'Please Choose',
                                'label' => 'Grade',
                                'required' => true,
                            ])@endcomponent
                        </div>
                        <div class="col-md-3">
                            @component('components.form.select',[
                                'items'=> \App\Constants\DateConstant::yearsList,
                                'name' => 'start_term_year',
                                'placeholder' => 'Please Choose',
                                'label' => 'Choose year',
                                'selected' => request()->get('2024',''),
                                'required' => true,
                            ])@endcomponent
                        </div>
                        <div class="col-md-3">
                            @component('components.form.select',[
                                'items'=> \App\Constants\DateConstant::monthsList,
                                'name' => 'start_term',
                                'placeholder' => 'Please Choose',
                                'label' => 'Start term',
                                'required' => true,
                            ])@endcomponent
                        </div>
                        <div class="col-md-3">
                            <x-user-operator-student label="Apply operator" name="officer_id"
                                                     placeholder="Please choose"/>
                        </div>
                        <div class="col-md-3">
                            @component('components.form.select',[
                                'items'=> \App\Constants\AdmissionConstant::SUB_AGENT,
                                'name' => 'sub_agent',
                                'placeholder' => 'Choose sub Agent',
                                'label' => 'Sub Agent',
                            ])@endcomponent
                        </div>
                        <div class="col-md-3">
                            @component('components.form.select',[
                                'items'=> \App\Constants\AdmissionConstant::AGENT,
                                'name' => 'agent',
                                'placeholder' => 'Choose Agent',
                                'label' => 'Agent',
                            ])@endcomponent
                        </div>
                        <div class="col-md-3">
                            @component('components.form.input',[
                                'name' => 'contact',
                                'label' => 'Contact person',
                            ])@endcomponent
                        </div>
                        <div class="col-md-3">
                            @component('components.form.select',[
                                'items' => [
                                    1=>'First admission',
                                    2=>'Second admission',
                                    3=>'Third admission',
                                    4=>'Fourth admission',
                                    5 => 'Fifth admission',
                                    6 => 'Sixth admission',
                                    7 => 'Seventh admission',
                                    8 => 'Eighth admission',
                                    9 => 'Ninth admission',
                                    10 => 'Tenth admission',
                                    ],
                                'itemsKeyValue' => true,
                                'name' => 'priority',
                                'label' => 'Admission priority',
                                'required'=> true,
                            ])@endcomponent
                        </div>
                        <div class="col-md-3">
                            @component('components.form.select',[
                                'items' => \App\Constants\AdmissionConstant::Affer_Status,
                                'name' => 'offer_status',
                                'label' => 'Admission status',
                                'required'=> true,
                            ])@endcomponent
                        </div>


                        <div class="col-md-3 d-none">
                            @component('components.form.select',[
                                'items'=> \App\Constants\AdmissionConstant::commission_status,
                                'name' => 'commission_status',
                                'placeholder' => 'Please Choose',
                                'label' => 'Commission type',
                                'required' => true,
                            ])@endcomponent
                        </div>
                        <div class="col-md-3  d-none">
                            @component('components.form.select',[
                                'items'=> \App\Constants\AdmissionConstant::followup_status,
                                'name' => 'followup_status',
                                'placeholder' => 'Please Choose',
                                'label' => 'Followup status',
                                'required' => true,
                            ])@endcomponent
                        </div>

                        <div class="col-md-3">
                            <x-user-operator-student label="نگارنده SOP"
                                                     name="sop_writer_user_id"
                                                     :required="false"
                                                     placeholder="Please choose"/>
                        </div>

                        <div class="col-md-3">
                            @component('components.form.input',[
                                'name' => 'sop_write_date',
                                'type' => 'date',
                                'class' => 'placeholder-muted',
                                'label' => 'SOP write date',
                            ])@endcomponent
                        </div>

                        <div class="col-md-3">
                            <x-user-operator-student label="نگارنده GS دانشگاه"
                                                     name="university_gs_writer_user_id"
                                                     :required="false"
                                                     placeholder="Please choose"/>
                        </div>

                        <div class="col-md-3">
                            @component('components.form.input',[
                                'name' => 'university_gs_writer_date',
                                'type' => 'date',
                                'class' => 'placeholder-muted',
                                'label' => 'University GS write date',
                            ])@endcomponent
                        </div>


                        <div class="col-md-3">
                            <x-user-operator-student label="نگارنده GS ویزا"
                                                     name="gs_writer_user_id"
                                                     :required="false"
                                                     placeholder="Please choose"/>
                        </div>
                        <div class="col-md-3">
                            @component('components.form.input',[
                                'name' => 'gs_write_date',
                                'type' => 'date',
                                'class' => 'placeholder-muted',
                                'label' => 'GS write date',
                            ])@endcomponent
                        </div>

                        <div class="col-md-3">
                            <x-user-operator-student label="نگارنده فرم ویزا"
                                                     name="visa_form_writer_user_id"
                                                     :required="false"
                                                     placeholder="Please choose"/>
                        </div>

                        <div class="col-md-3">
                            @component('components.form.input',[
                                'name' => 'visa_form_write_date',
                                'type' => 'date',
                                'class' => 'placeholder-muted',
                                'label' => 'Visa form write date',
                            ])@endcomponent
                        </div>


                        <div class="col-md-12">
                            @component('components.form.textarea',[
                                'name' => 'description',
                                'label' => 'Description',
                                'rows' => 3
                            ])@endcomponent
                        </div>

                        <div class="col-md-3">
                            @component('components.form.input',[
                                'name' => 'date_of_meeting_final_course',
                                'type' => 'date',
                                'class' => 'placeholder-muted',
                                'label' => 'Date of meeting final course',
                            ])@endcomponent
                        </div>
                        <div class="col-md-3">
                            @component('components.form.input',[
                                'name' => 'date_sent_to_agent',
                                'type' => 'date',
                                'class' => 'placeholder-muted',
                                'label' => 'Date sent to agent',
                            ])@endcomponent
                        </div>
                        <div class="col-md-3">
                            @component('components.form.input',[
                                'name' => 'application_registration_date',
                                'type' => 'date',
                                'class' => 'placeholder-muted',
                                'label' => 'Application registration date',
                            ])@endcomponent
                        </div>

                        <div class="col-md-3">
                            @component('components.form.input',[
                                'name' => 'date_of_submission_of_gte_documents',
                                'type' => 'date',
                                'class' => 'placeholder-muted',
                                'label' => 'Date of submission of GTE documents',
                            ])@endcomponent
                        </div>

                        <div class="col-md-3">
                            @component('components.form.input',[
                                'name' => 'date_of_receiving_the_first_result',
                                'type' => 'date',
                                'class' => 'placeholder-muted',
                                'label' => 'Date of receiving the result',
                            ])@endcomponent
                        </div>

                        <div class="col-md-3">
                            @component('components.form.input',[
                                'name' => 'date_of_receiving_the_result',
                                'type' => 'date',
                                'class' => 'placeholder-muted',
                                'label' => 'Date of receiving the final result',
                            ])@endcomponent
                        </div>


                        <div class="col-md-3">
                            @component('components.form.input',[
                                'name' => 'date_receipt_coe',
                                'type' => 'date',
                                'class' => 'placeholder-muted',
                                'label' => 'Date of receipt of coe',
                            ])@endcomponent
                        </div>

                        <div class="col-md-3">
                            @component('components.form.input',[
                                'name' => 'date_of_deffer',
                                'type' => 'date',
                                'class' => 'placeholder-muted',
                                'label' => 'Date of deffer',
                                'placeholder' => 'yyyy-mm-dd',
                            ])@endcomponent
                        </div>


                        <div class="col-md-3">
                            @component('components.form.input',[
                                'name' => 'date_of_visa_lodgement',
                                'type' => 'date',
                                'class' => 'placeholder-muted',
                                'label' => 'Date of visa lodgement',
                            ])@endcomponent
                        </div>


                        <div class="col-md-3">
                            @component('components.form.input',[
                                'name' => 'date_of_visa_grant',
                                'type' => 'date',
                                'class' => 'placeholder-muted',
                                'label' => 'Date of visa grant',
                            ])@endcomponent
                        </div>


                        <div class="col-md-3">
                            @component('components.form.input',[
                                'name' => 'deletion_and_addition_date',
                                'type' => 'date',
                                'class' => 'placeholder-muted',
                                'label' => 'The date of the deletion and addition session',
                            ])@endcomponent
                        </div>

                        <div class="col-md-3">
                            @component('components.form.select',[
                                'items' => ['','unknown','participated','did_not_participate'],
                                'name' => 'deletion_and_deletion_session',
                                'label' => 'Has the student participated in the deletion and addition session?',
                            ])@endcomponent
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <button class="btn btn-success waves-effect width-md waves-light"
                                    type="submit">{{ __("Save And Update") }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        let oldActionStudentVisaModalParent = $("#admissionModal");
        let oldActionStudentVisaModalBody = $("#admissionModal-body");
        let AdmissionModalBody = $("#admissionModal-body");

        function getCampusList(campusId) {

            let instituteSelected = $('#institute').find(':selected').val();
            let url = '{{ url('/campuses') }}';
            $.ajax({
                method: "get",
                url: url,
                data: {institute_id: instituteSelected},
                dataType: "json",

                success: function (response) {
                    let row = '<option hidden> choose item</option>';
                    $.each(response.data, function (key, value) {
                        row += '<option ' + (value.id == campusId ? "selected" : "") + ' value="' + value.id + '">' + value.name + '</option>';
                    })
                    $("#admissionModal-body").find("#campus_id").html(row).select2();
                },

            });
        }

        $('#institute').on('change', function () {
            getCampusList();
        });
        $('.btn-show-modal').on('click', function (e) {
            let fullUrl = '{{ route('admission.store') }}';
            $("#admissionModal-form").attr('action', fullUrl)
        })

        $("#detailInstitute").on('click', function () {

            let instituteID = $("#institute").val()

            if (instituteID != 0) {

                $.ajax({
                    url: '/institutes/' + instituteID,
                    method: "GET",
                    success: function (res) {
                        $("#detailInstitute h4").text(res.name);
                        $("#detailInstitute #updatedAtInstitute").text(res.name);


                        $("#detailInstitute #instituteCode").text(res.code);
                        $("#detailInstitute #worldRank").text(res.world_rank);
                        $("#detailInstitute #worldRankLink").attr('href', res.rank_link);
                        $("#detailInstitute #instituteCampus").text(res.campuses);
                        $("#detailInstitute #instituteFacility").html(res.facility);
                        $("#detailInstitute #instituteSite").text(res.site_address);
                        $("#detailInstitute #instituteSite").attr('href', res.site_address);
                        let map = `https://www.google.com/maps?q=${res.latitude},${res.longitude}`;
                        $("#detailInstitute #map").attr('href', map);
                    },

                    error: function (res) {
                        console.log("ERROR : ", res);
                    }
                });

            }


        });

        $('#admissionModal').on('show.bs.modal', function (event) {

            $('#admissionModal').find('select.select2').each(function () {
                $(this).select2({
                    dropdownParent: $('#admissionModal'),
                });
            });
            // showLoading(true)
            oldActionStudentVisaModalParent.find("#loadingBox").html(loadingSpinner());
            const id = $(event.relatedTarget).data('id');
            oldActionStudentVisaModalBody.find('#visa_id').val(getUrlParameter('visa_id'))
            oldActionStudentVisaModalBody.find('#apply_id').val(getUrlParameter('apply_id'))
            oldActionStudentVisaModalBody.find('#user_id').val(getUrlParameter('user_id'))


            $(oldActionStudentVisaModalBody).find("#gs_writer_user_id").val("0").change();
            $(oldActionStudentVisaModalBody).find("#sop_writer_user_id").val("0").change();
            $(oldActionStudentVisaModalBody).find("#visa_form_writer_user_id").val("0").change();
            $(oldActionStudentVisaModalBody).find("#university_gs_writer_user_id").val("0").change();
            $(oldActionStudentVisaModalBody).find("#priority").val(1).change();


            $(oldActionStudentVisaModalBody).find("#offer_status").select2({
                /* Sort data using localeCompare */
                sortResults: data => data.sort((a, b) => a.text.localeCompare(b.text)),
            });

            let url = "/api/panel/v1/apply/{{ $apply->id }}/family";

            ajaxSender(url, 'get', 'get', '', function (res) {
                AdmissionModalBody.find("#admission_for").html(generateSelectFamilyList(res.data));


                function generateSelectFamilyList(data) {
                    let row = '';
                    if (data.length == 0) {
                        return row;
                    }
                    $.each(data, function (key, value) {
                        row += `<option value="${value?.id}">${value?.full_name} ${data?.type ? '(' + data?.type + ')' : ''}</option>`;
                    });
                    return row;
                }
            });


            if (id == 0) {
                let now = new Date();
                let year = now.getFullYear();

                resetFormById('admissionModal-form');
                oldActionStudentVisaModalBody.find('#id').val(0)
                $(oldActionStudentVisaModalBody).find("form").attr('data-method', "POST");
                $(oldActionStudentVisaModalBody).find("form input[name='_method']").attr('value', "POST");
                $(oldActionStudentVisaModalBody).find("#start_term_year").val(year).change();
                $(oldActionStudentVisaModalBody).find("#officer_id").val("0").change();
                $(oldActionStudentVisaModalBody).find("#sub_agent").val("0").change();
                $(oldActionStudentVisaModalBody).find("#agent").val("0").change();
                $(oldActionStudentVisaModalBody).find("#date_sent_to_agent").val("0").change();
                $(oldActionStudentVisaModalBody).find("#priority").val("1").change();
                $(oldActionStudentVisaModalBody).find("#country_id_admissionModalBody").val(14).change();
                $("#campus_id").val(null).change();

                $(oldActionStudentVisaModalBody).find("#commission_status").val(0).change();
                $(oldActionStudentVisaModalBody).find("#followup_status").val(0).change();
                oldActionStudentVisaModalParent.find("#loadingBox").html('');
                $(oldActionStudentVisaModalBody).find("form").attr('action', "{{ route('admission.store')  }}");
            } else {
                const fullPath = "{{ route('admission.show', ':path') }}";
                const fullUrl = fullPath.replace(':path', id);
                ajaxSender(fullUrl, 'get', 'get', '', function (response) {
                    const data = response.data;
                    const formUrl = "{{ route('admission.update',':path')  }}";
                    const fullFormUrl = formUrl.replace(':path', data.id);


                    // show existsing institute
                    // TODO: this condition is temprory and need to remove it
                    if (!data?.institute?.id) {
                        $('.sample-institutes').text(data?.pure_institute);
                    } else {
                        $('.sample-institutes').text('');
                    }


                    $(oldActionStudentVisaModalBody).find("form").attr('action', fullFormUrl);
                    $(oldActionStudentVisaModalBody).find("form").attr('data-method', "PATCH");
                    $(oldActionStudentVisaModalBody).find("form input[name='_method']").attr('value', "PATCH");

                    $(oldActionStudentVisaModalBody).find("#country_id_admissionModalBody").val(data.country_id).change();
                    $(oldActionStudentVisaModalBody).find("#id").val(data.id);
                    $(oldActionStudentVisaModalBody).find("#institute").val(data?.institute?.id);
                    $(oldActionStudentVisaModalBody).find("#date_sent_to_agent").val(data.date_sent_to_agent);
                    reloadSelect2();
                    $(oldActionStudentVisaModalBody).find("#course").val(data.course);
                    $(oldActionStudentVisaModalBody).find("#application_registration_date").val(data.application_registration_date);
                    $(oldActionStudentVisaModalBody).find("#date_of_receiving_the_result").val(data.date_of_receiving_the_result);
                    $(oldActionStudentVisaModalBody).find("#date_of_submission_of_gte_documents").val(data.date_of_submission_of_gte_documents);
                    $(oldActionStudentVisaModalBody).find("#offer_status").val(data.offer_status).change();
                    $(oldActionStudentVisaModalBody).find("#description").val(data.description);
                    $(oldActionStudentVisaModalBody).find("#contact").val(data.contact);
                    $(oldActionStudentVisaModalBody).find("#start_term_year").val(data.start_term_year).change();
                    $(oldActionStudentVisaModalBody).find("#start_term").val(data.start_term).change();
                    $(oldActionStudentVisaModalBody).find("#officer_id").val(data.officer_id).change();
                    $(oldActionStudentVisaModalBody).find("#agent").val(data.agent).change();
                    $(oldActionStudentVisaModalBody).find("#sub_agent").val(data.sub_agent).change();
                    $(oldActionStudentVisaModalBody).find("#type").val(data.type).change();
                    $(oldActionStudentVisaModalBody).find("#commission_status").val(data.commission_status).change();
                    $(oldActionStudentVisaModalBody).find("#followup_status").val(data.followup_status).change();

                    $(oldActionStudentVisaModalBody).find("#campus_id").val(data.campus_id).change();
                    $(oldActionStudentVisaModalBody).find("#date_receipt_coe").val(data.date_receipt_coe);
                    $(oldActionStudentVisaModalBody).find("#date_of_meeting_final_course").val(data.date_of_meeting_final_course);
                    $(oldActionStudentVisaModalBody).find("#date_of_visa_lodgement").val(data.date_of_visa_lodgement);
                    $(oldActionStudentVisaModalBody).find("#date_of_visa_grant").val(data.date_of_visa_grant);
                    $(oldActionStudentVisaModalBody).find("#deletion_and_addition_date").val(data.deletion_and_addition_date);
                    $(oldActionStudentVisaModalBody).find("#admission_for").val(data.admission_for).change();
                    $(oldActionStudentVisaModalBody).find("#deletion_and_deletion_session").val(data.deletion_and_deletion_session).change();
                    $(oldActionStudentVisaModalBody).find("#priority").val(data.priority).change();

                    $(oldActionStudentVisaModalBody).find("#gs_writer_user_id").val(data.gs_writer_user_id).change();
                    $(oldActionStudentVisaModalBody).find("#gs_write_date").val(data.gs_write_date);
                    $(oldActionStudentVisaModalBody).find("#sop_writer_user_id").val(data.sop_writer_user_id).change();
                    $(oldActionStudentVisaModalBody).find("#sop_write_date").val(data.sop_write_date);
                    $(oldActionStudentVisaModalBody).find("#date_of_receiving_the_first_result").val(data.date_of_receiving_the_first_result);

                    $(oldActionStudentVisaModalBody).find("#visa_form_write_date").val(data.visa_form_write_date);
                    $(oldActionStudentVisaModalBody).find("#visa_form_writer_user_id").val(data.visa_form_writer_user_id).change();

                    $(oldActionStudentVisaModalBody).find("#university_gs_writer_date").val(data.university_gs_writer_date);
                    $(oldActionStudentVisaModalBody).find("#university_gs_writer_user_id").val(data.university_gs_writer_user_id).change();

                    $(oldActionStudentVisaModalBody).find("#date_of_deffer").val(data.date_of_deffer);

                    getCampusList(data.campus_id);
                    oldActionStudentVisaModalParent.find("#loadingBox").html('');
                    $('#admissionModal').find('select.select2').each(function () {
                        $(this).select2({
                            dropdownParent: $('#admissionModal'),
                        });
                    });
                });
            }

            reloadSelect2();
            $('#admissionModal').find('select.select2').each(function () {
                $(this).select2({
                    dropdownParent: $('#admissionModal'),
                });
            });
            // showLoading(false)
        });
    </script>
@endpush
