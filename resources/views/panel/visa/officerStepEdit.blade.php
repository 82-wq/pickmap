{{--<form action="{{ route('steps.update',['step'=>$step])  }}" method="POST"  class="formAjax" data-log="false" data-method="POST" data-table-reload="false">--}}
{{--	@csrf--}}
{{--	@method('PATCH')--}}
{{--	<div class="row">--}}
{{--		<input name="id" type="hidden" value="{{ $step->id }}">--}}
{{--		<input name="visa_id" type="hidden" value="{{ $step->visa_id }}">--}}
{{--		<input name="position" type="hidden" value="{{ $step->position }}">--}}
{{--		<input name="redirectBack" type="hidden" value="{{ url()->previous() }}">--}}
{{--		<div class="col-sm-12">--}}
{{--			@component('components.form.input',[--}}
{{--                'object' => $step,--}}
{{--                'name' => 'name',--}}
{{--                'label' => 'Item Name',--}}
{{--                'required' => 'required'--}}
{{--            ])@endcomponent--}}
{{--		</div>--}}

{{--		<div class="col-md-12">--}}
{{--			<button class="btn btn-success waves-effect width-md waves-light">{{ __("Save And Update") }}</button>--}}
{{--		</div>--}}
{{--	</div>--}}
{{--</form>--}}
