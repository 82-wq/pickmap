<div class="modal fade"
     id="AssessmentsModal"
     tabindex="-1"
     role="dialog"
     aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered"
         role="document">
        <div class="modal-content"
             id="AssessmentsModalBody">
            <div class="modal-header bg-light">
                <h5 class="modal-title">{{__("AssessmentsModal")}}</h5>
            </div>
            <div class="modal-body">
                <form action="#"
                      method="post"
                      enctype="multipart/form-data">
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
