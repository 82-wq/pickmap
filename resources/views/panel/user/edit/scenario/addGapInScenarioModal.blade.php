<div class="modal fade"
     id="addGapInScenarioModal"
     tabindex="-1"
     role="dialog"
     aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered"
         role="document">
        <div class="modal-content"
             id="gapForModalBody">
            <div class="modal-header bg-light">
                <h5 class="modal-title">{{__("Create")}}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#"
                      method="post"
                      data-method="post"
                      class=""
                      data-reload-function="true"
                      data-function-name="getGapData"
                      data-function-run-delay="500"
                      data-close-modal-after="true"
                      data-modal-id="gapFormModal"
                      enctype="multipart/form-data">
                    <input type="hidden"
                           name="id"
                           id="id" value="0">
                    @csrf
                    @method('POST')
                    <div class="row">
                        <div class="col-12 col-md-12">
                            @component('components.form.input',[
                                'name' => 'title',
                                'required' => 'required',
                                'label' => 'Title',
                            ])@endcomponent
                        </div>

                        <div class="col-12 col-md-6">
                            @component('components.form.input',[
                                'name' => 'from_date',
                                'required' => 'required',
                                'class' => 'datepicker',
                                'label' => 'From date',
                                'attributes'=>'data-provide=datepicker dir=ltr'
                            ])@endcomponent
                        </div>
                        <div class="col-12 col-md-6">
                            @component('components.form.input',[
                                'name' => 'to_date',
                                'required' => 'required',
                                'class' => 'datepicker',
                                'label' => 'To date',
                                'attributes'=>'data-provide=datepicker dir=ltr'
                            ])@endcomponent
                        </div>
                        <div class="col-12 col-md-12">
                            @component('components.form.textarea',[
                                'name' => 'description',
                                'label' => 'Description',
                                'rows' => '4'
                            ])@endcomponent
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 text-end">
                            <button type="button" class="btn btn-primary waves-effect submit" onclick="saveGapFormInScenario();">
                                {{ __("Save and update") }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

