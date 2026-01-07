<div class="form-group">
    <label for="{{ $id ? $id :  ($name ? $name : 'audStates_id') }}">
        {{ $label ? __($label) : __("States of Australia") }}
        <span class="text-danger"></span>
    </label>
    <select id="{{ $id ? $id : ($name ? $name : 'audStates_id') }}"
            name="{{$name ? $name : 'audStates_id'}}" {{ $attributes->merge(['class' => 'select2 form-control audStates_id ']) }} >
        @if(isset($filter) && $filter)
            <option value="" {{ request()->get(($name ? $name : 'audStates_id'))  == '' ? 'selected' : '' }}>{{ __("All Items") }}</option>
        @endif
        @if($AUDStates = \App\Models\State::query()->where(['country_id'=>14])->select(['id','name'])->get())
            @foreach($AUDStates as $AUDState)
                <option
                    value="{{ $AUDState->id }}" {{ isset($selected) && $selected == $AUDState->id ? 'selected' : '' }}>{{ $AUDState->name }}</option>
            @endforeach
        @endif
    </select>
    @include('components.form.error', ['name'=>($name ? $name : 'audStates')])
</div>
