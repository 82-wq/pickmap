<div class="form-group2">
    <label for="{{ isset($id) ? $id : 'user_id' }}">
        {{ isset($label) ? __($label) : __("Client name") }}
        <span class="text-danger">*</span>
    </label>
    <select id="{{ isset($id) ? $id : (isset($name) ? $name : 'user_id') }}"
            name="{{ isset($multiple) && $multiple ? (isset($name) ? $name.'[]' : 'user_id[]') : (isset($name) ? $name : 'user_id')}}"
            {{ $attributes->merge(['class' => 'select2 form-control ' . (isset($class) ? $class : ' user_id' ) . (isset($selectClass) ? $selectClass : ' user_id')]) }}
            {{ isset($multiple) && $multiple ? 'multiple="multiple"' : '' }}>
        @if($filter)
            <option value="" {{ request()->get((isset($name) ? $name : 'user_id')) == '' ? 'selected' : '' }}>{{ __("All Items") }}</option>
        @endif
        @foreach($userList as $user)
            <option value="{{ $user->id }}" {{ request()->get((isset($name) ? $name : 'user_id')) == $user->id ? 'selected' : '' }}>{{ $user->full_name }} ({{ $user->national_code }})</option>
        @endforeach
    </select>
    @include('components.form.error', ['name'=>(isset($name) ? $name : 'user_id')])
</div>
