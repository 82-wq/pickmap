@if($data->getStatus() == \App\Constants\InstituteConstant::STATUS_DRAFT)
	<div class="alert alert-light" role="alert">
		<i class="fa fa-times"></i>
		{{ __('This post is draft yet. Do you want to publish?') }}
		<button onclick="StatusForm('{{ \App\Constants\InstituteConstant::STATUS_PUBLISH }}');"
				class="btn btn-sm btn-info d-block w-100 my-2">
			{{ __("Publish Now") }}
		</button>
	</div>
@elseif($data->getStatus() == \App\Constants\InstituteConstant::STATUS_PUBLISH)
	<div class="alert alert-light" role="alert">
		<i class="fa fa-check"></i>
		<span class="text-success">{{ __('Post published') }}</span>
		<button onclick="StatusForm('{{ \App\Constants\InstituteConstant::STATUS_DRAFT }}');"
				class="btn btn-sm btn-warning d-block w-100 my-2">
			{{ __("Set this to draft") }}
		</button>
	</div>
@endif
