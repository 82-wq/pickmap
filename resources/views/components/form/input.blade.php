<div class="form-group " id="{{ isset($id) ? $id : $name }}-form-group" {{ isset($styleFormGroup) ? ('style='.$styleFormGroup) :  '' }}>
    @if(isset($label))
        <label for="{{ $name }}" title="{{ isset($title) ? $title : '' }}"
               class="mb-1 {{ isset($labelClass) ? $labelClass : '' }}">
            @if(isset($icon))
                <i class="fa {{ $icon }}"></i>
            @endif
            {{ isset($label) ? __($label) : '' }}
            <i class="text-danger">{{ isset($required) ? '*' : "" }}</i>
            <span class="more-info-text font-11 alert-text-input" id="{{ isset($id) ? $id : $name }}-alert-text"></span>
            <span class="text-danger font-11 ">{{ isset($alertTextLabel) ? __($alertTextLabel) : "" }}</span>
        </label>
    @endif


    <div class="{{ (isset($inputGroup) ? 'input-group' : '') }} {{ (isset($dropdown) ? 'dropdown' : '') }} position-relative">
        @if(isset($inputPrepend))
            <div class="input-group-text {{ isset($inputPrependClass) ? $inputPrependClass : '' }}"
                 id="{{ isset($inputPrependId) ? $inputPrependId : '' }}">
                {{ isset($inputPrependText) ? __($inputPrependText) : '' }}
            </div>
        @endif
        <input type="{{ isset($type) ? $type : 'text' }}"
               name="{{ $name }}"
               autocomplete="{{ isset($autocomplete) ? $autocomplete : 'off'}}"
               id="{{ isset($id) ? $id : $name }}"
               style="{{ isset($inputStyle) ? $inputStyle : '' }}"
               class="form-control  {{ isset($class) ? $class : '' }} {{ (isset($dropdown) ? 'dropdown-toggle' : '') }}"
               {{ (isset($dropdown) ? 'data-bs-toggle=dropdown aria-haspopup=true aria-expanded=false' : '') }}
               value="{{  old($name,(isset($object) ? $object->{$name} : (isset($value) ? $value : ''))) }}"
               placeholder="{{ isset($placeholder) ? __($placeholder) : '' }}"
            {{ isset($readonly) ? 'readonly=readonly ' : '' }}
            {{ isset($required) ? $required : '' }}
            dir="{{ isset($dir) ? $dir : 'auto' }}"
            {{ isset($attributes) ? $attributes : '' }} >
        @if(isset($inputAppend))
            <div class="input-group-text {{ isset($inputAppendClass) ? $inputAppendClass : '' }}"
                 id="{{ isset($inputAppendId) ? $inputAppendId : '' }}">
                {{ isset($inputAppendIconClass) ? '<i class="'.$inputAppendIconClass.'"></i>' : '' }}
                {{ isset($inputAppendText) ? __($inputAppendText) : '' }}
            </div>
        @endif

        @if(isset($dropdown))
            <div class="dropdown-menu min-h-dropdown-menu js-box-content"
                 id="{{ isset($id) ? $id : $name }}-dropdown-menu"

                 aria-labelledby="{{ isset($id) ? $id : $name }}" style="">
                {{--                 <a class="dropdown-item" href="javascript:void(0)">Action</a>--}}
            </div>
        @endif
    </div>
    @include('components.form.error', ['name'=>isset($name) ? $name : rand(11111,9999)])
</div>
