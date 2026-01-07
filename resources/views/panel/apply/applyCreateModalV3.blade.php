<div class="modal fade" id="applyCreateModal">
    <div class="modal-dialog modal-xl"
         role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div class="d-flex justify-content-start gap-2 align-items-center">
                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    <span class="modal-title">
                    ایجاد پرونده جدید
                    </span>
                    <span class="loadingCreateApplyModal d-none"><x-spinner-15px color="text-primary"/></span>
                </div>
                <div class="d-flex justify-content-end gap-2 align-items-center">
                    <button type="button"
                            data-bs-toggle="modal"
                            data-bs-target="#createUserModal"
                            class="btn btn-danger waves-effect waves-light ms-1">
                        <i class="fe-plus"></i>
                        ایجاد کاربر جدید
                    </button>

                </div>

            </div>
            <div class="modal-body p-0">

                <div class="row" id="create-apply-form-section">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body pt-0">
                                <form action="javascript:void(0)" class="form-validate" id="applyCreateModal-form"
                                      method="POST" data-log="false">
                                    <input name="id" type="hidden" value="">
                                    @csrf
                                    @method('POST')
                                    <!-- start base info -->
                                    <div class="row ">
                                        <div class="col-sm-12">
                                            <h4 class="text-success title-line">
                                            <span>
                                                <i class="fe-info"></i>
                                               اطلاعات پرونده
                                            </span>
                                            </h4>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="lineup_id">
                                                {{ __("Client name") }}
                                                <span class="loadingUsersListCreateApplyModal d-none"><x-spinner-15px
                                                        color="text-primary"/></span>
                                            </label>
                                            <select id="user_id_applyCreateModal" name="user_id"
                                                    class="form-control select2"></select>
                                        </div>
                                        <div class="col-md-4">
                                            @component('components.form.input',[
                                                'name' => 'file_number',
                                                'label' => 'File number',
                                                'required' => 'required',
                                                'class'=>  'ltr text-left',
                                                'attributes' => 'dir=ltr '
                                            ])@endcomponent
                                        </div>
                                        <div class="col-md-4">
{{--                                            <x-visa-list filter="{{ FALSE }}" placeholder="Please Choose"--}}
{{--                                                         onchange="visaChange(this)"/>--}}
                                            <x-visa-list-group   filter="{{ FALSE }}"
                                                                 onchange="visaChange(this)"
                                                                 id="visa_id" filter="true"/>
                                        </div>
{{--                                        <div class="col-md-3">--}}
{{--                                            <label for="lineup_id">--}}
{{--                                                {{ __("Choose group") }}--}}

