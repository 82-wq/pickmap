<div class="modal fade"
     id="PermanentResidencyModal"
     tabindex="-1"
     role="dialog"
     aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered"
         role="document">
        <div class="modal-content"
             id="PermanentResidencyModalBody">
            <div class="modal-header bg-light">
                <h5 class="modal-title">{{__("PermanentResidencyModal")}}</h5>
            </div>
            <div class="modal-body">
                <form action="#"
                      method="post"
                      enctype="multipart/form-data">
                    <input type="hidden" name="id" id="id" value="0">
                    <div class="row form_location_information">
                        <div class="col-12 col-sm-3">
                            @component('components.form.select',[
                                'name' => 'country_id',
                                'class' => 'country_id',
                                'label' => 'Country',
                                 'onchange'=>'changeCountry2(this)',
                                'id' => 'PermanentResidencyCountry',
                            ])@endcomponent
                        </div>
                        <div class="col-12 col-sm-3 d-none">
                            @component('components.form.input',[
                                'name' => 'start_date',
                                'label' => 'Start date',
                                'class' => 'datepicker',
                                'attributes' => 'data-provide=datepicker dir=ltr'
                            ])@endcomponent
                        </div>
                        <div class="col-12 col-sm-3 d-none">
                            @component('components.form.input',[
                                'name' => 'end_date',
                                'label' => 'End date',
                                'class' => 'datepicker',
                                'attributes' => 'data-provide=datepicker dir=ltr'
                            ])@endcomponent
                        </div>
                    </div>
                    <div class="row px-0 mx-0">
                        <div class="col-12 d-flex align-items-end flex-wrap justify-content-end gap-2">
                            <div class="d-inline-block pb-1 pt-3">
                                <button type="button"
                                        onclick="savePermanentResidencyForm(this)"
                                        class="btn btn-primary waves-effect waves-light text-nowrap">{{__('Save changes')}}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
