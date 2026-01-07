<div class="modal fade" id="createLabelModal" role="dialog" aria-modal="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <span>{{ __("Create new") }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="create-label-info-modal-body">
                <form action="{{ route('labels.store') }}"
                      method="POST"
                      data-flash="true"
                      data-close-modal-after="true"
                      data-modal-id="createLabelModal"
                      data-method="POST"
                      data-table-reload="true">
                    @csrf
                    @method('POST')
                    <div class="row">
                        <input name="visa_id" type="hidden" id="visa_id" value="{{ request()->get('visa_id') }}">
                        <input name="position" type="hidden" id="position" value="0">
                        <x-label-parent-list :visaId="request()->get('visa_id')" />
                        <div class="col-sm-12">
                            @component('components.form.input',[
                                'name' => 'name',
                                'label' => 'Label',
                                'required' => 'required'
                            ])@endcomponent
                        </div>
                        <div class="col-sm-12">
                            @component('components.form.input',[
                                'name' => 'en_name',
                                'label' => 'English name',
                                'required' => 'required',
                                 'attributes' => 'dir=ltr',
                                'class' => 'text-left'
                            ])@endcomponent
                        </div>
                        <div class="col-sm-6">
                            @component('components.form.input',[
                                'name' => 'bg_color',
                                'type' => 'color',
                                'label' => 'Color',
                                'required' => 'required'
                            ])@endcomponent
                        </div>
                        <div class="col-sm-6">
                            @component('components.form.input',[
                                'name' => 'text_color',
                                'type' => 'color',
                                'label' => 'Text Color',
                                'required' => 'required'
                            ])@endcomponent
                        </div>
                        <div class="col-sm-4">
                            @component('components.form.input',[
                                'name' => 'min_step_duration',
                                'type' => 'number',
                                'label' => 'Min step duration',
                                'required' => 'required'
                            ])@endcomponent
                        </div>
                        <div class="col-sm-4">
                            @component('components.form.input',[
                                'name' => 'step_duration',
                                'type' => 'number',
                                'label' => 'Max step duration',
                                'required' => 'required'
                            ])@endcomponent
                        </div>

                        <div class="col-sm-4">
                            @component('components.form.select',[
                                'items' => [0=>__("Dont show"),1=>__("Show it")],
                                'itemsKeyValue' => true,
                                'name' => 'show_for_client',
                                'id' => 'show_for_client_createModal',
                                'label' => 'Show for client',
                                'required' => 'required'
                            ])@endcomponent
                        </div>

                        <div class="col-md-12">
                            <button class="btn btn-success waves-effect width-md waves-light" type="submit">{{ __("Save And Update") }}</button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
