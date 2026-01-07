<div class="modal fade" id="createServiceModal" role="dialog" aria-modal="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border border-secondary rounded shadow-lg">
            <div class="modal-header">
                <span>{{ __("Create new") }}</span>
                <button type="button" class="btn-close text-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body  w-100" id="service-create-modal-body">
                <form action="{{ route('services.store')  }}"
                      class="formAjax"
                      method="POST"
                      data-method="POST"
                      data-flash="true"
                      data-close-modal-after="true"
                      data-modal-id="createServiceModal"
                      data-localstorage-reload="true"
                      data-reload-function="true"
                      data-function-name="serviceList">
                    <input name="user_id" type="hidden" value="{{ request()->get('user_id')  }}">
                    <input name="visa_id" type="hidden" value="{{ request()->get('visa_id')  }}">
                    <input name="apply_id" type="hidden" value="{{ request()->get('apply_id')  }}">
                    <input name="type" type="hidden" value="5X">
                    @csrf
                    @method('POST')
                    <div class="row">
                        <div class="col-sm-6">
                            @component('components.form.input',[
								'name' => 'name',
								'label' => 'Service Name',
								'required' => 'required'
							])@endcomponent
                        </div>
                        <div class="col-sm-6">
                            @component('components.form.input',[
								'name' => 'en_name',
								'label' => 'Service Name (English)',
								'required' => 'required',
                                 'class' => 'text-left ltr',
							     'attributes'=> 'dir=ltr ',
							])@endcomponent
                        </div>
                        <div class="col-sm-3">
                            @component('components.form.input',[
								'name' => 'price',
								'label' => 'Price Dollar',
								'required' => 'required',
								'class' => 'text-left ltr',
							    'attributes'=> 'dir=ltr ',
							])@endcomponent
                        </div>
                        <div class="col-sm-3">
                            @component('components.form.input',[
                                 'name' => 'amount',
                                 'label' => 'Service Duration',
                                 'required' => 'required',
                                 'class' => 'text-left ltr',
							     'attributes'=> 'dir=ltr ',
                             ])@endcomponent
                        </div>
                        <div class="col-sm-3">
                            @component('components.form.select',[
                              'name' => 'unit',
                              'label' => 'Unit',
                              'required' => 'required',
                              'items' => ['Minutes','Hour','Session'],
                          ])@endcomponent
                        </div>
                        <div class="col-sm-3">
                            @component('components.form.input',[
								'name' => 'discount_percent',
								'id' => 'percent',
								'label' => '5X Use Percent',
								'type'=>'number',
								'required' => 'required',
								'class' => 'calculate1',
								'attributes'=> 'min=0 max=100',
								'value'=> 100
							])@endcomponent
                        </div>

                        <div class="col-sm-12">
                            @component('components.form.input',[
								'name' => 'link',
								'class' => 'text-left ltr',
								'id' => 'link',
								'label' => 'Link',
								'type'=>'text',
								'attributes'=> 'dir=ltr ',
							])@endcomponent
                        </div>


                        <div class="col-sm-6">
                            @component('components.form.textarea',[
								'name' => 'description',
								'label' => 'Description',
								'attributes'=> 'min=0 max=500  rows=5',
							])@endcomponent
                        </div>

                        <div class="col-sm-6">
                            @component('components.form.textarea',[
								'name' => 'en_description',
								'label' => 'Description (English)',
								'attributes'=> 'min=0 max=500 rows=5',
							])@endcomponent
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-12" dir="auto">
                            <button type="submit" class="btn btn-success btn-block">{{ __("Save And Update") }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>