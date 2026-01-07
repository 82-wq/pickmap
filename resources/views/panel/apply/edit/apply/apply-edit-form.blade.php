<div class="card py-3" id="edit-apply-form-section">
    <div class="card-body">
        <form action="{{ route('applies.update',['apply'=>$apply->id]) }}"
              method="POST"
              data-method="PATCH"
              data-flash="true"
              class="formAjax2"
              data-log="false">
            <input name="id" type="hidden" value="{{ isset($apply) ? $apply->id : '' }}">
            <input name="redirectBack" type="hidden" value="{{ url()->full() }}">
            <input name="type" type="hidden" value="applyDocumentUpdate">
            @csrf
            @method('PATCH')
            <!-- start base info -->
            <div class="row mb-3">
                <div class="col-md-12 mb-3">
                    <h4 class="" onclick="getSidebarUser()">
                        {{ __('Base Info') }}
                    </h4>
                </div>
                <div class="col-md-4">
                    <x-user-list filter="{{ FALSE }}" disabled="disabled" readonly/>
                </div>

                <div class="col-md-4">
                    <x-visa-list filter="{{ FALSE }}" disabled="disabled" readonly/>
                </div>
                <div class="col-sm-4">
                    @component('components.form.select',[
                        "items" => \App\Constants\ApplyConstant::ApplyCaseNumberArray,
                        'itemsKeyValue' => true,
                        'translate' => false,
                        "label" => "Case number",
                        "name" => "case_number",
                        "selected" => old('case_number',isset($apply) ? $apply->case_number : ''),
                        "required" => "required",
                    ])@endcomponent
                </div>

                <div class="col-md-4">
                    @component('components.form.input',[
                        'object' => isset($apply) ? $apply : NULL,
                        'name' => 'file_number',
                        'label' => 'File number',
                        'required' => 'required',
                    ])@endcomponent
                </div>

                <div class="col-sm-4">
                    @component('components.form.select',[
                        'items' => \App\Constants\ApplyConstant::IS_ACTIVE_KEY_VALUE,
                        'itemsKeyValue' => true,
                        'selected' => isset($apply) ? $apply->is_active : '',
                        'name' => 'is_active',
                        'label' => 'File access in the application?',
                        'required' => 'required',
                    ])@endcomponent
                </div>

                <div class="col-sm-4">
                    @component('components.form.select',[
                        "items" => \App\Constants\ApplyConstant::statusKeyValue,
                        'itemsKeyValue' => true,
                        'translate' => false,
                        "label" => "Executive status of the case",
                        "name" => "status",
                        "selected" => old('status',isset($apply) ? $apply->status : ''),
                        "required" => "required",
                    ])@endcomponent
                </div>


            </div>
            <!-- end base info -->
            <hr>

            <!-- start Human resource information -->
            <div class="row mb-3">
                <div class="col-md-12 mb-3 ">
                    <h4 class="">
                        {{ __('Human resource information') }}
                    </h4>
                </div>
                <div class="col-md-3">
                    <x-user-list-by-role-select
                        name="lawyer_id"
                        id="lawyer_id"
                        title="Choose agent"
                        selected="{{ old('lawyer_id',isset($apply) ? $apply->lawyer_id : '') }}"
                        role="lawyerAgent"/>
                </div>
                <div class="col-sm-3">
                    <x-user-list-by-role-select
                        name="execution_id"
                        id="execution_id"
                        title="Choose expert"
                        selected="{{ old('execution_id',isset($apply) ? $apply->execution_id : '') }}"
                        :role="\App\Constants\RoleConstant::OPERATORS_ROLES"/>
                </div>
                <div class="col-sm-3">
                    <x-user-list-by-role-select
                        name="operator_id"
                        id="operator_id"
                        title="Choose operator"
                        selected="{{ old('operator_id',isset($apply) ? $apply->operator_id : '') }}"
                        :role="\App\Constants\RoleConstant::OPERATORS_ROLES"/>
                </div>
                <div class="col-sm-3">
                    <x-user-list-by-role-select
                        name="accountant_id"
                        id="accountant_id"
                        title="Choose accountant"
                        selected="{{ old('accountant_id',isset($apply) ? $apply->accountant_id : '') }}"
                        role="accountantAgent888"/>
                </div>

            </div>
            <!-- end Human resource information -->

            <hr>
{{--            <div class="row mb-3">--}}
{{--                <div class="col-md-12 mb-3 ">--}}
{{--                    <h4 class="">--}}
{{--                        وضعیت زبان--}}
{{--                        <span class="loadingFamily d-none"><x-spinner-15px color="text-primary"/></span>--}}
{{--                    </h4>--}}
{{--                </div>--}}
{{--            </div>--}}
            <div class="row mb-3" id="family_language_list">

            </div>
            <hr>
            <div class="row mb-3">
                <div class="col-md-12 mb-3 ">
                    <h4 class="">
                        {{ __("Accompanying family members") }}
                        <span class="loadingFamily d-none"><x-spinner-15px color="text-primary"/></span>
                    </h4>
                </div>
                <div class="col-12">
                    <table data-toggle="table" data-buttons-class="xs btn-light" data-pagination="false"
                           class="table-borderless">
                        <thead class="table-light">
                        <tr>
                            <th data-field="state"></th>
                            <th data-field="name">{{ __("Name") }}</th>
                            <th data-field="age">{{ __("Age") }}</th>
                            <th data-field="marital">{{ __("Gender Status") }}</th>
                            <th data-field="language">{{ __("language certificate") }}</th>
                            <th data-field="education">{{ __("Last educational certificate") }}</th>
                        </tr>
                        </thead>
                        <tbody id="ApplyFamilyUsers">
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-12 d-flex justify-content-end">
                    <button type="button" onclick="UpdateApply();" class="btn btn-primary">
                        {{ __("Save and update") }}
                        <span class="loading d-none"><x-spinner-15px color="text-white"/></span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

