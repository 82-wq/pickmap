<form action="{{ isset($user) ? route('users.update', $user) : route('users.store') }}" method="post" id="quickForm" enctype="multipart/form-data">
	<input type="hidden" name="redirectBack" value="{{ url()->full() }}">
	@csrf
	@if(isset($user))
		@method('patch')
		<input type="hidden" name="id" id="id" value="{{ $user->id }}">
	@endif
	<div class="row">
		<div class="col-md-8">
			<div class="row">
				<div class="col-md-6">
					<div class="mb-3">
						<label class="form-check-label" for="detached">
							<img src="{{ asset('/assets/panel/images/detached.png') }}" class="img-responsive w-100" alt="">
							<p class="font-15 mt-2">
								<input class="form-check-input" type="radio" name="theme"  id="detached" value="detached" {{ isset($user) && $user->theme == 'detached' ? 'checked' : ''  }}>
								{{ __('Detached') }}
							</p>
						</label>
					</div>
				</div>
				<div class="col-md-6">
					<div class="mb-3">
						<label class="form-check-label" for="horizontal">
							<img src="{{ asset('/assets/panel/images/horizontal.png') }}" class="img-responsive w-100" alt="">
							<p class="font-15 mt-2">
								<input class="form-check-input" type="radio" name="theme" id="horizontal" value="horizontal" {{ isset($user) && $user->theme == 'horizontal' ? 'checked' : ''  }}>
								{{ __('Horizontal') }}
							</p>
						</label>
					</div>
				</div>
				<div class="col-md-6">
					<div class="mb-3">
						<label class="form-check-label" for="two-tone-icons">
							<img src="{{ asset('/assets/panel/images/two-tone-icons.png') }}" class="img-responsive w-100" alt="">
							<p class="font-15 mt-2">
								<input class="form-check-input" type="radio" name="theme" id="two-tone-icons" value="two-tone-icons" {{ isset($user) && $user->theme == 'two-tone-icons' ? 'checked' : ''  }}>
								{{ __('Two Tone Icons') }}
							</p>
						</label>
					</div>
				</div>
				<div class="col-md-6">
					<div class="mb-3">
						<label class="form-check-label" for="vertical">
							<img src="{{ asset('/assets/panel/images/vertical.png') }}" class="img-responsive w-100" alt="">
							<p class="font-15 mt-2">
								<input class="form-check-input" type="radio" name="theme" id="vertical" value="vertical" {{ isset($user) && $user->theme == 'vertical' ? 'checked' : ''  }}>
								{{ __('Vertical') }}
							</p>
						</label>
					</div>
				</div>
			</div>
		</div>
		<div class="col-md-4">
			<div class="row">
				<div class="col-sm-12">
					@component('components.form.select',[
                        'label' => 'Can User Change Theme?',
                        'name' => 'can_change_theme',
                        'items' => ['0'=>'No','1'=>'Yes'],
                        'itemsKeyValue'=>true,
                        'required' => 'required',
                        'selected' => MagicOld('can_change_theme',$user)
                    ])@endcomponent
				</div>
				<div class="col-sm-12">
					@component('components.form.select',[
                        'label' => 'Can User Change Theme Details?',
                        'name' => 'can_change_theme_details',
                        'items' => ['0'=>'No','1'=>'Yes'],
                        'itemsKeyValue'=>true,
                        'required' => 'required',
                        'selected' => MagicOld('can_change_theme_details',$user)
                    ])@endcomponent
				</div>
				<div class="col-sm-12">
					<pre class="codeShow h-100">{{ json_encode($user->theme_details, JSON_PRETTY_PRINT) }}</pre>
				</div>
			</div>
		</div>
	</div>
	<div class="row">
		<div class="col-sm-12 d-flex justify-content-between">
			<button type="submit" class="btn btn-success">{{ __("Save and update") }}</button>
		</div>
	</div>
</form>