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

<div class="card" id="UserScenario">
    <div class="card-body pb-0">
        <div class="d-flex align-items-center pt-1 justify-content-start gap-2">
            <h3 class="fw-bold">

            </h3>
            <div class="ms-auto d-flex align-items-center gap-1"></div>
        </div>
    </div>

    <div class="card-body pt-0" id="ScenarioBody">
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
                       'rows' => 5,
                       'styleFormGroup' => 'margin-bottom:20px!important'

                   ])@endcomponent

                    <div class="text-end">
                        <span class="loading d-none"><x-spinner-15px color="text-primary"/></span>
                        <button class="btn btn-primary" onclick="saveRate()">{{__("Save changes")}}</button>
                    </div>
                </div>
            </div>
            <div class="pt-4 pb-3">
                <h3 class="fw-bold flex-fill">
                    <span class="loading d-none"><x-spinner-15px color="text-primary"/></span>
                    {{__('Scenario')}}
                </h3>
            </div>
            <div class="row ">
                <div
                    id="scenarioChartNew">
                </div>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        let UserScenarioParent = $("#UserScenario");

        $(document).ready(function () {
            // generateRate();
            // generateScenarioChartNew();
            setTimeout(function() {
                getSenarioRateAndChart();
            }, 1000);
        });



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

        //rate
        function getSenarioRateAndChart() {
            openLoading(true)
            let url = '/api/panel/v1/user/' + UserId + '/scenarios'
            // ContentSectionMoreInformation.find("#final_rate").html(loadingHtml())
            UserScenarioParent.find('#scenarioChartNew').html(loadingHtml());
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
                $("#appraiser_organization").val(data.appraiser_organization).change();
                $("#reference_number").val(data.reference_number);
                $("#descriptionScenario").val(data.description);

                if (data.is_partner_has_assessment == 1) {
                    $("#is_partner_has_assessment").find('#is_partner_has_assessment_yes').prop("checked", true);
                } else {
                    $("#is_partner_has_assessment").find('#is_partner_has_assessment_no').prop("checked", true);
                }
                changeYesNoButtonPartnerAssessment();

                computRate();
                openLoading(false)


                let data2 = res.data.user_history;
                let list2 = generateRows2(data2);
                UserScenarioParent.find('#scenarioChartNew').html(list2);
                $('.scenario-item').popover({trigger: "hover"});
            });

            function generateRows2(data) {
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

        function generateRate() {
            openLoading(true)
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
                $("#appraiser_organization").val(data.appraiser_organization).change();
                $("#reference_number").val(data.reference_number);
                $("#descriptionScenario").val(data.description);

                if (data.is_partner_has_assessment == 1) {
                    $("#is_partner_has_assessment").find('#is_partner_has_assessment_yes').prop("checked", true);
                } else {
                    $("#is_partner_has_assessment").find('#is_partner_has_assessment_no').prop("checked", true);
                }
                changeYesNoButtonPartnerAssessment();

                computRate();
                openLoading(false)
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
        function saveRate() {
            openLoading(true)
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
            data.append("description", $('#descriptionScenario').val());
            data.append("reference_number", $('#reference_number').val());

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
                    openLoading(false)
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        openLoading(false)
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


        //chart
        function generateScenarioChartNew() {
            let GetDataUrl = '/api/panel/v1/user/' + UserId + '/scenarios';
            UserScenarioParent.find('#scenarioChartNew').html(loadingHtml());

            ajaxSender(GetDataUrl, 'get', 'get', '', function (res) {
                let data = res.data.user_history;
                let list = generateRows(data);
                UserScenarioParent.find('#scenarioChartNew').html(list);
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
    </script>
@endpush
