<div class="form-group">
    <label for="creator_id">
        {{ __("Creator") }}
    </label>
    <select id="creator_id"
            name="{{ isset($multiple) && $multiple ? 'creator_id[]' : 'creator_id' }}"
        {{ isset($multiple) && $multiple ? 'multiple="multiple"' : '' }}
        {{ $attributes->merge(['class' => 'select2 form-control creator_id ']) }} >
        @if($filter)
            <option value="" {{ request()->get('creator_id') == '' ? 'selected' : '' }}>{{ __("All Items") }}</option>
        @endif
        @foreach($userList as $user)
            <option
                value="{{ $user->id }}" {{ request()->get('creator_id') == $user->id ? 'selected' : '' }}>{{ $user->full_name }}</option>
        @endforeach
    </select>
</div>