@push('css')
    <style>
        input[type="text"], input[type="number"] {
            height: 50px;
        }
    </style>
@endpush
@push('js')
    <script>
        let parentEditApplyFormSection = $("#edit-apply-form-section");

        $(document).ready(function () {
            getSidebarUser()
        })


        function generateOptionSelect(placeholder, data, selected = null, filter = false) {
            if (filter) {
                text += '<option value="" selected>all Item</option>';
            } else if (placeholder != null) {
                var text = '<option value="" disabled selected>' + placeholder + '</option>';
            }
            if (data != null) {
                $.each(data, function (key, value) {
                    text += '<option value="' + value['id'] + '" ' + isSelected(value['id'], selected) + '>' + value['full_name'];
                    +'</option>';
                });
            }
            return text;
        }

        function reloadSelect2() {
            $('select.select2').select2();
            $('select.select2-multiple').select2();
        }

        function getSidebarUser() {
            let url = "/api/panel/v1/apply/{{ $apply->id }}/family";
            openLoading(true, `loadingFamily`);
            ajaxSender(url, 'get', 'get', '', function (res) {
                $("#ApplyFamilyUsers").html(makeUsers(res.data));
                $("#family_language_list").html(makeLanguagesSection(res.data));
                $(".select2").select2();
                openLoading(false, `loadingFamily`);
            });

            function makeLanguagesSection(users) {
                let result = '';
                if (users?.length > 0) {
                    $.each(users, function (key, value) {
                        result += `
                              <div class="col-md-6 mb-3">
                    <div class=" bg-light border-secondary py-2 px-3 rounded-3 overflow-hidden">
<h3>${value?.full_name}</h3>
                    <div class="d-flex align-items-center justify-content-start gap-2">
                        <div class="w-50">
                            <label>
                                تاریخ تعیین سطح
                            </label>
                            <input type="text" class="form-control datepicker date"
                                   data-provide="datepicker"
                                    value="${value?.language_check_level_date??''}"
                                   name="language_check_level_date"
                                   id="language_check_level_date_${value?.id}">
                        </div>
                        <div class="w-50">
                            <label>
                                سطح تعیین‌شده
                            </label>
                            <select class="form-control select2 w-50"
                                    name="language_check_level"
                                    id="language_check_level_${value?.id}">
                                    <option value="">لطفا انتخاب کنید</option>
                                     ${
                            value?.language_level_list?.map((i) => {
                                return `<option value='${i}' ${value?.language_check_level == i && 'selected'} >${i}</option>`
                            })
                        }
                            </select>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end">

                        <div class="form-group">
                            <button class="btn btn-soft-primary mt-3" type="button"
                                    onclick="languageCertificateTestCheckLevel(${value?.id})">
                                <span class="loading${value?.id} d-none"><x-spinner-15px color="text-primary"/></span>
                                دخیره
                            </button>
                        </div>
                    </div>
</div>

                </div>
                        `;
                    })
                }
                return result;
            }

            function makeUsers(users) {
                let result = '';
                if (users?.length > 0) {
                    $.each(users, function (key, value) {
                        result += makeUser(value);
                    })
                }
                return result;
            }

            function makeUser(data) {
                let userProfileLink = `{{ url('/') }}/users-v2/${data?.id}/edit?user_id=${data?.id}&section=identityInformation`
                return '<tr id="apply-user-' + data?.id + '" class="' + (data.is_in_apply === true ? "selected" : "") + '"> <td> <input  type="checkbox" ' + (data.is_in_apply === true ? "checked" : "") + ' onclick="changeApplyFamily(' + data?.id + ')"> </td> <td> <div class="d-flex align-items-center gap-2"> <img src="' + data?.avatar_url + '" class="rounded-pill" width="40px" height="40px"> <div> <a href="' + userProfileLink + '"><h5 class="fw-semibold mt-0 mb-1 text-primary">' + data?.full_name + '</h5></a> <h6 class="text-muted my-0">' + data?.type + '</h6> </div> </div> </td> <td>' + data?.age + '</td> <td>' + data?.relation_state?.label + '</td> <td> ' + makeLanguageCertificatesItem(data.language_certificates) + '</td> <td>' + (!isEmpty(data?.education_last_certificate) ? data?.education_last_certificate : "") + '</td> </tr>';
            }

            function makeLanguageCertificatesItem(data) {
                let languageCertificates = '';
                data.forEach((element) => {
                    languageCertificates += '<span class="' + (element.is_expired === false ? "text-danger" : "") + '">' + element.type + ' ' + element.overall + '</span>';
                });
                return languageCertificates;
            }


        }


        function changeApplyFamily(user_id) {

            const query = "user_id=" + user_id;
            const fullUrl = "{{ route('apply.family.store',['apply'=>$apply]) }}";

            ajaxSender(fullUrl, "POST", "POST", query, function (response) {
                if (response.data.is_in_apply) {
                    $("tr#apply-user-" + user_id).addClass("selected");
                } else {
                    $("tr#apply-user-" + user_id).removeClass("selected");
                }
                flash(response.message, 'success');
            });

        }


        function UpdateApply() {
            let fd = new FormData();
            fd.append('id', {{$apply->id}});
            fd.append('case_number', parentEditApplyFormSection.find("select#case_number").val());
            fd.append('file_number', parentEditApplyFormSection.find("input#file_number").val());
            fd.append('is_active', parentEditApplyFormSection.find("select#is_active").val());
            fd.append('status', parentEditApplyFormSection.find("select#status").val());
            fd.append('lawyer_id', parentEditApplyFormSection.find("select#lawyer_id").val());
            fd.append('execution_id', parentEditApplyFormSection.find("select#execution_id").val());
            fd.append('operator_id', parentEditApplyFormSection.find("select#operator_id").val());
            fd.append('accountant_id', parentEditApplyFormSection.find("select#accountant_id").val());
            // // fd.append('audit_agent_id', parentEditApplyFormSection.find("select#audit_agent_id").val());

            fd.append('where', "apply_information");
            fd.append('_method', "PATCH");
            fd.append('_token', "{{ csrf_token() }}");
            openLoading(true, `loading`);
            $.ajax({
                url: '{{url('/')}}/api/panel/v3/applies/{{$apply->id}}',
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    openLoading(false, `loading`);
                    flash("{{ __("Update successfully") }}", 'success');
                },
                error: function (data) {
                    openLoading(false, `loading`);
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function languageCertificateTestCheckLevel(id) {
            let Url = '{{ url('/') }}/api/panel/v1/user/' + id;
            let fd = new FormData();
            fd.append('_method', "PATCH");
            fd.append('_token', '{{ csrf_token() }}');
            fd.append('language_check_level_date', $(`#language_check_level_date_${id}`).val());
            fd.append('language_check_level', $(`#language_check_level_${id}`).val());
            openLoading(true,`loading${id}`);
            $.ajax({
                url: Url,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    flash('{{__("update successfully")}}', 'success');
                    openLoading(false,`loading${id}`);
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }
    </script>
@endpush
