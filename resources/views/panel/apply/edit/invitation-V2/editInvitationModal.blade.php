<div class="modal fade" id="editInvitationModal" role="dialog"
     aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content" id="modal_body">
            <div class="modal-header">
                <span class="loadingModal d-none"><x-spinner-15px color="text-primary"/></span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-4" id="createNewFileNoteModalBody">
                <form action="#" id="editInvitationModalForm">
                    <input name="apply_id" id="apply_id" type="hidden" value="{{ request()->get('apply_id')  }}">
                    <input name="user_id" id="user_id" type="hidden" value="{{ request()->get('user_id')  }}">
                    <input name="visa_id" id="visa_id" type="hidden" value="{{ request()->get('visa_id')  }}">
                    <input name="id" id="id" type="hidden" value="0">
                    @csrf
                    @method('POST')
                    <div class="row">
                        <div class="col-md-4">
                            <x-user-list-by-role-select
                                name="invitation_operator_id"
                                id="invitation_operator_id"
                                title="Invitation operator"
                                selected="{{ old('invitation_operator_id',request()->get('invitation_operator_id','')) }}"
                                :role="\App\Constants\RoleConstant::OPERATORS_ROLES"/>
                        </div>
                        <div class="col-md-8">
                            <x-job-codes-list-select/>
                        </div>
                        <div class="col-md-4">
                            @component('components.form.input',[
                                'name' => 'date_of_Registration_eoi',
                                'label' => 'Date of registration eoi',
                                'class' => 'datepicker',
                                'attributes' => 'data-provide=datepicker ',
                            ])@endcomponent
                        </div>
                        <div class="col-md-4">
                            @component('components.form.input',[
                                'name' => 'score_eoi',
                                'type' => 'number',
                                'label' => 'Score eoi',
                            ])@endcomponent
                        </div>
                        <div class="col-md-4">
                            @component('components.form.select',[
                                'items' => \App\Constants\InvitationsConstant::SubclassKeyValue,
                                 'filter' => false,
                                'itemsKeyValue' => true,
                                'pleasechoose' => true,
                                'name' => 'subclass',
                                'label' => 'Subclass',
                                'onchange' => 'FilterFormBySubClass(this); '
                            ])@endcomponent
                        </div>
                        <div class="col-md-3">
                            <x-a-u-dstates name="state_id" id="state_id" label="State"/>
                        </div>
                        <div class="col-md-3">
                            @component('components.form.input',[
                                'name' => 'first_invitation_date',
                                'label' => 'First invitation date',
                                'class' => 'datepicker',
                                'attributes' => 'data-provide=datepicker ',
                            ])@endcomponent
                        </div>
                        <div class="col-md-3">
                            @component('components.form.input',[
                                'name' => 'first_invitation_deadline',
                                'label' => 'First invitation deadline',
                                'class' => 'datepicker',
                                'attributes' => 'data-provide=datepicker ',
                            ])@endcomponent
                        </div>
                        <div class="col-md-3">
                            @component('components.form.input',[
                                'name' => 'state_application_registration_date',
                                'label' => 'State application registration date',
                                'class' => 'datepicker',
                                'attributes' => 'data-provide=datepicker ',
                            ])@endcomponent
                        </div>

                        <div class="col-md-3">
                            <div class="form-group ">
                                <label class="d-flex justify-content-between">
                                    <span>ددلاین کامنت ایالت</span>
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
                                'items' => \App\Constants\InvitationsConstant::FinalInvitationResultKeyValue,
                                'itemsKeyValue' => true,
                                 'filter' => false,
                                'pleasechoose' => true,
                                'name' => 'final_invitation_result',
                                'label' => 'Final invitation result',
                            ])@endcomponent
                        </div>
                        <div class="col-md-3">
                            @component('components.form.input',[
                                'name' => 'receiving_final_invitation_date',
                                'label' => 'Receiving final invitation date',
                                'class' => 'datepicker',
                                'attributes' => 'data-provide=datepicker ',
                            ])@endcomponent
                        </div>

                        <div class="col-md-3">
                            @component('components.form.select',[
                                'items' => \App\Constants\InvitationsConstant::LodgeStatusOfCaseKeyValue,
                                'itemsKeyValue' => true,
                                 'filter' => false,
                                'pleasechoose' => true,
                                'name' => 'lodge_status_of_case',
                                'label' => 'Lodge status of case',
                            ])@endcomponent
                        </div>
                        <div class="col-md-3">
                            @component('components.form.input',[
                                'name' => 'lodge_date',
                                'label' => 'Lodge date',
                                'class' => 'datepicker',
                                'attributes' => 'data-provide=datepicker ',
                            ])@endcomponent
                        </div>
                        <div class="col-md-3">
                            <div class="form-group ">
                                <label class="d-flex justify-content-between">
                                    <span>ددلاین کامنت اداره مهاجرت</span>
                                    <div class="form-group form-check form-switch" style="    margin-bottom: 0 !important;">
                                        <input type="checkbox" class="form-check-input"
                                               onchange="AppraiserOrganizationCommentDeadlineDateAvailable(this)"
                                               id="appraiser_organization_comment_has_deadline_date" name="appraiser_organization_comment_has_deadline_date">
                                    </div>
                                </label>
                                <div class="position-relative">
                                    <input type="text" class="form-control datepicker" name="appraiser_organization_comment_deadline_date" id="appraiser_organization_comment_deadline_date" data-provide="datepicker">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <x-user-list-by-role-select
                                name="apply_operator_id"
                                id="apply_operator_id"
                                title="Visa operator"
                                selected="{{ old('apply_operator_id',request()->get('apply_operator_id','')) }}"
                                :role="\App\Constants\RoleConstant::OPERATORS_ROLES"/>
                        </div>
                        <div class="col-md-3">
                            @component('components.form.select',[
                                'items' => \App\Constants\InvitationsConstant::VisaResultKeyValue,
                                'itemsKeyValue' => true,
                                 'filter' => false,
                                'pleasechoose' => true,
                                'name' => 'visa_result',
                                'label' => 'Visa result',
                            ])@endcomponent
                        </div>

                        <div class="col-md-3">
                            @component('components.form.input',[
                                'name' => 'visa_result_date',
                                'label' => 'Visa result date',
                                'class' => 'datepicker',
                                'attributes' => 'data-provide=datepicker ',
                            ])@endcomponent
                        </div>
                    </div>
                    <div class="row mt-1 justify-content-start" style="text-align: left;">
                        <div>
                            <button type="button" onclick="SaveInvitation(this);"
                                    class="btn btn-primary btn-block">
                                {{ __("Save and update") }}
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
        let editInvitationModalParent = $('#editInvitationModal');
        let InvitationID = 0;
        let loadingModal = 'loadingModal';
        let editInvitationModalFormMode = 'ADD';
        $('#editInvitationModal').on('shown.bs.modal', function (event) {
            let InvitationID = $(event.relatedTarget).data('id');
            document.getElementById('editInvitationModalForm').reset()
            if (InvitationID > 0) {
                editInvitationModalFormMode = "UPDATE"
                FetchInvitationData(InvitationID);
            } else {
                editInvitationModalParent.find("#id").val('0');
                editInvitationModalParent.find("#invitation_operator_id").val('').change();
                editInvitationModalParent.find("#job_code_id").val('').change();
                editInvitationModalParent.find("#subclass").val('').change();
                editInvitationModalParent.find("#state_id").val('').change();
                editInvitationModalParent.find("#final_invitation_result").val('').change();
                editInvitationModalParent.find("#lodge_status_of_case").val('').change();
                editInvitationModalParent.find("#apply_operator_id").val('').change();
                editInvitationModalParent.find("#visa_result").val('').change();
                $('#appraiser_organization_comment_date').prop('disabled',true);
            }

            function FetchInvitationData(ID) {
                let URL = `{{ url('/') }}/api/panel/v3/invitations/${ID}`;
                openLoading(true, loadingModal);
                ajaxSender(URL, 'get', 'get', '', function (res) {
                    openLoading(false, loadingModal);
                    let data = res.data;
                    editInvitationModalParent.find("#id").val(data?.id);
                    editInvitationModalParent.find("#invitation_operator_id").val(data?.invitation_operator_id).change();
                    editInvitationModalParent.find("#job_code_id").val(data?.job_code_id).change();
                    editInvitationModalParent.find("#date_of_Registration_eoi").val(data?.date_of_Registration_eoi);
                    editInvitationModalParent.find("#score_eoi").val(data?.score_eoi);
                    editInvitationModalParent.find("#subclass").val(data?.subclass).change();
                    editInvitationModalParent.find("#state_id").val(data?.state_id).change();
                    editInvitationModalParent.find("#first_invitation_date").val(data?.first_invitation_date);
                    editInvitationModalParent.find("#first_invitation_deadline").val(data?.first_invitation_deadline);
                    editInvitationModalParent.find("#state_application_registration_date").val(data?.state_application_registration_date);
                    editInvitationModalParent.find("#final_invitation_result").val(data?.final_invitation_result).change();
                    editInvitationModalParent.find("#receiving_final_invitation_date").val(data?.receiving_final_invitation_date);
                    editInvitationModalParent.find("#lodge_status_of_case").val(data?.lodge_status_of_case).change();
                    editInvitationModalParent.find("#lodge_date").val(data?.lodge_date);
                    editInvitationModalParent.find("#apply_operator_id").val(data?.apply_operator_id).change();
                    editInvitationModalParent.find("#visa_result").val(data?.visa_result).change();
                    editInvitationModalParent.find("#visa_result_date").val(data?.visa_result_date);

                    editInvitationModalParent.find("#appraiser_organization_comment_date").val(data?.appraiser_organization_comment_date);
                    if(data.appraiser_organization_has_comment == 1){
                        editInvitationModalParent.find("#appraiser_organization_has_comment").prop("checked",true);
                        $('#appraiser_organization_comment_date').prop('disabled',false)
                    }else{
                        editInvitationModalParent.find("#appraiser_organization_has_comment").prop("checked",false);
                        $('#appraiser_organization_comment_date').prop('disabled',true)
                    }

                    editInvitationModalParent.find("#appraiser_organization_comment_deadline_date").val(data?.appraiser_organization_comment_deadline_date);
                    if(data.appraiser_organization_comment_has_deadline_date == 1){
                        editInvitationModalParent.find("#appraiser_organization_comment_has_deadline_date").prop("checked",true);
                        $('#appraiser_organization_comment_deadline_date').prop('disabled',false)
                    }else{
                        editInvitationModalParent.find("#appraiser_organization_comment_has_deadline_date").prop("checked",false);
                        $('#appraiser_organization_comment_deadline_date').prop('disabled',true)
                    }
                });
                reloadSelect2();
            }
        });


        function SaveInvitation(object) {
            openLoading(true, loadingModal);
            let data = new FormData;
            let URL = ``;

            if (editInvitationModalParent.find('input#id').val() > 0) {
                URL = `{{url('/')}}/api/panel/v3/invitations/${editInvitationModalParent.find('input#id').val()}`;
                data.append("_method", 'PATCH');
                data.append("id", editInvitationModalParent.find('input#id').val());
            } else {
                URL = `{{url('/')}}/api/panel/v3/invitations`;
                data.append("_method", 'POST');
            }

            data.append('_token', '{{ csrf_token() }}');
            data.append("apply_id", editInvitationModalParent.find("input#apply_id").val());
            data.append("user_id", editInvitationModalParent.find("input#user_id").val());
            data.append("visa_id", editInvitationModalParent.find("input#visa_id").val());
            data.append("invitation_operator_id", editInvitationModalParent.find("select#invitation_operator_id").val());
            data.append("job_code_id", editInvitationModalParent.find("select#job_code_id").val());
            data.append("date_of_Registration_eoi", editInvitationModalParent.find("input#date_of_Registration_eoi").val());
            data.append("score_eoi", editInvitationModalParent.find("input#score_eoi").val());
            data.append("subclass", editInvitationModalParent.find("select#subclass").val());
            data.append("state_id",
                editInvitationModalParent.find("select#state_id").val() != null
                    ? editInvitationModalParent.find("select#state_id").val()
                    : '' );
            data.append("first_invitation_date", editInvitationModalParent.find("input#first_invitation_date").val());
            data.append("first_invitation_deadline", editInvitationModalParent.find("input#first_invitation_deadline").val());
            data.append("state_application_registration_date", editInvitationModalParent.find("input#state_application_registration_date").val());
            data.append("final_invitation_result", editInvitationModalParent.find("select#final_invitation_result").val());
            data.append("receiving_final_invitation_date", editInvitationModalParent.find("input#receiving_final_invitation_date").val());
            data.append("lodge_status_of_case", editInvitationModalParent.find("select#lodge_status_of_case").val());
            data.append("lodge_date", editInvitationModalParent.find("input#lodge_date").val());
            data.append("apply_operator_id", editInvitationModalParent.find("select#apply_operator_id").val());
            data.append("visa_result", editInvitationModalParent.find("select#visa_result").val());
            data.append("visa_result_date", editInvitationModalParent.find("input#visa_result_date").val());

            if(editInvitationModalParent.find("input#appraiser_organization_has_comment").is(":checked")){
                data.append("appraiser_organization_has_comment", 1);
                data.append("appraiser_organization_comment_date", editInvitationModalParent.find("input#appraiser_organization_comment_date").val());
            }else{
                data.append("appraiser_organization_has_comment", 0);
            }

            if(editInvitationModalParent.find("input#appraiser_organization_comment_has_deadline_date").is(":checked")){
                data.append("appraiser_organization_comment_has_deadline_date", 1);
                data.append("appraiser_organization_comment_deadline_date", editInvitationModalParent.find("input#appraiser_organization_comment_deadline_date").val());
            }else{
                data.append("appraiser_organization_comment_has_deadline_date", 0);
            }

            $.ajax({
                url: URL,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    GetInvitationsList();
                    $("#editInvitationModal").modal('hide');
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

        function AppraiserOrganizationCommentDeadlineDateAvailable(object){
            if($(object).is(':checked')){
                $('#appraiser_organization_comment_deadline_date').prop('disabled',false)
            }else{
                $('#appraiser_organization_comment_deadline_date').val('')
                $('#appraiser_organization_comment_deadline_date').prop('disabled',true)
            }
        }

        function FilterFormBySubClass(object){
            let subclass = $(object).val();
            if(subclass == '189'){
                editInvitationModalParent.find("select#state_id").val('').change().prop("disabled",true);
                editInvitationModalParent.find("input#first_invitation_date").val('').prop("disabled",true);
                editInvitationModalParent.find("input#first_invitation_deadline").val('').prop("disabled",true);
                editInvitationModalParent.find("input#state_application_registration_date").val('').prop("disabled",true);
            }else{
                editInvitationModalParent.find("select#state_id").val('').change().prop("disabled",false);
                editInvitationModalParent.find("input#first_invitation_date").val('').prop("disabled",false);
                editInvitationModalParent.find("input#first_invitation_deadline").val('').prop("disabled",false);
                editInvitationModalParent.find("input#state_application_registration_date").val('').prop("disabled",false);
            }
        }

    </script>
@endpush
