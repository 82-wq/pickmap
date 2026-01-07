<div class="modal fade" id="editApplyAssessmentModal" role="dialog"
     aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content" id="modal_body">
            <div class="modal-header">
                <span class="loadingModal d-none"><x-spinner-15px color="text-primary"/></span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-4" id="editApplyAssessmentModalBody">
                <form action="#" id="editApplyAssessmentModalForm">
                    <input name="apply_id" id="apply_id" type="hidden" value="{{ request()->get('apply_id')  }}">
                    <input name="user_id" id="user_id" type="hidden" value="{{ request()->get('user_id')  }}">
                    <input name="visa_id" id="visa_id" type="hidden" value="{{ request()->get('visa_id')  }}">
                    <input name="id" id="id" type="hidden" value="0">
                    @csrf
                    @method('POST')
                    <div class="row">
                        <div class="col-md-4">
                            <x-apprasser-organization-select />
                        </div>
                        <div class="col-md-4">
                            <x-job-codes-list-select/>
                        </div>
                        <div class="col-md-4">
                            <x-user-list-by-role-select
                                name="apply_assessment_operator_id"
                                id="apply_assessment_operator_id"
                                required="true"
                                title="Apply assessment operator"
                                selected="{{ \App\Models\Apply::query()->where(['id'=>request()->get('apply_id')])->value('operator_id') }}"
                                :role="\App\Constants\RoleConstant::OPERATORS_ROLES"/>
                        </div>
                        <div class="col-md-3">
                            <x-user-list-by-role-select
                                name="submit_assessment_operator_id"
                                id="submit_assessment_operator_id"
                                title="Submit assessment operator"
                                selected="{{ old('submit_assessment_operator_id',request()->get('submit_assessment_operator_id','')) }}"
                                :role="\App\Constants\RoleConstant::OPERATORS_ROLES"/>
                        </div>


                        <div class="col-md-3">
                            @component('components.form.input',[
                                'name' => 'assessment_submit_date',
                                'label' => 'Assessment submit date',
                                'class' => 'datepicker',
                                'attributes' => 'data-provide=datepicker ',
                            ])@endcomponent
                        </div>
                        <div class="col-md-3">
                            @component('components.form.input',[
                                'name' => 'complete_document_date',
                                'label' => 'Date of completion of documents',
                                'class' => 'datepicker',
                                'attributes' => 'data-provide=datepicker ',
                            ])@endcomponent
                        </div>
                        <div class="col-md-3">
                            @component('components.form.input',[
                                'name' => 'reference_number',
                                'label' => 'Reference number',
                            ])@endcomponent
                        </div>
                        <div class="col-md-3">
                            @component('components.form.select',[
                                'items' => \App\Constants\ApplyAssessmentConstant::AssessmentScoreKeyValue,
                                'itemsKeyValue' => true,
                                'name' => 'assessment_score',
                                'label' => 'Assessment score',
                            ])@endcomponent
                        </div>


                        <div class="col-md-6">
                            <div  class="d-flex justify-content-between">
                                <label for="">
                                    {{ __("The privilege of studying in Australia") }}
                                </label>

                                <label class="d-flex justify-content-end gap-2" for="study_by_research">
                                    <span>تحصیل By Research</span>
                                    <div class="form-group form-check form-switch" style="    margin-bottom: 0 !important;">
                                        <input type="checkbox" class="form-check-input" id="study_by_research" name="study_by_research">
                                    </div>
                                </label>
                            </div>

                            @component('components.form.select',[
                                'items' => \App\Constants\ApplyAssessmentConstant::score_study_in_aus_key_value,
                                'itemsKeyValue' => true,
                                'name' => 'score_study_in_aus',
                            ])@endcomponent

                        </div>


                        <div class="col-md-3">
                            <div class="form-group ">
                                <label class="d-flex justify-content-between">
                                    <span>ددلاین کامنت سازمان ارزیاب</span>
                                    <div class="form-group form-check form-switch" style="    margin-bottom: 0 !important;">
                                        <input type="checkbox" class="form-check-input"
                                               onchange="AppraiserOrganizationCommentDateAvailable(this)"
                                               id="appraiser_organization_has_comment" name="appraiser_organization_has_comment">
                                    </div>
                                </label>
                                <div class="position-relative">
                                    <input type="text" class="form-control datepicker" name="appraiser_organization_comment_date" id="appraiser_organization_comment_date" data-provide="datepicker">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            @component('components.form.select',[
                                'items' => \App\Constants\ApplyAssessmentConstant::AssessmentResultKeyValue,
                                'itemsKeyValue' => true,
                                'name' => 'assessment_result',
                                'label' => 'Assessment result',
                            ])@endcomponent
                        </div>
                        <div class="col-md-6 reason_of_negative_section d-none">
                            @component('components.form.select',[
                                'items' => \App\Constants\ApplyAssessmentConstant::reason_of_negative_KEY_value,
                                'itemsKeyValue' => true,
                                'pleasechoose' => true,
                                'name' => 'reason_of_negative',
                                'label' => 'Reason of negative',
                            ])@endcomponent
                        </div>
                        <div class="col-md-3">
                            @component('components.form.input',[
                                'name' => 'assessment_result_date',
                                'label' => 'Assessment result date',
                                 'class' => 'datepicker',
                                'attributes' => 'data-provide=datepicker ',
                            ])@endcomponent
                        </div>

                    </div>
                    <div class="row mt-1 justify-content-start" style="text-align: left;">
                        <div>
                            <button type="button" onclick="SaveApplyAssessment(this);"
                                    class="btn btn-primary btn-block">
                                {{ __("Save and update") }}
                                <span class="loadingModal d-none"><x-spinner-15px color="text-white"/></span>
                            </button>
                        </div>

                    </div>
                    <div class="assessmentWorkExperienceScores-section" id="assessmentWorkExperienceScores-section">
                        <h3 for="">
                            <i class="fas fa-list-ol ms-1 "></i>
                            {{ __("Assessment work history score") }}
                        </h3>
                        <hr>
                        <div class="ApplyAssessmentWorkExperienceScores-list" id="ApplyAssessmentWorkExperienceScores-list"></div>
                        <div class="row mt-3 mb-2" id="ApplyAssessmentWorkExperienceScores-add">
                            <div class="col-md-10">
                                <div class="w-100 d-flex gap-3 justify-content-between align-items-center">
                                    <div class="row">
                                        <div class="col-md-3">
                                            @component('components.form.input',[
                                                'name' => 'job_line',
                                                'label' => 'job line',
                                                'styleFormGroup' => 'margin-bottom:0px!important; '
                                            ])@endcomponent
                                        </div>
                                        <div class="col-md-3">
                                            @component('components.form.input',[
                                                'name' => 'start_work_experience_date',
                                                'label' => 'Start date of employment history',
                                                'styleFormGroup' => 'margin-bottom:0px!important; ',
                                                'class' => 'datepicker',
                                'attributes' => 'data-provide=datepicker ',
                                            ])@endcomponent
                                        </div>
                                        <div class="col-md-3">
                                            @component('components.form.input',[
                                                'name' => 'end_work_experience_date',
                                                'label' => 'End date of employment history',
                                                'styleFormGroup' => 'margin-bottom:0px!important; ',
                                                'class' => 'datepicker',
                                'attributes' => 'data-provide=datepicker ',
                                            ])@endcomponent
                                        </div>
                                        <div class="col-md-3">
                                            @component('components.form.select',[
                                                'items' => \App\Constants\ApplyAssessmentConstant::AssessmentWorkExperienceScoreCountryKey,
                                                'name' => 'country',
                                                'pleasechoose' => true,
                                                'label' => 'Country',
                                                'styleFormGroup' => 'margin-bottom:0px!important; '
                                            ])@endcomponent
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <label for="" class="d-block" style="margin-bottom: 28px !important;"></label>
                                <a href="javascript:void(0)"
                                   data-apply-assessment-id="0"
                                   id="saveApplyAssessmentWorkExperienceScoresBTN"
                                   class="btn btn-soft-primary saveApplyAssessmentWorkExperienceScoresBTN" onclick="saveApplyAssessmentWorkExperienceScores(this)">
                                    ذخیره و افزودن
                                </a>
                                <span class="loadingModal d-none"><x-spinner-15px color="text-primary"/></span>
                            </div>
                        </div>
                        <hr>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>


