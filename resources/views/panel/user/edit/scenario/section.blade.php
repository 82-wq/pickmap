@push('css')
    <style>
        div.dataTables_wrapper div.dataTables_filter {
            display: inline-block;
        }

        .dt-buttons {
            float: left;
        }

        body, p, h1, h2, h3, h4, h5, h6 {
            font-family: IRANSansXFaNum;
        }


        .scenario-gap > span {
            background-color: #CED6DB;
        }

        .popover {
            border-radius: 12px;
            box-shadow: 0 10px 40px rgb(9 52 77 / 30%);
        }

        .popover-body {
            padding: 20px;
        }

        .scenario-icon-i {
            font-size: 10px;
            color: #fff;
            position: absolute;
            left: 0;
            right: 0;
            margin: auto;
            text-align: center;
            top: 8px;
        }

        .img-black-white img {
            filter: invert(1);
        }

        .img-black-grey img {
            filter: invert(.7);
        }

        #final_rate {
            font-weight: 700;
            font-size: 36px;
            line-height: 48px;
            color: #294DB6;
        }

        .label-rate {
            background: #09344D;
            border-radius: 8px 8px 0px 0px;
            transform: rotate(-90deg);
            width: 70px !important;
            height: 26px;
            display: flex;
            flex-direction: row;
            justify-content: center;
            align-items: center;
            top: 30px;
            right: -10px;
            position: absolute;
            color: #fff;
        }

        .label-rate span {
        }

        .border-radius-15rem {
            border-radius: 15rem;
        }

        .scenario-border-bottom {
            border-color: #E1E7EA;
        }

        .passport_expired_at, .married_at, .birth_date, .military_service {
            border-right: 8px solid #8499A6;
        }

        .language_certificate {
            border-right: 8px solid #ffc107;
        }

        .work_experience {
            border-right: 8px solid #7986cb;
        }

        .education {
            border-right: 8px solid #4caf50;
        }

        .bg-strip {
            border-right: 8px solid #CED6DB;
            background-image: repeating-linear-gradient(45deg, transparent, transparent 3px, rgb(255 255 255 / 80%) 3px, rgb(255 255 255 / 80%) 6px);
        }

        .shadow-btm {
            box-shadow: 0 10px 30px -10px rgb(0 0 0 / 12%) !important;
        }
        /*#is_partner_has_assessment_no:checked{*/
        /*    background: #727272 !important;*/
        /*    color: #000 !important;*/
        /*}*/
    </style>
@endpush

