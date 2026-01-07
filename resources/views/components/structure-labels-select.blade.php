<div class="form-group">
    <label for="{{ isset($id) ? $id : 'structure_label_id' }}">
        {{ isset($label) ? __($label) : __("Structure label") }}
    </label>
    <select id="{{ isset($id) ? $id : (isset($name) ? $name : 'structure_label_id') }}"
            name="{{ isset($name) ? $name : 'structure_label_id' }}"
            class="select2 form-control {{ isset($class) ? $class : ' structure_label_id' }}  "
        {{ isset($attributes) ? $attributes : '' }}
    >
        @if(isset($filter) && $filter)
            <option value="">{{ __("All Items") }}</option>
        @endif
        @if(isset($placeholder))
            <option value="" hidden>{{ isset($translate) && !$translate ?  $placeholder : __($placeholder) }}</option>
        @endif
        @if(isset($pleasechoose))
            <option value="">{{ isset($translate) && !$translate ?  'Please choose' : __("Please choose")}}</option>
        @endif
        @foreach(\App\Models\structureLabel::get() as $item)
            <option value="{{ $item->id }}">{{ $item->full_name }}</option>
        @endforeach
    </select>
    @include('components.form.error', ['name'=>(isset($name) ? $name : 'structure_label_id')])
</div>
