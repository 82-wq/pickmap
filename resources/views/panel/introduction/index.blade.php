@extends(panelBladeType(), ["page_title"=> __('Introduction')])

@php
	$columns = [
        ["name"=>"ID","data"=> "id", "className"=> "text-center"],
		["name"=>"User Name","data"=> "user_id", "className"=> "text-center"],
//		["name"=>"Client visa type","data"=> "visa_id", "className"=> "text-center"],// user visa
//		["name"=>"Contract with Visapick Date","data"=> 'contract_with_visapick_date', "className"=> "text-center"],
		["name"=>"Personal introduced","data"=> 'full_name', "className"=> "text-center"],
		["name"=>"Referred visa name","data"=> "referred_visa_name", "className"=> "text-center"], // referred visa name
		["name"=>"selected visa","data"=> "rewarded_visas_id", "className"=> "text-center"],
//		["name"=>"Mobile","data"=> 'mobile', "className"=> "text-center"],
//		["name"=>"Description","data"=> 'description', "className"=> "text-center"],
		["name"=>"Created At","data"=> 'created_at', "className"=> "text-center"],
		["name"=>"Status","data"=> 'status', "className"=> "text-center"],
		["name"=>"Selected Reward","data"=> 'price', "className"=> "text-center"],
		["name"=>"Paid Status","data"=> 'paid_status', "className"=> "text-center"],
		["name"=>"Updated At","data"=> 'updated_at', "className"=> "text-center"],
		["name"=>"Action","data"=> 'action', "className"=> "text-center", "bSortable"=> false],
     ];
@endphp


@section('content')
	<div class="container-fluid">
		@component('components.html.breadcrumb',[
    		'active'=> __('Introduction') ,
    	])@endcomponent
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-body">
						@include('panel.introduction.filter',['showUserList'=>true,'showVisaList'=>true])
						@include('components.html.datatable',['columns' => $columns,'route'=>MakeUrl('introductions.index')])
					</div>
				</div>
			</div>
		</div>
	</div>
	@include('panel.introduction.changeStatusIntroductionModal')
@endsection




