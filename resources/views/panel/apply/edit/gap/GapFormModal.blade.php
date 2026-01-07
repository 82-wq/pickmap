<div class="modal fade"
     id="GapFormModal"
     tabindex="-1"
     role="dialog"
     aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered"
         role="document">
        <div class="modal-content"
             id="gapForModalBody">
            <div class="modal-header bg-light">
                <h5 class="modal-title">{{__("Create")}}</h5>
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

                        <div class="col-12 col-md-4">
                            @component('components.form.input',[
                                'type' => 'text',
                                'name' => 'from_date',
                                'id' => 'from_date_gapModal',
                                'required' => 'required',
                                'class' => ' datepicker ',
                                'label' => 'From date',
                                'attributes'=>'data-provide=datepicker dir=ltr'
                            ])@endcomponent
                        </div>
                        <div class="col-12 col-md-4">
                            @component('components.form.input',[
                                'name' => 'to_date',
                                'type' => 'text',
                                'id' => 'to_date_gapModal',
                                'required' => 'required',
                                'class' => ' datepicker ',
                                'label' => 'To date',
                                'attributes'=>'data-provide=datepicker dir=ltr'
                            ])@endcomponent
                        </div>
                        <div class="col-12 col-md-4">
                            <div class=" d-grid align-content-center">
                                <div class="form-check form-switch">
                                    <input class="form-check-input"
                                           name="is_until_now"
                                           type="checkbox"
                                           id="is_until_now"
                                           onchange="checkIsUntilGapNow(this)">
                                    <label class="form-check-label"
                                           for="is_until_now">{{ __("I am working now") }}</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-12">
                            @component('components.form.textarea',[
                                'name' => 'description',
                                'label' => 'Description',
                                'rows' => '4'
                            ])@endcomponent
                        </div>
                    </div>
                    <div class="row mt-4">
                        <div class="col-12 modal-media">
                            <div class="d-flex mb-2 justify-content-between">
                                <div class="d-flex align-items-center fs-5">
                                    {{__("Attached files")}}
                                </div>
                                <div class="dropdown">
                                    <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown"
                                            aria-haspopup="true" aria-expanded="false">+ {{__("Add document")}}</button>
                                    <div class="dropdown-menu dropdown-menu-end"
                                         style="min-width: 200px;" id="gap-doc"
                                         onclick="event.stopPropagation()"
                                         aria-labelledby="gap-doc">
                                    </div>
                                </div>
                            </div>
                            <div class="mediaContent border border-light rounded-3 mb-3 p-2"></div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 text-end">
                            <button type="button" class="btn btn-primary waves-effect submit" onclick="saveGapForm();">
                                {{ __("Save and update") }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