{{--                                                <span class="loadingGroupCreateApplyModal d-none"><x-spinner-15px--}}
{{--                                                        color="text-primary"/></span>--}}
{{--                                            </label>--}}
{{--                                            @component('components.form.select',[--}}
{{--                                                 'name' => 'group_id',--}}
{{--                                                 'id'=>'group_idSelect',--}}
{{--                                                 'multiple' => true,--}}

{{--                                                 'attributes' => ' autofocus=off '--}}
{{--                                             ])@endcomponent--}}
{{--                                        </div>--}}
                                        <div class="col-sm-3">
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
                                        <div class="col-md-3">
                                            <x-user-list-by-role-select
                                                name="lawyer_id"
                                                id="lawyer_id_modal_create"
                                                title="Choose agent"
                                                selected="{{ old('lawyer_id') }}"
                                                role="lawyerAgent"/>
                                        </div>
                                        <div class="col-sm-3">
                                            <x-user-list-by-role-select
                                                name="execution_id"
                                                id="execution_id_modal_create"
                                                title="Choose expert"
                                                selected="{{ old('execution_id') }}"
                                                :role="\App\Constants\RoleConstant::OPERATORS_ROLES"/>
                                        </div>
                                        <div class="col-md-3">
                                            <x-user-list-by-role-select
                                                name="operator_id"
                                                id="operator_id_modal_create"
                                                title="Choose operator"
                                                selected="{{ old('operator_id') }}"
                                                :role="\App\Constants\RoleConstant::OPERATORS_ROLES"/>
                                        </div>



                                    </div>
                                    <div class="row ">
                                        <div class="col-sm-12">
                                            <h4 class="text-success title-line">
                                                <span>
                                                    <i class="fe-info"></i>
                                                    {{ __('Contract information') }}
                                                </span>
                                            </h4>
                                        </div>

                                        <div class="col-md-3">
                                            <label for="lineup_id">
                                                {{ __("Contract package") }}<i class="text-danger">*</i>
                                                <span class="loadingPackagesCreateApplyModal d-none"><x-spinner-15px
                                                        color="text-primary"/></span>
                                            </label>
                                            @component('components.form.select',[
                                                 'name' => 'contract_package_id',
                                                 'id' => 'contract_package_id_applyCreateModal',
                                                 'required' => 'required',
                                             ])@endcomponent
                                        </div>

                                        <div class="col-md-3">
                                            @component('components.form.input',[
                                                'name' => 'sign_contract_date',
                                                'label' => 'امضای قرارداد',
                                                'class' => 'datepicker ',
                                                'attributes' => ' data-provide=datepicker '
                                            ])@endcomponent
                                        </div>
                                        <div class="col-md-3">
                                            @component('components.form.input',[
                                                'name' => 'contract_start_date',
                                                'label' => 'تایید مالی و شروع قرارداد',
                                                'class' => 'datepicker ',
                                                'attributes' => ' data-provide=datepicker '
                                            ])@endcomponent
                                        </div>
                                        <div class="col-md-3">
                                            @component('components.form.input',[
                                                'name' => 'contract_end_date',
                                                'label' => 'Contract end date',
                                                'class' => 'datepicker ',
                                                'attributes' => ' data-provide=datepicker '
                                            ])@endcomponent
                                        </div>
                                        <div class="col-md-3">
                                            @component('components.form.input',[
                                                'type' => 'file',
                                                'name' => 'contract_file',
                                                'label' => 'Contract file',
                                                'attributes' => 'onchange=getContractFileName(this) ',
                                            ])@endcomponent
                                        </div>
                                        <div class="col-md-3">
                                            @component('components.form.input',[
                                                'name' => 'delivery_date_to_executive',
                                                'label' => 'Delivery date to the executive team',
                                                'class' => 'datepicker ',
                                                'attributes' => ' data-provide=datepicker '
                                            ])@endcomponent
                                        </div>
                                        <div class="col-md-3">
                                            @component('components.form.input',[
                                                'name' => 'delivery_date_to_client',
                                                'label' => 'Delivery date to the client',
                                                'class' => 'datepicker ',
                                                'attributes' => ' data-provide=datepicker '
                                            ])@endcomponent
                                        </div>
                                    </div>


                                    <div class="d-flex justify-content-end">
                                            <button type="button" onclick="SaveApply();"
                                                    class="btn btn-primary">
                                                {{ __("Save and update") }}
                                                <span class="loadingCreateApplyModal d-none"><x-spinner-15px color="text-white"/></span>
                                                <span class="font-weight-bold fw-bold" id="uploadPercentComplete"></span>
                                            </button>

                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>

        const applyCreateModalParent = $("#applyCreateModal");
        let CountryList = null;
        let StateList = null;
        let CityList = null;

        $('#applyCreateModal').on('shown.bs.modal', function (event) {
            resetFormById('applyCreateModal-form')
            applyCreateModalParent.find("select#user_id_applyCreateModal").val('').change();
            applyCreateModalParent.find("select#execution_id").val('').change();
            applyCreateModalParent.find("select#operator_id").val('').change();
            applyCreateModalParent.find("select#operator_id_modal_create").val('13463').change();
            applyCreateModalParent.find("select#group_idSelect").val('').change();
            applyCreateModalParent.find("select#case_number").val('1').change();
            applyCreateModalParent.find("select#lawyer_id_modal_create").val('7').change();
            applyCreateModalParent.find("select#contract_package_id_applyCreateModal").val('').change();
            applyCreateModalParent.find("input#contract_file").val('');
            applyCreateModalParent.find("#contract_file-alert-text").html('');

            $('#execution_id').select2({
                dropdownParent: $('#applyCreateModal')
            });
            $('#operator_id').select2({
                dropdownParent: $('#applyCreateModal')
            });
            $('#user_id_applyCreateModal').select2({
                dropdownParent: $('#applyCreateModal')
            });
            $('#user_id_applyCreateModal').on('change', function () {
                let selectedValue = $(this).val();
                let selectedData = $(this).find('option[value="' + selectedValue + '"]').data();
                $(applyCreateModalParent).find('#file_number').val(selectedData?.applyNumber);
            });
        });
        getUserList();

        // user select get list
        function getUserList(){
            let Url = '{{ url('/') }}/api/panel/v3/users?list=1';
            openLoading(true, 'loadingUsersListCreateApplyModal');
            ajaxSender(Url,'get','get','',function (res){
                let data = res.data;
                $("#applyCreateModal").find('select#user_id_applyCreateModal').html('');
                $("#applyCreateModal").find('select#user_id_applyCreateModal').html(generateNewListItem(data)).select2();
                openLoading(false, 'loadingUsersListCreateApplyModal');

                function generateNewListItem(data){
                    if(data.length == 0) return '';
                    let ROW = '';
                    $.each(data, function (key,value){
                        ROW += `<option value="${value.id}" data-apply-number="${
                            (value?.en_last_name?.toUpperCase())?.substring(0, 4) + (value?.en_first_name?.toUpperCase())?.substring(0, 2) + '.' + (new Date().getFullYear().toString()).substring(2, 4) + '.' + Math.floor(Math.random() * 9000 + 1000) }">${value.full_name} (${value.national_code})</option>`
                    })
                    return ROW;
                }
            });
        }


        //change visa
        function visaChange(object) {
            openLoading(true, 'loadingPackagesCreateApplyModal');
            // openLoading(true, 'loadingGroupCreateApplyModal');
            let visaId = $(object).val();
            let url = '/api/panel/v3/contract-packages';
            let param = `visa_id=${visaId}`
            ajaxSender(url, 'get', 'get', param, function (res) {
                let {data} = res;
                let row = '';
                data?.map((item) => row += `<option value="${item?.id}" data-amount="${item?.fivex_credit_amount}">${item?.en_name}</option>`)
                $(applyCreateModalParent).find('select#contract_package_id_applyCreateModal').html(row).select2();
                openLoading(false, 'loadingPackagesCreateApplyModal');
            });

            {{--$(applyCreateModalParent).find("#group_idSelect").val('').change();--}}
            {{--ajaxSender("{{ route('groups.list') }}", 'get', 'get', param, function (res) {--}}
            {{--    let {data} = res;--}}
            {{--    let row = '';--}}
            {{--    data?.map((item) => row += `<option value="${item?.id}">${item?.name}</option>`);--}}
            {{--    $(applyCreateModalParent).find("#group_idSelect").html(row).select2();--}}
            {{--    openLoading(false, 'loadingGroupCreateApplyModal');--}}
            {{--});--}}
        }


        function SaveApply() {
            let parent = $("#applyCreateModal");
            let data = new FormData;
            data.append("user_id", parent.find("#user_id_applyCreateModal").val());
            data.append("file_number", parent.find("#file_number").val());
            data.append("visa_id", parent.find("#visa_id").val());
            // data.append("group_id", parent.find("#group_idSelect").val());
            data.append("group_id", null);
            data.append("status", '{{ \App\Constants\ApplyConstant::Status_In_progress }}');
            data.append("contract_status", '{{ \App\Constants\ApplyConstant::contract_status_open }}');
            data.append("contract_package_id", parent.find("#contract_package_id_applyCreateModal").val());
            data.append("country_id", 14);
            // data.append("regional", parent.find("#regional").val());
            data.append("lawyer_id", parent.find("#lawyer_id_modal_create").val());
            data.append("execution_id", parent.find("#execution_id_modal_create").val());
            data.append("operator_id", parent.find("#operator_id_modal_create").val());
            data.append("case_number", parent.find("#case_number").val());
            data.append("sign_contract_date", parent.find("#sign_contract_date").val());
            data.append("contract_start_date", parent.find("#contract_start_date").val());
            data.append("contract_end_date", parent.find("#contract_end_date").val());
            data.append("delivery_date_to_executive", parent.find("#delivery_date_to_executive").val());
            data.append("delivery_date_to_client", parent.find("#delivery_date_to_client").val());


            data.append('_token', '{{ csrf_token() }}');
            data.append("_method", "POST");

            let files = $('#contract_file')[0].files;
            if (files.length > 0) {
                data?.append('file', files[0]);
            }

            openLoading(true, 'loadingCreateApplyModal');
            $.ajax({
                url: "/api/panel/v3/applies",
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                xhr: function () {
                    let xhr = new window.XMLHttpRequest();
                    xhr.upload.addEventListener("progress", function (evt) {
                        if (evt.lengthComputable) {
                            let percentComplete = (evt.loaded / evt.total) * 100;
                            $("#uploadPercentComplete").html(Math.round(percentComplete) + '%')
                            if (percentComplete === 100) {
                                $("#uploadPercentComplete").html('');
                            }
                        }
                    }, false);
                    return xhr;
                },
                success: function (response) {
                    $('#applyCreateModal').modal('hide');
                    openLoading(false, 'loadingCreateApplyModal');
                    getListApplies(1)
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                    openLoading(false, 'loadingCreateApplyModal');
                },
            });
        }

        function getContractFileName(object){
            let parent = $("#applyCreateModal");
            let filename = parent.find('#contract_file')[0].files.length ? parent.find('#contract_file')[0].files[0].name : "";
            parent.find("#contract_file-alert-text").html(filename);
        }
    </script>

@endpush