@push('js')
    {{--    <script src="{{ asset("assets/panel/libs/apexcharts/apexcharts.min.js") }}"></script>--}}
    <script type="text/template"
            id="scenario">

        @include('panel.user.edit.scenario.GapQuestionModal')
        @include('panel.user.edit.scenario.addWorkExpInScenarioModal')
        @include('panel.user.edit.scenario.addGapInScenarioModal')
        @include('panel.user.edit.scenario.AssessmentsMadeModal')

        <div class="row">
            <div class="col-12 mb-3 mt-3  " id="is_partner_has_assessment">
                <div class="rounded-3 border py-3 px-2 d-flex align-items-end">
                    <label>{{__('Does the wife have an assessment?')}}</label>
                    <div class="d-flex px-1">
                        <div>
                            <label class="btn btn-soft-primary" style="padding: 5px 20px">
                                <input type="radio" onchange="changeYesNoButtonPartnerAssessment()"
                                       name="is_partner_has_assessment"
                                       id="is_partner_has_assessment_yes"
                                       class="work-has-insurance form-check-input d-none">{{__('Yes')}}
                            </label>
                        </div>
                        <div>
                            <label class="btn btn-soft-primary" style="padding: 5px 20px">
                                <input type="radio" onchange="changeYesNoButtonPartnerAssessment()"
                                       name="is_partner_has_assessment"
                                       id="is_partner_has_assessment_no"
                                       class="work-has-insurance form-check-input d-none">{{__('No')}}
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row pb-5 pt-2" id="rateBox">
            <div class="col-12 col-md-6">
                <div class="rounded-3 border mb-3 p-2 position-relative" style="z-index: 10;">
                    <div class="position-absolute right-0 bg-white p-2 fs-4 fw-bold"
                         style="z-index: 20;top:-30px;width:auto;display: inline-block;right: 10px;">{{__("Score points")}}</div>
                    <div class="">
                        <div class="row">
                            <div class="col-12 col-lg-4 col-md-6 mb-3">
                                <label class="form-label" for="ageScenario">{{__("Age")}}</label>
                                <input class="form-control score" oninput="computRate()" id="ageScenario"
                                       type="number">
                            </div>
                            <div class="col-12 col-lg-4 col-md-6 mb-3">
                                <label class="form-label" for="singleScenario">{{__("Single")}}</label>
                                <input class="form-control score" oninput="computRate()" id="singleScenario"
                                       type="number">
                            </div>
                            <div class="col-12 col-lg-4 col-md-6 mb-3">
                                <label class="form-label" for="educationScenario">{{__("Educations")}}</label>
                                <input class="form-control score" oninput="computRate()" id="educationScenario"
                                       type="number">
                            </div>
                            <div class="col-12 col-lg-4 col-md-6 mb-3">
                                <label class="form-label"
                                       for="langCertificationScenario">{{__("Language certificate")}}</label>
                                <input class="form-control score" oninput="computRate()"
                                       id="langCertificationScenario" type="number">
                            </div>
                            <div class="col-12 col-lg-4 col-md-6 mb-3">
                                <label class="form-label"
                                       for="workExperienceScenario">{{__("Work experience")}}</label>
                                <input class="form-control score" oninput="computRate()" id="workExperienceScenario"
                                       type="number">
                            </div>
                            <div class="col-12 col-lg-4 col-md-6 mb-3">
                                <label class="form-label" for="naatiScenario">{{__("Naati")}}</label>
                                <input class="form-control score" oninput="computRate()" id="naatiScenario"
                                       type="number">
                            </div>
                            <div class="col-12 col-lg-4 col-md-6 mb-3">
                                <label class="form-label" for="partnerScenario">{{__("Wife privilege")}}</label>
                                <input class="form-control score" oninput="computRate()" id="partnerScenario"
                                       type="number">
                            </div>

                        </div>
                        <div class="p-3">
                            <div class="bg-light rounded-3 p-2">
                                <p class="text-center text-primary fs-2 fw-bold mb-0" id="total-rate">0</p>
                                <p class="text-center fs-6 fw-bold m-0">{{ __("Final rate") }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6">
                @component('components.form.input',[
                    'name' => 'finalWorkExperienceCodeScenario',
                    'label' => 'Final job code',
                    'styleFormGroup' => 'margin-bottom:5px!important'

                ])@endcomponent
                @component('components.form.input',[
                    'name' => 'finalWorkExperienceCourseTitleScenario',
                    'label' => 'Course title',
                    'styleFormGroup' => 'margin-bottom:5px!important'
                ])@endcomponent
                @component('components.form.select',[
                    'items' => \App\Constants\ScenarioConstant::Appraiser_organization_list,
                   'itemsKeyValue' => true,
                   'name' => 'appraiser_organization',
                   'label' => 'Appraiser organization',
                   'styleFormGroup' => 'margin-bottom:5px!important'

               ])@endcomponent
                        @component('components.form.input',[
                            'name' => 'reference_number',
                            'label'=>'Reference number',
                        ])@endcomponent
                @component('components.form.textarea',[
                   'name' => 'descriptionScenario',
                   'label' => 'Description',
                   'rows' => '3',
                   'styleFormGroup' => 'margin-bottom:20px!important'

               ])@endcomponent

                <div class="text-end">
                    <button class="btn btn-primary" onclick="saveRate()">{{__("Save changes")}}</button>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between pt-4 pb-3">
            <h3 class="fw-bold flex-fill">
                {{__('Assessments made')}}
            </h3>
            <button type="button" class="btn btn-primary " data-id="0" onclick="EditAssessmentsMade()">
                {{ __("Add") }}
            </button>
        </div>
        <div class="row">
            <div id="AssessmentsMadeBox">

            </div>
        </div>

        <div class="pt-4 pb-3">
            <h3 class="fw-bold flex-fill">
                {{__('Scenario')}}
            </h3>
        </div>
        <div class="row ">
            <div
                id="scenarioChartNew">
            </div>
        </div>

    </script>
    <script>
        //------------------------------
        //-----------Scenario-----------
        //------------------------------
        var DataFromDateInGap = '30/01/2023';
        var DataToDateInGap = '30/01/2023';

        function changeYesNoButtonPartnerAssessment() {
            if ($('#is_partner_has_assessment_yes').is(':checked')) {
                $('#is_partner_has_assessment_yes').parent().addClass('btn-primary');
                $('#is_partner_has_assessment_yes').parent().removeClass('btn-soft-primary');
                $('#is_partner_has_assessment_no').parent().removeClass('btn-soft-secondary');
                $('#is_partner_has_assessment_no').parent().addClass('btn-soft-primary');
            } else if ($('#is_partner_has_assessment_no').is(':checked')) {
                $('#is_partner_has_assessment_no').parent().addClass('btn-secondary');
                $('#is_partner_has_assessment_no').parent().removeClass('btn-soft-primary');
                $('#is_partner_has_assessment_yes').parent().removeClass('btn-primary');
                $('#is_partner_has_assessment_yes').parent().addClass('btn-soft-primary');
            }else{
                $('#is_partner_has_assessment_no').parent().addClass('btn-secondary');
                $('#is_partner_has_assessment_no').parent().removeClass('btn-soft-primary');
                $('#is_partner_has_assessment_yes').parent().removeClass('btn-primary');
                $('#is_partner_has_assessment_yes').parent().addClass('btn-soft-primary' );
            }
        }

        function getScenarioData() {
            showLoading(true, "Form");
            generateAddressTable();
            // generateScenarioChart();
            generateScenarioChartNew();
            generateRate();
            AssessmentsMade();
            showLoading(false, "Form");
        }

        function AssessmentsMade() {

            let GetDataUrl = '/api/panel/v1/user/' + UserId + '/assessments-made';
            ContentSectionMoreInformation.find('.tab-content #AssessmentsMadeBox').html(loadingHtml());
            ajaxSender(GetDataUrl, 'get', 'get', '', function (res) {
                ContentSectionMoreInformation.find('.tab-content #AssessmentsMadeBox').html(generateRows(res.data));
            })

            function generateRows(data) {
                if (data.length == 0)
                    return emptyList("{{__("Empty")}}");

                let row = '';
                data.map((item) => row += generateRow(item));
                return row;

                function generateRow(data) {
                    return `<div class="d-flex w-100 py-2 px-3 mb-2 rounded-3 justify-content-between bg-light" id="AssessmentMade-${data.id}">
                    <div class="d-flex gap-3">
                        <div >
                            <p class="text-muted text-start mb-1 fs-6">
                                {{ __("Assessment result") }}
                    </p>
                    <p class="text-secondary text-start mb-0 fs-5 font-weight-bold">
                        ${(data.assessment_result == "Positive" ? "{{ __("Positive") }}" : "{{ __("Negative")  }}")}
                    </p>
                </div>
                <div>
                    <p class="text-muted text-start mb-1 fs-6">
                        {{ __("Final course code") }}
                    </p>
                    <p class="text-secondary text-start mb-0 fs-5 font-weight-bold">
                        ${data.final_course_code}
                    </p>
                </div>
                <div>
                    <p class="text-muted text-start mb-1 fs-6">
{{ __("Date Received") }}
                    </p>
                    <p class="text-secondary text-start mb-0 fs-5 font-weight-bold">
                         ${data.show_date_received}
                        <span class="font-12">${(data.date_received_jalali ? ("(" + data.date_received_jalali + ")") : '')}</span>
                    </p>
                </div>

            </div>
            <div class="d-grid  align-items-center align-content-center justify-content-center">
                <div class="d-flex gap-2">
                    <i class="far fa-edit" data-id="${data.id}" onclick="EditAssessmentsMade(this)"></i>
                    <i class="far fa-trash-alt" data-id="${data.id}" onclick="deleteAssessmentsMade(this)"></i>
                </div>
            </div>
        </div>`;
                }
            }
        }

        function deleteAssessmentsMade(object) {
            let id = $(object).attr('data-id');
            $.confirm({
                title: '{{__("Delete this item?")}}', content: '', buttons: {
                    confirm: {
                        text: "{{ __("Confirm") }}",
                        btnClass: 'btn-danger',
                        action: function () {
                            let Url = '/api/panel/v1/user/' + UserId + '/assessments-made/' + id;
                            ajaxSender(Url, 'DELETE', 'DELETE', '', function (res) {
                                AssessmentsMade()
                            })
                        }
                    }, cancel: {
                        text: "{{ __("Cancel") }}",
                        action: function () {

                        }
                    },
                }
            });

        }

        function EditAssessmentsMade(object) {
            let id = $(object).attr('data-id');
            resetFormById('AssessmentsMadeModalForm');
            $("#AssessmentsMadeModalForm").find('#id').val('');
            $("#AssessmentsMadeModal").modal('show');
            if (id > 0) {
                fetchAssessmentsMade(id);
            }
        }


        function fetchAssessmentsMade(id) {
            let Url = '/api/panel/v1/user/' + UserId + '/assessments-made/' + id;
            let parent = $("#AssessmentsMadeModalForm");
            ajaxSender(Url, 'get', 'get', '', function (res) {
                parent.find('#assessment_result').val(res.data.assessment_result).change();
                parent.find('#final_course_code').val(res.data.final_course_code);
                parent.find('#date_received').val(res.data.date_received);
                // parent.find('#reference_number').val(res.data.reference_number);
                parent.find('#description').val(res.data.description);
                parent.find('#id').val(res.data.id);
            })
        }

        function saveAssessmentMadeForm() {
            let parent = $("#AssessmentsMadeModalForm");
            let id = parent.find('input[name="id"]').val();
            let Url = ''
            let method = 'POST';
            let data = new FormData;
            if (id > 0) {
                Url = '/api/panel/v1/user/' + UserId + '/assessments-made/' + id; // for create
                method = 'PATCH'
                data.append("id", id);
            } else {
                Url = '/api/panel/v1/user/' + UserId + '/assessments-made'; // for create
                method = 'POST'
            }

            data.append("user_id", UserId);
            data.append("assessment_result", parent.find('#assessment_result').val());
            data.append("final_course_code", parent.find('#final_course_code').val());
            data.append("date_received", parent.find('#date_received').val());
            data.append("description", parent.find('#description').val());
            // data.append("reference_number", parent.find('#reference_number').val());
            data.append('_token', '{{ csrf_token() }}');
            data.append("_method", method);
            //send req
            $.ajax({
                url: Url,
                type: 'post',
                _method: method,
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    AssessmentsMade();
                    $("#AssessmentsMadeModal").modal('hide');
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }


        function GapQuestionModal(object) {
            $("#GapQuestionModal").modal('show');
            let fromDate = replaceFormatDate($(object).attr('data-from-date')).split('/');
            let toDate = replaceFormatDate($(object).attr('data-to-date')).split('/');
            DataFromDateInGap = fromDate[2] + '/' + fromDate[1] + '/' + fromDate[0];
            DataToDateInGap = toDate[2] + '/' + toDate[1] + '/' + toDate[0];
        }

        function addGapInScenario(object) {
            //$("#addGapInScenarioQuestion").modal('hide');
            $("#addGapInScenarioModal").modal('show');
            $("#addGapInScenarioModal").find('form')[0].reset();
            $("#addGapInScenarioModal").find('input[name="title"]').val('');
            $("#addGapInScenarioModal").find('input[name="from_date"]').val(DataFromDateInGap);
            $("#addGapInScenarioModal").find('input[name="to_date"]').val(DataToDateInGap);
        }

        function addWorkExpInScenario(object) {
            //$("#addGapInScenarioQuestion").modal('hide');
            $("#addWorkExpInScenarioModal").modal('show');
            //generate date ()
            $("#addWorkExpInScenarioModal").find('form')[0].reset();
            $("#addWorkExpInScenarioModal").find('select').val('').trigger('change');
            $("#addWorkExpInScenarioModal").find('input[name="title"]').val('');
            $("#addWorkExpInScenarioModal").find('input[name="from_date"]').val(DataFromDateInGap);
            $("#addWorkExpInScenarioModal").find('input[name="to_date"]').val(DataToDateInGap);

            let GetDataUrl = '/api/panel/v1/user/' + UserId + '/work-experiences?type=scenario';
            ajaxSender(GetDataUrl, 'get', 'get', '', function (res) {
                let useForItem = "";
                res.data.used_for_list.forEach(item => {
                    useForItem += `<option value="${item.key}">${item.title}</option>`
                })
                $("#addWorkExpInScenarioModal").find('select#used_for').html(useForItem);
                $("#addWorkExpInScenarioModal").find('select#used_for').select2({
                    maximumSelectionLength: 2
                });
            })
        }

        function saveGapFormInScenario() {
            let parent = $("#addGapInScenarioModal");
            let id = parent.find('input[name="id"]').val();
            let Url = '/api/panel/v1/user/' + UserId + '/gaps'; // for create
            let method = 'POST';
            let data = new FormData;
            let is_until_now = parent.find('input[name="is_until_now"]').is(":checked");
            if (!is_until_now) {
                data.append("to_date", parent.find('#to_date').val());
            }
            data.append("title", parent.find('#title').val());
            data.append("from_date", parent.find('#from_date').val());
            data.append("is_until_now", (is_until_now ? 1 : 0));
            data.append("description", parent.find('#description').val());
            data.append('_token', '{{ csrf_token() }}');
            data.append("_method", method);
            //send req
            $.ajax({
                url: Url,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    generateScenarioChartNew();
                    $("#addGapInScenarioModal").modal('hide');
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }


        function saveFinalWorkExperienceFormInScenario() {
            Url = '/api/panel/v1/user/' + UserId + '/work-experiences';
            let data = new FormData;
            if ($("#addWorkExpInScenarioModal").find('#final-work-has-insurance-yes').is(':checked')) {
                data.append("has_insurance", "1");
            } else if ($("#addWorkExpInScenarioModal").find('#final-work-has-insurance-no').is(':checked')) {
                data.append("has-insurance", "0");
            } else {
                data.append("has_insurance", "");
            }
            data.append("title", $("#addWorkExpInScenarioModal").find('#title').val());
            data.append("company", $("#addWorkExpInScenarioModal").find('#name').val());

            if ($("#addWorkExpInScenarioModal").find('#final-work-country').val()) {
                data.append("country_id", $("#addWorkExpInScenarioModal").find('#final-work-country').val());
            } else {
                data.append("country_id", '');
            }
            if ($("#addWorkExpInScenarioModal").find('#final-work-state').val()) {
                data.append("state_id", $("#addWorkExpInScenarioModal").find('#final-work-state').val());
            } else {
                data.append("state_id", '');
            }
            if ($("#addWorkExpInScenarioModal").find('#final-work-city').val()) {
                data.append("city_id", $("#addWorkExpInScenarioModal").find('#final-work-city').val());
            } else {
                data.append("city_id", '');
            }

            data.append("address", $("#addWorkExpInScenarioModal").find('#address').val());
            data.append("from_date", $("#addWorkExpInScenarioModal").find('#from_date').val());
            data.append("to_date", $("#addWorkExpInScenarioModal").is(':checked') ? "" : $("#addWorkExpInScenarioModal").find('#to_date').val());
            data.append("code", $("#addWorkExpInScenarioModal").find('#code').val());
            data.append("type", $("#addWorkExpInScenarioModal").find('#type').val());
            data.append("hours", $("#addWorkExpInScenarioModal").find('#hours').val());
            data.append("description", $("#addWorkExpInScenarioModal").find('#description').val());
            data.append("code_description", $("#addWorkExpInScenarioModal").find('#code_description').val());
            data.append('is_until_now', $("#addWorkExpInScenarioModal").find('input[name="is_until_now"]').is(':checked') ? 1 : 0);
            data.append('_token', '{{ csrf_token() }}');
            data.append("is_scenario", 1);

            let used_for = $("#addWorkExpInScenarioModal").find('#used_for').val();
            used_for.forEach((item, index) => data.append("used_for[]", item));

            $.ajax({
                url: Url,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    $('#addWorkExpInScenarioModal').modal('hide');
                    $('#GapQuestionModal').modal('hide');
                    generateScenarioChartNew();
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

        function changeIsPartnerAssessed(element) {
            loading(1);
            let url = '/api/panel/v1/user/' + UserId;
            let data = new FormData();
            data.append('_method', "PATCH");
            data.append('_token', '{{ csrf_token() }}');
            if ($(element).is(':checked')) {
                data.append('is_partner_assessed', 1);
            } else {
                data.append('is_partner_assessed', 0);
            }
            $.ajax({
                url: url,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    generateRate()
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


        function computRate() {
            let items = $('.score');
            let totalRate = 0;
            for (const item of items) {
                totalRate += Number($(item).val());
            }
            $('#total-rate').html(totalRate);
        }


        //---------------------------------------------------------------------------
        function generateRate() {
            loading(1);
            let url = '/api/panel/v1/user/' + UserId + '/scenarios'
            // ContentSectionMoreInformation.find("#final_rate").html(loadingHtml())
            ajaxSender(url, 'get', 'get', '', function (res) {
                let data = res.data.scenario;
                $("#ageScenario").val(data.age);
                $("#singleScenario").val(data.single);
                $("#educationScenario").val(data.education);
                $("#workExperienceScenario").val(data.work_experience);
                $("#langCertificationScenario").val(data.language_certificate);
                $("#naatiScenario").val(data.naati);
                $("#partnerScenario").val(data.partner);
                $("#finalWorkExperienceCodeScenario").val(data.final_work_experience_code);
                $("#finalWorkExperienceCourseTitleScenario").val(data.course_title);
                $("#appraiser_organization").val(data?.appraiser_organization).change();
                $("#reference_number").val(data.reference_number);
                $("#descriptionScenario").val(data.description);

                if (data.is_partner_has_assessment == 1) {
                    $("#is_partner_has_assessment").find('#is_partner_has_assessment_yes').prop("checked", true);
                } else {
                    $("#is_partner_has_assessment").find('#is_partner_has_assessment_no').prop("checked", true);
                }
                changeYesNoButtonPartnerAssessment();

                computRate();
                loading(-1)
            });

            function generateChackBox(is_partner_assessed) {
                let row = '';
                row += '<div class="col">';
                row += '<div class=" d-grid align-content-center">';
                row += '<label class="form-check-label" for="is_partner_assessed">{{ __("Is partner assessed?") }}</label>';
                row += '<div class="form-check form-switch form-control-lg form-check-success mx-1">';
                row += '<input onchange="changeIsPartnerAssessed(this)" class="form-check-input" name="is_partner_assessed" type="checkbox" id="is_partner_assessed" ' + (is_partner_assessed == 1 ? "checked" : "") + '>';
                row += '</div>';
                row += '</div>';
                row += '</div>';
                return row;
            }


            function generateInputItem(data, label, where) {
                let row = '';
                if (data.length == 0) return '';
                row += '<div class="label-rate"><span>' + label + '</span></div>';
                $.each(data, function (key, value) {
                    row += '<div class="col-2" style="width: 120px;">';
                    row += '<div class="form-group " id="' + value.type + '-form-group">';
                    row += '<label class="mb-1">' + value.label + '</label>';
                    row += '<div  class="">';
                    row += '<input type="' + (value.input_type ? value.input_type : 'number') + '" name="' + value.type + '" id="' + value.type + '" class="form-control " value="' + (value.rate ?? 0) + '" ' + (where == 'wife' ? 'disabled="disabled"' : "") + '>';
                    row += '</div>';
                    row += '</div>';
                    row += '</div>';
                });
                return row;
            }

        }


        //-----------------------------------------------------------
        function saveRate() {
            loading(1);
            // let parentUser = $("#UserRateClient");
            // let parentWife = $("#UserRateWife");
            let data = new FormData;

            //client
            data.append("age", $('#ageScenario').val());
            data.append("single", $('#singleScenario').val());
            data.append("education", $('#educationScenario').val());
            data.append("language_certificate", $('#langCertificationScenario').val());
            data.append("work_experience", $('#workExperienceScenario').val());
            data.append("naati", $('#naatiScenario').val());
            data.append("partner", $('#partnerScenario').val());
            data.append("final_work_experience_code", $('#finalWorkExperienceCodeScenario').val());
            data.append("course_title", $('#finalWorkExperienceCourseTitleScenario').val());
            data.append("appraiser_organization", $('#appraiser_organization').val());
            data.append("reference_number", $('#reference_number').val());
            data.append("description", $('#descriptionScenario').val());

            if ($("#is_partner_has_assessment").find('#is_partner_has_assessment_yes').is(':checked')) {
                data.append("is_partner_has_assessment", "1");
            } else if ($("#is_partner_has_assessment").find('#is_partner_has_assessment_no').is(':checked')) {
                data.append("is_partner_has_assessment", "0");
            } else {
                data.append("is_partner_has_assessment", "0");
            }
            //wife
            // data.append("age", parentWife.find('#age').val());
            // data.append("marriage", parentWife.find('#marriage').val());
            // data.append("educations", parentWife.find('#educations').val());
            // data.append("language_certificates", parentWife.find('#language_certificates').val());
            // data.append("work_experiences", parentWife.find('#work_experiences').val());

            // data.append("is_partner_assessed", (parentWife.find('input[name="is_partner_assessed"]').is(":checked") ? 1 : 0));

            data.append('_token', '{{ csrf_token() }}');
            data.append("_method", 'post');


            let saveUrl = '/api/panel/v1/user/' + UserId + '/scenarios';
            $.ajax({
                url: saveUrl,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    generateRate();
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


        function generateScenarioChartNew() {
            let GetDataUrl = '/api/panel/v1/user/' + UserId + '/scenarios';
            ContentSectionMoreInformation.find('.tab-content #scenarioChartNew').html(loadingHtml());

            ajaxSender(GetDataUrl, 'get', 'get', '', function (res) {
                let data = res.data.user_history;
                let list = generateRows(data);
                ContentSectionMoreInformation.find('.tab-content #scenarioChartNew').html(list);
                $('.scenario-item').popover({trigger: "hover"});
            });

            function generateRows(data) {
                let row = '';
                $.each(data, function (key, value) {
                    // console.log(value);
                    let rowClass = '';
                    if (value.key == 'gap') {
                        rowClass = 'cursor-pointer bg-strip ' + value.key;
                    } else {
                        rowClass = value.key;
                    }
                    row += `<div class="row row-scenario rounded-3 p-3 mb-4 scenario-border-bottom bg-light ` + rowClass + `" ` + (value.key == "gap" ? 'onclick="GapQuestionModal(this)"  data-title="' + value.title + '" data-from-date="' + (value.start_date ?? "") + '" data-to-date="' + (value.end_date ?? "") + '" ' : '') + `>`;
                    row += `<div class="col">`;
                    row += `<div class="title">`;
                    row += `<span class="label fw-bold font-18">` + value.title + `</span>`;
                    row += value.state ? generateState(value.state) : '';
                    row += `</div>`;
                    row += `</div>`;
                    row += `<div class="col text-end ">`;
                    row += `<div class="from-date-to-date text-align-end">`;
                    row += `<div class="d-inline-block">`;
                    row += generateLongDate(value);
                    row += `</div>`;
                    if (value.start_date) {
                        row += `<span class="fw-bold font-16">` + value.start_date + `</span>`;
                    }
                    if (value.end_date) {
                        row += `<span class="fw-bold px-2"><i class="mdi mdi-arrow-left"></i></span>`;
                        row += `<span class="fw-bold font-16">` + value.end_date + `</span>`;
                    }
                    row += `</div>`;
                    row += `</div>`;
                    row += `</div>`;

                    if (value.rows && value.rows.length > 0) {
                        row += generateoptionRow(value.rows);
                    }
                });
                return row;

                function generateState(data) {
                    let row = '';
                    let className = '';
                    if (data.key == "future") {
                        className = 'text-warning';
                    } else if (data.key == 'active') {
                        className = 'text-success';
                    } else if (data.key == 'expired') {
                        className = 'text-danger';
                    } else {
                        className = 'text-warning';
                    }

                    row += '<span class="mx-2 border-radius-15rem overflow-hidden bg-white px-2 py-1 ' + className + '">';
                    row += data.label;
                    row += '</span>'

                    return row;
                }

                function generateoptionRow(data) {
                    let row = '<div class="d-flex gap-4 optionRow border border-light shadow-btm rounded-3 scenario-border-bottom bg-white mx-0 mb-4 pt-2 pb-1 px-3" style="margin-top: -45px;">';
                    $.each(data, function (key, value) {
                        row += '<div class="text-start m-1">';
                        row += '<p class="text-muted font-11 opacity-75 mb-1">' + value.key + '</p>';
                        row += '<p class="fw-semibold font-14 mb-0">' + value.value + '</p>';
                        row += '</div>';
                    });
                    row += '</div>';
                    return row;
                }

                function generateLongDate(value) {
                    let date = '';
                    if (value.long_date) {
                        date += `<span class="lh-1 mx-3 border-radius-15rem overflow-hidden bg-white px-3 py-1" class="long-date">`;
                        if (value.long_date.year !== undefined) {
                            date += value.long_date.year.value + ' ' + value.long_date.year.label + ' ';
                        }
                        if (value.long_date.month !== undefined) {
                            date += value.long_date.month.value + ' ' + value.long_date.month.label + ' ';
                        }
                        if (value.long_date.day !== undefined) {
                            date += value.long_date.day.value + ' ' + value.long_date.day.label + ' ';
                        }
                        date += '</span>';
                    }
                    return date;
                }
            }
        }

        function generateScenarioChart() {
            let GetDataUrl = '/api/panel/v1/user/' + UserId + '/scenarios';
            ajaxSender(GetDataUrl, 'get', 'get', '', function (res) {
                let data = res.data.user_history;
                let list = generateRows(data);
                ContentSectionMoreInformation.find('.tab-content #scenarioChart').html(list);
                $('.scenario-item').popover({trigger: "hover"});
            });

            function generateRows(data) {
                let row = '';
                $.each(data, function (key, value) {
                    let isGAP = value.key == 'gap' ? true : false;
                    let className = isGAP ? "d-flex align-items-center justify-content-between bg-soft-light border border-light " : "bg-light ";
                    let classIcon = isGAP ? "bg-light img-black-grey " : "bg-primary img-black-white ";

                    row += '<div class="' + className + ' position-relative rounded-3 p-3 px-4 mb-4">';
                    row += '<div class="flex-fill d-flex align-items-center gap-2">';
                    row += '<h5 class="fw-bold m-0"> <div class="' + classIcon + ' position-absolute d-inline-block rounded-pill lh-1 p-2 me-1" style="right: -60px; top: 12px;"> <img height="20px" width="20px" src="/assets/panel/images/icons/' + value.key + '.png""> </div> ' + value.title + '</h5>';
                    row += '<div>';
                    if (value.long_date != null) {
                        row += '<span class="bg-white border border-light fw-semibold lh-1 px-3 py-1 rounded-pill">' + value.long_date + '</span>';
                    }
                    row += '</div>';

                    row += '<div class="flex-fill d-flex justify-content-end gap-4">';
                    if (value.start_date != null) {
                        row += '<div> <h6 class="font-16 text-secondary fw-semibold m-0"> <span class="fw-normal font-15 opacity-75">' + (value.end_date != null ? "{{ __("From") }} " : "") + ' </span><span dir="ltr">' + value.start_date + '</span></h6> </div>';
                    }
                    if (value.end_date != null) {
                        row += '<div><h6 class="font-16 text-secondary fw-semibold m-0"><span class="fw-normal font-15 opacity-75">{{ __("To") }} </span><span dir="ltr">' + value.end_date + '</span></h6> </div>';
                    }
                    row += '</div>';

                    row += '</div>';
                    row += generateBsTooltipHTML(value.rows ?? []);
                    row += '</div>';

                });
                return row;

                function generateBsTooltipHTML(list) {
                    let row = list.length == 0 ? '' : '<div class="flex-fill d-flex gap-4">';
                    {{--if (list.length == 0) row += '{{ __("No data find") }}';--}}
                    $.each(list, function (key, value) {
                        row += '<div class="mt-3">';
                        row += '<p class="font-12 text-secondary opacity-75 mt-0 mb-1">' + value.key + '</p>';
                        row += '<h6 class="font-16 text-secondary fw-bold m-0">' + value.value + '</h6>';
                        row += '</div>';
                    });
                    row += '</div>';
                    return row;
                }
            }
        }


        function generateAddressTable() {
            let GetDataUrlAddress = '/addresses?user_id=' + UserId + '&length=100&start=0&order%5B0%5D%5Bcolumn%5D=0&order%5B0%5D%5Bdir%5D=desc';
            // let GetDataUrlAddress = '/addresses?user_id=' + UserId;
            ajaxSender(GetDataUrlAddress, 'get', 'get', '', function (res) {
                let data = res.data;
                let tr = '';
                for (let i = 0; i < data.length; i++) {
                    tr +=
                        '<tr>' +
                        '<td>' + i + 1 + '</td>' +
                        '<td>' + data[i]['city_id'] + '</td>' +
                        '<td>' + data[i]['address'] + '</td>' +
                        '<td>' + data[i]['from_date'] + '</td>' +
                        '<td>' + data[i]['to_date'] + '</td>' +
                        '</tr>';
                }
                ContentSectionMoreInformation.find('.tab-content table#scenarioAddressTable tbody').html(tr);
                ContentSectionMoreInformation.find('.tab-content table#scenarioAddressTable').DataTable();
            })
        }
    </script>
@endpush

