<div class="card" id="UserOldPassport">
    <div class="card-body">
        <form class="form pb-3" method="post" enctype="multipart/form-data">
            <div class="d-flex align-items-center pt-1 pb-4 justify-content-start gap-2">
                <h3 class="fw-bold">
                    {{ __("Old passport information") }}
                </h3>
                <div class="ms-auto d-flex align-items-center gap-1">
                    <button class="btn btn-primary" type="button" onclick="updateUserOldPassportData(this)">
                        <span class="loading d-none"><x-spinner-15px/></span>
                        {{ __("Save And Update") }}
                    </button>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="p-3 oldPassportBox">
                        <div class="row">
                            <div class="col-12">
                                <div class="form-check me-3 mb-4 form-switch">
                                    <label class="form-check-label m-0 mx-1"
                                           for="is-lang-certificate-force-check">
                                        {{ __("Old passport is active?") }}
                                    </label>
                                    <input type="checkbox"
                                           name="old_passport_is_active"
                                           onchange="oldPassportCheckIsActive(this)"
                                           style="height:20px"
                                           class="form-check-input bg-green-color"
                                           id="old_passport_is_active">
                                </div>
                            </div>
                        </div>
                        <div class="row oldPassportFormData">
                            <div class="col-4 ">
                                @component('components.form.input',[
                                   'name' => 'old_passport_number',
                                   'label' => 'Old passport number',
                                   'required' => 'required',
                                    'class' => 'text-left ltr',
                                ])@endcomponent
                            </div>
                            <div class="col-4 ">
                                @component('components.form.input',[
                                   'name' => 'old_passport_first_name',
                                   'label' => 'Old passport first name',
                                   'required' => 'required',
                                    'class' => 'text-left ltr',
                                ])@endcomponent
                            </div>
                            <div class="col-4 ">
                                @component('components.form.input',[
                                   'name' => 'old_passport_last_name',
                                   'label' => 'Old passport last name',
                                   'required' => 'required',
                                   'class' => 'text-left ltr',
                                ])@endcomponent
                            </div>
                            <div class="col-4 ">
                                @component('components.form.input',[
                                   'name' => 'old_passport_created_at',
                                   'label' => 'Old passport created at',
                                   'type' => 'date',
                                   'required' => 'required',
                                   'class' => 'text-left ltr',
                                    'attributes' => " dir=ltr"
                                ])@endcomponent
                            </div>
                            <div class="col-4 ">
                                @component('components.form.input',[
                                   'name' => 'old_passport_expired_at',
                                   'label' => 'Old passport expired at',
                                   'required' => 'required',
                                   'type' => 'date',
                                   'class' => 'text-left ltr',
                                   'attributes' => "dir=ltr"
                                ])@endcomponent
                            </div>
                            <div class="col-4 form_location_information">
                                @component('components.form.select',[
                                   'name' => 'old_passport_country_id',
                                   'label' => 'Country of issue',
                                   'class' => 'country_id',
                                   'id'=>'countryOldPassport',
                                   'onchange'=>'changeCountry3(this)',
                                ])@endcomponent
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>


@push('js')
    <script>
        let UserOldPassportParent = $("#UserOldPassport");

        $(document).ready(function () {
            GetUserOldPassportData();
        });

        function GetUserOldPassportData() {
            FetchUserData();

            function FetchUserData() {
                let GetDataUrl = '/api/panel/v1/user/' + UserId;
                ajaxSender(GetDataUrl, 'get', 'get', '', function (res) {
                    let data = res.data?.user;
                    UserOldPassportParent.find('#old_passport_is_active').prop('checked', data.old_passport_is_active ? true : false);
                    UserOldPassportParent.find('#old_passport_number').val(data.old_passport_number);
                    UserOldPassportParent.find('#old_passport_first_name').val(data.old_passport_first_name);
                    UserOldPassportParent.find('#old_passport_last_name').val(data.old_passport_last_name);
                    UserOldPassportParent.find('#old_passport_created_at').val(data.old_passport_created_at);
                    UserOldPassportParent.find('#old_passport_expired_at').val(data.old_passport_expired_at);
                    UserOldPassportParent.find('#countryOldPassport').val(data.old_passport_country_id ?? 0).change();
                    oldPassportCheckIsActive();

                    reloadSelect2();
                })

            }
        }

        function oldPassportCheckIsActive() {
            let old_passport_is_active = UserOldPassportParent.find("#old_passport_is_active");
            if ($(old_passport_is_active).is(":checked")) {
                UserOldPassportParent.find('div.oldPassportFormData').removeClass('d-none');
            } else {
                UserOldPassportParent.find('div.oldPassportFormData').addClass('d-none');
            }
        }

        function updateUserOldPassportData(Cobject) {
            let object = $(Cobject).closest('form')[0];
            let formSubmitUrl = '{{ url('/') }}/api/panel/v1/user/' + UserId;
            let form = $(object);
            let fd = new FormData();
            fd.append('_method', "put");
            fd.append('_token', '{{ csrf_token() }}');
            fd.append('old_passport_is_active', $(form).find('#old_passport_is_active').is(":checked") ? 1 : 0);
            fd.append('old_passport_number', $(form).find('#old_passport_number').val());
            fd.append('old_passport_first_name', $(form).find('#old_passport_first_name').val());
            fd.append('old_passport_last_name', $(form).find('#old_passport_last_name').val());
            fd.append('old_passport_created_at', $(form).find('#old_passport_created_at').val());
            fd.append('old_passport_expired_at', $(form).find('#old_passport_expired_at').val());
            if ($(form).find('#countryOldPassport').val()) {
                fd.append('old_passport_country_id', $(form).find('#countryOldPassport').val());
            } else {
                fd.append('old_passport_country_id', "");
            }

            openLoading(true)
            $.ajax({
                url: formSubmitUrl,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    GetUserOldPassportData();
                    openLoading(false);
                    flash('{{__("update successfully")}}', 'success');
                },
                error: function (data) {
                    $.each(data?.responseJSON.errors, function (key, value) {
                        openLoading(false);
                        flash(value[0], 'error');
                    });
                },
            });
        }

    </script>
@endpush
