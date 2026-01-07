@extends(panelBladeType(), ["page_title"=> __('State')])

@php
	$columns = [
        ["name"=>"ID", "data"=> "id", "className"=> "text-center", "bSortable"=> true],
		["name"=>"name", "data"=> "name", "className"=> "text-center", "bSortable"=> false],
		["name"=>"position", "data"=> "position", "className"=> "text-center", "bSortable"=> true],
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
						@component('components.html.datatable',['columns' => $columns,'route'=>MakeUrl('steps.index')])@endcomponent
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection
