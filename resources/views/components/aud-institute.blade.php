<div class="form-group">
    <label for="{{ isset($id) ? $id :  (isset($name) ? $name : 'institute_id') }}">
        {{ isset($label) ? __($label) : __("Institute of australia") }}
        <span class="text-danger"></span>
    </label>
    <select id="{{ isset($id) ? $id : (isset($name) ? $name : 'institute_id') }}"
            name="{{isset($name) ? $name : 'institute_id'}}" {{ $attributes->merge(['class' => 'select2 form-control institute_id ']) }} >
        @if(isset($filter) && $filter)
            <option value="" {{ request()->get((isset($name) ? $name : 'institute_id'))  == '' ? 'selected' : '' }}>{{ __("All Items") }}</option>
        @endif
        @if($AUDStates = \App\Models\Institute::query()->where(['country_id'=>14])->select(['id','name'])->get())
            @foreach($AUDStates as $AUDState)
                <option value="{{ $AUDState->id }}" {{ isset($selected) && $selected == $AUDState->id ? 'selected' : '' }}>
                    {{ $AUDState->name }}
                </option>
            @endforeach
        @endif
    </select>
    @include('components.form.error', ['name'=>(isset($name) ? $name : 'institute_id')])
</div>
