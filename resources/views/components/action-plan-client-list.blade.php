<div class="form-group">
    <label for="client_id">
        {{ __("Client name") }}
    </label>
    <select id="client_id"
            name="{{ isset($multiple) && $multiple ? 'client_id[]' : 'client_id' }}"
        {{ isset($multiple) && $multiple ? 'multiple="multiple"' : '' }}
        {{ $attributes->merge(['class' => 'select2 form-control']) }} >
        @if($filter)
            <option value="" {{ request()->get('client_id') == '' ? 'selected' : '' }}>{{ __("All Items") }}</option>
        @endif
        @foreach($users as $user)
            <option
                value="{{ $user->id }}" {{ request()->get('client_id') == $user->id ? 'selected' : '' }}>{{ $user->full_name }}</option>
        @endforeach
    </select>
</div>
