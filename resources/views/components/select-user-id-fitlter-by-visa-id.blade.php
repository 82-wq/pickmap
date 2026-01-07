<div class="form-group">
    <label for="{{ isset($id) ? $id : 'user_id' }}">
        {{ isset($label) ? __($label) : __("Client name") }}
        <span class="text-danger">*</span>
    </label>
    <select id="{{ isset($id) ? $id : (isset($name) ? $name : 'user_id') }}"
            name="{{ isset($name) ? $name : 'user_id' }}"
            class="select2 form-control {{ isset($class) ? $class : ' user_id' }}" >
        @if($filter)
            <option value="" {{ request()->get((isset($name) ? $name : 'user_id')) == '' ? 'selected' : '' }}>{{ __("All Items") }}</option>
        @endif
        @php
            $applyIds = \App\Models\Apply::query()->where(['visa_id' => $visaId])->pluck('user_id')->toArray();
            $userList = \App\Models\User::query()->whereIn('id', $applyIds)->get();
        @endphp
        @if(isset($userList))
                @foreach($userList as $user)
                    <option value="{{ $user->id }}" {{ request()->get((isset($name) ? $name : 'user_id')) == $user->id ? 'selected' : '' }}>{{ $user->full_name }}</option>
                @endforeach
        @endif

    </select>
    @include('components.form.error', ['name'=>(isset($name) ? $name : 'user_id')])
</div>
