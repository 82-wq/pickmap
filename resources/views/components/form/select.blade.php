<div class="form-group {{ isset($classFormGroup) ? $classFormGroup :  '' }}" {{ isset($styleFormGroup) ? ('style='.$styleFormGroup) :  '' }}>
    @if(isset($label))
        <label for="{{ isset($id) ? $id : (isset($name) ? $name : '') }}" title="{{ isset($title) ? $title : '' }}" class="mb-1 ">
            @if(isset($icon)) <i class="fa {{ $icon }}"></i> @endif
            {{ isset($label) ? __($label) : '' }}
            <i class="text-danger">{{ isset($required) ? '*' : "" }}</i>
        </label>
    @endif
    <select class="form-control {{ isset($class) ? $class : '' }} {{ isset($select2) && $select2 == false ? '' : 'select2'  }}"
            {{ isset($name) ? 'name='. (isset($multiple) ? ($name.'[]') : $name) : ''}}
            data-width="100%"
            id="{{ isset($id) ? $id : (isset($name) ? $name : '') }}"
            onchange="{{ isset($onchange) ? $onchange : '' }}"
            {{ isset($multiple) ? 'multiple=multiple' : '' }}
            {{ isset($attributes) ? $attributes : '' }}
            {{ isset($required) ? $required : '' }}>
        @if(isset($filter) && $filter)
            <option value="">{{ __("All Items") }}</option>
        @endif
        @if(isset($placeholder))
            <option value="0" hidden >{{ isset($translate) && !$translate ?  $placeholder : __($placeholder) }}</option>
        @endif
        @if(isset($pleasechoose))
            <option value="" >{{ isset($translate) && !$translate ?  'Please choose' : __("Please choose")}}</option>
        @endif
        @if(isset($items) && sizeof($items) > 0)
            @if(isset($itemsKeyValue))
                @foreach($items as $key  => $item)
                    <option value="{{ $key }}" {{  old($name,(isset($object) ? $object->{$name} : (isset($selected) ? $selected : ''))) == ((string)$key) ? 'selected' : '' }}>{{ isset($translate) && !$translate ? $item : __($item) }}</option>
                @endforeach
            @else
                @foreach($items as $item)
                    <option value="{{ $item }}" {{  old($name,(isset($object) ? $object->{$name} : (isset($selected) ? $selected : ''))) == $item ? 'selected' : '' }}>{{ isset($translate) && !$translate ? $item : __($item) }}</option>
                @endforeach
            @endif
        @endif
    </select>
    @if(isset($name))
        @include('components.form.error', ['name'=>$name])
    @endif
</div>
