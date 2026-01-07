<div class="modal fade"
     id="AssessmentsMadeEditModal"
     tabindex="-1"
     role="dialog"
     aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered"
         role="document">
        <div class="modal-content"
             id="gapForModalBody">
            <div class="modal-header ">
                <span class="loadingModal d-none"><x-spinner-15px color="text-primary"/></span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" method="post"  id="AssessmentsMadeEditModalForm">
                    <input type="hidden" name="id" id="id" value="0">
                    <div class="col-12 ">
                        <div class="row">
                            <div class="col-12 col-lg-6">
                                @component('components.form.select',[
                                    'items' => \App\Constants\AssessmentMadeConstant::AdmissionResult,
                                    'placeholder' => "Please choose",
                                    'name' => 'assessment_result',
                                    'label'=>'Assessment result',
                                    'required'=>'required'
                                ])@endcomponent
                            </div>

                            <div class="col-12 col-lg-6">
                                @component('components.form.input',[
                                    'name' => 'date_received',
                                    'label'=>'Date received',
                                    'type' => 'date',
                                    'required'=>'required',
                                ])@endcomponent
                            </div>
                            <div class="col-12 col-lg-12">
                                @component('components.form.input',[
                                    'name' => 'final_course_code',
                                    'label'=>'Final course code',
                                    'class' => ' justNumber inputNumberEn ',
                                    'required'=>'required',
                                    'type'=>'number',
                                    'attributes' => 'oninput=onlyNumberKey(this); '
                                ])@endcomponent
                            </div>
                            <div class="col-12 col-lg-12">
                                @component('components.form.textarea',[
                                    'name' => 'description',
                                    'label'=>'Description',
                                    'rows' => 4
                                ])@endcomponent
                            </div>


                            <div class="col-12 d-flex align-items-end flex-wrap justify-content-end gap-2">
                                <div class="d-inline-block pb-1 pt-3">
                                    <button type="button" onclick="saveAssessmentMadeForm()"
                                            class="btn btn-primary waves-effect waves-light text-nowrap">{{__('Save changes')}}</button>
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

        let AssessmentsMadeEditModalParent = $('#AssessmentsMadeEditModal');
        let AssessmentsMadeID = 0;
        let loadingModal = 'loadingModal';
        let AssessmentsMadeFormMode = 'ADD';
        $('#AssessmentsMadeEditModal').on('show.bs.modal', function (event) {
            let AssessmentsMadeID = $(event.relatedTarget).data('id');
            resetFormById('AssessmentsMadeEditModalForm');
            if (AssessmentsMadeID != 0) {
                AssessmentsMadeFormMode = "UPDATE";
                FetchData(AssessmentsMadeID);
            }else{
                AssessmentsMadeFormMode = "ADD";
            }
            function FetchData(id){
                openLoading(true, loadingModal);
                let Url = '/api/panel/v1/user/' + UserId + '/assessments-made/' + id;
                let parent = AssessmentsMadeEditModalParent.find("#AssessmentsMadeEditModalForm");
                ajaxSender(Url, 'get', 'get', '', function (res) {
                    parent.find('#assessment_result').val(res.data.assessment_result).change();
                    parent.find('#final_course_code').val(res.data.final_course_code);
                    parent.find('#date_received').val(res.data.date_received);
                    parent.find('#description').val(res.data.description);
                    parent.find('#id').val(res.data.id);
                    openLoading(false, loadingModal);
                })
            }
        });

        function saveAssessmentMadeForm() {
            openLoading(true, loadingModal);
            let parent = $("#AssessmentsMadeEditModalForm");
            let id = parent.find('input[name="id"]').val();
            let Url = ''
            let method = 'POST';
            let data = new FormData;
            if (AssessmentsMadeFormMode == "UPDATE") {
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
                    GetAssessmentsMade();
                    $("#AssessmentsMadeEditModal").modal('hide');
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
