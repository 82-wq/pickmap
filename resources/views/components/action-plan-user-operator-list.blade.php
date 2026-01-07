<div class="form-group">
    <label for="user_id">
        {{ __("Assignee") }}
    </label>
    <select id="assignee_id"
            name="{{ isset($multiple) && $multiple ? 'assignee_id[]' : 'assignee_id' }}"
        {{ isset($multiple) && $multiple ? 'multiple="multiple"' : '' }}
        {{ $attributes->merge(['class' => 'select2 form-control user_id ']) }} >
        @if($filter)
            <option value="" {{ request()->get('assignee_id') == '' ? 'selected' : '' }}>{{ __("All Items") }}</option>
        @endif
        @foreach($userList as $user)
            <option
                value="{{ $user->id }}" {{ request()->get('assignee_id') == $user->id ? 'selected' : '' }}>{{ $user->full_name }}</option>
        @endforeach
    </select>
</div>
