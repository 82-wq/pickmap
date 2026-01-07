
<div id="edit-user-form-section">
    <form action="{{ isset($user) ? route('users.update', $user) : route('users.store') }}" method="post" id="quickForm" enctype="multipart/form-data">
        <input type="hidden" name="lang" id="lang" value="{{ !empty($user->lang) ? $user->lang : 'fa' }}">
        <input type="hidden" name="timezone" id="timezone" value="{{ !empty($user->timezone) ? $user->timezone : 'Asia/Tehran' }}">
        <input type="hidden" name="format_date" id="format_date" value="{{ !empty($user->format_date) ? $user->format_date : 'd/m/y' }}">
        <input type="hidden" name="theme" id="theme" value="{{ !empty($user->theme) ? $user->theme : 'horizontal' }}">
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
                           'label'=>'English name according to passport',
                           'required' => 'required',
                           'class' => 'text-left ltr',
                           'attributes'=>'dir=ltr '
                       ])@endcomponent
                    </div>
                    <div class="col-sm-3">
                        @component('components.form.input',[
                           'object' => isset($user) ? $user : NULL,
                           'name' => 'en_last_name',
                           'label'=>'English family name according to passport',
                           'required' => 'required',
                           'class' => 'text-left ltr',
                           'attributes'=>'dir=ltr '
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
                                       id="mobile" dir=ltr
                                       class="form-control text-left ltr inputNumberEn"
                                       value="{{ isset($user) ? $user->mobile : '' }}"
                                       type="text" required="">
                                <input name="country_code" id="country_code" class="form-control text-center inputNumberEn" type="text" style="max-width: 88px;border-radius: 5px 0 0 5px;" value="0098">
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        @component('components.form.input',[
                           'object' => isset($user) ? $user : NULL,
                           'name'=>'national_code',
                           'label'=> 'National Code',
                           'class' => 'inputNumberEn',
                           'class' => 'text-left ltr',
                           'attributes'=>'dir=ltr '
                       ])@endcomponent
                    </div>
                    <div class="col-sm-3">
                        @component('components.form.input',[
                            'object' => isset($user) ? $user : NULL,
                            'name'=>'passport_number',
                            'label'=> 'Passport Number',
                            'class' => 'inputNumberEn',
                           'class' => 'text-left ltr',
                           'attributes'=>'dir=ltr '
                        ])@endcomponent
                    </div>
                    <hr>
                    <div class="col-md-4">
                        @component('components.form.select',[
                            'name' => 'country_id',
                            'class' => 'country_id',
                            'label' => 'Country of residence',
                            'required' => 'required',
                            'attributes' => 'onchange=getStateListEditUser(this) '
                        ])@endcomponent
                    </div>
                    <div class="col-md-4">
                        @component('components.form.select',[
                            'name' => 'state_id',
                            'class' => 'state_id',
                            'label' => 'State of residence',
                             'required' => 'required',
                             'attributes' => 'onchange=getCityListEditUser(this) '
                        ])@endcomponent
                    </div>
                    <div class="col-md-4">
                        @component('components.form.select',[
                            'name' => 'city_id',
                            'class' => 'city_id',
                            'label' => 'City of residence',
                             'required' => 'required',
                             'attributes' => ' '
                        ])@endcomponent
                    </div>
                    <hr>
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
                           'class' => 'text-left ltr',
                           'attributes'=>'dir=ltr '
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



@push('js')
    <script>
        let parentEditUserFormSection = $("#edit-user-form-section");
        let CountryIDEditApply = {{ isset($user) && $user->country_id ? $user->country_id : 0}};
        let StateIDEditApply = {{ isset($user) && $user->state_id ? $user->state_id : 0 }};
        let CityIDEditApply = {{ isset($user) && $user->city_id ? $user->city_id : 0}};

        $(document).ready(function () {
            delayToRun(function (){ getCountryListEditUser()},200)
            delayToRun(function (){ getStateListEditUser()},400)
            delayToRun(function (){ getCityListEditUser()},600)



        })


        function getCountryListEditUser() {
            let selected = CountryIDEditApply;
            $.ajax({
                method: "get",
                url: '{{ url('/api/v2/country') }}',
                data: '',
                dataType: "json",

                success: function (response) {
                    let row = '<option value="0"> choose item</option>';
                    $.each(response.data, function (key, value) {
                        row += '<option '+ (value.id == selected ? "selected" : "") +' value="' + value.id + '">' + value.full_name + '</option>';
                    })
                    parentEditUserFormSection.find(".country_id").html(row).select2();
                },

            });
        }

        function getStateListEditUser(object) {
            parentEditUserFormSection.find(".city_id").html('<option value="0"> choose item</option>').select2();
            CountryIDEditApply = object ? $(object).val() : CountryIDEditApply;
            let selected = StateIDEditApply;
            let url = '{{ url('/api/v2/country') }}/' + CountryIDEditApply + '/state';
            $.ajax({
                method: "get",
                url: url,
                data: '',
                dataType: "json",

                success: function (response) {
                    let row = '<option value="0"> choose item</option>';
                    $.each(response.data, function (key, value) {
                        row += '<option '+ (value.id == selected ? "selected" : "") +' value="' + value.id + '">' + value.full_name + '</option>';
                    })
                    parentEditUserFormSection.find(".state_id").html(row).select2();
                },

            });
        }

        function getCityListEditUser(object) {
            StateIDEditApply = object ? $(object).val() : StateIDEditApply;
            let url = '{{ url('/api/v2/country') }}/' + CountryIDEditApply + '/state/' + StateIDEditApply + '/city';

            let selected = CityIDEditApply;
            $.ajax({
                method: "get",
                url: url,
                data: '',
                dataType: "json",

                success: function (response) {
                    let row = '<option value="0" > choose item</option>';
                    $.each(response.data, function (key, value) {
                        row += '<option  '+ (value.id == selected ? "selected" : "") +' value="' + value.id + '">' + value.full_name + '</option>';
                    })
                    parentEditUserFormSection.find(".city_id").html(row).select2();
                },

            });
        }
    </script>

@endpush