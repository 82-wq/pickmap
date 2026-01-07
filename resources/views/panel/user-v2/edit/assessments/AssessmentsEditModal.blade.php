<div class="modal fade"
     id="AssessmentsEditModal"
     tabindex="-1"
     role="dialog"
     aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered"
         role="document">
        <div class="modal-content"
             id="AssessmentsEditModalBody">
            <div class="modal-header ">
                <span class="loadingModal d-none"><x-spinner-15px color="text-primary"/></span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" method="post"  id="AssessmentsEditModalForm">
                    <input type="hidden" name="id" id="id" value="0">
                    <div class="row form_location_information">
                        <div class="col-12 col-sm-3">
                            @component('components.form.input',[
                                 'name' => 'course_code',
                                 'label' => 'Course Code',
                             ])@endcomponent
                        </div>
                        <div class="col-12 col-sm-3">
                            @component('components.form.input',[
                                'name' => 'assessment_organization',
                                'label' => 'Assessment Organization',
                            ])@endcomponent
                        </div>
                        <div class="col-12 col-sm-3">
                            @component('components.form.input',[
                                'name' => 'assessment_date',
                                'label' => 'Date Received',
                                'class' => 'datepicker',
                                'attributes' => 'data-provide=datepicker dir=ltr'
                            ])@endcomponent
                        </div>
                    </div>
                    <div class="col-12 modal-media">
                        <div class="d-flex mb-2 justify-content-between">
                            <div class="d-flex align-items-center fs-5">
                                {{__("Attached files")}}
                            </div>
                            <div class="dropdown">
                                <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown"
                                        aria-haspopup="true" aria-expanded="false">+ {{__("Add document")}}</button>
                                <div class="dropdown-menu dropdown-menu-end"
                                     style="min-width: 200px;" id="assessment-doc"
                                     onclick="event.stopPropagation()"
                                     aria-labelledby="prev-action-doc">
                                </div>
                            </div>
                        </div>
                        <div class="border border-light rounded-3 p-1" id="mediaContentAssessment"></div>
                    </div>
                    <div class="row px-0 mx-0">
                        <div class="col-12 d-flex align-items-end flex-wrap justify-content-end gap-2">
                            <div class="d-inline-block pb-1 pt-3">
                                <button type="button"
                                        onclick="saveAssessmentsForm(this)"
                                        class="btn btn-primary waves-effect waves-light text-nowrap">{{__('Save changes')}}</button>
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

        let AssessmentsEditModalParent = $('#AssessmentsEditModal');
        let AssessmentsID = 0;
        let loadingModal = 'loadingModal';
        let AssessmentsEditModalFormMode = 'ADD';
        $('#AssessmentsEditModal').on('shown.bs.modal', function (event) {
            let AssessmentsID = $(event.relatedTarget).data('id');
            resetFormById('AssessmentsEditModalForm');
            if (AssessmentsID != 0) {
                AssessmentsEditModalParent.find(".modal-media").removeClass('d-none');
                AssessmentsEditModalFormMode = "UPDATE";
                FetchData(AssessmentsID);
            }else{
                AssessmentsEditModalParent.find(".modal-media").addClass('d-none');
                AssessmentsEditModalFormMode = "ADD";
            }
            function FetchData(id){
                openLoading(true, loadingModal);
                let Url = '/api/panel/v1/user/' + UserId + '/assessments/';
                ajaxSender(Url, 'get', 'get', '', function (res) {
                    let data = res.data.filter(item => item.id == id)[0];
                    AssessmentsEditModalParent.find('#id').val(data.id);
                    AssessmentsEditModalParent.find('#course_code').val(data.course_code);
                    AssessmentsEditModalParent.find('#assessment_organization').val(data.assessment_organization);
                    AssessmentsEditModalParent.find('#assessment_date').val(data.assessment_date);
                    openLoading(false, loadingModal);
                })
            }
        });

        function saveAssessmentsForm() {
            openLoading(true, loadingModal);
            let parent = $("#AssessmentsEditModalForm");
            let id = parent.find('input[name="id"]').val();
            let Url = ''
            let method = 'POST';
            let data = new FormData;
            if (AssessmentsEditModalFormMode == "UPDATE") {
                Url = '/api/panel/v1/user/' + UserId + '/assessments/' + id; // for create
                method = 'PATCH'
                data.append("id", id);
            } else {
                Url = '/api/panel/v1/user/' + UserId + '/assessments'; // for create
                method = 'POST'
            }

            data.append("user_id", UserId);
            data.append("course_code", parent.find('#course_code').val());
            data.append("assessment_date", parent.find('#assessment_date').val());
            data.append("assessment_organization", parent.find('#assessment_organization').val());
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
                    GetAssessmentsData();
                    $("#AssessmentsEditModal").modal('hide');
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
