<div class="modal fade"
     id="AssessmentsMadeModal"
     tabindex="-1"
     role="dialog"
     aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered"
         role="document">
        <div class="modal-content"
             id="gapForModalBody">
            <div class="modal-header bg-light">
                <h5 class="modal-title">{{__("Add which one")}}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" method="post"  id="AssessmentsMadeModalForm">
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


