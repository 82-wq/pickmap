<form action="{{ isset($user) ? route('users.update', $user) : route('users.store') }}" method="post" id="quickForm" enctype="multipart/form-data">
    <input type="hidden" name="redirectBack" value="{{ url()->full() }}">
    @csrf
    @if(isset($user))
        @method('patch')
        <input type="hidden" name="id" id="id" value="{{ $user->id }}">
    @endif
    <div class="row">
        <div class="col-sm-5">

            <div class="form-group">
                <label for="Role">{{ __("Roles") }}:<i class="text-danger">*</i></label>
                {!! RoleList(old('roles',isset($user) ? $user->roles->pluck('id')->toArray() : [] )) !!}
                @include('components.form.error',['name'=>'roles'])
            </div>

            <div class="form-group">
                <label for="permissions">{{ __("Permissions") }}
                    :<i class="text-danger">*</i></label>
                {!! PermissionList(old('permissions',isset($user) ? $user->permissions->pluck('id')->toArray() : [] )) !!}
                @include('components.form.error',['name'=>'permissions'])
            </div>

        </div>
        <div class="col-md-7">
            <br><br>
            <img src="{{ asset('/assets/panel/images/Roles-and-Authorization-1.gif') }}" class="img-responsive w-100" alt="">
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12 d-flex justify-content-between">
            <button type="submit" class="btn btn-success">{{ __("Save and update") }}</button>
        </div>
    </div>
</form>