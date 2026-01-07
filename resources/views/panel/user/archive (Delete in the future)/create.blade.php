@extends(panelBladeType(), ["page_title"=> __("Create New User")])

@section('content')

    <div class="container-fluid">

        @component('components.html.breadcrumb',[
    		'active'=> __("Create New User") ,
    		'items' => [
    			['title'=>__('User'),'url'=>route('users.index')]
    		],
    	])@endcomponent

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body" id="createUserPage-body">
                        <form action="{{ route('users.store') }}" class="form-validate" method="post" id="quickForm" enctype="multipart/form-data">
                            <input type="hidden" name="lang" id="lang" value="en">
                            <input type="hidden" name="timezone" id="timezone" value="Asia/Tehran">
                            <input type="hidden" name="format_date" id="format_date" value="d/m/y">
                            <input type="hidden" name="theme" id="theme" value="horizontal">
                            @method('POST')
                            @csrf
                            <div class="row">
                                <div class="col-sm-12">
                                    @component('components.form.input',[
                                      'name' => 'avatar',
                                      'id' => 'avatar',
                                      'class' => 'dropify',
                                      'type' => 'file',
                                      'label'=>'Choose avatar',
                                      'attributes' =>'data-max-file-size=1M '
                                  ])@endcomponent
                                </div>
                                <div class="col-sm-12 mb-2">
                                    <h4 class="text-secondary">
                                        <i class="fe-log-in"></i>
                                        {{ __("User Login Information") }}
                                    </h4>
                                </div>
                                <div class="col-sm-4">
                                    @component('components.form.input',[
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
                                        'required'=>'required',
                                    ])@endcomponent
                                </div>
                                <div class="col-sm-4">
                                    @component('components.form.select',[
                                        'items' => \App\Constants\UserConstant::STATUSES,
                                        'name'=>'status',
                                        'label'=> 'Status',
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
                                       'name' => 'first_name',
                                       'label'=>'First name',
                                       'required' => 'required',
                                   ])@endcomponent
                                </div>
                                <div class="col-sm-3">
                                    @component('components.form.input',[
                                       'name' => 'last_name',
                                       'label'=>'Last name',
                                       'required' => 'required',
                                   ])@endcomponent
                                </div>
                                <div class="col-sm-3">
                                    @component('components.form.input' ,[
                                       'name' => 'en_first_name',
                                       'label'=>'En First Name',
                                       'required' => 'required',
                                       'class' => 'text-left ltr',

                                   ])@endcomponent
                                </div>
                                <div class="col-sm-3">


                                    @component('components.form.input',[
                                       'name' => 'en_last_name',
                                       'label'=>'En Last Name',
                                       'required' => 'required',
                                       'class' => 'text-left ltr',
                                   ])@endcomponent
                                </div>

                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label>
                                            {{ __("Mobile number") }}
                                            <span class="text-danger" style="direction: ltr">*</span>
                                        </label>
                                        <div class="input-group my-group">
                                            <input name="mobile"
                                                   id="mobile"
                                                   class="form-control inputNumberEn"
                                                   type="text" required="" style="direction: ltr">
                                            <input name="country_code" id="country_code" class="form-control text-center inputNumberEn" type="text" style="direction: ltr" ,style="max-width: 88px;border-radius: 5px 0 0 5px;" value="0098">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-3">
                                    @component('components.form.input',[
                                       'name'=>'national_code',
                                       'label'=> 'National Code',
                                       'class' => 'inputNumberEn',
                                   ])@endcomponent
                                </div>
                                <div class="col-sm-3">
                                    @component('components.form.input',[
                                        'name'=>'passport_number',
                                        'label'=> 'Passport Number',
                                        'class' => 'inputNumberEn',
                                        'class' => 'text-left ltr',
                                    ])@endcomponent
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-4">
                                    @component('components.form.select',[
                                        'name' => 'country_id',
                                        'class' => 'country_id',
                                        'label' => 'Country',
                                        'required' => 'required',
                                        'attributes' => 'onchange=getStateList(this) '
                                    ])@endcomponent
                                </div>
                                <div class="col-md-4">
                                    @component('components.form.select',[
                                        'name' => 'state_id',
                                        'class' => 'state_id',
                                        'label' => 'State',
                                        'required' => 'required',
                                         'attributes' => 'onchange=getCityList(this) '
                                    ])@endcomponent
                                </div>
                                <div class="col-md-4">
                                    @component('components.form.select',[
                                        'name' => 'city_id',
                                        'class' => 'city_id',
                                        'label' => 'City',
                                        'required' => 'required',
                                         'attributes' => ' '
                                    ])@endcomponent
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-2">
                                    @component('components.form.select',[
                                        'items'=> ['yes'=>'Married','no'=>'Single'],
                                        'itemsKeyValue'=> true,
                                        'name'=>'is_married',
                                        'label'=> 'Is Married',
                                        'required' => 'required',
                                    ])@endcomponent
                                </div>
                                <div class="col-sm-3">
                                    @component('components.form.input',[
                                        'name'=>'partner_name',
                                        'type'=>'text',
                                        'label'=> 'Partner Name',
                                    ])@endcomponent
                                </div>
                                <div class="col-sm-3">
                                    @component('components.form.input',[
                                        'name'=>'en_partner_name',
                                        'type'=>'text',
                                        'label'=> 'En Partner Name',
                                        'class' => 'text-left ltr',
                                    ])@endcomponent
                                </div>

                                <div class="col-sm-1">
                                    @component('components.form.input',[
                                        'name'=>'children_number',
                                        'type'=>'number',
                                        'label'=> 'Children Number',
                                    ])@endcomponent
                                </div>
                                <div class="col-sm-3">
                                    @component('components.form.input',[
                                        'name'=>'children_names',
                                        'type'=>'text',
                                        'label'=> 'Children Names',
                                    ])@endcomponent
                                </div>
                            </div>
                            <hr>
                            @role('superAdmin')
                            <!-- start User Permissions Information -->
                            <div class="row">
                                <div class="col-sm-12 mb-2">
                                    <h4 class="text-secondary">
                                        <i class="fe-lock"></i>
                                        {{ __("User Permissions Information") }}
                                    </h4>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="Role">{{ __("Roles") }}:<i class="text-danger">*</i></label>
                                        {!! RoleList(old('roles',[])) !!}
                                        @include('components.form.error',['name'=>'roles'])
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="permissions">{{ __("Permissions") }}
                                            :<i class="text-danger">*</i></label>
                                        {!! PermissionList(old('permissions', [] )) !!}
                                        @include('components.form.error',['name'=>'permissions'])
                                    </div>
                                </div>
                            </div>
                            @endrole
                            <div class="row">

                                <div class="col-sm-12 d-flex justify-content-between">
                                    <button type="submit" class="btn btn-success">{{ __("Save and update") }}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <!-- end card-body-->
                </div>
                <!-- end card-->
            </div>
            <!-- end col -->
        </div>
        <!-- end row -->
    </div>
