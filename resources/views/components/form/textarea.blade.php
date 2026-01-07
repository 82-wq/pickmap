<div class="form-group {{ isset($classFormGroup) ? $classFormGroup :  '' }}"  {{ isset($styleFormGroup) ? ('style='.$styleFormGroup) :  '' }}>
	<label for="{{ isset($id) ? $id : $name }}" title="{{ isset($title) ? $title : '' }}" class="">
		@if(isset($icon)) <i class="fa {{ $icon }}"></i> @endif
		{{ isset($label) ? __($label) : '' }}
		<i class='text-danger'>{{ isset($required) ? "*" : "" }}</i>
	</label>
	<textarea name="{{ $name }}"
              id="{{ isset($id) ? $id : $name }}"
			  dir="{{ isset($dir) ? $dir : 'auto' }}"
			  placeholder="{{ isset($placeholder) ? __($placeholder) :  ' ' }}"
			  class="form-control rounded-3 {{ isset($class) ? $class : '' }}"
			 {{ isset($cols) ? ('cols='.$cols) : '' }}
			 {{ isset($rows) ? ('rows='.$rows) : '' }}
			 {{ isset($required) ? $required : '' }}
			{{ isset($attributes) ? $attributes : '' }}>{{ old($name, (isset($object) ? $object->{$name} : (isset($value) ? $value : ''))) }}</textarea>
	@include('components.form.error', ['name'=>$name])
</div>
