<div class="card">
    <div class="card-body">
        <form action="{{ route('users.update', $user) }}" method="post" id="quickForm" enctype="multipart/form-data">
            <input type="hidden" name="lang" id="lang" value="{{ $user->lang }}">
            <input type="hidden" name="timezone" id="timezone" value="{{ $user->timezone }}">
            <input type="hidden" name="format_date" id="format_date" value="{{ $user->format_date }}">
            <input type="hidden" name="theme" id="theme" value="{{ $user->theme }}">
            <input type="hidden" name="id" id="id" value="{{ $user->id }}">
            @csrf
            @method('PATCH')

            <div class="row">
                <div class="col-sm-12">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="avatar">{{ __("Choose avatar") }}</label>
                                <input type="file"
                                       name="avatar"
                                       class="dropify"
                                       id="avatar"
                                       data-max-file-size="1M"
                                       data-default-file="{{ old('avatar',(isset($user) && !empty($user->avatar) ? $user->avatar_url : null)) }}"/>
                                @include('components.form.error', ['name'=>'logo'])
                            </div>
                        </div>
                        <div class="col-sm-12 mb-2">
                            <h4 class="text-secondary">
                                <i class="fe-log-in"></i>
                                {{ __("User Login Information") }}
                            </h4>
                        </div>
                        <div class="col-sm-4">
                            @component('components.form.input',[
                                'object' => isset($user) ? $user : NULL,
                                'name' => 'email',
                                'type' => 'email',
                                'label' => 'Email',
                                'required'=>'required',
                            ])@endcomponent
                        </div>
                        <div class="col-sm-4">
                            @component('components.form.input',[
                                'name'=>'password',
                                'type'=>'text',
                                'label'=> 'Password',
                                'autocomplete' => 'off',
                            ])@endcomponent
                        </div>
                        <div class="col-sm-4">
                            @component('components.form.select',[
                                'items' => \App\Constants\UserConstant::STATUSES,
                                'name'=>'status',
                                'id'=>'statusUserEditForm',
                                'label'=> 'Status',
                                'selected' => isset($user) ? $user->status : NULL,
                                'required'=>'required',
                            ])@endcomponent
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-sm-12 mb-2">
                            <h4 class="text-secondary">
                                <i class="fe-info"></i>
                                {{ __("User Identity Information") }}
                            </h4>
                        </div>
                        <div class="col-sm-3">
                            @component('components.form.input',[
                                'object' => isset($user) ? $user : NULL,
                                'name' => 'first_name',
                                'label'=>'First name',
                                'required' => 'required',
                           ])@endcomponent
                        </div>
                        <div class="col-sm-3">
                            @component('components.form.input',[
                                'object' => isset($user) ? $user : NULL,
                                'name' => 'last_name',
                                'label'=>'Last name',
                                'required' => 'required',
                           ])@endcomponent
                        </div>
                        <div class="col-sm-3">
                            @component('components.form.input',[
                               'object' => isset($user) ? $user : NULL,
                               'name' => 'en_first_name',
                               'label'=>'En First Name',
                               'required' => 'required',
                           ])@endcomponent
                        </div>
                        <div class="col-sm-3">
                            @component('components.form.input',[
                               'object' => isset($user) ? $user : NULL,
                               'name' => 'en_last_name',
                               'label'=>'En Last Name',
                               'required' => 'required',
                           ])@endcomponent
                        </div>

                        <div class="col-sm-3">
                            <div class="form-group">
                                <label>
                                    {{ __("Mobile number") }}
                                    <span class="text-danger">*</span>
                                </label>
                                <div class="input-group my-group">
                                    <input name="mobile"
                                           id="mobile"
                                           class="form-control inputNumberEn"
                                           value="{{ isset($user) ? $user->mobile : '' }}"
                                           type="text" required="">
                                    <input name="country_code" id="country_code" class="form-control text-center inputNumberEn" type="text" style="max-width: 88px;border-radius: 5px 0 0 5px;" value="{{ isset($user) ? $user->country_code : '' }}">
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <x-country-select selected="{{ isset($user) ? $user->country_id : '' }}"/>
                        </div>
                        <div class="col-sm-3">
                            @component('components.form.input',[
                               'object' => isset($user) ? $user : NULL,
                               'name'=>'national_code',
                               'label'=> 'National Code',
                               'class' => 'inputNumberEn',
                           ])@endcomponent
                        </div>
                        <div class="col-sm-3">
                            @component('components.form.input',[
                                'object' => isset($user) ? $user : NULL,
                                'name'=>'passport_number',
                                'label'=> 'Passport Number',
                                'class' => 'inputNumberEn',
                            ])@endcomponent
                        </div>
                        <div class="col-sm-3">
                            @component('components.form.select',[
                                'items'=> ['yes'=>'Married','no'=>'Single'],
                                'itemsKeyValue'=> true,
                                'selected' => isset($user) ? $user->is_married : '',
                                'name'=>'is_married',
                                'label'=> 'Is Married',
                                'required' => 'required',
                            ])@endcomponent
                        </div>
                        <div class="col-sm-3">
                            @component('components.form.input',[
                                'object' => isset($user) ? $user : NULL,
                                'name'=>'partner_name',
                                'type'=>'text',
                                'label'=> 'Partner Name',
                            ])@endcomponent
                        </div>
                        <div class="col-sm-3">
                            @component('components.form.input',[
                                'object' => isset($user) ? $user : NULL,
                                'name'=>'en_partner_name',
                                'type'=>'text',
                                'label'=> 'En Partner Name',
                            ])@endcomponent
                        </div>

                        <div class="col-sm-1">
                            @component('components.form.input',[
                                'object' => isset($user) ? $user : NULL,
                                'name'=>'children_number',
                                'type'=>'number',
                                'label'=> 'Children Number',
                            ])@endcomponent
                        </div>
                        <div class="col-sm-2">
                            @component('components.form.input',[
                                'object' => isset($user) ? $user : NULL,
                                'name'=>'children_names',
                                'type'=>'text',
                                'label'=> 'Children Names',
                            ])@endcomponent
                        </div>

                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12 d-flex justify-content-between">
                    <button type="submit" class="btn btn-success">{{ __("Save and update") }}</button>
                </div>
            </div>
        </form>
    </div>
</div>

