<div class="modal fade" id="finalWorkExperiencesEditModal" role="dialog">
    <div class="modal-dialog modal-xl modal-dialog-centered"
         role="document">
        <div class="modal-content"
             id="modal_body">
            <div class="modal-header">
                <span class="loadingModal d-none"><x-spinner-15px color="text-primary"/></span>
                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>
            <div class="modal-body" id="addFianlWorkExperienceModal-body">
                <form id="form-final-work-experience" class="" autocomplete="off">
                    <input type="hidden" name="id" id="id" value="0">
                    <div id="new-final-work-experience-form" class="col-12 form_location_information">
                        <div class="px-3">
                            <div class="row">
                                <div class="col-12 mb-4 d-flex align-items-end">
                                    <label>{{__('Has the user been insured?')}}</label>
                                    <div class="d-flex px-1">
                                        <div>
                                            <label class="btn btn-soft-primary" style="padding: 5px 20px">
                                                <input type="radio" onchange="changeYesNoButtonFinalWorkExp()"
                                                       name="has-insurance"
                                                       id="final-work-has-insurance-yes"
                                                       class="work-has-insurance form-check-input d-none">{{__('Yes')}}
                                            </label>
                                        </div>
                                        <div>
                                            <label class="btn btn-soft-primary" style="padding: 5px 20px">
                                                <input type="radio" onchange="changeYesNoButtonFinalWorkExp()"
                                                       name="has-insurance"
                                                       id="final-work-has-insurance-no"
                                                       class="work-has-insurance form-check-input d-none">{{__('No')}}
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-lg-8">
                                    @component('components.form.input',[
                                        'object' => NULL,
                                        'name' => 'final-work-title',
                                        'label'=>'Job title',
                                        'id'=>'final-work-title',
                                        'required'=>'required'
                                    ])@endcomponent
                                </div>
                                <div class="col-12 col-lg-4">
                                    @component('components.form.input',[
                                        'object' => NULL,
                                        'name' => 'final-work-name',
                                        'label'=>'The name of the place of activity',
                                        'id'=>'final-work-name',
                                        'required'=>'required'
                                    ])@endcomponent
                                </div>
                                <div class="col-12 col-lg-3 pb-4">
                                    <label class="form-label">{{ __("Type of Activity") }}</label>
                                    <select class="form-control select2-multiple" id="final-work-type"
                                            data-width="100%"
                                            data-placeholder="{{__("Choose item")}}">
                                        <option value="">{{__("Choose item")}}</option>
                                        <option value="full_time">{{__("Full time")}}</option>
                                        <option value="part_time">{{__("Part-time")}}</option>
                                    </select>
                                </div>
                                <div class="col-12 col-lg-3 pb-4">
                                    <label class="form-label">{{ __("Use this career history in") }}</label>
                                    <select class="form-control select2-multiple" id="final-work-visa-id"
                                            data-width="100%" data-placeholder="{{__("Choose item")}}">
                                    </select>
                                </div>
                                <div class="col-12 col-lg-3 pb-4">
                                    <label class="form-label"
                                           for="final-work-exp-used-for">{{ __("Used for") }}</label>
                                    <select class="form-control select2"
                                            multiple="multiple"
                                            id="final-work-exp-used-for"
                                            data-width="100%">
                                    </select>
                                </div>
                                {{--                                    <div class="col-12 col-lg-4"></div>--}}
                                <div class="col-12 col-lg-3">
                                    @component('components.form.input',[
                                        'object' => NULL,
                                        'name' => 'final-work-code',
                                        'label'=>'Job code',
                                        'id'=>'final-work-code',
                                        'class'=>'ltr'
                                    ])@endcomponent
                                </div>
{{--                                <div class="col-12 col-lg-12 pb-4">--}}
{{--                                    <label--}}
{{--                                        class="fw-normal">{{__("The general framework of the intended employment code in Australia")}}</label>--}}
{{--                                    <textarea rows="5" type="text" class="form-control ltr"--}}
{{--                                              id="final-work-code-desc"--}}
{{--                                              name="final-work-code-desc"></textarea>--}}
{{--                                </div>--}}
{{--                                <div class="col-12 pb-4">--}}
{{--                                    <label class="fw-normal">{{__("Standard job description in Australia")}}</label>--}}
{{--                                    <textarea rows="5" type="text" class="form-control ltr" id="final-work-desc"--}}
{{--                                              name="final-work-desc"></textarea>--}}
{{--                                </div>--}}
                                <div class="row px-0 mx-0">
                                    <div class="col-12 col-lg-6 col-xl-4">
                                        @component('components.form.select',[
                                            'name'=>'country',
                                            'label'=> 'Country of operation',
                                            'class'=>'country_id',
                                            'id'=>'final-work-country',
                                            'onchange'=> "changeCountry(this)"
                                        ])@endcomponent
                                    </div>
                                    <div class="col-12 col-lg-6 col-xl-4">
                                        @component('components.form.select',[
                                            'name'=>'state',
                                            'label'=> 'Province/state of operation',
                                            'class' =>'state_id',
                                            'id'=>'final-work-state',
                                            'onchange'=> "changeState(this)"
                                        ])@endcomponent
                                    </div>
                                    <div class="col-12 col-lg-6 col-xl-4">
                                        @component('components.form.select',[
                                            'name'=>'city',
                                            'label'=> 'City of operation',
                                            'class' =>'city_id',
                                            'id'=>'final-work-city',
                                        ])@endcomponent
                                    </div>
                                </div>
                                <div class="col-12">
                                    @component('components.form.input',[
                                        'object' => NULL,
                                        'name' => 'final-work-address',
                                        'label'=>'The address of the place of activity',
                                        'id'=>'final-work-address',
                                    ])@endcomponent
                                </div>
                                <div class="col-12 col-lg-3">
                                    <label class="form-label">{{ __("Activity start date") }} <span
                                            class="more-info-text font-11  alert-text-input"
                                            id="final-work-from-date-alert-text"></span></label>
                                    <input type="text" class="form-control datepicker mb-4"
                                           data-provide="datepicker" name="final-work-from-date"
                                           id="final-work-from-date"
                                           dir="ltr">
                                </div>
                                <div class="col-12 col-lg-3">
                                    <div class="end-date-final-work-exp">
                                        <label class="form-label">{{ __("End date of activity") }} <span
                                                class="more-info-text font-11 alert-text-input"
                                                id="final-work-to-date-alert-text"></span></label>
                                        <input type="text" class="form-control datepicker mb-4"
                                               data-provide="datepicker" name="final-work-to-date"
                                               id="final-work-to-date"
                                               dir="ltr">
                                    </div>
                                </div>
                                <div class="col-12 col-lg-3">
                                    <label class="fw-normal"
                                           for="phone">{{__("Working hours at seven")}}</label>
                                    <input type="number" class="form-control" id="final-work-hours"
                                           name="final-work-hours">
                                </div>
                                <div class="col-12 col-lg-3 d-flex d-flex justify-content-start py-4">
                                    <div class="d-flex align-items-center form-check form-switch">
                                        <input type="checkbox" id="final-work-exp-activity"
                                               onchange="changeActivityFinalWorkExp()"
                                               class="form-check-input mb-1 bg-green-color"
                                               style="width: 40px;height:20px;">
                                        <label class="form-check-label mx-1"
                                               for="final-work-exp-activity">{{__("Busy with activity")}}</label>
                                    </div>
                                </div>

                                <div class="row px-0 mx-0 hidden-add-mode">

                                    <div class="col-12 pb-4 d-none delete-soon">
                                        <div class="d-flex justify-content-between py-2 border-bottom">
                                            <div
                                                class="align-self-center fw-bold">{{__("The text of the work letter for approval")}}</div>
                                            <div class="dropdown">
                                                <button type="button"
                                                        class="btn btn-soft-secondary dropdown-toggle final-work-exp-button-status-temp"
                                                        id="final-work-exp-button-status-temp"
                                                        data-bs-toggle="dropdown">{{ __("Unknown") }}
                                                    <i class="mdi mdi-chevron-down"></i>
                                                </button>
                                                <div class="dropdown-menu rounded-3">
                                                    <a class="dropdown-item rounded-3 text-warning"
                                                       id="statusPendingItemTempFinalWorkExp"
                                                       onclick="changeButtonStatusTempFinalWorkExp('pending')"
                                                       href="javascript: void(0);">{{ __("Pending") }}</a>
                                                    <a class="dropdown-item rounded-3 text-success"
                                                       id="statusAcceptedItemTempFinalWorkExp"
                                                       onclick="changeButtonStatusTempFinalWorkExp('accepted')"
                                                       href="javascript: void(0);">{{ __("Accepted") }}</a>
                                                    <a class="dropdown-item rounded-3 text-danger"
                                                       id="statusRejectedItemTempFinalWorkExp"
                                                       onclick="changeButtonStatusTempFinalWorkExp('rejected')"
                                                       href="javascript: void(0);">{{ __("Rejected") }}</a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="py-1">
                                            <textarea type="text" rows="10"
                                                      placeholder="{{__("Enter the text of the work letter for confirmation")}} ..."
                                                      class="form-control border-0" id="final-work-exp-draft"
                                                      name="final-work-exp-draft"
                                                      style="resize: none;line-height: 25px">
                                            </textarea>
                                        </div>
                                        <div class="final-work-exp-reason-reject-temp d-none"
                                             id="final-work-exp-reason-reject-temp"
                                             style="margin: 20px 0">
                                            <label class="fw-normal text-danger ">
                                                <i class="fa fa-exclamation"></i>
                                                {{__("Reason for rejection")}}
                                            </label>
                                            <textarea rows="3" type="text" class="form-control"
                                                      id="final-work-exp-reject-note-temp"
                                                      name="final-work-exp-reject-note-temp">
                                                </textarea>
                                        </div>
                                    </div>

                                    <div class="col-12 pb-4">
                                        <div class="d-flex justify-content-between border-bottom py-2">
                                            <div
                                                class="align-self-center fw-bold">{{__("Templates sent to the client")}}</div>
                                            <div>
                                                <div class="dropdown">
                                                    <button class="btn btn-light dropdown-toggle" type="button"
                                                            id="final-work-exp-docButton-temp"
                                                            data-bs-toggle="dropdown"
                                                            aria-haspopup="true" aria-expanded="false">
                                                        + {{__("Add template")}}</button>
                                                    <div class="dropdown-menu p-1 rounded-3"
                                                         onclick="event.stopPropagation()"
                                                         id="final-work-exp-doc-temp">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="final-work-exp-doc-list-temp"></div>
                                    </div>


                                    <div class="col-12 my-2 mb-2 final-work-exp-media-box">
                                        <div class="d-flex justify-content-between py-2 px-1 align-content-center">
                                            <div class="align-self-end">
                                                <label
                                                    class="fs-5 fw-bold">{{__('Documents requested from the client')}}</label>
                                            </div>
                                            <div>
                                                <div class="dropdown dropdown-menu-end">
                                                    <button class="btn btn-light dropdown-toggle" type="button"
                                                            id="final-work-exp-docButton" data-bs-toggle="dropdown"
                                                            aria-haspopup="true"
                                                            aria-expanded="false">
                                                        + {{__("Add document")}}</button>
                                                    <div
                                                        class="dropdown-menu align-left-dropdown-menu-document rounded-3"
                                                        onclick="event.stopPropagation()"
                                                        id="final-work-exp-doc"
                                                    ></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mediaBox finalWorkExperienceMedia"
                                             style="margin: 0 3px 0 3px"
                                             id="finalWorkExperienceMedia"></div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div
                                        id="final-work-exp-reason-reject"
                                        class="final-work-exp-reason-reject mt-2 d-none final-work-exp-hide hidden-add-mode">
                                        <label class="fw-normal text-danger"
                                               for="final-work-exp-reject-note">
                                            <i class="fa fa-exclamation"></i>
                                            {{__("Reason for rejection")}}
                                        </label>
                                        <i class="text-danger">*</i>
                                        <textarea rows="5" class="form-control"
                                                  id="final-work-exp-reject-note"
                                                  name="final-work-exp-reject-note"></textarea>
                                    </div>
                                </div>
                                <div class="col-12 d-flex align-items-end flex-wrap justify-content-end gap-2">
                                    <div class="dropdown hidden-add-mode">
                                        <button type="button"
                                                class="btn btn-secondary dropdown-toggle my-1"
                                                id="final-work-exp-button-status"
                                                data-bs-toggle="dropdown">{{ __("Unknown") }}
                                            <i class="mdi mdi-chevron-down"></i>
                                        </button>
                                        <div class="dropdown-menu rounded-3">
                                            <a class="dropdown-item rounded-3 text-warning"
                                               id="statusPendingItemFinalWorkExp"
                                               onclick="changeButtonStatusFinalWorkExp('pending')"
                                               href="javascript: void(0);">{{ __("Pending") }}</a>
                                            <a class="dropdown-item rounded-3 text-success"
                                               id="statusAcceptedItemFinalWorkExp"
                                               onclick="changeButtonStatusFinalWorkExp('accepted')"
                                               href="javascript: void(0);">{{ __("Accepted") }}</a>
                                            <a class="dropdown-item rounded-3 text-danger"
                                               id="statusRejectedItemFinalWorkExp"
                                               onclick="changeButtonStatusFinalWorkExp('rejected')"
                                               href="javascript: void(0);">{{ __("Rejected") }}</a>
                                        </div>
                                    </div>
                                    <div class="d-inline-block pb-1 pt-3">
                                        <button type="button" onclick="saveFinalWorkExperienceForm()"
                                                class="btn btn-primary waves-effect waves-light text-nowrap">
                                            <span class="loadingModal d-none"><x-spinner-15px
                                                    color="text-white"/></span>
                                            {{__('Save changes')}}
                                        </button>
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
        let finalWorkExperiencesEditModalParent = $("#finalWorkExperiencesEditModal");
        let loadingModal = 'loadingModal';
        let finalWorkExID = 0;
        let finalWorkExMode = 'ADD';
        let LoadMediaBox = true;
        let finalWorkExperienceButtonStatus = "";
        let finalWorkExperienceButtonStatusTemp = "";

        $('#finalWorkExperiencesEditModal').on('shown.bs.modal', function (event) {
            finalWorkExID = $(event.relatedTarget).data('id');
            LoadMediaBox = true;
            EditFinalWorkExperienceData(finalWorkExID);
        });

        function EditFinalWorkExperienceData(finalWorkExID) {


            if (finalWorkExID != 0) {
                finalWorkExMode = "UPDATE";

                finalWorkExperiencesEditModalParent.find(".final-work-exp-media-box").removeClass('d-none');
            } else {
                finalWorkExMode = "ADD";
                finalWorkExperiencesEditModalParent.find("#id").val(0);
                finalWorkExperiencesEditModalParent.find("#final-work-exp-doc").html('');
                finalWorkExperiencesEditModalParent.find(".final-work-exp-media-box").addClass('d-none');
            }
            FetchData(finalWorkExID);
            function FetchData(id) {
                let WorkExperienceVisaID = 0;
                openLoading(true, loadingModal);


                let Url = '/api/panel/v1/user/' + UserId + '/work-experiences?type=scenario';
                ajaxSender(Url, 'get', 'get', '', function (res) {
                    let item = res?.data?.work_experiences?.filter((ii)=>ii.id == id)[0];
                    finalWorkExperiencesEditModalParent.removeClass('d-none');

                    let visasList = res?.data?.userVisa ?? [];
                    let visa_opt = '<option value="0">{{ __("unknown") }}</option>';
                    $.each(visasList, function (k, v) {
                        visa_opt += `<option value="${v.id}" ${v.id == item?.visa_id ? 'selected' : ''}>${v.full_name}</option>`;
                    });
                    finalWorkExperiencesEditModalParent.find('#final-work-visa-id').html(visa_opt);

                    let usedForList = res?.data?.used_for_list ?? [];
                    let usedFor_opt = '<option value="0">{{ __("unknown") }}</option>';
                    $.each(usedForList, function (k, v) {
                        usedFor_opt += `<option value="${v.key}">${v.title}</option>`;
                    });
                    finalWorkExperiencesEditModalParent.find('#final-work-exp-used-for').html(usedFor_opt);

                    if(item){
                        WorkExperienceVisaID = item.visa_id;
                        // finalWorkExperiencesEditModalParent.find('#final-work-visa-id'));
                        if (item.visa_id == 0) {
                            $('.hidden-add-mode').addClass('d-none');
                        } else {
                            $('.hidden-add-mode').removeClass('d-none');
                        }
                        finalWorkExperiencesEditModalParent.find('#final-work-visa-id').val(item.visa_id).change();

                        let used_for_selected = [];
                        if(item?.used_for?.length > 0){
                            item?.used_for?.map((used_for_item)=>used_for_selected.push(used_for_item?.key))
                        }
                        finalWorkExperiencesEditModalParent.find('#final-work-exp-used-for').val(used_for_selected).change();
                        let MediaSelectedIds = [];
                        item?.medias?.map((i) => MediaSelectedIds.push(i?.document_id))
                        localStorage.setItem('MediaSelectedIds',JSON.stringify(MediaSelectedIds));
                        if (LoadMediaBox) {
                            LoadMediaBox = false;
                            GetMediaList('work_experience', '#final-work-exp-doc', item.id)
                        }

                        if (item.has_insurance) {
                            finalWorkExperiencesEditModalParent.find('#final-work-has-insurance-yes').prop("checked", true);
                        } else {
                            finalWorkExperiencesEditModalParent.find('#final-work-has-insurance-no').prop("checked", true);
                        }
                        changeYesNoButtonFinalWorkExp();



                        finalWorkExperiencesEditModalParent.find('#id').val(item.id);
                        finalWorkExperiencesEditModalParent.find('#final-work-title').val(item.title);
                        finalWorkExperiencesEditModalParent.find('#final-work-name').val(item.company);
                        runLocationChanges(
                            item.country?.id,
                            item.state?.id,
                            item.city?.id,
                            finalWorkExperiencesEditModalParent.find('#final-work-country'),
                            finalWorkExperiencesEditModalParent.find('#final-work-state'),
                            finalWorkExperiencesEditModalParent.find('#final-work-city'));
                        finalWorkExperiencesEditModalParent.find('#final-work-address').val(item.address);
                        finalWorkExperiencesEditModalParent.find('#final-work-from-date').val(item.from_date);
                        finalWorkExperiencesEditModalParent.find('#final-work-from-date-alert-text').text(item.from_date_jalali);
                        finalWorkExperiencesEditModalParent.find('#final-work-to-date').val(item.to_date);
                        finalWorkExperiencesEditModalParent.find('#final-work-to-date-alert-text').text(item.to_date_jalali);
                        finalWorkExperiencesEditModalParent.find('#final-work-code').val(item.code);
                        finalWorkExperiencesEditModalParent.find('#final-work-type').val(item.type);
                        finalWorkExperiencesEditModalParent.find('#final-work-type').trigger('change');
                        finalWorkExperiencesEditModalParent.find('#final-work-hours').val(item.hours);
                        // finalWorkExperiencesEditModalParent.find('#final-work-desc').val(item.description);
                        // finalWorkExperiencesEditModalParent.find('#final-work-code-desc').val(item.code_description);
                        finalWorkExperiencesEditModalParent.find('#final-work-exp-reject-note').val(item.reject_note);
                        finalWorkExperiencesEditModalParent.find('#final-work-exp-reject-note-temp').val(item.user_draft_reject_note);
                        // finalWorkExperiencesEditModalParent.find('#final-work-exp-desc-temp').val(item.user_draft_task);
                        finalWorkExperiencesEditModalParent.find('#final-work-exp-draft').val(item.user_draft);
                        $('#final-work-exp-used-for').select2().val(item?.used_for?.map((item) => item.key)).change();
                        if (item.is_until_now) {
                            finalWorkExperiencesEditModalParent.find('#final-work-exp-activity').prop('checked', true);
                        } else {
                            finalWorkExperiencesEditModalParent.find('#final-work-exp-activity').prop('checked', false);
                        }

                        changeButtonStatusFinalWorkExp(item.status);

                        changeButtonStatusTempFinalWorkExp(item.user_draft_status)

                        if (item.user_draft_status === "rejected") {
                            finalWorkExperiencesEditModalParent.find('#final-work-exp-reason-reject-temp').removeClass('d-none');
                        } else {
                            finalWorkExperiencesEditModalParent.find('#final-work-exp-reason-reject-temp').addClass('d-none');
                            finalWorkExperiencesEditModalParent.find('#final-reject-note-temp').val('');
                        }

                        $("#finalWorkExperienceMedia").html(generateMediaRowsMain(item.medias, 'work_experience', finalWorkExID, item));

                        $("#final-work-exp-doc-list-temp").html(generateFinalWorkExperienceTemp(item.templates));

                        $('select.select2').select2();
                        changeActivityFinalWorkExp();
                        generateTemplate();
                    }

                    openLoading(false, loadingModal);
                });


                function generateTemplate() {
                    ajaxSender('/api/panel/v1/template-categories', 'get', 'get', '', function (res) {

                        let searchBox = `<div class='mb-2 mx-1 mt-1' style="calc(100% - 10px);overflow:auto">
                    <input
                      onclick='this.select()'
                      onkeyup='filterTemplate(this)' id='filter-template'
                      class='form-control form-control-sm w-100 bg-light rounded-3 ${document.dir === "rtl" ? "rtl" : "ltr"}'
                      style="font-size:13px !important;padding:7px 10px !important"
                      placeholder='{{__("Search in list")}}...' type='text' />

                    </div>`;

                        let row = '';
                        let visaTab = '';
                        let itemsList = '';
                        row += searchBox;

                        if (res.data.length === 0) {
                            row += emptyList('{{__("Nothing found")}}');
                        } else {
                            if (WorkExperienceVisaID > 0) {
                                let listVisas = sortVisaId(res.data);
                                visaTab += `<div><span>{{ __("By visa") }}: </span></div>`;
                                $.each(listVisas, function (key, value) {
                                    let filteredData = res.data.filter(ii => ii?.visa?.id == value);

                                    visaTab += `<div class="">
                                            <span class="btn btn-soft-primary template-section-btn font-12 mb-0  rounded-3  px-2 mx-1 py-1"
                                                data-id="${filteredData[0]?.visa?.id}"
                                                onclick="templateSectionBox(this)">
                                                ${filteredData[0]?.visa?.full_name}
                                            </span>
                                        </div>`;
                                });
                                $.each(listVisas, function (key, value) {
                                    let filteredData = res.data.filter(aa => aa?.visa?.id == value);
                                    itemsList += `<div class="template-section align-items-center ${filteredData[0]?.visa?.id == WorkExperienceVisaID ? '' : 'd-none'}" id="templateSectionByVisaId-${filteredData[0]?.visa?.id}">`;
                                    filteredData.map((item2, key) => itemsList += generateRow(item2, key));
                                    itemsList += '</div>';
                                })
                            } else {
                                let filteredData = res.data.filter(item => item?.visa?.id == WorkExperienceVisaID);
                                if (filteredData.length > 0) {
                                    itemsList += `<div class="template-section align-items-center" id="templateSectionByVisaId-${filteredData[0]?.visa?.id}">`;
                                    filteredData.map((item2, key) => itemsList += generateRow(item2, key));
                                    itemsList += '</div>';
                                }
                            }
                        }


                        row += '<div style="height: 300px;width:500px;overflow: auto">';

                        row += `<div class="d-flex justify-content-start mb-2 align-items-center" data-id="">${visaTab}</div>`;

                        row += `<div>${itemsList}</div>`;
                        row += '</div>';


                        $("#final-work-exp-doc-temp").html(row);
                        loading(-1);

                        function generateRow(item, index) {
                            let sub = "";
                            item.templates && item.templates?.forEach(function (subEle) {
                                sub += `
                                <a onclick="addFinalWorkExpTemp(${subEle.id})" href="javascript: void(0);" class="dropdown-item rounded-2 mb-1" >
                                    ${subEle.title}
                                </a>
                            `;
                            })
                            return `<div id="accordion">
                                <div class="dropdown-template">
                                      <div>
                                        <div class="dropdown-item rounded-2 justify-content-between cursor-pointer fw-bold bg-light mb-1" style="display: flex;padding: 15px !important;" data-bs-toggle="collapse" href="#template${index}">
                                            <div>
                                                ${item.title}
                                            </div>
                                            <div>
                                                <i class="fa fa-caret-down"></i>
                                            </div>
                                        </div>
                                      </div>
                                      <div class="px-1 collapse" data-bs-parent="#accordion" id="template${index}" >
                                        ${sub}
                                      </div>
                                    </div></div>`
                        }

                        function sortVisaId(data) {
                            let VisaIDs = [];
                            $.each(data, function (k, v) {
                                if (v?.visa?.id && $.inArray(v?.visa?.id, VisaIDs) == -1) {
                                    VisaIDs.push(v?.visa?.id);
                                }
                            })
                            return VisaIDs;
                        }
                    })
                }



            }
        }
        function changeButtonStatusTempFinalWorkExp(status) {
            if (status == "accepted") {
                $('#final-work-exp-button-status-temp').removeClass('btn-secondary');
                $('#final-work-exp-button-status-temp').removeClass('btn-soft-warning');
                $('#final-work-exp-button-status-temp').removeClass('btn-soft-danger');
                $('#final-work-exp-button-status-temp').addClass('btn-soft-success');
                $('#final-work-exp-reason-reject-temp').addClass('d-none');
                $('#final-work-exp-reject-note-temp').val('');
                $('#final-work-exp-button-status-temp').html(`{{ __("Accepted") }}<i class="mdi mdi-chevron-down"></i>`)
                finalWorkExperienceButtonStatusTemp = "accepted";
            } else if (status == "rejected") {
                $('#final-work-exp-button-status-temp').removeClass('btn-secondary');
                $('#final-work-exp-button-status-temp').removeClass('btn-soft-warning');
                $('#final-work-exp-button-status-temp').removeClass('btn-soft-success');
                $('#final-work-exp-button-status-temp').addClass('btn-soft-danger');
                $('#final-work-exp-reason-reject-temp').removeClass('d-none');
                $('#final-work-exp-button-status-temp').html(`{{ __("Rejected") }}<i class="mdi mdi-chevron-down"></i>`)
                finalWorkExperienceButtonStatusTemp = "rejected";
            } else if (status == "pending") {
                $('#final-work-exp-button-status-temp').removeClass('btn-secondary');
                $('#final-work-exp-button-status-temp').removeClass('btn-soft-success');
                $('#final-work-exp-button-status-temp').removeClass('btn-soft-danger');
                $('#final-work-exp-button-status-temp').addClass('btn-soft-warning');
                $('#final-work-exp-reason-reject-temp').addClass('d-none');
                $('#final-work-exp-reject-note-temp').val('');
                $('#final-work-exp-button-status-temp').html(`{{ __("Pending") }}<i class="mdi mdi-chevron-down"></i>`)
                finalWorkExperienceButtonStatusTemp = "pending";
            }
        }
        function generateFinalWorkExperienceTemp(data) {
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
                    row += '<td style="max-width: 200px;"><h5 class="d-flex align-items-center gap-2 my-0" style="width: max-content;"><i class="far fa-file-pdf fs-3"></i>' + v.title + '</h5></td>';

                    row += '<td class="d-flex justify-content-end align-items-center">';


                    row += '<div class="d-flex align-items-center justify-content-start gap-2">';
                    row += '<a href="javascript:void(0)" onclick=openWindow("' + v.template_file + '") class="text-secondary font-22 h-color-red"><i class="fe-eye"></i></a>';
                    row += `<i class="mdi mdi-trash-can-outline text-danger fs-3 cursor-pointer" onclick="deleteTempFinalWorkExp(${v.id})"></i>`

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

        function templateSectionBox(object) {
            let id = $(object).attr('data-id');


            $('.template-section-btn').removeClass('btn-primary');
            $('.template-section-btn').addClass('btn-soft-primary');
            $(object).removeClass('btn-soft-primary');
            $(object).addClass('btn-primary');

            $('.template-section').addClass('d-none');
            $('#templateSectionByVisaId-' + id).removeClass('d-none')
        }

        function deleteTempFinalWorkExp(id) {
            $.confirm({
                title: '{{ __("Delete this item?") }}', content: '', buttons: {
                    confirm: {
                        btnClass: 'btn-danger', action: function () {
                            let url = "/api/panel/v1/user/" + UserId + "/work-experiences/" + finalWorkExID + "/templates/" + id;
                            loading(1);
                            let data = new FormData;
                            data.append('_token', '{{ csrf_token() }}');
                            $.ajax({
                                url: url,
                                type: 'delete',
                                data: data,
                                contentType: false,
                                processData: false,
                                success: function (response) {
                                    EditFinalWorkExperienceData(finalWorkExID);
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
                    }, cancel: function () {
                    },
                }
            });


        }

        function addFinalWorkExpTemp(id) {
            let Url = "/api/panel/v1/user/" + UserId + "/work-experiences/" + finalWorkExID + "/templates";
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
                    $("#final-work-exp-count-temp").val("");
                    $("#final-work-exp-search-temp").val("");
                    EditFinalWorkExperienceData(finalWorkExID);
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function changeActivityFinalWorkExp() {
            if ($("#final-work-exp-activity").is(':checked')) {
                $('.end-date-final-work-exp input').attr('disabled', 'disabled');
                $('.end-date-final-work-exp input').val('');
            } else {
                $('.end-date-final-work-exp input').removeAttr('disabled');
            }
        }

        function changeButtonStatusFinalWorkExp(status) {
            if (status == "accepted") {
                finalWorkExperiencesEditModalParent.find('#final-work-exp-button-status').removeClass('btn-secondary');
                finalWorkExperiencesEditModalParent.find('#final-work-exp-button-status').removeClass('btn-soft-warning');
                finalWorkExperiencesEditModalParent.find('#final-work-exp-button-status').removeClass('btn-soft-danger');
                finalWorkExperiencesEditModalParent.find('#final-work-exp-button-status').addClass('btn-soft-success');
                finalWorkExperiencesEditModalParent.find('final-work-exp-reason-reject').addClass('d-none');
                finalWorkExperiencesEditModalParent.find('#final-work-exp-reject-note').val('');
                finalWorkExperiencesEditModalParent.find('#final-work-exp-button-status').html(`{{ __("Accepted") }}<i class="mdi mdi-chevron-down"></i>`)
                finalWorkExperienceButtonStatus = "accepted";
            } else if (status == "rejected") {
                finalWorkExperiencesEditModalParent.find('#final-work-exp-button-status').removeClass('btn-secondary');
                finalWorkExperiencesEditModalParent.find('#final-work-exp-button-status').removeClass('btn-soft-warning');
                finalWorkExperiencesEditModalParent.find('#final-work-exp-button-status').removeClass('btn-soft-success');
                finalWorkExperiencesEditModalParent.find('#final-work-exp-button-status').addClass('btn-soft-danger');
                finalWorkExperiencesEditModalParent.find('#final-work-exp-reason-reject').removeClass('d-none');
                finalWorkExperiencesEditModalParent.find('#final-work-exp-button-status').html(`{{ __("Rejected") }}<i class="mdi mdi-chevron-down"></i>`)
                finalWorkExperienceButtonStatus = "rejected";
            } else if (status == "pending") {
                finalWorkExperiencesEditModalParent.find('#final-work-exp-button-status').removeClass('btn-secondary');
                finalWorkExperiencesEditModalParent.find('#final-work-exp-button-status').removeClass('btn-soft-success');
                finalWorkExperiencesEditModalParent.find('#final-work-exp-button-status').removeClass('btn-soft-danger');
                finalWorkExperiencesEditModalParent.find('#final-work-exp-button-status').addClass('btn-soft-warning');
                finalWorkExperiencesEditModalParent.find('#final-work-exp-reason-reject').addClass('d-none');
                finalWorkExperiencesEditModalParent.find('#final-work-exp-reject-note').val('');
                finalWorkExperiencesEditModalParent.find('#final-work-exp-button-status').html(`{{ __("Pending") }}<i class="mdi mdi-chevron-down"></i>`)
                finalWorkExperienceButtonStatus = "pending";
            }
        }

        function saveFinalWorkExperienceForm() {

            let Url = ""
            if (finalWorkExMode === "UPDATE") {
                Url = '/api/panel/v1/user/' + UserId + '/work-experiences/' + finalWorkExperiencesEditModalParent.find("#id").val()
            } else if (finalWorkExMode === "ADD") {
                Url = '/api/panel/v1/user/' + UserId + '/work-experiences';
            }
            let data = new FormData;
            if (finalWorkExperiencesEditModalParent.find('#final-work-has-insurance-yes').is(':checked')) {
                data.append("has_insurance", "1");
            } else if (finalWorkExperiencesEditModalParent.find('#final-work-has-insurance-no').is(':checked')) {
                data.append("has-insurance", "0");
            } else {
                data.append("has_insurance", "");
            }
            data.append("title", finalWorkExperiencesEditModalParent.find('#final-work-title').val());
            data.append("company", finalWorkExperiencesEditModalParent.find('#final-work-name').val());

            if (finalWorkExperiencesEditModalParent.find('#final-work-country').val()) {
                data.append("country_id", finalWorkExperiencesEditModalParent.find('#final-work-country').val());
            } else {
                data.append("country_id", '');
            }
            if (finalWorkExperiencesEditModalParent.find('#final-work-state').val()) {
                data.append("state_id", finalWorkExperiencesEditModalParent.find('#final-work-state').val());
            } else {
                data.append("state_id", '');
            }
            if (finalWorkExperiencesEditModalParent.find('#final-work-city').val()) {
                data.append("city_id", finalWorkExperiencesEditModalParent.find('#final-work-city').val());
            } else {
                data.append("city_id", '');
            }
            if (finalWorkExperiencesEditModalParent.find('#final-work-visa-id').val()) {
                data.append("visa_id", finalWorkExperiencesEditModalParent.find('#final-work-visa-id').val());
            } else {
                data.append("visa_id", '0');
            }

            data.append("address", finalWorkExperiencesEditModalParent.find('#final-work-address').val());
            data.append("from_date", finalWorkExperiencesEditModalParent.find('#final-work-from-date').val());
            data.append("to_date", $("#final-work-exp-activity").is(':checked') ? "" : finalWorkExperiencesEditModalParent.find('#final-work-to-date').val());
            data.append("code", finalWorkExperiencesEditModalParent.find('#final-work-code').val());
            data.append("type", finalWorkExperiencesEditModalParent.find('#final-work-type').val());
            data.append("hours", finalWorkExperiencesEditModalParent.find('#final-work-hours').val());
            // data.append("description", finalWorkExperiencesEditModalParent.find('#final-work-desc').val());
            // data.append("code_description", finalWorkExperiencesEditModalParent.find('#final-work-code-desc').val());
            data.append('is_until_now', $("#final-work-exp-activity").is(':checked') ? 1 : 0);
            data.append('_token', '{{ csrf_token() }}');
            data.append("is_scenario", 1);

            for (const usedFor of $('#final-work-exp-used-for').val()) {
                data.append('used_for[]', usedFor);
            }

            if (finalWorkExMode === "UPDATE") {
                data.append("_method", "PUT");
                data.append("status", finalWorkExperienceButtonStatus);
                data.append("reject_note", finalWorkExperiencesEditModalParent.find('#final-work-exp-reject-note').val());
                // data.append("user_draft_task", finalWorkExperiencesEditModalParent.find('#final-work-exp-desc-temp').val());
                data.append("user_draft", finalWorkExperiencesEditModalParent.find('#final-work-exp-draft').val());
                data.append("user_draft_status", finalWorkExperienceButtonStatusTemp);
                data.append("user_draft_reject_note", finalWorkExperiencesEditModalParent.find('#final-work-exp-reject-note-temp').val());
            }

            openLoading(true, loadingModal);
            $.ajax({
                url: Url,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    finalWorkExperiencesEditModalParent.modal('hide');
                    openLoading(false, loadingModal);
                    getFinalWorkExperienceData()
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


        function changeYesNoButtonFinalWorkExp() {
            if ($('#final-work-has-insurance-yes').is(':checked')) {
                $('#final-work-has-insurance-yes').parent().addClass('btn-primary');
                $('#final-work-has-insurance-yes').parent().removeClass('btn-soft-primary');
                $('#final-work-has-insurance-no').parent().removeClass('btn-primary');
                $('#final-work-has-insurance-no').parent().addClass('btn-soft-primary');
            } else if ($('#final-work-has-insurance-no').is(':checked')) {
                $('#final-work-has-insurance-no').parent().addClass('btn-primary');
                $('#final-work-has-insurance-no').parent().removeClass('btn-soft-primary');
                $('#final-work-has-insurance-yes').parent().removeClass('btn-primary');
                $('#final-work-has-insurance-yes').parent().addClass('btn-soft-primary');
            } else {
                $('#final-work-has-insurance-yes').parent().removeClass('btn-primary');
                $('#final-work-has-insurance-yes').parent().addClass('btn-soft-primary');
                $('#final-work-has-insurance-no').parent().removeClass('btn-primary');
                $('#final-work-has-insurance-no').parent().addClass('btn-soft-primary');
            }
        }
    </script>
@endpush
