@push('js')
    <script type="text/template" id="final-work-experience">

        {{-- modal move work exp to final work exp--}}
        <div class="modal fade" id="move-to-work-experience-final" tabindex="-1" role="dialog"
             aria-labelledby="exampleModalLabel"
             aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h5 class="modal-title">{{__("Move")}}</h5>
                    </div>
                    <div class="modal-body">
                        <span class="text-justify ">
                            {{ __("By confirming this option, all the client's primary job records will be transferred to this section and you can change them for the scenario. Be careful that if you have already transferred the primary records, all the items will be deleted and the job records will be transferred again.") }}
                        </span>
                        <div class="w-100 text-end mx-auto mt-2">
                            <button type="button" class="btn btn-danger px-4 d-inline-block m-auto "
                                    onclick="MoveToFinalWorkExperience()">{{__("Move")}}</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- modal move work exp to final work exp--}}
        <div class="modal fade" id="archiveWorkExpModal" role="dialog"
             aria-labelledby="archiveWorkExpModalLabel"
             aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h5 class="modal-title">
                            {{__("Work experience archive list")}}
                            <span class="archiveWorkExpArchiveName"></span>
                        </h5>
                    </div>
                    <div class="modal-body archiveWorkExpModalContent" id="archiveWorkExpModalContent">
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="final-work-del-modal" tabindex="-1" role="dialog"
             aria-labelledby="exampleModalLabel"
             aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h5 class="modal-title" id="exampleModalLabel">{{__("Delete")}}</h5>
                    </div>
                    <div class="modal-body">{{__("Are you sure?")}}</div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-dark"
                                onclick="$('#final-work-del-modal').modal('hide')"
                                data-dismiss="modal">{{__("Close")}}</button>
                        <button type="button" class="btn btn-danger "
                                onclick="deleteFinalWorkExperience()">{{__("Yes")}}</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="final-work-del-media-modal" tabindex="-1" role="dialog"
             aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h5 class="modal-title" id="exampleModalLabel">{{__("Delete")}}</h5>
                    </div>
                    <div class="modal-body">{{__("Are you sure?")}}</div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-dark"
                                onclick="$('#final-work-del-media-modal').modal('hide')"
                                data-dismiss="modal">{{__("Close")}}</button>
                        <button type="button" class="btn btn-danger"
                                onclick="deleteMediaFinalWorkExp()">{{__("Yes")}}</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id='final-work-del-temp-modal' tabindex="-1" role="dialog"
             aria-labelledby="exampleModalLabelTemp" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h5 class="modal-title" id="exampleModalLabelTemp">{{__("Delete")}}</h5>
                    </div>
                    <div class="modal-body">{{__("Are you sure?")}}</div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-dark"
                                onclick="$('#final-work-del-temp-modal').modal('hide')"
                                data-dismiss="modal">{{__("Close")}}</button>
                        <button type="button" class="btn btn-danger"
                                onclick="deleteTempFinalWorkExp()">{{__("Yes")}}</button>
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
                                onclick="deleteFinalWorkExperience()">{{__("Yes")}}</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="tab-pane final-work-experience show active">
            <div class="d-flex align-items-center pt-3 pb-4 justify-content-start gap-2">
                <h3 class="fw-bold">{{ __("Final work experience") }}</h3>
                <div class="form-check form-switch d-flex align-items-center gap-1">
                    <input class="form-check-input bg-green-color" onchange="finalWorkExperienceForceChange(this)"
                           name="is_final_work_experience_force_check"
                           id="is_final_work_experience_force_check"
                           style="width: 40px;height:20px"
                           type="checkbox">
                    <label class="form-check-label mb-0"
                           for="flexSwitchCheckDefault">{{ __("Be mandatory") }}</label>
                </div>
                <div class="ms-auto d-flex align-items-center gap-1">
                    <div class="work_experiences_archive_count d-none">
                        <button class="btn btn-light btn-sm text-primary border" onclick="archiveWorkExpModal()">
                            <i class="fas fa-list-ol"></i>
                            <span>{{__("Show archive")}}</span>
                        </button>
                    </div>
                    <div>
                        <button class="btn btn-light btn-sm text-primary border" onclick="archiveWorkExp()">
                            <i class="far fa-file-archive"></i>
                            <span>{{__("Move to archive")}}</span>
                        </button>
                    </div>
                    <div>
                        <button class="btn btn-light btn-sm  text-primary border" onclick="getPrevWorkExp()">
                            <img src="/assets/images/icon/directboxreceive.svg">
                            <span>{{__("Receive primary records")}}</span>
                        </button>
                    </div>
                    <button class="btn btn-primary" onclick="addButtonClickFinalWorkExp()">
                        <i class="fe-plus"></i>
                        {{ __("Add") }}
                    </button>
                    <div class="d-flex align-items-center gap-1 ">
                        <div class="d-inline-block">
                            <div class="btn-group" id="final-work-experience-status" style="font-size: 18px;"></div>
                        </div>
                        <div class="btn-group" id="final-work-status-items"></div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12 mb-3 d-none" id="has_final_work_experience">
                    <div class="bg-soft-primary rounded-3 px-3 py-2">
                        <h4 class="d-flex align-items-center gap-1">
                            <i class="fe-check-square text-primary"></i>
                            <small>{{ __("The user has declared that he has a work history") }}</small>
                        </h4>
                    </div>
                </div>
                <div class="row mx-0 px-0">
                    <div id="final-work-experience-container" class="ms-0 mb-3"></div>
                    <form id="form-final-work-experience" class="d-none" autocomplete="off">
                        <div id="new-final-work-experience-form" class="col-12 form_location_information">
                            <div class="border rounded-3 p-3 mb-3">
                                <div class="row">
                                    <div class="col-12 d-flex align-items-center justify-content-between mb-3">
                                        <a href="javascript:void(0);" onclick="closeFinalWorkExperienceForm()"
                                           class="d-flex bg-light p-2 rounded-3"><i class="fe-x"></i></a>
                                        <div class="dropdown">
                                            <i class="fe-more-vertical" type="button" id="dropdownMenuButton"
                                               data-bs-toggle="dropdown" aria-haspopup="true"
                                               aria-expanded="false"></i>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                <button type="button" class="dropdown-item"
                                                        onclick="deleteFromFormFinalWorkExperience()">{{__("Delete")}}</button>
                                            </div>
                                        </div>
                                    </div>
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
                                    <div class="col-12 col-lg-12 pb-4">
                                        <label
                                            class="fw-normal">{{__("The general framework of the intended employment code in Australia")}}</label>
                                        <textarea rows="5" type="text" class="form-control ltr"
                                                  id="final-work-code-desc"
                                                  name="final-work-code-desc"></textarea>
                                    </div>
                                    <div class="col-12 pb-4">
                                        <label class="fw-normal">{{__("Standard job description in Australia")}}</label>
                                        <textarea rows="5" type="text" class="form-control ltr" id="final-work-desc"
                                                  name="final-work-desc"></textarea>
                                    </div>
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
                                        <div class="col-12">
                                            <div class="border-top border-2 border-light mt-4">
                                                <h5 class="d-inline-block bg-light fw-semibold rounded-pill px-3 py-2 mt-0"
                                                    style="transform: translateY(-22px);">{{ __("Business letter") }}</h5>
                                            </div>
                                        </div>


                                        <div class="col-12 pb-4">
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
                                        <div class="col-12 my-2">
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
    </script>

    <script>

        let finalWorkExperienceMode = "add";
        let finalWorkExperienceID = 0;
        let finalWorkExperienceButtonStatus = "";
        let finalWorkExperienceButtonStatusTemp = "";
        let finalWorkExperienceMediaId = 0;
        let finalWorkExperienceTempId = 0;
        let finalWorkExperienceMediaSelectedId = [];

        function addButtonClickFinalWorkExp() {
            $("#form-final-work-experience").removeClass("d-none");
            $("#form-final-work-experience").find('.alert-text-input').text('');
            window.scrollTo(0, $("#form-final-work-experience").offset().top - 140);
            openFinalWorkExperienceForm()
        }

        function cardClickFinalWorkExp(id) {
            $("#form-final-work-experience").removeClass('d-none');
            window.scrollTo(0, $("#form-final-work-experience").offset().top - 140);
            editFinalWorkExperience(id)
        }

        function changeActivityFinalWorkExp() {
            if ($("#final-work-exp-activity").is(':checked')) {
                $('.end-date-final-work-exp input').attr('disabled', 'disabled');
                $('.end-date-final-work-exp input').val('');
            } else {
                $('.end-date-final-work-exp input').removeAttr('disabled');
            }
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

        function changeButtonStatusFinalWorkExp(status) {
            if (status == "accepted") {
                $('#final-work-exp-button-status').removeClass('btn-secondary');
                $('#final-work-exp-button-status').removeClass('btn-soft-warning');
                $('#final-work-exp-button-status').removeClass('btn-soft-danger');
                $('#final-work-exp-button-status').addClass('btn-soft-success');
                $('final-work-exp-reason-reject').addClass('d-none');
                $('#final-work-exp-reject-note').val('');
                $('#final-work-exp-button-status').html(`{{ __("Accepted") }}<i class="mdi mdi-chevron-down"></i>`)
                finalWorkExperienceButtonStatus = "accepted";
            } else if (status == "rejected") {
                $('#final-work-exp-button-status').removeClass('btn-secondary');
                $('#final-work-exp-button-status').removeClass('btn-soft-warning');
                $('#final-work-exp-button-status').removeClass('btn-soft-success');
                $('#final-work-exp-button-status').addClass('btn-soft-danger');
                $('#final-work-exp-reason-reject').removeClass('d-none');
                $('#final-work-exp-button-status').html(`{{ __("Rejected") }}<i class="mdi mdi-chevron-down"></i>`)
                finalWorkExperienceButtonStatus = "rejected";
            } else if (status == "pending") {
                $('#final-work-exp-button-status').removeClass('btn-secondary');
                $('#final-work-exp-button-status').removeClass('btn-soft-success');
                $('#final-work-exp-button-status').removeClass('btn-soft-danger');
                $('#final-work-exp-button-status').addClass('btn-soft-warning');
                $('#final-work-exp-reason-reject').addClass('d-none');
                $('#final-work-exp-reject-note').val('');
                $('#final-work-exp-button-status').html(`{{ __("Pending") }}<i class="mdi mdi-chevron-down"></i>`)
                finalWorkExperienceButtonStatus = "pending";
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

        function saveFinalWorkExperienceForm() {
            loading(1);
            let Url = ""
            if (finalWorkExperienceMode === "update") {
                Url = '/api/panel/v1/user/' + UserId + '/work-experiences/' + finalWorkExperienceID
            } else if (finalWorkExperienceMode === "add") {
                Url = '/api/panel/v1/user/' + UserId + '/work-experiences';
            }
            let data = new FormData;
            if ($("#form-final-work-experience").find('#final-work-has-insurance-yes').is(':checked')) {
                data.append("has_insurance", "1");
            } else if ($("#form-final-work-experience").find('#final-work-has-insurance-no').is(':checked')) {
                data.append("has-insurance", "0");
            } else {
                data.append("has_insurance", "");
            }
            data.append("title", $("#form-final-work-experience").find('#final-work-title').val());
            data.append("company", $("#form-final-work-experience").find('#final-work-name').val());

            if ($("#form-final-work-experience").find('#final-work-country').val()) {
                data.append("country_id", $("#form-final-work-experience").find('#final-work-country').val());
            } else {
                data.append("country_id", '');
            }
            if ($("#form-final-work-experience").find('#final-work-state').val()) {
                data.append("state_id", $("#form-final-work-experience").find('#final-work-state').val());
            } else {
                data.append("state_id", '');
            }
            if ($("#form-final-work-experience").find('#final-work-city').val()) {
                data.append("city_id", $("#form-final-work-experience").find('#final-work-city').val());
            } else {
                data.append("city_id", '');
            }
            if ($("#form-final-work-experience").find('#final-work-visa-id').val()) {
                data.append("visa_id", $("#form-final-work-experience").find('#final-work-visa-id').val());
            } else {
                data.append("visa_id", '0');
            }

            data.append("address", $("#form-final-work-experience").find('#final-work-address').val());
            data.append("from_date", $("#form-final-work-experience").find('#final-work-from-date').val());
            data.append("to_date", $("#final-work-exp-activity").is(':checked') ? "" : $("#form-final-work-experience").find('#final-work-to-date').val());
            data.append("code", $("#form-final-work-experience").find('#final-work-code').val());
            data.append("type", $("#form-final-work-experience").find('#final-work-type').val());
            data.append("hours", $("#form-final-work-experience").find('#final-work-hours').val());
            data.append("description", $("#form-final-work-experience").find('#final-work-desc').val());
            data.append("code_description", $("#form-final-work-experience").find('#final-work-code-desc').val());
            data.append('is_until_now', $("#final-work-exp-activity").is(':checked') ? 1 : 0);
            data.append('_token', '{{ csrf_token() }}');
            data.append("is_scenario", 1);

            for (const usedFor of $('#final-work-exp-used-for').val()) {
                data.append('used_for[]', usedFor);
            }

            if (finalWorkExperienceMode === "update") {
                data.append("_method", "PUT");
                data.append("status", finalWorkExperienceButtonStatus);
                data.append("reject_note", $("#form-final-work-experience").find('#final-work-exp-reject-note').val());
                // data.append("user_draft_task", $("#form-final-work-experience").find('#final-work-exp-desc-temp').val());
                data.append("user_draft", $("#form-final-work-experience").find('#final-work-exp-draft').val());
                data.append("user_draft_status", finalWorkExperienceButtonStatusTemp);
                data.append("user_draft_reject_note", $("#form-final-work-experience").find('#final-work-exp-reject-note-temp').val());
            }

            $.ajax({
                url: Url,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    $("#form-final-work-experience").addClass('d-none');
                    getFinalWorkExperienceData();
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

        function resetFormFinalWorkExperience() {
            $("#form-final-work-experience").find('#final-work-country').val('').change();
            $("#form-final-work-experience").find('#final-work-state').html('')
            $("#form-final-work-experience").find('#final-work-city').html('')
            $("#form-final-work-experience").find('#final-work-type').val('').change();
            $("#form-final-work-experience").find('#final-work-visa-id').val('').change();
            $("#final-work-exp-used-for").val('').change();
            $("#form-final-work-experience")[0].reset();
            changeActivityFinalWorkExp();
        }

        function deleteFinalWorkExperience() {
            loading(1);
            let url = "/api/panel/v1/user/" + UserId + "/work-experiences/" + finalWorkExperienceID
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
                    $('#final-work-del-modal').modal('hide');
                    $("#form-final-work-experience").addClass('d-none');
                    getFinalWorkExperienceData();
                    loading(-1);
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        $('#final-work-del-modal').modal('hide');
                        loading(-1);
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function deleteFromFormFinalWorkExperience() {
            event.stopPropagation();
            if (finalWorkExperienceMode === "add") {
                $("#form-final-work-experience").addClass('d-none');
                return;
            }
            $('#final-work-del-modal').modal('show');
        }

        function deleteFromListFinalWorkExp(id) {
            event.stopPropagation();
            finalWorkExperienceID = id
            $('#final-work-del-modal').modal('show');
        }

        function getFinalWorkExperienceData() {
            loading(1);
            let element = '';
            let GetDataUrl = '/api/panel/v1/user/' + UserId + '/work-experiences?type=scenario';
            ajaxSender(GetDataUrl, 'get', 'get', '', function (res) {
                let workExperienceData = res.data.work_experiences;
                let workExperienceStatusList = res.data.status;
                let workExperienceStatus = res.data.work_experience_status;
                let work_experiences_archive_count = res.data.work_experiences_archive_count;

                let visa_opt = '<option value="" hidden>{{ __("Please choose") }}</option><option value="0">{{ __("unknown") }}</option>';
                $.each(res.data.userVisa, function (k, v) {
                    visa_opt += `<option value="${v.id}">${v.full_name}</option>`;
                });
                $("#form-final-work-experience").find('#final-work-visa-id').html(visa_opt);

                if (work_experiences_archive_count == 0) {
                    $(".work_experiences_archive_count").addClass('d-none');
                } else {
                    $(".work_experiences_archive_count").removeClass('d-none');
                }
                let useForItem = "";
                res.data.used_for_list.forEach(item => {
                    useForItem += `<option value="${item.key}">${item.title}</option>`
                })
                $("#final-work-exp-used-for").html(useForItem).select2();
                let ele = '';
                workExperienceData.forEach((item) => {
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
                    <div class="mb-2 cursor-pointer" onclick="cardClickFinalWorkExp(${item.id})">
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
                                   <div><img src="/assets/images/icon/pen.svg"></div><div class="d-flex"></div>
                                   <div class="dropdown">
                                       <i class="fe-more-vertical" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown"
                                           aria-haspopup="true" onclick="event.stopPropagation()" aria-expanded="false"></i>
                                       <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                           <button type="button" class="dropdown-item" onclick="deleteFromListFinalWorkExp(${item.id})">
                                                {{__("Delete")}}
                    </button>
                </div>
            </div>
         </div>
     </div>
 </div>
</div>`
                })

                $("#final-work-experience-container").html(element);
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
                                 onclick="changeUserStatus('work_experience_status','pending' ,'finalWorkExperience' )"
                                 href="javascript: void(0);">
                            {{ __("Pending") }}
                        </a>`
                    } else if (item == "accepted") {
                        ele += `<a class="dropdown-item rounded-3 text-success"
                                 onclick="changeUserStatus('work_experience_status','accepted' ,'finalWorkExperience' )"
                                 href="javascript: void(0);">
                            {{ __("Accepted") }}
                        </a>`
                    } else if (item == "more_docs") {
                        ele += `<a class="dropdown-item rounded-3 text-info"
                                onclick="changeUserStatus('work_experience_status','more_docs' ,'finalWorkExperience' )"
                                href="javascript: void(0);">
                            {{ __("more_docs") }}
                        </a>`
                    } else if (item == "rejected") {
                        ele += `<a class="dropdown-item rounded-3 text-danger"
                                onclick="changeUserStatus('work_experience_status','rejected' ,'finalWorkExperience' )"
                                href="javascript: void(0);">
                            {{ __("Rejected") }}
                        </a>`
                    }
                })
                ele += `</div>`
                $("#final-work-experience-status").html(ele);
                if (res.data.is_work_experience_force) {
                    $('#is_final_work_experience_force').removeClass('d-none');
                    $('#is_final_work_experience_force_check').prop('checked', true);
                } else {
                    $('#is_final_work_experience_force').addClass('d-none');
                    $('#is_final_work_experience_force_check').prop('checked', false);
                }
                loading(-1);
            })
        }

        {{--function finalWorkExperienceForceChange(object) {--}}
        {{--    loading(1);--}}
        {{--    let formSubmitUrl = '{{ url('/') }}/api/panel/v1/user/' + UserId;--}}
        {{--    let fd = new FormData();--}}
        {{--    fd.append('_method', "PATCH");--}}
        {{--    fd.append('_token', '{{ csrf_token() }}');--}}
        {{--    fd.append('is_work_experience_force', ($(object).is(':checked') ? 1 : 0));--}}
        {{--    $.ajax({--}}
        {{--        url: formSubmitUrl,--}}
        {{--        type: 'post',--}}
        {{--        data: fd,--}}
        {{--        contentType: false,--}}
        {{--        processData: false,--}}
        {{--        success: function (response) {--}}
        {{--            getFinalWorkExperienceData();--}}
        {{--            loading(-1);--}}
        {{--            flash('{{__("update successfully")}}', 'success');--}}
        {{--        },--}}
        {{--        error: function (data) {--}}
        {{--            $.each(data.responseJSON.errors, function (key, value) {--}}
        {{--                loading(-1);--}}
        {{--                flash(value[0], 'error');--}}
        {{--            });--}}
        {{--        },--}}
        {{--    });--}}
        {{--}--}}

        function openFinalWorkExperienceForm() {
            finalWorkExperienceMode = "add";
            $('.hidden-add-mode').addClass('d-none');
            $("#final-work-experience-container").find("[class*=final-work-exp-box-]").removeClass('shadow border-dark');
            resetFormFinalWorkExperience();
            $("#form-final-work-experience").find('.final-work-exp-hide').addClass('d-none');
            $("#form-final-work-experience").removeClass('d-none');
            changeYesNoButtonFinalWorkExp();
            runLocationChanges();
        }

        function closeFinalWorkExperienceForm() {
            $("#final-work-experience-container").find("[class*=work-exp-box-]").removeClass('shadow border-dark');
            resetFormFinalWorkExperience();
            $("#form-final-work-experience").addClass('d-none');
        }

        function editFinalWorkExperience(id) {
            loading(1);
            finalWorkExperienceMediaSelectedId = [];
            finalWorkExperienceMode = "update";
            finalWorkExperienceID = id;
            let WorkExperienceVisaID = 0;
            $('.hidden-add-mode').removeClass('d-none');
            $("#final-work-experience-container").find("[class*=final-work-exp-box-]").removeClass('shadow border-dark');
            $("#final-work-experience-container").find(`.final-work-exp-box-${id}`).addClass('shadow border-dark');
            $("#form-final-work-experience").find('.final-work-exp-hide').removeClass('d-none');
            resetFormFinalWorkExperience();
            let Url = '/api/panel/v1/user/' + UserId + '/work-experiences?type=scenario';
            ajaxSender(Url, 'get', 'get', '', function (res) {
                $("#form-final-work-experience").removeClass('d-none');

                let visasList = res?.data?.userVisa ?? [];


                res.data.work_experiences.forEach(function (item) {
                    // definde this function in /user/edit/identity-information/section.blade.php
                    // for note history
                    addToGlobalUserMedia(item.medias);

                    if (item.id == id) {
                        if (item.has_insurance) {
                            $("#form-final-work-experience").find('#final-work-has-insurance-yes').prop("checked", true);
                        } else {
                            $("#form-final-work-experience").find('#final-work-has-insurance-no').prop("checked", true);
                        }
                        changeYesNoButtonFinalWorkExp();


                        let visa_opt = '<option value="0">{{ __("unknown") }}</option>';
                        $.each(visasList, function (k, v) {
                            visa_opt += `<option value="${v.id}" ${v.id == item?.visa_id ? 'selected' : ''}>${v.full_name}</option>`;
                        });
                        WorkExperienceVisaID = item.visa_id;
                        $("#form-final-work-experience").find('#final-work-visa-id').html(visa_opt).val(item.visa_id).change();

                        // $("#form-final-work-experience").find('#final-work-visa-id'));
                        if(item.visa_id == 0){
                            $('.hidden-add-mode').addClass('d-none');
                        }else{
                            $('.hidden-add-mode').removeClass('d-none');
                        }

                        $("#form-final-work-experience").find('#final-work-title').val(item.title);
                        $("#form-final-work-experience").find('#final-work-name').val(item.company);
                        runLocationChanges(item.country?.id, item.state?.id, item.city?.id, $("#form-final-work-experience").find('#final-work-country'), $("#form-final-work-experience").find('#final-work-state'), $("#form-final-work-experience").find('#final-work-city'));
                        $("#form-final-work-experience").find('#final-work-address').val(item.address);
                        $("#form-final-work-experience").find('#final-work-from-date').val(item.from_date);
                        $("#form-final-work-experience").find('#final-work-from-date-alert-text').text(item.from_date_jalali);
                        $("#form-final-work-experience").find('#final-work-to-date').val(item.to_date);
                        $("#form-final-work-experience").find('#final-work-to-date-alert-text').text(item.to_date_jalali);
                        $("#form-final-work-experience").find('#final-work-code').val(item.code);
                        $("#form-final-work-experience").find('#final-work-type').val(item.type);
                        $("#form-final-work-experience").find('#final-work-type').trigger('change');
                        $("#form-final-work-experience").find('#final-work-hours').val(item.hours);
                        $("#form-final-work-experience").find('#final-work-desc').val(item.description);
                        $("#form-final-work-experience").find('#final-work-code-desc').val(item.code_description);
                        $("#form-final-work-experience").find('#final-work-exp-reject-note').val(item.reject_note);
                        $("#form-final-work-experience").find('#final-work-exp-reject-note-temp').val(item.user_draft_reject_note);
                        // $("#form-final-work-experience").find('#final-work-exp-desc-temp').val(item.user_draft_task);
                        $("#form-final-work-experience").find('#final-work-exp-draft').val(item.user_draft);
                        $('#final-work-exp-used-for').select2().val(item.used_for.map((item) => item.key)).change();
                        if (item.is_until_now) {
                            $("#form-final-work-experience").find('#final-work-exp-activity').prop('checked', true);
                        } else {
                            $("#form-final-work-experience").find('#final-work-exp-activity').prop('checked', false);
                        }

                        changeButtonStatusFinalWorkExp(item.status);

                        changeButtonStatusTempFinalWorkExp(item.user_draft_status)

                        if (item.user_draft_status === "rejected") {
                            $("#form-final-work-experience").find('#final-work-exp-reason-reject-temp').removeClass('d-none');
                        } else {
                            $("#form-final-work-experience").find('#final-work-exp-reason-reject-temp').addClass('d-none');
                            $("#form-final-work-experience").find('#final-reject-note-temp').val('');
                        }

                        $("#finalWorkExperienceMedia").html(generateFinalWorkExperienceMedia(item.medias, res.data.user));
                        $("#final-work-exp-doc-list-temp").html(generateFinalWorkExperienceTemp(item.templates));
                    }
                    loading(-1);
                })
                $('select.select2').select2();
                changeActivityFinalWorkExp();
            });
            loading(1);
            let docUrl = '/api/panel/v1/categories?category=work_experience&with_documents=1';
            ajaxSender(docUrl, 'get', 'get', '', function (res) {
                let row = `<div class='mb-2 mx-1 mt-1' style="calc(100% - 10px);overflow:auto">
                    <input
                      onclick='this.select()'
                      onkeyup='filterItemFinalWorkExp(this)' id='filter-item-final-work-exp'
                      class='form-control form-control-sm w-100 bg-light rounded-3 ${document.dir === "rtl" ? "rtl" : "ltr"}'
                      style="font-size:13px !important;padding:7px 10px !important"
                      placeholder='{{__("Search in list")}}...' type='text'>
                    </input>
                    </div>`;
                row += '<div style="height: 300px;width:500px;overflow: auto">';
                if (res.data.length === 0) {
                    row = "<div class='text-center py-2'>{{__("Nothing found")}}</div>";
                } else {
                    res.data.forEach(function (item, index) {
                        let sub = "";
                        // onclick="selectFinalWorkExpDocument(${subEle.id})"
                        // console.log(finalWorkExperienceMediaSelectedId)
                        item.documents && item.documents?.forEach(function (subEle) {
                            // console.log(finalWorkExperienceMediaSelectedId, subEle)
                            sub += `
                                <a href="javascript: void(0);" for="item${subEle.id}" class="dropdown-item rounded-2 mb-1" >
                                    <input type="checkbox"
                                        onclick="FinalWorkExperienceReloadMediaListOnlyInEdit(${subEle.id})"
                                        name="media"
                                        value="${subEle.id}"
                                        id="item${subEle.id}"
                                        ${finalWorkExperienceMediaSelectedId.includes(subEle.id) ? 'checked="checked"' : ("")}>
                                    ${subEle.name}
                                </a>
                            `
                        })
                        row += `  <div id="accordion">
                                    <div class="dropdown-item-work-exp">
                                      <div>
                                        <div class="dropdown-item rounded-2 justify-content-between cursor-pointer fw-bold bg-light mb-1" style="display: flex;padding: 15px !important;" data-bs-toggle="collapse" href="#workExp${index}">
                                            <div>
                                                ${item.name}
                                            </div>
                                            <div>
                                                <i class="fa fa-caret-down"></i>
                                            </div>
                                        </div>
                                      </div>
                                      <div class="px-1 collapse" data-bs-parent="#accordion" id="workExp${index}" >
                                        ${sub}
                                      </div>
                                    </div>`
                    })
                }
                row += '</div>';
                $("#final-work-exp-doc").html(row);
                loading(-1);
            })

            loading(1);


            let templateUrl = '/api/panel/v1/template-categories';
            ajaxSender(templateUrl, 'get', 'get', '', function (res) {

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
                    if (WorkExperienceVisaID == 0) {
                        let listVisas = sortVisaId(res.data);
                        visaTab += `<div><span>{{ __("By visa") }}: </span></div>`;
                        $.each(listVisas, function (key, value) {
                            let filteredData = res.data.filter(item => item.visa.id == value);

                            visaTab += `<div class="">
                                            <span class="btn btn-soft-primary template-section-btn font-12 mb-0  rounded-3  px-2 mx-1 py-1"
                                                data-id="${filteredData[0]?.visa?.id}"
                                                onclick="templateSectionBox(this)">
                                                ${filteredData[0]?.visa?.full_name}
                                            </span>
                                        </div>`;
                        });
                        $.each(listVisas, function (key, value) {
                            let filteredData = res.data.filter(item => item.visa.id == value);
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
                    console.log(data)
                    $.each(data, function (k, v) {
                        if (v?.visa?.id && $.inArray(v?.visa?.id, VisaIDs) == -1) {
                            VisaIDs.push(v?.visa?.id);
                        }
                    })
                    return VisaIDs;
                }
            })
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

        function filterItemFinalWorkExp(object) {
            let value = $(object).val().toLowerCase();
            $(".dropdown-item-work-exp").filter(function () {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        }

        function filterTemplate(object) {
            let value = $(object).val().toLowerCase();
            $(".dropdown-template").filter(function () {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        }

        function addFinalWorkExpTemp(id) {
            let Url = "/api/panel/v1/user/" + UserId + "/work-experiences/" + finalWorkExperienceID + "/templates";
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
                    editFinalWorkExperience(finalWorkExperienceID);
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function generateFinalWorkExperienceMedia(data, mainData) {
            let mediaStatus = ['pending', 'accepted', 'rejected', 'accepted_send_translation']
            let row = '<div class="col-12 mb-3" >';
            row += '<table class="table table-centered mb-0">';
            row += '<thead><tr><th>{{ __("File name") }}</th><th class="text-start">{{ __("Action") }}</th></tr></thead>';
            row += '<tbody>';
            if (data.length == 0) {
                row += "<tr>";
                row += "<td colspan='2'><div class='text-center py-2'>{{__("Nothing found")}}</div></td>";
                row += "<tr>";
            } else {
                $.each(data, function (k, v) {
                    finalWorkExperienceMediaSelectedId.push(v.document_id);
                    row += "<tr>";
                    row += '<td style="width: 200px; max-width: 200px;"><h5 class="d-flex align-items-center gap-2 my-0"><i class="far fa-file-pdf fs-3"></i>' + v.full_name + '</h5><span style="font-size: 11px">' + v.updated_at + ' <span> (' + v.updated_at_jalali + ')</span></span></td>';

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
                        } else if (v.status == 'accepted_send_translation') {
                            row += '<button type="button" class="btn btn-soft-info rounded-pill dropdown-toggle my-1" data-bs-toggle="dropdown">{{ __("Accepted and send to translation") }}<i class="mdi mdi-chevron-down"></i></button>';
                        }
                    } else {
                        row += '<div type="button" class="bg-light py-1 px-2 rounded-pill my-1">{{ __("No media") }}</div>';
                    }
                    row += '<div class="dropdown-menu rounded-3">';

                    $.each(mediaStatus, function (key2, value2) {
                        if (value2 == "pending") {
                            row += '<a class="dropdown-item rounded-3 text-warning" onClick="changeMediaStatus(this)" data-category="final_work_experience" data-row-id="' + finalWorkExperienceID + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Pending") }}</a>';
                        }
                        if (value2 == "accepted") {
                            row += '<a class="dropdown-item rounded-3 text-success" onClick="changeMediaStatus(this)" data-category="final_work_experience" data-row-id="' + finalWorkExperienceID + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Accepted") }}</a>';
                        }
                        if (value2 == "rejected") {
                            row += '<a class="dropdown-item rounded-3 text-danger" onClick="changeMediaStatus(this);showHistory(' + v.id + ')" data-category="final_work_experience" data-row-id="' + finalWorkExperienceID + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Rejected") }}</a>';
                        }
                        if (value2 == "accepted_send_translation") {
                            row += '<a class="dropdown-item rounded-3 text-info" onClick="changeMediaStatus(this);showHistory(' + v.id + ')" data-category="final_work_experience" data-row-id="' + finalWorkExperienceID + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Accepted and send to translation") }}</a>';
                        }
                    })
                    row += '</div>';
                    row += '</div>';

                    //end status
                    row += '<div class="d-flex px-1 align-items-center justify-content-start reject_note ' + (v.reject_note == null ? "d-none" : "") + '">';
                    {{--row += '<a href="javascript:void(0)" class="m-2 editable editable-click editable-unsaved media-file-editable me-auto" style="background-color: rgba(0, 0, 0, 0);min-height:15px;font-size:14px;color:red;font-weight:300;border-bottom-color:red !important" data-type="text" data-pk="1"  data-category="final_work_experience" data-row-id="' + finalWorkExperienceID + '" data-user-id="' + UserId + '" data-status="rejected" data-media-id="' + v.id + '" data-emptytext="{{ __("Click to enter the text (reason for rejection)") }}" data-title="{{ __('Reject note') }}">' + (v.reject_note != null ? v.reject_note : "") + '</a>';--}}
                        row += `<div class="text-danger">${v.status !== "accepted" ? v.reject_note : ""}</div>`
                    row += '</div>';

                    row += '<div class="d-flex align-items-center justify-content-end gap-2">';
                    if (v.file_url) {
                        row += `<a href="${v.file_url}" download="${(v?.en_name + '-' + mainData?.en_first_name + mainData?.en_last_name + '.' + v?.mimes)}" class="text-secondary font-18 h-color-red"><i class="fa fa-download"></i></a>`;

                        row += '<a href="javascript:void(0)" onclick=openWindow("' + v.file_url + '") class="text-secondary font-22 h-color-red ' + (v.file_url != null ? '' : 'disabled') + '" ' + (v.file_url != null ? '' : 'disabled') + '><i class="fe-eye"></i></a>';
                    }
                    row += '<label class="border px-2 py-1 bg-light cursor-pointer text-nowrap" style="border-radius:10px"><i class="fa fa-upload"></i>  {{__('Upload file')}} '
                    row += '<input onchange="mediaUpload(this)" data-icon="true" data-category="final_work_experience" data-row-id="' + finalWorkExperienceID + '" data-user-id="' + UserId + '" data-status="pending" data-media-id="' + v.id + '" type="file" id="file_' + v.id + '" name="file_' + v.id + '" class="form-control border d-none" style="width: 110px;">';
                    row += '</label>'
                    row += `<i class="mdi mdi-trash-can-outline text-danger fs-3 cursor-pointer" onclick="openDelMediaFinalWorkExpModal(${v.id})"></i>`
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
                    row += `<i class="mdi mdi-trash-can-outline text-danger fs-3 cursor-pointer" onclick="openDelTempFinalWorkExpModal(${v.id})"></i>`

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

        function selectFinalWorkExpDocument(id) {
            loading(1);
            let Url = '/api/panel/v1/user/' + UserId + '/user-medias';
            let data = new FormData;
            data.append('category', 'work_experience');
            data.append('mediaable_id', finalWorkExperienceID);
            data.append('document_id', id)
            $.ajax({
                url: Url,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    getFinalWorkExperienceData();
                    editFinalWorkExperience(finalWorkExperienceID);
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


        function FinalWorkExperienceReloadMediaListOnlyInEdit(selectedID) {
            let Url = '/api/panel/v1/user/' + UserId + '/user-medias';
            let data = new FormData;
            data.append('category', 'work_experience');
            data.append('mediaable_id', finalWorkExperienceID);
            data.append('document_id', selectedID)
            $.ajax({
                url: Url,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        loading(-1);
                        flash(value[0], 'error');
                    });
                },
            });

            ajaxSender(
                '/api/panel/v1/user/' + UserId + '/work-experiences?type=scenario',
                'get',
                'get',
                '',
                function (res) {
                    res.data.work_experiences.forEach(function (item) {
                        if (item.id == finalWorkExperienceID) {
                            $("#finalWorkExperienceMedia").html(generateFinalWorkExperienceMedia(item.medias));
                        }
                    });
                });
        }

        function selectTemplate(id) {
            loading(1);
            let Url = '/api/panel/v1/user/' + UserId + '/user-medias';
            let data = new FormData;
            data.append('category', 'work_experience');
            data.append('mediaable_id', finalWorkExperienceID);
            data.append('document_id', id)
            $.ajax({
                url: Url,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    getFinalWorkExperienceData();
                    editFinalWorkExperience(finalWorkExperienceID);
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

        function deleteMediaFinalWorkExp() {
            loading(1);
            let url = "/api/panel/v1/user/" + UserId + "/user-medias/" + finalWorkExperienceMediaId;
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
                    getFinalWorkExperienceData();
                    editFinalWorkExperience(finalWorkExperienceID);
                    $('#final-work-del-media-modal').modal('hide');
                    loading(-1);
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        $('#final-work-del-media-modal').modal('hide');
                        loading(-1);
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function deleteTempFinalWorkExp() {
            loading(1);
            let url = "/api/panel/v1/user/" + UserId + "/work-experiences/" + finalWorkExperienceID + "/templates/" + finalWorkExperienceTempId
            let data = new FormData;
            data.append('_token', '{{ csrf_token() }}');
            $.ajax({
                url: url,
                type: 'delete',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    editFinalWorkExperience(finalWorkExperienceID);
                    $('#final-work-del-temp-modal').modal('hide');
                    loading(-1);
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        $('#final-work-del-temp-modal').modal('hide');
                        loading(-1);
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function openDelMediaFinalWorkExpModal(id) {
            finalWorkExperienceMediaId = id;
            $('#final-work-del-media-modal').modal('show');
        }

        function openDelTempFinalWorkExpModal(id) {
            finalWorkExperienceTempId = id;
            $('#final-work-del-temp-modal').modal('show');
        }

        {{--function MoveToFinalWorkExperience() {--}}
        {{--    loading(1);--}}
        {{--    let url = '/api/panel/v1/user/' + UserId + '/work-experiences/copy-for-scenario';--}}
        {{--    let data = new FormData;--}}
        {{--    data.append('_token', '{{ csrf_token() }}');--}}
        {{--    $.ajax({--}}
        {{--        url: url,--}}
        {{--        type: 'post',--}}
        {{--        data: data,--}}
        {{--        contentType: false,--}}
        {{--        processData: false,--}}
        {{--        success: function (response) {--}}
        {{--            getFinalWorkExperienceData();--}}
        {{--            $('#move-to-work-experience-final').modal('hide');--}}
        {{--            loading(-1);--}}
        {{--            flash('{{__("Successful operation")}}', 'success');--}}
        {{--        },--}}
        {{--        error: function (data) {--}}
        {{--            $.each(data.responseJSON.errors, function (key, value) {--}}
        {{--                $('#move-to-work-experience-final').modal('hide');--}}
        {{--                loading(-1);--}}
        {{--                flash(value[0], 'error');--}}
        {{--            });--}}
        {{--        },--}}
        {{--    });--}}
        {{--}--}}

        function getPrevWorkExp() {
            $('#move-to-work-experience-final').modal('show');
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

        // function archiveWorkExpModal() {
        //     $("#archiveWorkExpModal").modal('show');
        //     $(".archiveWorkExpModalContent").html(loadingGif())
        //     delayToRun(function () {
        //         let url = '/api/panel/v1/user/' + UserId + '/work-experiences-archive?type=list&&user_id=' + UserId;
        //         $.ajax({
        //             url: url,
        //             type: 'get',
        //             data: '',
        //             contentType: false,
        //             processData: false,
        //             success: function (response) {
        //                 $(".archiveWorkExpModalContent").html(response);
        //
        //             },
        //         });
        //     }, 10)
        // }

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
                    $("#form-final-work-experience").addClass('d-none');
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

    </script>
@endpush
