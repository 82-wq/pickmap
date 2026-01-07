<div class="modal fade"
     id="visaOldTripModal"
     tabindex="-1"
     role="dialog"
     aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered"
         role="document">
        <div class="modal-content"
             id="visaOldTripModalBody">
            <div class="modal-header bg-light">
                <h5 class="modal-title">{{__("visaOldTripModal")}}</h5>
            </div>
            <div class="modal-body">
                <form action="#"
                      method="post"
                      enctype="multipart/form-data">
                    <input type="hidden" name="id" id="id" value="0">
                    <div class="row">
                        <div class="col-12 mb-4 d-flex align-items-end">
                            <label>{{__('visa is rejected?')}}</label>
                            <div class="d-flex px-1">
                                <div>
                                    <label class="btn btn-soft-primary"
                                           style="padding: 5px 20px">
                                        <input type="radio"
                                               onchange="changeYesNoButtonVisaAndTrip()"
                                               name="is_rejected"
                                               id="visa-rejected-yes"
                                               class="is_rejected form-check-input d-none">{{__('Yes')}}
                                    </label>
                                </div>
                                <div>
                                    <label class="btn btn-soft-primary"
                                           style="padding: 5px 20px">
                                        <input type="radio"
                                               onchange="changeYesNoButtonVisaAndTrip()"
                                               name="is_rejected"
                                               id="visa-rejected-no"
                                               class="is_rejected form-check-input d-none">{{__('No')}}
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div><div class="row">
                        <div class="col-12 mb-4 d-flex align-items-end">
                            <label>{{__('If you applied for Australia, did you get an assessment?')}}</label>
                            <div class="d-flex px-1">
                                <div>
                                    <label class="btn btn-soft-primary"
                                           style="padding: 5px 20px">
                                        <input type="radio"
                                               onchange="changeYesNoButtonHasAssessment()"
                                               name="has-assessment"
                                               id="has-assessment-yes"
                                               class="is_rejected form-check-input d-none">{{__('Yes')}}
                                    </label>
                                </div>
                                <div>
                                    <label class="btn btn-soft-primary"
                                           style="padding: 5px 20px">
                                        <input type="radio"
                                               onchange="changeYesNoButtonHasAssessment()"
                                               name="has-assessment"
                                               id="has-assessment-no"
                                               class="is_rejected form-check-input d-none">{{__('No')}}
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row form_location_information">
                        <div class="col-12 col-sm-3">
                            @component('components.form.input',[
                                'name' => 'visa_type',
                                'label' => 'Type of visa applied for',
                                'required' => 'required',
                            ])@endcomponent
                        </div>
                        <div class="col-12 col-sm-3">
                            @component('components.form.select',[
                                'name' => 'country_id',
                                'class' => 'country_id',
                                'label' => 'Destination country',
                                 'onchange'=>'changeCountry2(this)',
                                'id' => 'visaOldTripCountry',
                            ])@endcomponent
                        </div>

                        <div class="col-12 col-sm-3">
                            @component('components.form.select',[
                                'name' => 'state_id',
                                'class' => 'state_id',
                                'label' => 'State',
                                'id' => 'visaOldTripState',
                                 'onchange'=>'changeState2(this)',
                            ])@endcomponent
                        </div>
                        <div class="col-12 col-sm-3">
                            @component('components.form.select',[
                                'name' => 'city_id',
                                'class' => 'city_id',
                                'label' => 'City',
                                'id' => 'visaOldTripCity'
                            ])@endcomponent
                        </div>
                        <div class="col-12 col-sm-3">
                            @component('components.form.input',[
                                'name' => 'rejected_at',
                                'label' => 'Rejected at',
                                'class' => 'datepicker',
                                'attributes' => 'data-provide=datepicker dir=ltr'
                            ])@endcomponent
                        </div>
                        <div class="col-12 col-sm-12">
                            @component('components.form.input',[
                                'name' => 'reject_reason',
                                'label' => 'Reject reason'
                            ])@endcomponent
                        </div>
                    </div>
                    <div class="row">

                        <div class="col-12 col-sm-4">
                            @component('components.form.input',[
                                'name' => 'get_at',
                                'label' => 'Visa receipt date',
                                'class' => 'datepicker',
                                'attributes' => 'data-provide=datepicker dir=ltr'
                            ])@endcomponent
                        </div>
                        <div class="col-12 col-sm-4">
                            @component('components.form.input',[
                                'name' => 'enter_country_at',
                                'label' => 'Date of arrival in the destination country',
                                'class' => 'datepicker',
                                'attributes' => 'data-provide=datepicker dir=ltr'
                            ])@endcomponent
                        </div>
                        <div class="col-12 col-sm-4">
                            @component('components.form.input',[
                                'name' => 'exit_country_at',
                                'label' => 'Departure date from the destination country',
                                'class' => 'datepicker',
                                'attributes' => 'data-provide=datepicker dir=ltr'
                            ])@endcomponent
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 col-sm-12">
                            @component('components.form.select',[
                                'name' => 'families',
                                'label' => 'Accompanying family members',
                                'multiple' => true,
                            ])@endcomponent
                        </div>

                        <div class="col-12 col-sm-12">
                            @component('components.form.input',[
                                'name' => 'travel_reason',
                                'label' => 'Reason for travel'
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
                                     style="min-width: 200px;" id="prev-action-doc"
                                     onclick="event.stopPropagation()"
                                     aria-labelledby="prev-action-doc">
                                </div>
                            </div>
                        </div>
                        <div class="border border-light rounded-3 p-1" id="mediaContentPrevAction"></div>
                    </div>
                    <div class="row px-0 mx-0">
                        <div class="col-12 d-flex align-items-end flex-wrap justify-content-end gap-2">
                            <div class="d-inline-block pb-1 pt-3">
                                <button type="button"
                                        onclick="saveVisasAndOldTripForm(this)"
                                        class="btn btn-primary waves-effect waves-light text-nowrap">{{__('Save changes')}}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
