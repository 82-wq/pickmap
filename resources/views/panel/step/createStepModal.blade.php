<div class="modal fade" id="createStepModal" role="dialog" aria-modal="true">
    <div class="modal-dialog  modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <span>{{ __("Create new") }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="create-label-info-modal-body">
                <form action="{{ route('steps.store') }}"
                      method="POST"
                      data-flash="true"
                      data-close-modal-after="true"
                      data-modal-id="createStepModal"
                      data-method="POST"
                      data-table-reload="true">
                    @csrf
                    @method('POST')
                    <div class="row">
                        <input name="visa_id" type="hidden" id="visa_id" value="{{ request()->get('visa_id') }}">
                        <input name="position" type="hidden" id="position" value="0">
                        <div class="col-sm-12">
                            <x-step-parent-list visaId="{{ request()->get('visa_id') }}" />
                        </div>
                        <div class="col-sm-12">
                            @component('components.form.input',[
                                'name' => 'name',
                                'label' => 'Name',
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
                        <div class="col-md-12">
                            <button class="btn btn-success waves-effect width-md waves-light" type="submit">
                                {{ __("Save And Update") }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
