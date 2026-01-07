@extends(panelBladeType(), ["page_title"=> (isset($country) ? __("Edit Events") : __("Create New Events"))])


@section('content')
	<div class="container-fluid">
		@component('components.html.breadcrumb',[
    		'active'=> isset($country) ? __("Edit Events") : __("Create New Events") ,
    		'items' => [
    			['title'=>__('Events'),'url' => route('events.index')]
    		],
    	])@endcomponent
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-body">
						<form action="{{ isset($event) ? route('events.update', ['event'=>$event]) : route('events.store') }}"
							  method="post"
							  id="quickForm"
							  enctype="multipart/form-data">
							@csrf
							@if(isset($event))
								@method('patch')
								<input type="hidden" name="id" id="id" value="{{ $event->id }}">
							@else
								@method('post')
							@endif

							<input type="hidden" name="redirectBack" value="{{ url()->previous() }}">
							<div class="card-body">
								<div class="row">
									<div class="col-sm-5">
										@component('components.form.input',[
                                            'object'=> isset($event) ? $event : NULL,
                                            'name' => 'name',
                                            'label' => 'Name',
                                            'required' => 'required'
                                        ])@endcomponent
									</div>
									<div class="col-sm-3">
										@component('components.form.input',[
                                            'object'=> isset($event) ? $event : NULL,
                                            'name' => 'day',
                                            'label' => 'Day',
                                            'required' => 'required'
                                        ])@endcomponent
									</div>
									<div class="col-sm-2">
										@component('components.form.input',[
                                            'object'=> isset($event) ? $event : NULL,
                                            'name' => 'iran_time',
                                            'label' => 'Iran Time',
                                            'required' => 'required'
                                        ])@endcomponent
									</div>
									<div class="col-sm-2">
										@component('components.form.input',[
                                            'object'=> isset($event) ? $event : NULL,
                                            'name' => 'australia_time',
                                            'label' => 'Australia Time',
                                            'required' => 'required'
                                        ])@endcomponent
									</div>
									<div class="col-sm-12">
										@component('components.form.input',[
                                            'object'=> isset($event) ? $event : NULL,
                                            'name' => 'link',
                                            'label' => 'Link',
                                            'required' => 'required'
                                        ])@endcomponent
									</div>
									<div class="col-md-12">
										@component('components.form.textarea',[
                                            'object'=> isset($event) ? $event : NULL,
                                            'name' => 'description',
                                            'label' => 'Description',
                                            'attributes' => 'rows=8 '
                                        ])@endcomponent
									</div>
								</div>
								<div class="row">
									<div class="col-sm-12 d-flex justify-content-between">
										<button type="submit" class="btn btn-success">{{ __("Save and update") }}</button>
										@include('components.form.activities',['object'=>(isset($event) ? $event : null)])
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

