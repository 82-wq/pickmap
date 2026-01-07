<div class="form-group">
    <label for="{{  isset($id) ?? $name?$name:'user_operator_student_id' }}">
        {{ isset($label) ? __($label) : "" }}
    </label>
    <select id="{{ isset($id) ?? $name?$name:'user_operator_student_id' }}" name="{{$name?$name:'user_operator_student_id'}}"
        {{ $attributes->merge(['class' => 'select2 form-control ']) }}
        {{ isset($required) ? 'required' : '' }}
    >
        @if(isset($placeholder) && $placeholder)
            <option value="0" hidden>{{ __($placeholder) }}</option>
        @endif
        @if(isset($all_item) && $all_item)
            <option value="">{{ __("All Items") }}</option>
        @endif
        @if(isset($userList) && !empty($userList))
            @foreach($userList as $user)
                <option
                    value="{{ $user->id }}" {{ $selected == $user->id ? 'selected' : '' }}>
                    {{ $user->full_name }}
                    {{ $user->status == 'suspend' ? '(غیر فعال)' : '' }}
                </option>
            @endforeach
        @endif
    </select>
    @include('components.form.error', ['name'=>$name?$name:'user_operator_student_id'])
</div>

