@extends(panelBladeType(), ["page_title"=> __("Service")])

@section('content')
	<div class="row">
		<div class="col-12">
			<div class="page-title-box">
				<div class="page-title-right">
					@can('visas.create')
						<a href="{{ route("visas.create") }}"
						   class="btn btn-primary waves-effect width-md waves-light">
							<i class="fe-plus"></i>
							{{ __("Create New") }}
						</a>
					@endcan
				</div>
				<h4 class="page-title">{{ __("Visas") }}</h4>
			</div>
		</div>
	</div>
	
	<div class="card card-outline card-success">
		<div class="card-header">
			<p class="card-title font-weight-bold">
				Edit installments
			</p>
		</div>
		
		<div class="card-body">
			<form action="{{ route('installments.update',['installment'=>$installment->id])  }}" method="POST" data-log="false">
				<input name="id" type="hidden" value="{{ $installment->id  }}">
				<input name="user_id" type="hidden" value="{{ $installment->user_id  }}">
				<input name="redirectBack" type="hidden" value="{{ url()->previous() }}">
				@csrf
				@method('Patch')
				<div class="row">
					<div class="col-md-4">
						<div class="form-group">
							<label for="visa_id">Visa <span class="text-danger">*</span></label>
							<select name="visa_id" class="select2 form-control visa_id" id="visa_id" data-filter="false"></select>
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<label for="country_id">Country <span class="text-danger">*</span></label>
							<select name="country_id" class="select2 form-control country_id" id="country_id" data-filter="true"></select>
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<label for="state_id">State <span class="text-danger">*</span></label>
							<select name="state_id" class="select2 form-control state_id" id="state_id" data-filter="true"></select>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-4">
						@component('components.form.input',[
							'object' => isset($installment) ? $installment : NULL,
							'name' => 'file_number',
							'label' => 'File Number',
							'required' => 'required'
						])@endcomponent
					</div>
					<div class="col-md-4">
						@component('components.form.input',[
							'object' => isset($installment) ? $installment : NULL,
							'name' => 'date_of_grant',
							'class' => 'datepicker',
							'label' => 'Date Of Grant',
							'attributes' => 'data-date-format=dd/mm/yyyy ',
							"autocomplete" => "off"
						])@endcomponent
					</div>
					<div class="col-md-4">
						@component('components.form.input',[
							'object' => isset($installment) ? $installment : NULL,
							'name' => 'entry_deadline',
							'class' => 'datepicker',
							'label' => 'Entry Deadline',
							'attributes' => 'data-date-format=dd/mm/yyyy ',
							"autocomplete" => "off"
						])@endcomponent
					</div>
				</div>
				<div class="row">
					<div class="col-md-4">
						@component('components.form.input',[
							'object' => isset($installment) ? $installment : NULL,
							'name' => 'first_entry',
							'class' => 'datepicker',
							'label' => 'First Entry',
							'attributes' => 'data-date-format=dd/mm/yyyy ',
							"autocomplete" => "off"
						])@endcomponent
					</div>
					<div class="col-md-4">
						@component('components.form.input',[
							'object' => isset($installment) ? $installment : NULL,
							'name' => 'invitation_date',
							'class' => 'datepicker',
							'label' => 'Invitation Date',
							'attributes' => 'data-date-format=dd/mm/yyyy ',
							"autocomplete" => "off"
						])@endcomponent
					</div>
					<div class="col-md-4">
						@component('components.form.input',[
							'object' => isset($installment) ? $installment : NULL,
							'name' => 'must_not_arrive_after',
							'class' => 'datepicker',
							'label' => 'Must Not Arrive After',
							'attributes' => 'data-date-format=dd/mm/yyyy ',
							"autocomplete" => "off"
						])@endcomponent
					
					</div>
				</div>
				<div class="row">
					<div class="col-sm-12">
						@component('components.form.textarea',[
							'object' => isset($installment) ? $installment : NULL,
							'name' => 'description',
							'label' => 'Description',
						])@endcomponent
					</div>
					<div class="col-md-12">
						<button class="btn btn-success">save item</button>
					</div>
				</div>
			</form>
		</div>
	</div>

@endsection

