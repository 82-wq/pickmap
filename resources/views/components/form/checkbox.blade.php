<div class="form-group">
    <input type="checkbox"
           class="form-check-inline   mx-0 my-1 {{ isset($class) ? $class : '' }}"
           name="{{ $name }}"
           id="{{ isset($id) ? $id : $name }}"
           value="{{ isset($value) ? $value : '' }}"
            {{ isset($required) ? $required : '' }}
            {{ isset($attributes) ? $attributes : '' }}
            {{ isset($checked) ? 'checked' : '' }}>
    @if(isset($label))
        <label for="{{ $name }}" title="{{ isset($title) ? $title : '' }}" class="{{ isset($labelClass) ? $labelClass : '' }}">
            @if(isset($icon)) <i class="fa {{ $icon }}"></i> @endif
            {{ isset($label) ? __($label) : '' }}
            <i class="text-danger">{{ isset($required) ? '*' : "" }}</i>
        </label>
    @endif
    @include('components.form.error', ['name'=>$name])
</div>