@endsection

@push('js')

    <script>
        let CountryIDCreateAddressModal =0;
        let StateIDCreateAddressModal =0;
        let CityIDCreateAddressModal = 0;
        const  createUserPageParent = $("#createUserPage-body");
        $(document).ready(function (){
            getCountryList()
        });

        function getCountryList(){
            $.ajax({
                method: "get",
                url: '/api/v2/country',
                data: '',
                dataType: "json",

                success: function (response) {
                    let row = '<option hidden> choose item</option>';
                    $.each(response.data, function (key,value){
                        row += '<option value="'+value.id+'">'+value.full_name+'</option>';
                    })
                    createUserPageParent.find(".country_id").html(row);
                },

            });
        }

        function getStateList(object){
            CountryIDCreateAddressModal = $(object).val();
            let url = '/api/v2/country/'+CountryIDCreateAddressModal+'/state';
            $.ajax({
                method: "get",
                url: url,
                data: '',
                dataType: "json",

                success: function (response) {
                    let row = '<option hidden> choose item</option>';
                    $.each(response.data, function (key,value){
                        row += '<option value="'+value.id+'">'+value.full_name+'</option>';
                    })
                    createUserPageParent.find(".state_id").html(row);
                    createUserPageParent.find(".city_id").html('');
                },

            });
        }

        function getCityList(object){
            StateIDCreateAddressModal = $(object).val();
            let url = '/api/v2/country/'+CountryIDCreateAddressModal+'/state/'+StateIDCreateAddressModal+'/city';
            $.ajax({
                method: "get",
                url: url,
                data: '',
                dataType: "json",

                success: function (response) {
                    let row = '<option hidden> choose item</option>';
                    $.each(response.data, function (key,value){
                        row += '<option value="'+value.id+'">'+value.full_name+'</option>';
                    })
                    createUserPageParent.find(".city_id").html(row);
                },

            });
        }
    </script>

@endpush

