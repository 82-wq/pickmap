@extends(panelBladeType(), ["page_title"=> __('Document list')])

@php
	$columns = [
         		["name" => "ID", "data"=> "id", "className"=> "text-center"],
				["name" => "Client name", "data"=> "user_id", "className"=> "text-center"],
				["name" => "Visa", "data"=> 'visa_id', "className"=> "text-center"],
				["name" => "Document Type", "data"=> 'document_id', "className"=> "text-center"],
				["name" => "Status", "data"=> 'status', "className"=> "text-center"],
				["name" => "Note", "data"=> 'note', "className"=> "text-center"],
				["name" => "Submit status", "data"=> 'status_submit', "className"=> "text-center"],
				["name" => "Admin Note", "data"=> 'admin_note', "className"=> "text-center"],
				["name" => "Action", "data"=> 'action', "className"=> "text-center", "bSortable"=> false],
     ];
@endphp

@section('content')
	<div class="container-fluid">
		@component('components.html.breadcrumb',[
    		'active'=> __('Document list')
    	])@endcomponent
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-body">
						@include('panel.media.filter',['showUserList'=>true,'showVisaList'=>true])
						@component('components.html.datatable',['columns' => $columns,'route'=> MakeUrl('medias.index')])@endcomponent
					</div>
				</div>
			</div>
		</div>
	</div>
	@include('panel.media.changeStatusMediaModal')
@endsection