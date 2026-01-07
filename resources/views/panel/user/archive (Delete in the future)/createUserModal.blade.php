<div class="modal fade" id="createUserModal" role="dialog" aria-labelledby="editUserModal"
     aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content" id="modal_body">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="user-create-info-modal-body">
                <form action="{{ route('users.store') }}"
                      class="formAjax"
                      data-close-modal-after="true"
                      data-modal-id="editUserModal"
                      data-page-reload="true"
                      data-flash="true"
                      data-method="POST"
                      data-log="false"
                      method="POST" >
                    <input type="hidden" name="lang" id="lang" value="fa">
                    <input type="hidden" name="timezone" id="timezone" value="Asia/Tehran">
                    <input type="hidden" name="format_date" id="format_date" value="d/m/y">
                    <input type="hidden" name="theme" id="theme" value="horizontal">
                    @csrf
                    @method("POST")
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group" id="avatarBox">
                                        <input type="file" name="avatar" class="dropify" id="avatar" data-max-file-size="1M" data-default-file="">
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
                                    <x-country-select id="countryIdCreateModalUser" label="Country of residence"/>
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
        $('#createUserModal').on('show.bs.modal', function (event) {
            countryList('','countryIdCreateModalUser');
        });
    </script>
@endpush

