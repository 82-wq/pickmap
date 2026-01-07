@extends(panelBladeType(), ["page_title"=> __('Documents')])

@php
	$columns = [
        ["name"=>"ID", "data"=> "id", "className" => "text-center"],
		["name"=>"Category Name", "data"=> "category_id", "className" => "text-center"],
		["name"=>"Title", "data"=> 'name', "className" => "text-center","bSortable" => false],
		["name"=>"Visas", "data"=> 'visas', "className" => "text-center","bSortable" => false],
		["name"=>"Type", "data"=> 'type', "className" => "text-center max-width-100 "],
        ["name"=>"Need confirm by user", "data"=> "need_confirm_by_user", "className" => "text-center"],
		["name"=>"Mimes", "data"=> 'mimes', "className" => "text-center  max-width-50" ],
		["name"=>"Max Size", "data"=> 'max_size', "className" => "text-center max-width-100 "],
		["name"=>"Action", "data"=> 'action', "className" => "text-center max-width-100", "bSortable" => false],
    ];
@endphp

@section('content')
	<div class="container-fluid">
		@component('components.html.breadcrumb',[
    		'active'=> __('Documents') ,
    	])@endcomponent
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-body">
						@include('components.html.create_button',['name'=>'documents'])
                        @include('panel.document.filter',['showVisaList'=>true])
						@component('components.html.datatable',['columns' => $columns,'route'=>MakeUrl('documents.index')])@endcomponent
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection
