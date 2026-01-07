@extends(panelBladeType(), ["page_title"=> (isset($service) ? __("Edit Service") : __("Create New Service"))])


@section('content')
	<div class="container-fluid">
		@component('components.html.breadcrumb',[
    		'active'=> isset($service) ? __("Edit Service") : __("Create New Service") ,
    		'items' => [
    			['title'=>__('Services'),'url' => route('services.index')]
    		],
    	])@endcomponent
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-body">
						<form action="{{ isset($service) ? route('services.update', ['service'=>$service]) : route('services.store') }}"
							  method="post"
							  id="quickForm"
							  enctype="multipart/form-data">
							@csrf

							@if(isset($service))
								@method('PATCH')
								<input type="hidden" name="id" id="id" value="{{ $service->id }}">
							@else
								@method('POST')
							@endif

							<input type="hidden" name="redirectBack" value="{{ url()->previous() }}">
							<input type="hidden" name="type" value="{{ isset($service) ? $service->type : "5X" }}">
							<div class="card-body">
								<div class="row">
									<div class="col-sm-6">
										@component('components.form.input',[
                                            'object'=> isset($service) ? $service : NULL,
                                            'name' => 'name',
                                            'label' => 'Service Name',
                                            'required' => 'required'
                                        ])@endcomponent
									</div>
									<div class="col-sm-6">
										@component('components.form.input',[
                                            'object'=> isset($service) ? $service : NULL,
                                            'name' => 'en_name',
                                            'label' => 'Service Name (English)',
                                            'required' => 'required',
                                            'class' => 'text-left ltr',
							     			'attributes'=> 'dir=ltr ',
                                        ])@endcomponent
									</div>
									<div class="col-sm-3">
										@component('components.form.input',[
                                            'object'=> isset($service) ? $service : NULL,
                                            'name' => 'price',
                                            'label' => 'Price Dollar',
                                            'required' => 'required',
                                            'class' => 'text-left ltr',
							     			'attributes'=> 'dir=ltr ',
                                        ])@endcomponent
									</div>

									<div class="col-sm-3">
										@component('components.form.input',[
                                            'object'=> isset($service) ? $service : NULL,
                                            'name' => 'amount',
                                            'label' => 'Service Duration',
                                            'required' => 'required',
                                            'class' => 'text-left ltr',
							     			'attributes'=> 'dir=ltr ',
                                        ])@endcomponent
									</div>
									<div class="col-sm-3">
										@component('components.form.select',[
                                            'items'=> ['Minutes','Hour','Session'],
                                            'name' => 'unit',
                                            'label' => 'Unit',
                                            'selected' => isset($service) ? $service->unit : '',
                                            'required' => 'required'
                                        ])@endcomponent
									</div>
									<div class="col-sm-3">
										@component('components.form.input',[
                                            'object'=> isset($service) ? $service : NULL,
                                            'name' => 'discount_percent',
                                            'label' => '5X Use Percent',
                                            'required' => 'required',
                                            'class' => 'text-left ltr',
											'attributes'=> 'min=0 max=100 dir=ltr ',
											'value'=> 100
                                        ])@endcomponent
									</div>

									<div class="col-sm-12">
										@component('components.form.input',[
     										'object'=> isset($service) ? $service : NULL,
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
                                            'object'=> isset($service) ? $service : NULL,
                                            'name' => 'description',
                                            'label' => 'Description',
                                            'attributes'=> 'min=0 max=500 rows=5',
                                        ])@endcomponent
									</div>

									<div class="col-sm-6">
										@component('components.form.textarea',[
                                            'object'=> isset($service) ? $service : NULL,
                                            'name' => 'en_description',
                                            'label' => 'Description (English)',
                                            'attributes'=> 'min=0 max=500 rows=5',
                                        ])@endcomponent
									</div>
								</div>
								<div class="row">
									<div class="col-sm-12 d-flex justify-content-between">
										<button type="submit" class="btn btn-success">{{ __("Save and update") }}</button>
										@include('components.form.activities',['object'=>(isset($service) ? $service : null)])
									</div>
								</div>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>

@endsection

