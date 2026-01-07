@extends(panelBladeType(), ["page_title"=> __('Services')])

@php
	$columns = [
        ["name"=>"ID", "data"=> "id", "className" => "text-center"],
		["name"=>"Name", "data"=> "name", "className" => "text-center"],
		["name"=>"Price", "data"=> 'price', "className" => "text-center max-width-100"],
		["name"=>"Amount", "data"=> 'amount', "className" => "text-center max-width-100"],
		["name"=>"Unit", "data"=> 'unit', "className" => "text-center max-width-100"],
		["name"=>"Link", "data"=> 'link', "className" => "text-center max-width-400"],
		["name"=>"Description", "data"=> 'description', "className" => "text-center max-width-400"],
		["name"=>"Action", "data"=> 'action', "className" => "text-center max-width-100", "bSortable" => false],
    ];
@endphp

@section('content')
	<div class="container-fluid">

		@component('components.html.breadcrumb',[
    		'active'=> __('Services') ,
    	])@endcomponent

		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-body">
						@include('components.html.create_button',['name'=>'services'])
						@component('components.html.datatable',['columns' => $columns,'route'=>MakeUrl('services.index')])@endcomponent
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection
