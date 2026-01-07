<div class="modal fade" id="studyVisaGrantEditModal" role="dialog" aria-modal="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content" style="margin-bottom: 180px!important;">
            <div class="modal-header">
                <span class="loadingModal d-none"><x-spinner-15px color="text-primary"/></span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-4" id="studyVisaGrantEditModal-body">
                <form class="formAjax"
                      method="post"
                      data-close-modal-after="true"
                      id="admissionModal-form"
                      data-modal-id="studyVisaGrantEditModal"
                      data-show-messgae="true"
                      data-method="post"
                      data-reload-function="true"
                      data-function-name="GetStudyVisaGrantList"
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
                                'name' => 'date_receipt_coe',
                                'type' => 'date',
                                'class' => 'placeholder-muted',
                                'label' => 'Date of receipt of coe',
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

{{--                        <div class="col-md-3">--}}
{{--                            @component('components.form.select',[--}}
{{--                                'items' => ['','unknown','participated','did_not_participate'],--}}
{{--                                'name' => 'deletion_and_deletion_session',--}}
{{--                                'label' => 'Has the student participated in the deletion and addition session?',--}}
{{--                            ])@endcomponent--}}
{{--                        </div>--}}
{{--                        <div class="col-md-3">--}}
{{--                            @component('components.form.select',[--}}
{{--                                'items'=> \App\Constants\AdmissionConstant::commission_status,--}}
{{--                                'name' => 'commission_status',--}}
{{--                                'placeholder' => 'Please Choose',--}}
{{--                                'label' => 'Commission type',--}}
{{--                                'required' => true,--}}
{{--                            ])@endcomponent--}}
{{--                        </div>--}}
                        <div class="col-md-3">
                            @component('components.form.select',[
                                'items'=> \App\Constants\AdmissionConstant::followup_status,
                                'name' => 'followup_status',
                                'placeholder' => 'Please Choose',
                                'label' => 'Followup status',
                                'required' => true,
                            ])@endcomponent
                        </div>
{{--                        <div class="col-md-3">--}}
{{--                                @component('components.form.input',[--}}
{{--                                    'name' => 'reminder_date',--}}
{{--                                    'type' => 'date',--}}
{{--                                    'class' => 'placeholder-muted',--}}
{{--                                    'label' => 'Reminder',--}}
{{--                                ])@endcomponent--}}
{{--                        </div>--}}
                        <div class="col-md-12">
                            @component('components.form.textarea',[
                                'name' => 'description_receiving_commission',
                                'label' => 'Description of receiving commission',
                                'rows' => 4
                            ])@endcomponent
                        </div>
                    </div>

                    <div class="row bg-light mb-3 rounded-3 p-2 border ">
                        <div class="col-12  mb-2 fw-bold">
                            وضعیت پیگیری کمیسیون
                        </div>
                        <div class="col-12" id="admission_follow_up_commission_list"></div>
                        <div class="col-12">
                            <div class="row" id="admission_follow_up_commission_add">
                                <input type="hidden" name="admission_id" class="admission_id" id="admission_id"
                                       value="0">
                                <div class="col-md-6  mb-2">
                                    <div>
                                        <label>
                                            شماره کمیسیون
                                        </label>
                                        <input type="text" name="commission_number" id="commission_number"
                                               class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div>
                                        <label>
                                            ارسال رسید توسط
                                        </label>
                                        <input type="text" name="send_receipt_by" id="send_receipt_by"
                                               class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div>
                                        <label>
                                            مبلغ (دلار)
                                        </label>
                                        <input type="text" name="price" id="price" onkeyup="returnNumberFormat(this)"
                                               class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div>
                                        <label>
                                            تاریخ
                                        </label>
                                        <input type="text" name="date" id="date" class="form-control datepicker" placeholder="YYYY/MM/DD"
                                               autocomplete="off" data-provide="datepicker"
                                               data-position="top">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div>
                                        <label>
                                            شماره تراکنش
                                        </label>
                                        <input type="text" name="transaction_number" id="transaction_number"
                                               class="form-control">
                                    </div>

                                </div>
                                <div class="col-md-1 d-flex align-items-end pb-2">
                                    <div>
                                        <button class="btn btn-soft-primary loadingAdmissionCommissionModalStore"
                                                type="button" onclick="saveAdmissionFollowUpCommission(this);"><i
                                                class="fa fa-save"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <button class="btn btn-success waves-effect width-md waves-light"
                                    type="submit">{{ __("Save And Update") }}</button>
                            <button class="btn btn-soft-primary waves-effect width-md waves-light"
                                    data-id="0"
                                    id="StudyVisaGrantChangeEndDate"
                                    onclick="admissionReportChangeEndDate(this);"
                                    type="button">
                                {{ __("Leaving the list of student visa grants") }}
                                <span class="loadingModal d-none"><x-spinner-15px color="text-white"/></span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        let studyVisaGrantEditModalParent = $("#studyVisaGrantEditModal");
        let studyVisaGrantEditModalBody = $("#studyVisaGrantEditModal-body");
        let AdmissionIdSelected = 0;
        let AdmissionApplyId = 0;
        let AdmissionUserId = 0;
        let AdmissionVisaId = 0;

        function getCampusList(campusId) {

            let instituteSelected = $('#institute').find(':selected').val();
            let url = '{{ url('/campuses') }}';
            $.ajax({
                method: "get",
                url: url,
                data: {"institute_id": instituteSelected},
                dataType: "json",

                success: function (response) {
                    let row = '<option hidden> choose item</option>';
                    $.each(response.data, function (key, value) {
                        row += '<option ' + (value.id == campusId ? "selected" : "") + ' value="' + value.id + '">' + value.name + '</option>';
                    })
                    studyVisaGrantEditModalParent.find("#campus_id").html(row).select2();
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

        $('#studyVisaGrantEditModal').on('shown.bs.modal', function (event) {
            openLoading(true, 'loadingModal');
            AdmissionIdSelected = $(event.relatedTarget).data('id');
            AdmissionApplyId = $(event.relatedTarget).data('apply_id');
            AdmissionUserId = $(event.relatedTarget).data('user_id');
            AdmissionVisaId = $(event.relatedTarget).data('visa_id');
            studyVisaGrantEditModalParent.find('input.admission_id').val(AdmissionIdSelected)
            studyVisaGrantEditModalParent.find('#id').val(AdmissionIdSelected)
            studyVisaGrantEditModalParent.find('#apply_id').val(AdmissionApplyId)
            studyVisaGrantEditModalParent.find('#user_id').val(AdmissionUserId)
            studyVisaGrantEditModalParent.find('#visa_id').val(AdmissionVisaId)
            delayToRun(function () {
                FetchAdmissionData();

            }, 100)
        });

        function FetchAdmissionData() {

            $("#StudyVisaGrantChangeEndDate").attr('data-id', AdmissionIdSelected);

            ajaxSender("/api/panel/v1/apply/" + AdmissionApplyId + "/family", 'get', 'get', '', function (res) {
                studyVisaGrantEditModalParent.find("#admission_for").html(generateSelectFamilyList(res.data));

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

            ajaxSender(`{{ url('/') }}/api/panel/v3/study-visa-grant/${AdmissionIdSelected}`, 'get', 'get', '', function (response) {
                const data = response.data;
                const fullFormUrl = `{{ url('/') }}/api/panel/v3/study-visa-grant/${AdmissionIdSelected}`;

                // show existsing institute
                // TODO: this condition is temprory and need to remove it
                if (!data?.institute?.id) {
                    $('.sample-institutes').text(data?.pure_institute);
                } else {
                    $('.sample-institutes').text('');
                }


                studyVisaGrantEditModalParent.find("form").attr('action', fullFormUrl);
                studyVisaGrantEditModalParent.find("form").attr('data-method', "PATCH");
                studyVisaGrantEditModalParent.find("form input[name='_method']").attr('value', "PATCH");
                studyVisaGrantEditModalParent.find("#country_id_admissionModalBody").val(data.country_id).change();
                studyVisaGrantEditModalParent.find("#id").val(data.id);
                studyVisaGrantEditModalParent.find("#institute").val(data?.institute?.id);
                reloadSelect2();
                studyVisaGrantEditModalParent.find("#course").val(data.course);
                studyVisaGrantEditModalParent.find("#description_receiving_commission").val(data.description_receiving_commission);
                studyVisaGrantEditModalParent.find("#contact").val(data.contact);
                studyVisaGrantEditModalParent.find("#start_term_year").val(data.start_term_year).change();
                studyVisaGrantEditModalParent.find("#start_term").val(data.start_term).change();
                studyVisaGrantEditModalParent.find("#agent").val(data.agent).change();
                studyVisaGrantEditModalParent.find("#sub_agent").val(data.sub_agent).change();
                studyVisaGrantEditModalParent.find("#type").val(data.type).change();
                // studyVisaGrantEditModalParent.find("#commission_status").val(data.commission_status).change();
                studyVisaGrantEditModalParent.find("#followup_status").val(data.followup_status).change();

                studyVisaGrantEditModalParent.find("#campus_id").val(data.campus_id).change();
                studyVisaGrantEditModalParent.find("#date_receipt_coe").val(data.date_receipt_coe);
                studyVisaGrantEditModalParent.find("#date_of_visa_grant").val(data.date_of_visa_grant);
                studyVisaGrantEditModalParent.find("#deletion_and_addition_date").val(data.deletion_and_addition_date);
                // studyVisaGrantEditModalParent.find("#reminder_date").val(data.reminder_date??'');
                studyVisaGrantEditModalParent.find("#admission_for").val(data.admission_for).change();
                // studyVisaGrantEditModalParent.find("#deletion_and_deletion_session").val();
                studyVisaGrantEditModalParent.find("#admission_follow_up_commission_list").html(generateFollowUpCommission(data?.admission_follow_up_commission ?? []));
                if (data?.admission_follow_up_commission.length > 0) {
                    studyVisaGrantEditModalParent.find("#admission_follow_up_commission_list").addClass('pb-3 border-bottom mb-1');
                } else {
                    studyVisaGrantEditModalParent.find("#admission_follow_up_commission_list").removeClass('pb-3 border-bottom mb-1');
                }

                getCampusList(data.campus_id);
            });

            reloadSelect2();
            openLoading(false, 'loadingModal');
            $('#studyVisaGrantEditModal #date').datepicker({
                format: "yyyy/mm/dd",
                todayHighlight: true,
                orientation: "top",
                autoclose: true,
                startDate: "1990/01/01",
                endDate: "2099/12/12",
                beforeShow: function (input, inst) {
                    var rect = input.getBoundingClientRect();
                    setTimeout(function () {
                        inst.dpDiv.css({ top: rect.top + 40, left: rect.left + 0 });
                    }, 0);
                }
            });
            function generateFollowUpCommission(data) {
                if (data?.length == 0) return '';
                let row = ``;
                data?.map((item) => row += generateRow(item));
                return row;

                function generateRow(data) {
                    return `
                        <div class="row admission_follow_up_commission_row mb-2">
                            <input type="hidden" name="admission_id" class="admission_id" id="admission_id" value="${data?.admission_id}">
                                <div class="col-md-6 mb-2">
                                    <div>
                                        <label>
                                            شماره کمیسیون
                                        </label>
                                        <input type="text" name="commission_number" id="commission_number" class="form-control"  value="${data?.commission_number??''}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div>
                                        <label>
                                            ارسال رسید توسط
                                        </label>
                                        <input type="text" name="send_receipt_by" id="send_receipt_by" class="form-control"  value="${data?.send_receipt_by??''}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div>
                                        <label>
                                            مبلغ (دلار)
                                        </label>
                                        <input type="text" name="price" id="price" class="form-control"
                                         onkeyup="returnNumberFormat(this)"
                                         value="${data?.price ? numberFormat(data?.price) : ''}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div>
                                        <label>
                                            تاریخ
                                        </label>
                                        <input type="text" name="date" id="date" class="form-control datepicker"  data-provide="datepicker"
                                           data-position="top"  autocomplete="off"
                                        value="${data?.show_date??''}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div>
                                        <label>
                                            شماره تراکنش
                                        </label>
                                        <input type="text" name="transaction_number" id="transaction_number" class="form-control" value="${data?.transaction_number??''}">
                                    </div>
                                </div>
                                <div class="col-md-1 d-flex align-items-end pb-1 gap-1 px-0">
                                    <a href="javascript:void(0)"
                                        data-id="${data?.id}"
                                        onclick="DeleteAdmissionFollowUpCommission(this);" class="btn btn-soft-danger loadingAdmissionCommissionModalDelete-${data?.id}">
                                                            <i class="far fa-trash-alt"></i>
                                                        </a>
                                        <button class="btn btn-soft-primary loadingAdmissionCommissionModalUpdate-${data?.id}"  data-id="${data?.id}" type="button" onclick="UpdateAdmissionFollowUpCommission(this);"><i class="fas fa-undo-alt"></i></button>
                                    </div>
                                </div>
                        </div>
                    `;
                }
            }
        }

        // function reloadLocation() {
        //     window.location.reload(true);
        // }


        //DONE
        function admissionReportChangeEndDate(object) {
            let id = $(object).attr('data-id');
            $.confirm({
                title: '{{__("Are you sure to change status to Tracked?")}}',
                content: '', buttons: {
                    confirm: {
                        btnClass: 'btn-primary',
                        text: '{{ __("Followed up") }}',
                        action: function () {
                            let url = `{{ url('/') }}/api/panel/v3/study-visa-grant/${id}`;
                            let para = `&type=end_date&id=${id}`;
                            openLoading(true, 'loadingModal');
                            ajaxSender(url, 'post', 'PUT', para, function (res) {
                                let data = res.data;
                                if (data == true) {
                                    openLoading(false, 'loadingModal');
                                    $("#studyVisaGrantEditModal").modal('hide');
                                    GetStudyVisaGrantList(1);
                                } else {
                                    console.log("error !")
                                }
                            });
                        }
                    },
                    cancel: {
                        text: "{{__("Cancel")}}",
                        action: function () {
                        },
                    }
                }
            });
        }


        function saveAdmissionFollowUpCommission(object) {
            let parent = studyVisaGrantEditModalBody.find("#admission_follow_up_commission_add");
            let fd = new FormData();
            fd.append('admission_id', parent.find("input.admission_id").val());
            fd.append('commission_number', parent.find("input#commission_number").val());
            fd.append('send_receipt_by', parent.find("input#send_receipt_by").val());
            fd.append('price', parent.find("input#price").val().replace(',', ''));
            fd.append('date', parent.find("input#date").val());
            fd.append('transaction_number', parent.find("input#transaction_number").val());
            fd.append('_token', "{{ csrf_token() }}");
            fd.append('_method', "POST");
            $(".loadingAdmissionCommissionModalStore").html('<div class="spinner-border  text-light" style="width: 15px;height: 15px" role="status"><span class="visually-hidden"></span></div>');
            $.ajax({
                url: `{{ url('/') }}/api/panel/v3/admission-follow-up-commission`,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    $(".loadingAdmissionCommissionModalStore").html('<i class="fa fa-save"></i>');
                    parent.find("input#commission_number").val('')
                    parent.find("input#send_receipt_by").val('')
                    parent.find("input#price").val('')
                    parent.find("input#date").val('')
                    parent.find("input#reminder_date").val('')
                    parent.find("input#transaction_number").val('')
                    FetchAdmissionData();
                },
                error: function (data) {
                    $(".loadingAdmissionCommissionModalStore").html('<i class="fa fa-save"></i>');
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function UpdateAdmissionFollowUpCommission(object) {
            let parent = $(object).closest('div.admission_follow_up_commission_row');
            let fd = new FormData();
            fd.append('id', $(object).attr('data-id'));
            fd.append('admission_id', parent.find("input.admission_id").val());
            fd.append('commission_number', parent.find("input#commission_number").val());
            fd.append('send_receipt_by', parent.find("input#send_receipt_by").val());
            fd.append('price', (parent.find("input#price").val()).toString().replace(',', ''));
            fd.append('date', parent.find("input#date").val());
            fd.append('transaction_number', parent.find("input#transaction_number").val());
            fd.append('_token', "{{ csrf_token() }}");
            fd.append('_method', "PATCH");
            $(`.loadingAdmissionCommissionModalUpdate-${$(object).attr('data-id')}`).html('<div class="spinner-border  text-light" style="width: 15px;height: 15px" role="status"><span class="visually-hidden"></span></div>');
            $.ajax({
                url: `{{ url('/') }}/api/panel/v3/admission-follow-up-commission/${$(object).attr('data-id')}`,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    $(`.loadingAdmissionCommissionModalUpdate-${$(object).attr('data-id')}`).html('<i class="fas fa-undo-alt"></i>');
                    FetchAdmissionData();
                },
                error: function (data) {
                    $(`.loadingAdmissionCommissionModalUpdate-${$(object).attr('data-id')}`).html('<i class="fas fa-undo-alt"></i>');
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function DeleteAdmissionFollowUpCommission(object) {
            $.confirm({
                title: '{{__("Delete this item?")}}', content: '', buttons: {
                    confirm: {
                        btnClass: 'btn-danger',
                        text: '{{ __("Delete") }}',
                        action: function () {
                            $(`.loadingAdmissionCommissionModalDelete-${$(object).attr('data-id')}`).html('<div class="spinner-border  text-light" style="width: 15px;height: 15px" role="status"><span class="visually-hidden"></span></div>');
                            let URL = `{{ url('/') }}/api/panel/v3/admission-follow-up-commission/${$(object).attr('data-id')}`;
                            ajaxSender(URL, 'DELETE', 'post', '', function (res) {
                                FetchAdmissionData();
                            });
                        }
                    },
                    cancel: {
                        btnClass: 'btn-light',
                        text: '{{ __("No") }}',
                        action: function () {
                        },
                    }
                }
            });
        }
    </script>
@endpush
