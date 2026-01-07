<div class="form-group">
    <label for="user_id">
        {{ __("Creator") }}
        <span class="text-danger">*</span>
    </label>
    <select id="{{ isset($id) ? $id : 'user_id' }}"
            name="{{ isset($multiple) && $multiple ? (isset($name) ? $name.'[]' : 'user_id[]') : (isset($name) ? $name : 'user_id')}}"
            {{ isset($multiple) && $multiple ? 'multiple="multiple"' : '' }}
            {{ $attributes->merge(['class' => 'select2 form-control ' . (isset($selectClass) ? $selectClass : 'user_id')]) }} >
        @if($filter)
            <option value="" {{ request()->get((isset($name) ? $name : 'user_id')) == '' ? 'selected' : '' }}>{{ __("All Items") }}</option>
        @endif
        @foreach($userList as $user)
            <option value="{{ $user->id }}" {{ request()->get(isset($name) ? $name : 'user_id') == $user->id ? 'selected' : '' }}>{{ $user->full_name }}</option>
        @endforeach
    </select>
    @include('components.form.error', ['name'=>(isset($name) ? $name : 'user_id')])
</div>
