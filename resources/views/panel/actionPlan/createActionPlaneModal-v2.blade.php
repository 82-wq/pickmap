<div class="modal fade" id="createActionPlaneModal-v2" role="dialog" aria-modal="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content" id="createActionPlaneModal-content">
            <div class="modal-header">
                <div class="d-flex justify-content-between w-100">
                    <div>
                        <span class="fw-bold font-16 title">{{ __("Request from the operator") }}</span>
                    </div>
                </div>
                <button type="button" class="btn-close text-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="showActionPlanModal-body">
                <form action="{{ url('/') }}/api/panel/v3/action-plans">
                    @csrf
                    @method('POST')
                    <input type="hidden" name="client_id" id="client_id" value="">
                    <input type="hidden" name="apply_id" id="apply_id" value="">
                    <input type="hidden" name="priority" id="priority" value="medium">

                    <div class="row">
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group ">
                                        <label for="assignee" title="assignee" class="mb-2">
                                            {{__('Assignee')}}
                                        </label>
                                        <div class="d-block">
                                            <span class="user-operator-list"></span>
                                            <div
                                                class="dropdown d-inline-block bg-light text-blue mx-1 rounded-circle ">
                                                <a href="javascript:void(0);"
                                                   data-bs-toggle="dropdown"
                                                   aria-haspopup="true"
                                                   aria-expanded="false"
                                                   onclick="$('#createActionPlaneModal-v2').find('#users_list').trigger('click');"
                                                   style="height: 40px;width: 40px;    padding: 10px 13px;"
                                                   class="dropdown-toggle position-relative d-inline-block">
                                                    <i class="mdi mdi-plus d-block"></i>
                                                </a>
                                                <div class="dropdown-menu  p-2 rounded-3" style="min-width: 450px;"
                                                     data-bs-popper-placement="bottom-end">
                                                    <div class="w-100 d-block px-1 py-3 position-relative">
                                                        <input type="text"
                                                               onkeyup="findOperator(this)"
                                                               class="form-control rounded-3 "
                                                               style="    padding: 10px 42px!important;"
                                                               autocomplete="off"
                                                               placeholder="{{ __("Search among oprators...") }}"
                                                               id="assignee_user_list" name="assignee_user_list">
                                                        <i class="fas fa-search"
                                                           style="position: absolute;left: 20px;top:40px;"></i>
                                                    </div>
                                                    <div class="assignee_user_list"
                                                         style="max-height: 185px;overflow-y: scroll;"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="client" title="client" class="mb-2">
                                        {{__('Client/Visa')}}
                                    </label>
                                    <div class="d-block">
                                        <span class="client_selected"></span>
                                        <div
                                            class="dropdown d-inline-block bg-light text-blue mx-1 rounded-circle ActionPlaneSearchInClientBtn">
                                            <a href="javascript:void(0);"
                                               data-bs-toggle="dropdown"
                                               aria-haspopup="true"
                                               aria-expanded="false"
                                               onclick="$('#createActionPlaneModal-v2').find('#client_list').trigger('click');"
                                               style="height: 40px;width: 40px;    padding: 10px 13px;"
                                               class="dropdown-toggle position-relative d-inline-block">
                                                <i class="mdi mdi-plus d-block"></i>
                                            </a>
                                            <div class="dropdown-menu  p-2 rounded-3" style="min-width: 450px;"
                                                 data-bs-popper-placement="bottom-end">
                                                <div class="w-100 d-block px-1 py-3 position-relative">
                                                    <input type="text"
                                                           onkeyup="findClient(this)"
                                                           class="form-control rounded-3 "
                                                           style="    padding: 10px 42px!important;"
                                                           autocomplete="off"
                                                           placeholder="{{ __("Search among clients...") }}"
                                                           id="client_list" name="client_list">
                                                    <i class="fas fa-search"
                                                       style="position: absolute;left: 20px;top:40px;"></i>
                                                </div>
                                                <div class="client_list"
                                                     style="max-height: 185px;overflow-y: scroll;"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    @component('components.form.textarea',[
                                       'name' => 'description',
                                       'label' => 'Description of the desired task',
                                       'required' => 'required',
                                       'class' => ' froala-editor-creat-action-plan-modal',
                                   ])@endcomponent
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="row mb-3">
                                <div class="col"></div>
                                <div class="col">
                                    <div class="d-block">
                                            <span><i class="mdi mdi-sort-reverse-variant font-16"
                                                     style="transform: rotate(270deg); display: inline-grid;"></i></span>
                                        <span class=" font-16">{{ __("Priority") }}</span>
                                    </div>
                                    <div class="d-block">
                                        <div class="btn-group priority-dropdown w-100">
                                            <button type="button"
                                                    class="btn btn-xs btn-soft-warning dropdown-toggle py-2 rounded-3"
                                                    data-bs-toggle="dropdown" aria-haspopup="true"
                                                    aria-expanded="true">
                                                <span>{{ __("medium") }}</span>
                                                <i class="mdi mdi-chevron-down"></i>
                                            </button>
                                            <div class="dropdown-menu rounded-3" data-popper-placement="top-start"
                                                 style="">
                                                <a class="dropdown-item alert-info text-info mb-1 rounded-3"
                                                   onclick="changePriority(this);" data-value="low"
                                                   href="javascript:void(0);">low</a>
                                                <a class="dropdown-item alert-warning text-warning mb-1 rounded-3"
                                                   onclick="changePriority(this,'medium');" data-value="medium"
                                                   href="javascript:void(0);">medium</a>
                                                <a class="dropdown-item alert-danger text-danger mb-1 rounded-3"
                                                   onclick="changePriority(this,'high');" data-value="high"
                                                   href="javascript:void(0);">high</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-light card p-2">
                                <h5 class="">{{ __("Job specifications") }}</h5>
                                <!-- createdAt -->
                                <div class="p-2">
                                    <div class="bg-white p-2 d-flex justify-content-between rounded-3">
                                        <div>
                                            <span><i class="mdi mdi-calendar-month"></i></span>
                                            <span class=" font-16">{{ __("Created At") }}</span>
                                        </div>
                                        <div>
                                            <span id="createdAt">{{ now()->format('Y-m-d') }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="p-2">
                                    <div class="row">
                                        <div class="col-12">
                                            @component('components.form.select',[
                                                  'items' => \App\Constants\ActionPlanConstant::TYPES,
                                                  'pleasechoose' => true,
                                                  'name' => 'type',
                                                  'label' => 'Job type',
                                                  'id' => 'action_plan_modal_type',
                                                  'required' => 'required',
                                                  'styleFormGroup'=> 'margin-bottom:0px!important;'
                                            ])@endcomponent
                                        </div>
                                    </div>
                                </div>
                                <!-- createdAt -->
                                <div class="p-2">
                                    <div class="bg-white p-2  rounded-3">
                                        <div>
                                            <span><i class="mdi mdi-calendar-month"></i></span>
                                            <span class=" font-16">{{ __("Deadline date") }}</span>
                                        </div>
                                        <div>
                                            <input type="date" name="deadline_date"
                                                   autocomplete="off" id="deadline_date"
                                                   class="form-control"
                                                   value="{{ now()->format('Y-m-d') }}"
                                                   placeholder=""
                                                   required="required"/>
                                        </div>
                                    </div>
                                </div>

                                <div class="p-2">
                                    <label class="btn btn-soft-primary btn-xs mb-0 py-2 mb-2 w-100"
                                           for="ActionPlanChooseFile">
                                        <i class="mdi mdi-upload"></i>
                                        <span class="d-sm-inline-block d-none">آپلود فایل</span>
                                        <input type="file" name="file" multiple onchange="ShowFilesPreview(event)"
                                               id="ActionPlanChooseFile"
                                               class="d-none ActionPlanChooseFile">
                                    </label>
                                    <div id="fileAttachList" class="bg-white p-2 rounded-3 d-none"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col text-end justify-content-end">
                            <button type="button" onclick="storeActionPlan();"
                                    class="btn btn-primary waves-effect btn-block">
                                {{ __("Save changes") }}
                                <span class="loading d-none"><x-spinner-15px color="text-white"/></span>
                                <span id="uploadPercent" class="text-white px-1"></span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>

        let createActionPlaneModalV2Parent = $("#createActionPlaneModal-v2");
        let createActionPlaneModalEditorInstance = new FroalaEditor('.froala-editor-creat-action-plan-modal', {
            enter: FroalaEditor.ENTER_P,
            toolbarButtons: [
                ['bold', 'italic', 'underline', 'insertLink', "quote", "alignLeft", "alignCenter", "alignRight", "alignJustify", "formatOL", "formatUL", "indent", "outdent", "paragraphFormat", 'strikethrough', 'subscript', 'superscript', 'outdent', 'indent', 'clearFormatting', 'html'],
                ['undo', 'redo']],
            placeholderText: null,
            direction: 'rtl',
            language: 'fa',
            fontFamily: {
                "IRANSans": 'IRANSans',
            },
            fontFamilySelection: true,
            key: '102030405060',
        });

        $('#createActionPlaneModal-v2').on('show.bs.modal', function (event) {
            let id = $(event.relatedTarget).data('id');
            //remove selected client
            unselectClient();
            //remove operator lists
            createActionPlaneModalV2Parent.find('.user-operator-list').html('');
            //unset text editor
            createActionPlaneModalV2Parent.find('#description').html('').val('');
            
            createActionPlaneModalEditorInstance.html.set('');

        });

        const findClient = debounce(function (object) {
            let search = $(object).val();
            if (search.length === 0) {
                return '';
            }
            createActionPlaneModalV2Parent.find('.client_list').html(loadingHtml())
            axiosGet(`{{ url('/') }}/search`, {text: search}, function (res) {
                if (res.length === 0) {
                    createActionPlaneModalV2Parent.find('.client_list').html(emptyList());
                } else {
                    createActionPlaneModalV2Parent.find('.client_list').html(searchGenerate(res))
                }
            });

            function searchGenerate(data) {
                if (data?.length == 0) return emptyList('{{ __("Empty") }}');
                let rows = "";
                data?.map((item) => rows += generateRow(item));
                return rows;

                function generateRow(value) {
                    return `<a href="javascript:void(0)" onclick="selectClient(this)"
                            data-user_name="${value?.user_name}"
                            data-client_id="${value?.user_id}"
                            data-apply_id="${value?.apply_id}"
                            data-visa_name="${value?.visa_name}"
                            data-avatar_url="${value?.avatar_url}"
                            class="dropdown-item notify-item border-bottom border-light">
                            <div class="d-flex align-items-start">
                                <img class="d-flex me-2 rounded-circle" src="${value.avatar_url}" alt="Generic placeholder image" height="32" width="32">
                                <div class="w-100">
                                    <div class="m-0 w-100 d-flex justify-content-between align-items-center font-14">
                                        <div class="d-flex justify-content-start align-items-center">
                                            <h5>${value.user_name}</h5>
                                            <span class="badge bg-primary text-white mx-1 px-2">
                                                ${value.visa_name}
                                            </span>
                                            ${
                        value?.show_case_number?.key != 1
                            ? `<span class="badge bg-primary text-white px-1">${value?.show_case_number?.translation}</span>`
                            : ''
                    }

                                        </div>
                                        <div>
                                            ${generateStatus(value?.status)}
                                        </div>
                                    </div>
                                    <span class="font-12 mb-0">
                                        ${(value.full_partner_name != null ? value.full_partner_name : '')}
                                    </span>
                                </div>
                            </div>
                </a>`;


                    function generateStatus(status) {
                        let text = status;
                        let className = 'bg-secondary';
                        if (status == 'in_progress') {
                            text = 'in progress';
                            className = 'bg-primary';
                        } else if (status == 'granted') {
                            className = 'bg-success';
                        } else if (status == 'refused') {
                            className = 'bg-info';
                        } else if (status == 'pend') {
                            className = 'bg-warning';
                        } else if (status == 'rescinded') {
                            className = 'bg-danger';
                        }
                        return `<span class="font-12 text-capitalize fw-normal badge ${className}">${text}</span>`;
                    }
                }
            }
        }, 1000)
        const selectClient = function (object) {
            let user_name = $(object).attr("data-user_name");
            let client_id = $(object).attr("data-client_id");
            let apply_id = $(object).attr("data-apply_id");
            let visa_name = $(object).attr("data-visa_name");
            let avatar_url = $(object).attr("data-avatar_url");

            let selectedClient = `<div class="d-inline-block bg-light p-1 client-list-item" id="selected_client_id_${client_id}" style="border-radius: 15px">
                <img src="${avatar_url}" class="rounded-circle avatar-sm">
                    <span class="d-inline-block text-center" style="min-width: 70px;">${user_name} / ${visa_name}</span>
                    <a href="javascript:void(0);" class="ms-1 px-1" title="delete" onclick="unselectClient();">
                        <i class="mdi mdi-window-close text-danger"></i>
                    </a>
            </div>`

            createActionPlaneModalV2Parent.find("input#client_id").val(client_id);
            createActionPlaneModalV2Parent.find("input#apply_id").val(apply_id);
            createActionPlaneModalV2Parent.find(".client_selected").html(selectedClient);
        }
        const unselectClient = function () {
            createActionPlaneModalV2Parent.find("input#client_id").val('');
            createActionPlaneModalV2Parent.find("input#apply_id").val('');
            createActionPlaneModalV2Parent.find(".client_selected").html('');
        }


        const findOperator = debounce(function (object) {
            let search = $(object).val();
            if (search.length === 0) {
                return '';
            }

            createActionPlaneModalV2Parent.find('.assignee_user_list').html(loadingHtml())
            axiosGet(`{{ url('/') }}/api/panel/v3/users-operator-list`, {search: search}, function (res) {
                if (res.length === 0) {
                    createActionPlaneModalV2Parent.find('.assignee_user_list').html(emptyList());
                } else {
                    createActionPlaneModalV2Parent.find('.assignee_user_list').html(OperatorGenerate(res?.data ?? []))
                }
            });

            function OperatorGenerate(data) {
                if (data?.length === 0) return emptyList('{{ __("Empty") }}');
                let rows = "";
                data?.map((item) => rows += generateRow(item));
                return rows;

                function generateRow(value) {
                    return `<a href="javascript:void(0)" onclick="selectOperator(this)"
                             data-user_id="${value?.id}"
                             data-full_name="${value?.full_name}"
                             data-avatar_url="${value?.avatar_url}"
                            class="dropdown-item notify-item border-bottom border-light">
                            <div class="d-flex align-items-start">
                                <img class="d-flex me-2 rounded-circle" src="${value?.avatar_url}" alt="Generic placeholder image" height="32" width="32">
                                <div class="w-100">
                                    <h5>${value?.full_name}</h5>
                                </div>
                            </div>
                </a>`;
                }
            }
        }, 1000);
        const selectOperator = function (object) {
            let user_id = $(object).attr("data-user_id");
            let full_name = $(object).attr("data-full_name");
            let avatar_url = $(object).attr("data-avatar_url");
            let item = `<div class="d-inline-block user-operator-list-item"
                            data-user_id="${user_id}" id="assignee_user_item_${user_id}"><a href="javascript:void(0);" title="${full_name}" onclick="$(this).closest('div.user-operator-list-item').remove();">
                            <img src="${avatar_url}" class="rounded-circle avatar-sm cursor-pointer">
                       </a></div>`;
            createActionPlaneModalV2Parent.find('.user-operator-list').append(item)
        }

        const changePriority = function (object) {
            let priority = $(object).attr('data-value');
            let btn = $(object).closest('.priority-dropdown').find('button');
            if (priority === 'low') {
                btn.attr('class', 'btn btn-xs btn-soft-info dropdown-toggle py-2 rounded-3');
            }
            if (priority === 'medium') {
                btn.attr('class', 'btn btn-xs btn-soft-warning dropdown-toggle py-2 rounded-3');
            }
            if (priority === 'high') {
                btn.attr('class', 'btn btn-xs btn-soft-danger dropdown-toggle py-2 rounded-3')
            }
            btn.find('span').html($(object).text());
            $(btn).dropdown('hide');
            createActionPlaneModalV2Parent.find("input#priority").val(priority);
        }

        const ShowFilesPreview = function (event) {
            let AttachedFiles = event.target.files;
            if (AttachedFiles.length === 0) return false;
            createActionPlaneModalV2Parent.find('#fileAttachList').removeClass('d-none');
            let rows = '';
            for (i = 0; i < AttachedFiles.length; i++) {
                let item = AttachedFiles[i];
                let sizeInKb = item.size / 1024;
                if (sizeInKb > 1024) {
                    sizeInKb = `${(sizeInKb / 1024).toFixed(2)}mb`;
                } else {
                    sizeInKb = `${sizeInKb.toFixed(2)}kb`;
                }
                rows += `<span class="d-block mb-1" dir="rtl">${item.name}-(${sizeInKb})</span>`;

                {{--<a href="javascript:void(0);" onclick="deleteAttachedFile(this)" data-index="${i}" alt="{{ __("Delete") }}" data-name="${item.name}" class="badge rounded-circle border border-danger">x</a>--}}
            }
            createActionPlaneModalV2Parent.find('#fileAttachList').html(rows);
        }

        const storeActionPlan = function () {
            let formData = new FormData();

            // Append your other data to the FormData object
            formData.append('_token', "{{csrf_token()}}");
            formData.append('_method', "POST");
            formData.append('type', createActionPlaneModalV2Parent.find("select#action_plan_modal_type").val());
            formData.append('apply_id', createActionPlaneModalV2Parent.find("input#apply_id").val());
            formData.append('client_id', createActionPlaneModalV2Parent.find("input#client_id").val());
            formData.append('description', createActionPlaneModalV2Parent.find("#description").val());
            formData.append('priority', createActionPlaneModalV2Parent.find("input#priority").val());
            formData.append('deadline_date', createActionPlaneModalV2Parent.find("#deadline_date").val());
            let usersOperators = createActionPlaneModalV2Parent.find('div.user-operator-list-item');
            if (usersOperators.length > 0) {
                usersOperators.each((item, index) => {
                    formData.append("operatorsId[]", $(index).attr('data-user_id'));
                })
            }

            // Get the file input element
            const fileInput = document.getElementById('ActionPlanChooseFile');
            // Check if files are selected and append them to formData
            if (fileInput.files.length > 0) {
                for (let i = 0; i < fileInput.files.length; i++) {
                    formData.append('file[]', fileInput.files[i]); // 'file[]' to send multiple files
                }
                formData.append('file_number', fileInput.files.length);
            }
            createActionPlaneModalV2Parent.find('.loading').removeClass('d-none');
            axiosPost(`{{ url('/') }}/api/panel/v3/action-plans`, formData, function (res) {
                $("#createActionPlaneModal-v2").modal('hide');
                $("#reloadActionPlanBtn").trigger('click');
                if (createActionPlaneModalEditorInstance) {
                    createActionPlaneModalEditorInstance.html.set('');
                }
            }, function (uploadProgressCallBack) {
                createActionPlaneModalV2Parent.find('.uploadPercent').removeClass('d-none');
                createActionPlaneModalV2Parent.find('.uploadPercent').html(uploadProgressCallBack + '%');
            }).then(function () {
                createActionPlaneModalV2Parent.find('.loading').addClass('d-none');
                createActionPlaneModalV2Parent.find('.uploadPercent').addClass('d-none');
            });
        };
    </script>
@endpush