@push('js')
    <script>
        let editApplyAssessmentModalParent = $('#editApplyAssessmentModal');
        let ApplyAssessmentID = 0;
        let loadingModal = 'loadingModal';
        let editApplyAssessmentModalFormMode = 'ADD';
        $('#editApplyAssessmentModal').on('shown.bs.modal', function (event) {
            ApplyAssessmentID = $(event.relatedTarget).data('id');
            document.getElementById('editApplyAssessmentModalForm').reset()
            editApplyAssessmentModalParent.find("#ApplyAssessmentWorkExperienceScores-list").html('');
            $("select#reason_of_negative").val('');
            if (ApplyAssessmentID > 0) {
                editApplyAssessmentModalFormMode = "UPDATE"
                editApplyAssessmentModalParent.find("#assessmentWorkExperienceScores-section").removeClass("d-none");
                FetchApplyAssessmentData();
            } else {
                editApplyAssessmentModalFormMode = 'ADD';
                editApplyAssessmentModalParent.find("#id").val(0);
                editApplyAssessmentModalParent.find("#apply_assessment_operator_id").val('').change();
                editApplyAssessmentModalParent.find("#job_code_id").val('').change();
                editApplyAssessmentModalParent.find("#submit_assessment_operator_id").val('').change();
                editApplyAssessmentModalParent.find("#appraiser_organization_id").val('').change();
                editApplyAssessmentModalParent.find("#assessment_result").val('').change();
                editApplyAssessmentModalParent.find("#assessment_score").val('').change();
                editApplyAssessmentModalParent.find("#score_study_in_aus").val('').change();
                $('#appraiser_organization_comment_date').prop('disabled',true);
                editApplyAssessmentModalParent.find("#assessmentWorkExperienceScores-section").addClass("d-none");

            }


        });


        $("select#assessment_result").on("change",function (e){
            let val = $("select#assessment_result").val();
            if(val == 'negative'){
                $(".reason_of_negative_section").removeClass('d-none');
            }else{
                $(".reason_of_negative_section").addClass('d-none');
                $("select#reason_of_negative").val('');
            }
        });
        function FetchApplyAssessmentData() {
            let URL = `{{ url('/') }}/api/panel/v3/apply-assessment/${ApplyAssessmentID}`;
            openLoading(true, loadingModal);
            ajaxSender(URL, 'get', 'get', '', function (res) {
                openLoading(false, loadingModal);
                let data = res.data;
                editApplyAssessmentModalParent.find("#id").val(data?.id);
                editApplyAssessmentModalParent.find("#saveApplyAssessmentWorkExperienceScoresBTN").attr('data-apply-assessment-id',data?.id);
                editApplyAssessmentModalParent.find("#apply_assessment_operator_id").val(data?.apply_assessment_operator_id).change();
                editApplyAssessmentModalParent.find("#job_code_id").val(data?.job_code_id).change();
                editApplyAssessmentModalParent.find("#submit_assessment_operator_id").val(data?.submit_assessment_operator_id).change();
                editApplyAssessmentModalParent.find("#appraiser_organization_id").val(data?.appraiser_organization_id).change();
                editApplyAssessmentModalParent.find("#assessment_submit_date").val(data?.assessment_submit_date);
                editApplyAssessmentModalParent.find("#complete_document_date").val(data?.complete_document_date);
                editApplyAssessmentModalParent.find("#reference_number").val(data?.reference_number);
                editApplyAssessmentModalParent.find("#appraiser_organization_comment_date").val(data?.appraiser_organization_comment_date);
                editApplyAssessmentModalParent.find("#score_study_in_aus").val(data?.score_study_in_aus).change();
                if(data.study_by_research == 1){
                    editApplyAssessmentModalParent.find("#study_by_research").prop("checked",true);
                }else{
                    editApplyAssessmentModalParent.find("#study_by_research").prop("checked",false);

                }
                if(data.appraiser_organization_has_comment == 1){
                    editApplyAssessmentModalParent.find("#appraiser_organization_has_comment").prop("checked",true);
                    $('#appraiser_organization_comment_date').prop('disabled',false)
                }else{
                    editApplyAssessmentModalParent.find("#appraiser_organization_has_comment").prop("checked",false);
                    $('#appraiser_organization_comment_date').prop('disabled',true)
                }
                editApplyAssessmentModalParent.find("#assessment_result").val(data?.assessment_result).change();
                if(data?.assessment_result && data?.assessment_result == 'negative'){
                    editApplyAssessmentModalParent.find(".reason_of_negative_section").removeClass('d-none');
                }else{
                    editApplyAssessmentModalParent.find(".reason_of_negative_section").addClass('d-none');
                }
                editApplyAssessmentModalParent.find("select#reason_of_negative").val(data?.reason_of_negative).change();

                editApplyAssessmentModalParent.find("#assessment_result_date").val(data?.assessment_result_date);
                editApplyAssessmentModalParent.find("#assessment_score").val(data?.assessment_score).change();
                editApplyAssessmentModalParent.find('#ApplyAssessmentWorkExperienceScores-list').html(generateApplyAssessmentWorkExprienceScoreList(data.apply_assessment_work_experience_scores));
            })

            function generateApplyAssessmentWorkExprienceScoreList(data){
                if (data.length == 0) return '';
                let row = ``;
                data.map((item) => row += generateRow(item));
                return row;

                function generateRow(data) {
                    return `<div class="row mb-2" id="ApplyAssessmentWorkExperienceScores-${data.id}">
                                        <div class="col-md-10">
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <div>
                                                        <label for="job_line">{{ __("job line") }}</label>
                                                        <input type="text" class="form-control" id="job_line" name="job_line" value="${data.job_line}">
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div>
                                                        <label for="job_line">{{ __("Start date of employment history") }}</label>
                                                        <input type="text" class="form-control datepicker" id="start_work_experience_date"
                                                        data-provide="datepicker"
                                                        name="start_work_experience_date" value="${data.start_work_experience_date}">
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div>
                                                        <label for="job_line">{{ __("End date of employment history") }}</label>
                                                        <input type="text" class="form-control datepicker" id="end_work_experience_date"
                                                         data-provide="datepicker"
                                                         name="end_work_experience_date" value="${data.end_work_experience_date}">
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div>
                                                        <label for="job_line">{{ __("Country") }}</label>
                                                        <select name="country" id="country-${data.id}" class="form-control">
                                                            <option value="Australia" ${ data?.country == 'Australia' ? 'selected' : ''}>Australia</option>
                                                            <option value="Overseas" ${ data?.country == 'Overseas' ? 'selected' : ''}>Overseas</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <label for="" class="d-block" style="    margin-bottom: 28px !important;"></label>
                                            <a href="javascript:void(0)" onclick="DeleteApplyAssessmentWorkExperienceScores(this)" data-id="${data.id}" class="btn btn-soft-danger"><i class="fa fa-trash-alt"></i></a>
                                            <a href="javascript:void(0)" onclick="UpdateApplyAssessmentWorkExperienceScores(this)"  data-id="${data.id}" class="btn btn-soft-primary"><i
                                                    class="fas fa-redo"></i></a>
                                        </div>
                                    </div>`;
                }
            }
        }

        function SaveApplyAssessment(object) {
            openLoading(true, loadingModal);
            let data = new FormData;
            let URL = ``;

            if (editApplyAssessmentModalFormMode == "UPDATE") {
                URL = `{{url('/')}}/api/panel/v3/apply-assessment/${editApplyAssessmentModalParent.find('input#id').val()}`;
                data.append("_method", 'PATCH');
                data.append("id", editApplyAssessmentModalParent.find('input#id').val());
            } else {
                URL = `{{url('/')}}/api/panel/v3/apply-assessment`;
                data.append("_method", 'POST');
            }
            data.append('_token', '{{ csrf_token() }}');
            data.append("apply_id", editApplyAssessmentModalParent.find("input#apply_id").val());
            data.append("user_id", editApplyAssessmentModalParent.find("input#user_id").val());
            data.append("visa_id", editApplyAssessmentModalParent.find("input#visa_id").val());
            data.append("apply_assessment_operator_id", editApplyAssessmentModalParent.find("select#apply_assessment_operator_id").val());
            data.append("job_code_id", editApplyAssessmentModalParent.find("select#job_code_id").val());
            data.append("reason_of_negative", editApplyAssessmentModalParent.find("select#reason_of_negative").val());
            data.append("submit_assessment_operator_id", editApplyAssessmentModalParent.find("select#submit_assessment_operator_id").val());
            data.append("appraiser_organization_id", editApplyAssessmentModalParent.find("select#appraiser_organization_id").val());
            data.append("assessment_submit_date", editApplyAssessmentModalParent.find("input#assessment_submit_date").val());
            data.append("complete_document_date", editApplyAssessmentModalParent.find("input#complete_document_date").val());
            data.append("reference_number", editApplyAssessmentModalParent.find("input#reference_number").val());
            data.append("score_study_in_aus", editApplyAssessmentModalParent.find("select#score_study_in_aus").val());

            if(editApplyAssessmentModalParent.find("input#study_by_research").is(":checked")){
                data.append("study_by_research", 1);
            }else{
                data.append("study_by_research", 0);
            }

            if(editApplyAssessmentModalParent.find("input#appraiser_organization_has_comment").is(":checked")){
                data.append("appraiser_organization_has_comment", 1);
                data.append("appraiser_organization_comment_date", editApplyAssessmentModalParent.find("input#appraiser_organization_comment_date").val());
            }else{
                data.append("appraiser_organization_has_comment", 0);
            }
            data.append("assessment_result",
                editApplyAssessmentModalParent.find("select#assessment_result").val() != null
                    ? editApplyAssessmentModalParent.find("select#assessment_result").val() : '' );
            data.append("assessment_result_date", editApplyAssessmentModalParent.find("input#assessment_result_date").val());
            data.append("assessment_score",
                editApplyAssessmentModalParent.find("select#assessment_score").val() != null
                    ? editApplyAssessmentModalParent.find("select#assessment_score").val() : '');
            $.ajax({
                url: URL,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    GetApplyAssessmentList();
                    $("#editApplyAssessmentModal").modal('hide');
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


        function AppraiserOrganizationCommentDateAvailable(object){
            if($(object).is(':checked')){
                $('#appraiser_organization_comment_date').prop('disabled',false)
            }else{
                $('#appraiser_organization_comment_date').val('')
                $('#appraiser_organization_comment_date').prop('disabled',true)
            }
        }


        function saveApplyAssessmentWorkExperienceScores(object){
            openLoading(true, loadingModal);
            let parent = $("#ApplyAssessmentWorkExperienceScores-add");
            let data = new FormData;
            let URL = `{{ url('/') }}/api/panel/v3/apply-assessment-workexp-score`;
            data.append('_token', '{{ csrf_token() }}');
            data.append("apply_assessment_id", ApplyAssessmentID);
            data.append("job_line", parent.find("input#job_line").val());
            data.append("start_work_experience_date", parent.find("input#start_work_experience_date").val());
            data.append("end_work_experience_date", parent.find("input#end_work_experience_date").val());
            data.append("country", parent.find("select#country").val());
            $.ajax({
                url: URL,
                type: 'post',
                _method: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    FetchApplyAssessmentData();
                    openLoading(false, loadingModal);
                    ApplyAssessmentWorkExperienceReset();
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        openLoading(false, loadingModal);
                        ApplyAssessmentWorkExperienceReset();
                        flash(value[0], 'error');
                    });
                },
            });
            function ApplyAssessmentWorkExperienceReset(){
                let parent = $("#ApplyAssessmentWorkExperienceScores-add");
                parent.find("input#job_line").val('');
                parent.find("input#start_work_experience_date").val('');
                parent.find("input#end_work_experience_date").val('');
                parent.find("input#country").val('').change();
            }
        }

        function UpdateApplyAssessmentWorkExperienceScores(object){
            openLoading(true, loadingModal);
            let id = $(object).attr("data-id");
            let parent = $(`#ApplyAssessmentWorkExperienceScores-${id}`);
            let data = new FormData;
            let URL = `{{ url('/') }}/api/panel/v3/apply-assessment-workexp-score/${id}`;
            data.append('_token', '{{ csrf_token() }}');
            data.append('_method', 'PUT');
            data.append("id", id);
            data.append("apply_assessment_id", ApplyAssessmentID);
            data.append("job_line", parent.find("input#job_line").val());
            data.append("start_work_experience_date", parent.find("input#start_work_experience_date").val());
            data.append("end_work_experience_date", parent.find("input#end_work_experience_date").val());
            data.append("country", parent.find(`select#country-${id}`).val());
            $.ajax({
                url: URL,
                type: 'post',
                _method: 'patch',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    FetchApplyAssessmentData();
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

        function DeleteApplyAssessmentWorkExperienceScores(object){
            let id = $(object).attr('data-id');
            let URL = `{{ url('/') }}/api/panel/v3/apply-assessment-workexp-score/${id}`;
            let parentTag= $(`#ApplyAssessmentWorkExperienceScores-${id}`);
            $.confirm({
                title: '{{ __("Delete this item?") }}', content: '', buttons: {
                    confirm: {
                        btnClass: 'btn-danger', action: function () {
                            ajaxSender(URL, 'post', 'delete', null, function (response) {
                                flash(response.message, 'success');
                                $(parentTag).remove();
                                FetchApplyAssessmentData()
                            });
                        }
                    }, cancel: function () {
                    },
                }
            });
        }
    </script>
@endpush
