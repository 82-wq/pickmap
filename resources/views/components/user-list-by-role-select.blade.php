<div class="form-group" {{ isset($styleFormGroup) ? ('style='.$styleFormGroup) :  '' }}>
    <label for="{{  isset($id) ? $id : $name }}">
        {{ __($title) }}
        <span class="text-danger">{{ isset($required) && $required == 'true' ? '*' : '' }}</span>
    </label>
    <select id="{{ isset($id) ? $id : $name }}" name="{{$name}}"
            {{ $attributes->merge(['class' => 'select2 form-control ']) }}>
        <option value="">{{ __("All Items") }}</option>
        @foreach($userList as $user)
            <option value="{{ $user->id }}" {{ $selected == $user->id ? 'selected' : '' }} data-disabled="{{ $user->status == 'suspend' ? 'true' : 'false' }}">
                {{ $user->full_name }}
                {{ $user->status == 'suspend' ? '(غیر فعال)' : '' }}

            </option>
        @endforeach
    </select>
    @include('components.form.error', ['name'=>$name])
</div>

