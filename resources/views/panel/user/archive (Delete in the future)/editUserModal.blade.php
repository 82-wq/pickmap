<div class="modal fade" id="editUserModal" role="dialog" aria-labelledby="editUserModal"
     aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content" id="modal_body">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="user-edit-info-modal-body">
                <form action="#"
                      class="formAjax"
                      data-close-modal-after="true"
                      data-modal-id="editUserModal"
                      data-reload-function="true"
                      data-function-name="reloadUserData"
                      data-function-run-delay="0"
                      data-flash="true"
                      data-method="PATCH"
                      data-log="false"
                      method="POST" >
                    <input type="hidden" name="user_id"  value="{{ request()->get('visa_id') }}">
                    <input type="hidden" name="visa_id"  value="{{ request()->get('visa_id') }}">
                    <input type="hidden" name="apply_id" value="{{ request()->get('apply_id') }}">
                    <input type="hidden" name="lang" id="lang" value="fa">
                    <input type="hidden" name="timezone" id="timezone" value="Asia/Tehran">
                    <input type="hidden" name="format_date" id="format_date" value="">
                    <input type="hidden" name="theme" id="theme" value="">
                    <input type="hidden" name="id" id="id" value="">
                    @csrf
                    @method("PATCH")

                    <div class="row">
                        <div class="col-sm-12">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group" id="avatarBox"></div>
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
                                    ])@endcomponent
                                </div>
                                <div class="col-sm-4">
                                    @component('components.form.select',[
                                        'items' => \App\Constants\UserConstant::STATUSES,
                                        'name'=>'status',
                                        'id'=>'statusUserEditFormModal',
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
                                    @component('components.form.input',[
                                       'name' => 'en_first_name',
                                       'label'=>'En First Name',
                                       'required' => 'required',
                                   ])@endcomponent
                                </div>
                                <div class="col-sm-3">
                                    @component('components.form.input',[
                                       'name' => 'en_last_name',
                                       'label'=>'En Last Name',
                                       'required' => 'required',
                                   ])@endcomponent
                                </div>

                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="mobile" for="country_code">
                                            {{ __("Mobile number") }}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group my-group">
                                            <input name="mobile"
                                                   id="mobile"
                                                   class="form-control inputNumberEn"
                                                   value=""
                                                   type="text" required="">
                                            <input name="country_code" id="country_code" class="form-control text-center inputNumberEn" type="text" style="max-width: 88px;border-radius: 5px 0 0 5px;" value="">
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
                                    ])@endcomponent
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    @component('components.form.select',[
                                        'name' => 'country_id',
                                        'class' => 'country_id',
                                        'label' => 'Country of birth',
                                        'required' => 'required',
                                        'attributes' => 'onchange=getStateListEditUserModal(this) '
                                    ])@endcomponent
                                </div>
                                <div class="col-md-4">
                                    @component('components.form.select',[
                                        'name' => 'state_id',
                                        'class' => 'state_id',
                                        'label' => 'State of birth',
                                        'required' => 'required',
                                         'attributes' => 'onchange=getCityListEditUserModal(this) '
                                    ])@endcomponent
                                </div>
                                <div class="col-md-4">
                                    @component('components.form.select',[
                                        'name' => 'city_id',
                                        'class' => 'city_id',
                                        'label' => 'City of birth',
                                        'required' => 'required',
                                    ])@endcomponent
                                </div>

                            </div>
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
                                <div class="col-sm-2">
                                    @component('components.form.input',[
                                        'name'=>'partner_name',
                                        'type'=>'text',
                                        'label'=> 'Partner Name',
                                    ])@endcomponent
                                </div>
                                <div class="col-sm-2">
                                    @component('components.form.input',[
                                        'name'=>'en_partner_name',
                                        'type'=>'text',
                                        'label'=> 'En Partner Name',
                                    ])@endcomponent
                                </div>

                                <div class="col-sm-2">
                                    @component('components.form.input',[
                                        'name'=>'children_number',
                                        'type'=>'number',
                                        'label'=> 'Children Number',
                                    ])@endcomponent
                                </div>
                                <div class="col">
                                    @component('components.form.input',[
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
    </div>
</div>


@push('js')
    <script>
        const parentEditUser = $('#user-edit-info-modal-body');
        let CountryIDEditUserModal =0;
        let StateIDEditUserModal =0;
        let CityIDEditUserModal =0;

        $('#editUserModal').on('show.bs.modal', function (event) {

            const id = $(event.relatedTarget).data('id');
            const fullPath = "{{ route('users.show', ':path') }}";
            const fullUrl = fullPath.replace(':path', id);
            ajaxSender(fullUrl, 'get', 'get', '', function (response) {
                const data = response.data;
                const formUrl = "{{ route('users.update',':path')  }}";
                const fullFormUrl = formUrl.replace(':path', data.id);
                $(parentEditUser).find("form").attr('action', fullFormUrl);
                $(parentEditUser).find("#lang").val((data.lang ? data.lang : 'fa'));
                $(parentEditUser).find("#timezone").val((data.timezone ? data.timezone : 'Tehran 03:30'));
                $(parentEditUser).find("#format_date").val((data.format_date ? data.format_date : 'd/m/y'));
                $(parentEditUser).find("#theme").val((data.theme ? data.theme : 'horizontal'));
                $(parentEditUser).find("#id").val(data.id);


                //for change avatar uncomment
                var html = '<label for="avatar">{{ __("Choose avatar") }}</label><input type="file" name="avatar" class="dropify" id="avatar" data-max-file-size="1M" data-default-file="'+data.avatar_url+'"/>';
                $(parentEditUser).find("#avatarBox").html(html);
                $(parentEditUser).find("#avatar").dropify();

                $(parentEditUser).find("#email").val(data.email);
                $(parentEditUser).find("#statusUserEditFormModal").val(data.status).change();
                $(parentEditUser).find("#first_name").val(data.first_name);
                $(parentEditUser).find("#last_name").val(data.last_name);
                $(parentEditUser).find("#en_first_name").val(data.en_first_name);
                $(parentEditUser).find("#en_last_name").val(data.en_last_name);
                $(parentEditUser).find("#mobile").val(data.mobile);
                $(parentEditUser).find("#country_code").val(data.country_code);
                $(parentEditUser).find("#countryIdEditModalUser").val(data.country_id).change();
                $(parentEditUser).find("#national_code").val(data.national_code);
                $(parentEditUser).find("#passport_number").val(data.passport_number);
                $(parentEditUser).find("#is_married").val(data.is_married).change();
                $(parentEditUser).find("#partner_name").val(data.partner_name);
                $(parentEditUser).find("#en_partner_name").val(data.en_partner_name);
                $(parentEditUser).find("#children_number").val(data.children_number);
                $(parentEditUser).find("#children_names").val(data.children_names);

                CountryIDEditUserModal = data.country ? data.country.id : 0;
                StateIDEditUserModal = data.state ? data.state.id : 0;
                CityIDEditUserModal = data.city ? data.city.id : 0;

                getCountryListEditUserModal();
                getStateListEditUserModal();

                delayToRun(function () {
                    getCityListEditUserModal();
                },200)


            });
        });

        function reloadUserData(){
            let urlApply = '{{ route('applies.info') }}?id={{ request()->get('apply_id') }}';
            ajaxSender(urlApply,'get','get','',function (response){
                $("#5x-credit").html(preDollar(numberFormat(response.balance_gift_wallet)));
                $("#topBarUserFullName").html(response.user.full_name);
                $("#topBarUserStatus").html(response.user.status == 'active' ? 'فعال' : "غیرفعال");
                if(response.user.status === "active"){
                    $('#topBarUserStatus').removeClass('text-danger');
                    $('#topBarUserStatus').addClass('text-success');
                }else{
                    $('#topBarUserStatus').addClass('text-danger');
                    $('#topBarUserStatus').removeClass('text-success');
                }

            });
        }


        function getCountryListEditUserModal(){
            $.ajax({
                method: "get",
                url: '/api/v2/country',
                data: '',
                dataType: "json",

                success: function (response) {
                    let row = '<option value="" hidden> choose item</option>';
                    $.each(response.data, function (key,value){
                        row += '<option value="'+value.id+'"'+ (CountryIDEditUserModal == value.id ? 'selected' : '') +'>'+value.full_name+'</option>';
                    })
                    parentEditUser.find(".country_id").html(row).select2();
                },

            });
        }

        function getStateListEditUserModal(object){
            CountryIDEditUserModal = object ? $(object).val(): CountryIDEditUserModal;
            let url = '/api/v2/country/'+CountryIDEditUserModal+'/state';
            $.ajax({
                method: "get",
                url: url,
                data: '',
                dataType: "json",

                success: function (response) {
                    let row = '<option value="" hidden> choose item</option>';
                    $.each(response.data, function (key,value){
                        row += '<option value="'+value.id+'"'+(StateIDEditUserModal == value.id ? 'selected' : '')+'>'+value.full_name+'</option>';
                    })
                    parentEditUser.find(".state_id").html(row).select2();
                    // changeStatusAddressModalParent.find(".city_id").html('').select2();
                },

            });
        }

        function getCityListEditUserModal(object){
            StateIDEditUserModal = object ? $(object).val(): StateIDEditUserModal;
            let url = '/api/v2/country/'+CountryIDEditUserModal+'/state/'+StateIDEditUserModal+'/city';
            $.ajax({
                method: "get",
                url: url,
                data: '',
                dataType: "json",

                success: function (response) {
                    let row = '<option value="" hidden> choose item</option>';
                    $.each(response.data, function (key,value){
                        row += '<option value="'+value.id+'"'+(CityIDEditUserModal == value.id ? 'selected' : '' )+'>'+value.full_name+'</option>';
                    })
                    parentEditUser.find(".city_id").html(row).select2();
                },

            });
        }
    </script>
@endpush