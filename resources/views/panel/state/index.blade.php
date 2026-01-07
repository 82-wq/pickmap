@extends(panelBladeType(), ["page_title"=> __('State')])

@php
	$columns = [
        ["name"=>"ID", "data"=> "id", "className"=> "text-center", "bSortable"=> true],
		["name"=>"Country", "data"=> "country_id", "className"=> "text-center", "bSortable"=> false],
		["name"=>"Name", "data"=> "name", "className"=> "text-center", "bSortable"=> true],
		["name"=>"Action", "data"=> "action", "className"=> "text-center", "bSortable"=> false],
    ];
@endphp

@section('content')
	<div class="container-fluid">
		@component('components.html.breadcrumb',[
    		'active'=> __('State')
    	])@endcomponent
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-body">
						@include('components.html.create_button',['name'=>'states'])
						<div class="row mb-2">
							<div class="col-sm-12">
								<div id="actions" class="row filter_box filter-select-row">
									<div class="col-md-3 mt-1 mb-1">
										<label for="country_id">{{ __("Country") }}</label>
										<select class="select2 form-control country_id urlAddParameter" id="country_id"
												name="country_id"  data-filter="true"></select>
									</div>
									<div class="col-md-2 mt-1 mb-1 d-grid">
										<label for=""><br></label>
										<a href="{{ route('cities.index')  }}" class="btn btn-outline-danger waves-effect waves-light btn-block">{{ __("Delete All Filter") }}</a>
									</div>
								</div>
							</div>
						</div>
						@component('components.html.datatable',['columns' => $columns,'route'=>MakeUrl('states.index')])@endcomponent
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection

@push('js')
	<script rel="script" type="text/javascript">
		$(document).ready(function () {

			getCountryList("{{ old("country_id",(!empty(request()->country_id) ? request()->country_id : null)) }}");
			$('.select2').select2();
		});

		function getCountryList(selected){
			$.ajax({
				method: "get",
				url: '{{ url('/api/panel/v1/country') }}',
				data: '',
				dataType: "json",

				success: function (response, status, xhr) {

					let row = '<option value="">{{__("All items")}}</option>';

					$.each(response.data, function (key,value){
						row += '<option value="'+value.id+'" '+ (value.id == selected ? 'selected' : '') +'>'+value.full_name+'</option>';
					})
					$("#country_id").html(row).select2();
				},

			});
			$("#country_id").select2();
		}



	</script>
@endpush
