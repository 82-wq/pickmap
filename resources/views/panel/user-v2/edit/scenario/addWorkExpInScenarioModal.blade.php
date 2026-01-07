<div class="modal fade"
     id="addWorkExpInScenarioModal"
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
                <form action="#" method="post">
                    <div class="col-12 form_location_information" id="addGapInScenarioModalForm">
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
                                           'name' => 'title',
                                           'label'=>'Job title',
                                           'required'=>'required'
                                       ])@endcomponent
                            </div>
                            <div class="col-12 col-lg-4">
                                @component('components.form.input',[
                                    'name' => 'name',
                                    'label'=>'The name of the place of activity',
                                    'required'=>'required'
                                ])@endcomponent
                            </div>
                            <div class="col-12 col-lg-4">
                                @component('components.form.select',[
                                    'items' => [''=>'Choose item','full_time'=>'Full time','part_time'=>'Part-time'],
                                    'itemsKeyValue' => true,
                                    'name' => 'type',
                                    'label'=>'Type of Activity',
                                ])@endcomponent
                            </div>
                            <div class="col-12 col-lg-4">
                                @component('components.form.select',[
                                    'name' => 'used_for',
                                    'label'=>'Use direction',
                                    'multiple'=> true,
                                    'required'=>'required'
                                ])@endcomponent
                            </div>
                            <div class="col-12 col-lg-4">
                                @component('components.form.input',[
                                          'object' => NULL,
                                          'name' => 'code',
                                          'label'=>'Job code',
                                      ])@endcomponent
                            </div>
                            <div class="col-12">
                                @component('components.form.input',[
                                       'name' => 'code_description',
                                       'label'=>'Description of job code',
                                   ])@endcomponent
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
                                    'name' => 'address',
                                    'label'=>'The address of the place of activity',
                                    'id'=>'final-work-address',
                                ])@endcomponent
                            </div>
                            <div class="col-12 col-lg-3">
                                @component('components.form.input',[
                                  'name' => 'from_date',
                                  'label'=>'Activity start date',
                                  'class'=>'datepicker ',
                                  'attributes'=>'data-provide=datepicker  dir=ltr'
                              ])@endcomponent
                            </div>
                            <div class="col-12 col-lg-3">
                                @component('components.form.input',[
                                  'object' => NULL,
                                  'name' => 'to_date',
                                  'label'=>'End date of activity',
                                  'class'=>'datepicker ',
                                  'attributes'=>'data-provide=datepicker  dir=ltr'
                              ])@endcomponent
                            </div>
                            <div class="col-12 col-lg-3">
                                @component('components.form.input',[
                                  'object' => NULL,
                                  'name' => 'hours',
                                  'type' => 'number',
                                  'label'=>'Working hours at seven',
                                  'attributes'=>'dir="ltr"'
                                ])@endcomponent
                            </div>
                            <div class="col-12 col-lg-3 d-flex d-flex justify-content-center">
                                <div class="d-flex align-items-center form-check form-switch">
                                    <input type="checkbox" id="is_until_now"
                                           onchange="$(this).is(':checked') ? $('#addWorkExpInScenarioModal').find(`input[name='to_date']`).closest('div.col-12').addClass('d-none') : $('#addWorkExpInScenarioModal').find(`input[name='to_date']`).closest('div.col-12').removeClass('d-none')"
                                           class="form-check-input mb-1 bg-green-color"
                                           style="width: 40px;height:20px;">
                                    <label class="form-check-label" for="final-work-exp-activity">مشغول به
                                        فعالیت</label>
                                </div>
                            </div>
                            <div class="col-12 mb-3">
                                @component('components.form.textarea',[
                                 'name' => 'description',
                                 'label'=> 'Job description',
                               ])@endcomponent
                            </div>
                            <div class="col-12 d-flex align-items-end flex-wrap justify-content-end gap-2">
                                <div class="d-inline-block pb-1 pt-3">
                                    <button type="button" onclick="saveFinalWorkExperienceFormInScenario()"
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


