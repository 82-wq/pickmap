<div class="form-group">
    @if(isset($label))
        <label for="{{ isset($id) ? $id : (isset($name) ? $name : '') }}" title="{{ isset($title) ? $title : '' }}" class="">
            @if(isset($icon)) <i class="fa {{ $icon }}"></i> @endif
            {{ isset($label) ? __($label) : '' }}
            <i class="text-danger">{{ isset($required) ? '*' : "" }}</i>
        </label>
    @endif
    <select class="form-control {{ isset($class) ? $class : '' }} {{ isset($select2) && $select2 == false ? '' : 'select2'  }}"
            {{ isset($name) ? 'name='.$name : ''}}
            data-width="100%"
            id="{{ isset($id) ? $id : (isset($name) ? $name : '') }}"
            {{ isset($multiple) ? 'multiple=multiple' : '' }}
            {{ isset($attributes) ? $attributes : '' }}
            {{ isset($required) ? $required : '' }}>
        @if(isset($filter) && $filter)
            <option value="">{{ __("All Items") }}</option>
        @endif
        @if(isset($placeholder))
            <option value="0" hidden >{{ __($placeholder) }}</option>
        @endif
        @if(isset($items) && sizeof($items) > 0)
                @foreach($items as $key  => $item)
                    <option value="{{  isset($item['key']) ? $item['key'] : $item['value'] }}"
                            data-mask="{{ isset($item['mask']) ? $item['mask'] : '' }}"
                            data-min="{{ $item['min'] }}"
                            data-max="{{ $item['max'] }}">
                        {{ $item['value'] }}
                    </option>
                @endforeach
{{--            @if(isset($itemsKeyValue))--}}
{{--                @foreach($items as $key  => $item)--}}
{{--                    <option value="{{ $key }}" {{  old($name,(isset($object) ? $object->{$name} : (isset($selected) ? $selected : ''))) == ((string)$key) ? 'selected' : '' }}>{{ __($item) }}</option>--}}
{{--                @endforeach--}}
{{--            @else--}}
{{--                @foreach($items as $item)--}}
{{--                    <option value="{{ $item }}" {{  old($name,(isset($object) ? $object->{$name} : (isset($selected) ? $selected : ''))) == $item ? 'selected' : '' }}>{{ __($item) }}</option>--}}
{{--                @endforeach--}}
{{--            @endif--}}
        @endif
    </select>
    @if(isset($name))
        @include('components.form.error', ['name'=>$name])
    @endif
</div>