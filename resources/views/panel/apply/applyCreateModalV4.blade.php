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
                                    <input name="user_id" id="user_id_applyCreateModal" type="hidden" value="">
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
                                            <div>
                                                @component('components.form.input',[
                                                   'name' => 'user',
                                                   'id' => "user_full_name",
                                                   'required' => 'required',
                                                   'attributes' => 'onkeyup=getUserList(); ',
                                                   'dropdown' => true,
                                               ])@endcomponent
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            @component('components.form.input',[
                                                'name' => 'file_number',
                                                'label' => 'File number',
                                                'required' => 'required',
                                                'class'=>  'ltr text-left',
                                                'attributes' => 'dir=ltr '
                                            ])@endcomponent
                                        </div>
                                        <div class="col-md-2">
                                            <x-visa-list filter="{{ FALSE }}" placeholder="Please Choose"
                                                         onchange="visaChange(this)"/>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="lineup_id">
                                                {{ __("Choose group") }}
                                                <span class="loadingGroupCreateApplyModal d-none"><x-spinner-15px
                                                        color="text-primary"/></span>
                                            </label>
                                            @component('components.form.select',[
                                                 'name' => 'group_id',
                                                 'id'=>'group_idSelect',
                                                 'multiple' => true,
                                                 'attributes' => ' autofocus=off '
                                             ])@endcomponent
                                        </div>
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
                                                'name' => 'contract_start_date',
                                                'label' => 'Contract start date',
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
        // let debounceTimer;

        // function debounce(func, delay) {
        //     return function(...args) {
        //         clearTimeout(debounceTimer);
        //         debounceTimer = setTimeout(() => {
        //             func.apply(this, args);
        //         }, delay);
        //     };
        // }

        $('#applyCreateModal').on('shown.bs.modal', function (event) {
            resetFormById('applyCreateModal-form')
            applyCreateModalParent.find("input#user_id_applyCreateModal").val('').change();
            applyCreateModalParent.find("select#execution_id").val('').change();
            applyCreateModalParent.find("select#operator_id").val('').change();
            applyCreateModalParent.find("select#group_idSelect").val('').change();
            applyCreateModalParent.find("select#case_number").val('').change();
            applyCreateModalParent.find("select#contract_package_id_applyCreateModal").val('').change();
            applyCreateModalParent.find("input#contract_file").val('');
            applyCreateModalParent.find("#contract_file-alert-text").html('');
            applyCreateModalParent.find("#user_full_name").val('');

            $('#execution_id').select2({
                dropdownParent: $('#applyCreateModal')
            });
            $('#operator_id').select2({
                dropdownParent: $('#applyCreateModal')
            });
            // $('#user_id_applyCreateModal').select2({
            //     dropdownParent: $('#applyCreateModal')
            // });
            // $('#user_id_applyCreateModal').on('change', function () {
            //     let selectedValue = $(this).val();
            //     let selectedData = $(this).find('option[value="' + selectedValue + '"]').data();
            //     $(applyCreateModalParent).find('#file_number').val(selectedData?.applyNumber);
            // });
        });
        // getUserList();

        // user select get list
        const getUserList = debounce(function (){
            let search = applyCreateModalParent.find('input#user_full_name').val();
            if(search.length <=2) return false;
            let Url = `{{ url('/') }}/api/panel/v3/users?list=1&search=${search}`;
            openLoading(true, 'loadingUsersListCreateApplyModal');
            $("#applyCreateModal").find('div#user_full_name-dropdown-menu').html(loadingHtml());
            ajaxSender(Url,'get','get','',function (res){
                let data = res.data;
                $("#applyCreateModal").find('div#user_full_name-dropdown-menu').html(generateNewListItem(data));
                openLoading(false, 'loadingUsersListCreateApplyModal');

                function generateNewListItem(data){
                    if(data.length == 0) return openCreateModal();
                    let ROW = '';
                    $.each(data, function (key,value){
                        ROW += `<a  href='javascript:void(0)'
                                    onclick="setUserSelected(this)"
                                    data-user_id="${value?.id}"
                                    data-user_full_name="${value?.full_name}"
                                    data-user_avatar_url="${value?.avatar_url}"
                                    data-apply-number="${(value?.en_last_name?.toUpperCase())?.substring(0, 4) + (value?.en_first_name?.toUpperCase())?.substring(0, 2) + '.' + (new Date().getFullYear().toString()).substring(2, 4) + '.' + Math.floor(Math.random() * 9000 + 1000)}"
                                    class="d-flex py-2 px-2 gap-2 justify-content-start text-secondary h-color-green-blue border-bottom border-light">
                                   <div class="d-flex align-items-center justify-content-center">
                                        <img src="${value?.avatar_url}" alt="" class="avatar-xs rounded-circle">
                                   </div>
                                   <div class="flex-fill">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <span  class="d-block">${value?.full_name}</span>

                                            </div>

                                            <span class="font-10 d-flex align-items-center justify-content-end ltr">
                                                <span></span>
                                                <span>${value?.national_code ?? '--'}</span>
                                            </span>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-start">

                                            <span class="d-block h-color-red" onclick="event.stopPropagation();window.location.href = '/users-v2/${value?.id}/edit?user_id=${value?.id}&section=identityInformation';">
                                                    <span class="font-10">
                                                    پروفایل
                                                    <i class="fa fa-angle-left"></i>
                                                    </span>
                                                </span>
                                            <span class="font-10 ltr">
                                                <span></span>
                                                ${value?.email ?? '--'}
                                            </span>


                                        </div>
                                   </div>
</a>`;
                    })
                    return ROW;


                    function openCreateModal(){
                        return `<a href="javascript:void(0)" data-bs-target="#createUserModal" data-bs-toggle="modal">
            <i class="fe-plus"></i>
            ایجاد کاربر جدید
</a>`;
                    }
                }
            });
        },1000);


        function setUserSelected(object){
            let selectedUserId = $(object).attr('data-user_id');
            let selectedUserFullName = $(object).attr('data-user_full_name');
            let selectedApplyNumber = $(object).attr('data-apply-number');
            console.log(selectedUserFullName)
            $(applyCreateModalParent).find('#user_id_applyCreateModal').val(selectedUserId);
            $(applyCreateModalParent).find('#file_number').val(selectedApplyNumber);

            openLoading(true, 'loadingUsersListCreateApplyModal');
            delayToRun(function (){
                $(applyCreateModalParent).find('#user_full_name').val(selectedUserFullName).attr("value",selectedUserFullName);
                openLoading(false, 'loadingUsersListCreateApplyModal');
            },450)
        }

        //change visa
        function visaChange(object) {
            openLoading(true, 'loadingPackagesCreateApplyModal');
            openLoading(true, 'loadingGroupCreateApplyModal');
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

            $(applyCreateModalParent).find("#group_idSelect").val('').change();
            ajaxSender("{{ route('groups.list') }}", 'get', 'get', param, function (res) {
                let {data} = res;
                let row = '';
                data?.map((item) => row += `<option value="${item?.id}">${item?.name}</option>`);
                $(applyCreateModalParent).find("#group_idSelect").html(row).select2();
                openLoading(false, 'loadingGroupCreateApplyModal');
            });
        }


        function SaveApply() {
            let parent = $("#applyCreateModal");
            let data = new FormData;
            data.append("user_id", parent.find("#user_id_applyCreateModal").val());
            data.append("file_number", parent.find("#file_number").val());
            data.append("visa_id", parent.find("#visa_id").val());
            data.append("group_id", parent.find("#group_idSelect").val());
            data.append("status", '{{ \App\Constants\ApplyConstant::Status_In_progress }}');
            data.append("contract_status", '{{ \App\Constants\ApplyConstant::contract_status_open }}');
            data.append("contract_package_id", parent.find("#contract_package_id_applyCreateModal").val());
            data.append("country_id", 14);
            // data.append("regional", parent.find("#regional").val());
            data.append("lawyer_id", parent.find("#lawyer_id_modal_create").val());
            data.append("execution_id", parent.find("#execution_id_modal_create").val());
            data.append("operator_id", parent.find("#operator_id_modal_create").val());
            data.append("case_number", parent.find("#case_number").val());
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
